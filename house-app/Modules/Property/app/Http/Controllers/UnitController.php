<?php

namespace Modules\Property\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Property\Http\Requests\UnitRequest;
use Modules\Property\Models\Property;
use Modules\Property\Models\Unit;
use Modules\Property\Models\UnitType;

class UnitController extends Controller
{
    public function index(Request $request): View
    {
        $units = Unit::query()
            ->with(['property', 'floor', 'unitType'])
            ->search($request->string('q')->toString() ?: null)
            ->when($request->filled('property_id'), fn ($q) => $q->where('property_id', $request->integer('property_id')))
            ->when($request->filled('floor_id'), fn ($q) => $q->where('floor_id', $request->integer('floor_id')))
            ->when($request->filled('unit_type_id'), fn ($q) => $q->where('unit_type_id', $request->integer('unit_type_id')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $properties = Property::orderBy('name')->get(['id', 'name']);
        $unitTypes = UnitType::active()->orderBy('name')->get();

        return view('property::units.index', compact('units', 'properties', 'unitTypes'));
    }

    public function create(): View
    {
        $properties = Property::orderBy('name')->get(['id', 'name']);
        $unitTypes = UnitType::active()->orderBy('name')->get();

        return view('property::units.create', compact('properties', 'unitTypes'));
    }

    public function store(UnitRequest $request): RedirectResponse
    {
        $unit = Unit::create($request->validated());

        return redirect()
            ->route('admin.units.show', $unit)
            ->with('status', __('unit.created'));
    }

    public function show(Unit $unit): View
    {
        $unit->load(['property', 'floor', 'unitType']);

        return view('property::units.show', compact('unit'));
    }

    public function edit(Unit $unit): View
    {
        $properties = Property::orderBy('name')->get(['id', 'name']);
        $unitTypes = UnitType::active()->orderBy('name')->get();
        $floors = $unit->property->floors()->orderBy('floor_number')->get(['id', 'name', 'floor_number']);

        return view('property::units.edit', compact('unit', 'properties', 'unitTypes', 'floors'));
    }

    public function update(UnitRequest $request, Unit $unit): RedirectResponse
    {
        $unit->update($request->validated());

        return redirect()
            ->route('admin.units.show', $unit)
            ->with('status', __('unit.updated'));
    }

    public function destroy(Unit $unit): RedirectResponse
    {
        $unit->delete();

        return redirect()
            ->route('admin.units.index')
            ->with('status', __('unit.deleted'));
    }
}

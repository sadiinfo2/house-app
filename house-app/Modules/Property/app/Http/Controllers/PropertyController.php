<?php

namespace Modules\Property\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Property\Http\Requests\PropertyRequest;
use Modules\Property\Models\Property;
use Modules\Property\Models\PropertyType;

class PropertyController extends Controller
{
    public function index(Request $request): View
    {
        $properties = Property::query()
            ->with('propertyType')
            ->withCount([
                'units',
                'units as occupied_units_count' => fn ($q) => $q->where('status', 'occupied'),
                'units as vacant_units_count' => fn ($q) => $q->where('status', 'vacant'),
            ])
            ->search($request->string('q')->toString() ?: null)
            ->when($request->filled('property_type_id'), fn ($q) => $q->where('property_type_id', $request->integer('property_type_id')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $propertyTypes = PropertyType::active()->orderBy('name')->get();

        return view('property::properties.index', compact('properties', 'propertyTypes'));
    }

    public function create(): View
    {
        $propertyTypes = PropertyType::active()->orderBy('name')->get();

        return view('property::properties.create', compact('propertyTypes'));
    }

    public function store(PropertyRequest $request): RedirectResponse
    {
        $property = Property::create($request->validated());

        return redirect()
            ->route('admin.properties.show', $property)
            ->with('status', __('property.created'));
    }

    public function show(Property $property): View
    {
        $property->loadCount([
            'floors',
            'units',
            'units as occupied_units_count' => fn ($q) => $q->where('status', 'occupied'),
            'units as vacant_units_count' => fn ($q) => $q->where('status', 'vacant'),
        ])->load([
            'propertyType',
            'floors' => fn ($q) => $q->withCount('units')->orderBy('floor_number'),
            'units' => fn ($q) => $q->with(['floor', 'unitType'])->latest(),
        ]);

        $monthlyRentPotential = $property->units->sum('monthly_rent');

        return view('property::properties.show', compact('property', 'monthlyRentPotential'));
    }

    public function edit(Property $property): View
    {
        $propertyTypes = PropertyType::active()->orderBy('name')->get();

        return view('property::properties.edit', compact('property', 'propertyTypes'));
    }

    public function update(PropertyRequest $request, Property $property): RedirectResponse
    {
        $property->update($request->validated());

        return redirect()
            ->route('admin.properties.show', $property)
            ->with('status', __('property.updated'));
    }

    public function destroy(Property $property): RedirectResponse
    {
        $property->delete();

        return redirect()
            ->route('admin.properties.index')
            ->with('status', __('property.deleted'));
    }
}

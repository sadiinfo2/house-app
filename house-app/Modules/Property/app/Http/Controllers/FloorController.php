<?php

namespace Modules\Property\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Modules\Property\Http\Requests\FloorRequest;
use Modules\Property\Models\Floor;
use Modules\Property\Models\Property;

class FloorController extends Controller
{
    public function store(FloorRequest $request, Property $property): RedirectResponse
    {
        $property->floors()->create($request->validated());

        return back()->with('status', __('floor.created'));
    }

    public function update(FloorRequest $request, Property $property, Floor $floor): RedirectResponse
    {
        abort_unless($floor->property_id === $property->id, 404);

        $floor->update($request->validated());

        return back()->with('status', __('floor.updated'));
    }

    public function destroy(Property $property, Floor $floor): RedirectResponse
    {
        abort_unless($floor->property_id === $property->id, 404);

        if ($floor->units()->exists()) {
            return back()->with('error', __('floor.cannot_delete_has_units'));
        }

        $floor->delete();

        return back()->with('status', __('floor.deleted'));
    }

    public function toggle(Property $property, Floor $floor): RedirectResponse
    {
        abort_unless($floor->property_id === $property->id, 404);

        $floor->update(['status' => $floor->status === 'active' ? 'inactive' : 'active']);

        return back()->with('status', __('floor.updated'));
    }

    /**
     * JSON list of a property's active floors, for the unit form's
     * property → floor cascading dropdown.
     */
    public function options(Property $property)
    {
        return $property->floors()->orderBy('floor_number')->get(['id', 'name', 'floor_number']);
    }
}

@php
    $unit = $unit ?? null;
    $v = fn (string $key, $default = null) => old($key, $unit?->{$key} ?? $default ?? request($key));
    $selectedProperty = $v('property_id');
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label for="property_id" class="form-label">{{ __('unit.property') }} <span class="text-danger">*</span></label>
        <select id="property_id" name="property_id" class="form-select @error('property_id') is-invalid @enderror" required>
            <option value="">{{ __('unit.select_property') }}</option>
            @foreach ($properties as $property)
                <option value="{{ $property->id }}" @selected((int) $selectedProperty === $property->id)>{{ $property->name }}</option>
            @endforeach
        </select>
        @error('property_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="floor_id" class="form-label">{{ __('unit.floor') }}</label>
        <select id="floor_id" name="floor_id" class="form-select @error('floor_id') is-invalid @enderror"
                data-selected="{{ $v('floor_id') }}" data-floors-url-base="{{ url('/admin/properties') }}">
            <option value="">{{ __('unit.select_floor') }}</option>
            @foreach (($floors ?? []) as $floor)
                <option value="{{ $floor->id }}" @selected((int) $v('floor_id') === $floor->id)>{{ $floor->name }}</option>
            @endforeach
        </select>
        @error('floor_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="unit_number" class="form-label">{{ __('unit.unit_number') }} <span class="text-danger">*</span></label>
        <input type="text" id="unit_number" name="unit_number" class="form-control @error('unit_number') is-invalid @enderror" value="{{ $v('unit_number') }}" required>
        @error('unit_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="unit_type_id" class="form-label">{{ __('unit.unit_type') }}</label>
        <select id="unit_type_id" name="unit_type_id" class="form-select @error('unit_type_id') is-invalid @enderror">
            <option value="">{{ __('unit.select_type') }}</option>
            @foreach ($unitTypes as $type)
                <option value="{{ $type->id }}" @selected((int) $v('unit_type_id') === $type->id)>{{ $type->name }}</option>
            @endforeach
        </select>
        @error('unit_type_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="title" class="form-label">{{ __('unit.title') }}</label>
        <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ $v('title') }}">
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-3">
        <label for="bedrooms" class="form-label">{{ __('unit.bedrooms') }}</label>
        <input type="number" id="bedrooms" name="bedrooms" min="0" class="form-control @error('bedrooms') is-invalid @enderror" value="{{ $v('bedrooms') }}">
        @error('bedrooms')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label for="bathrooms" class="form-label">{{ __('unit.bathrooms') }}</label>
        <input type="number" id="bathrooms" name="bathrooms" min="0" class="form-control @error('bathrooms') is-invalid @enderror" value="{{ $v('bathrooms') }}">
        @error('bathrooms')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label for="size" class="form-label">{{ __('unit.size') }}</label>
        <input type="number" step="0.01" id="size" name="size" min="0" class="form-control @error('size') is-invalid @enderror" value="{{ $v('size') }}">
        @error('size')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label for="status" class="form-label">{{ __('common.status') }} <span class="text-danger">*</span></label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
            @foreach (\Modules\Property\Models\Unit::STATUSES as $status)
                <option value="{{ $status }}" @selected($v('status', 'vacant') === $status)>{{ __('unit.status.'.$status) }}</option>
            @endforeach
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="monthly_rent" class="form-label">{{ __('unit.monthly_rent') }} <span class="text-danger">*</span></label>
        <input type="number" step="0.01" id="monthly_rent" name="monthly_rent" min="0" class="form-control @error('monthly_rent') is-invalid @enderror" value="{{ $v('monthly_rent', 0) }}" required>
        @error('monthly_rent')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="security_deposit" class="form-label">{{ __('unit.security_deposit') }}</label>
        <input type="number" step="0.01" id="security_deposit" name="security_deposit" min="0" class="form-control @error('security_deposit') is-invalid @enderror" value="{{ $v('security_deposit', 0) }}">
        @error('security_deposit')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="service_charge" class="form-label">{{ __('unit.service_charge') }}</label>
        <input type="number" step="0.01" id="service_charge" name="service_charge" min="0" class="form-control @error('service_charge') is-invalid @enderror" value="{{ $v('service_charge', 0) }}">
        @error('service_charge')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label">{{ __('common.description') }}</label>
        <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ $v('description') }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

@push('scripts')
    <script>
        (function () {
            const propertySelect = document.getElementById('property_id');
            const floorSelect = document.getElementById('floor_id');
            if (! propertySelect || ! floorSelect) return;

            async function loadFloors(propertyId, selectedFloorId) {
                floorSelect.disabled = true;
                floorSelect.innerHTML = '<option value="">{{ __('unit.select_floor') }}</option>';

                if (! propertyId) {
                    floorSelect.disabled = false;
                    return;
                }

                try {
                    const base = floorSelect.dataset.floorsUrlBase;
                    const res = await fetch(`${base}/${propertyId}/floors`, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    });
                    const floors = await res.json();

                    floors.forEach((floor) => {
                        const opt = document.createElement('option');
                        opt.value = floor.id;
                        opt.textContent = floor.name;
                        if (String(floor.id) === String(selectedFloorId)) opt.selected = true;
                        floorSelect.appendChild(opt);
                    });
                } finally {
                    floorSelect.disabled = false;
                }
            }

            propertySelect.addEventListener('change', () => loadFloors(propertySelect.value, null));

            const preselectedFloor = floorSelect.dataset.selected;
            if (propertySelect.value && floorSelect.options.length <= 1) {
                loadFloors(propertySelect.value, preselectedFloor);
            }
        })();
    </script>
@endpush

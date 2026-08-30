@php
    $property = $property ?? null;
    $v = fn (string $key, $default = null) => old($key, $property?->{$key} ?? $default);
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label">{{ __('property.property_name') }} <span class="text-danger">*</span></label>
        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ $v('name') }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="property_type_id" class="form-label">{{ __('property.property_type') }}</label>
        <select id="property_type_id" name="property_type_id" class="form-select @error('property_type_id') is-invalid @enderror">
            <option value="">{{ __('property.select_type') }}</option>
            @foreach ($propertyTypes as $type)
                <option value="{{ $type->id }}" @selected((int) $v('property_type_id') === $type->id)>{{ $type->name }}</option>
            @endforeach
        </select>
        @error('property_type_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="phone" class="form-label">{{ __('common.phone') }}</label>
        <input type="text" id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ $v('phone') }}">
        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="email" class="form-label">{{ __('common.email') }}</label>
        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ $v('email') }}">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="address" class="form-label">{{ __('common.address') }} <span class="text-danger">*</span></label>
        <input type="text" id="address" name="address" class="form-control @error('address') is-invalid @enderror" value="{{ $v('address') }}" required>
        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="area" class="form-label">{{ __('common.area') }}</label>
        <input type="text" id="area" name="area" class="form-control @error('area') is-invalid @enderror" value="{{ $v('area') }}">
        @error('area')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="city" class="form-label">{{ __('common.city') }}</label>
        <input type="text" id="city" name="city" class="form-control @error('city') is-invalid @enderror" value="{{ $v('city') }}">
        @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="district" class="form-label">{{ __('common.district') }}</label>
        <input type="text" id="district" name="district" class="form-control @error('district') is-invalid @enderror" value="{{ $v('district') }}">
        @error('district')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label">{{ __('common.description') }}</label>
        <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ $v('description') }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="status" class="form-label">{{ __('common.status') }} <span class="text-danger">*</span></label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
            <option value="active" @selected($v('status', 'active') === 'active')>{{ __('property.status.active') }}</option>
            <option value="inactive" @selected($v('status') === 'inactive')>{{ __('property.status.inactive') }}</option>
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

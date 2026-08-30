@extends('admin::layouts.admin')

@section('title', __('property.edit_property'))

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">{{ __('property.edit_property') }} — {{ $property->property_code }}</div>
    <form method="POST" action="{{ route('admin.properties.update', $property) }}">
        @csrf
        @method('PUT')
        <div class="card-body">
            @include('property::properties._form')
        </div>
        <div class="card-footer bg-white d-flex gap-2">
            <button type="submit" class="btn btn-primary">{{ __('common.save') }}</button>
            <a href="{{ route('admin.properties.show', $property) }}" wire:navigate class="btn btn-outline-secondary">{{ __('common.cancel') }}</a>
        </div>
    </form>
</div>
@endsection

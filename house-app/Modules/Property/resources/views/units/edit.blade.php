@extends('admin::layouts.admin')

@section('title', __('unit.edit_unit'))

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">{{ __('unit.edit_unit') }} — {{ $unit->unit_code }}</div>
    <form method="POST" action="{{ route('admin.units.update', $unit) }}">
        @csrf
        @method('PUT')
        <div class="card-body">
            @include('property::units._form')
        </div>
        <div class="card-footer bg-white d-flex gap-2">
            <button type="submit" class="btn btn-primary">{{ __('common.save') }}</button>
            <a href="{{ route('admin.units.show', $unit) }}" wire:navigate class="btn btn-outline-secondary">{{ __('common.cancel') }}</a>
        </div>
    </form>
</div>
@endsection

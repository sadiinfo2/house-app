@extends('admin::layouts.admin')

@section('title', __('property.add_property'))

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">{{ __('property.add_property') }}</div>
    <form method="POST" action="{{ route('admin.properties.store') }}">
        @csrf
        <div class="card-body">
            @include('property::properties._form')
        </div>
        <div class="card-footer bg-white d-flex gap-2">
            <button type="submit" class="btn btn-primary">{{ __('common.save') }}</button>
            <a href="{{ route('admin.properties.index') }}" wire:navigate class="btn btn-outline-secondary">{{ __('common.cancel') }}</a>
        </div>
    </form>
</div>
@endsection

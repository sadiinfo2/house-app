@extends('admin::layouts.admin')

@section('title', $unit->unit_number)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h2 class="h5 mb-0">{{ $unit->title ?: $unit->unit_number }}</h2>
        <span class="text-muted small font-monospace">{{ $unit->unit_code }}</span>
        <span class="badge bg-light text-dark border ms-1">{{ __('unit.status.'.$unit->status) }}</span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.properties.show', $unit->property) }}" wire:navigate class="btn btn-outline-secondary btn-sm">{{ __('property.property') }}: {{ $unit->property->name }}</a>
        @can('unit.update')
            <a href="{{ route('admin.units.edit', $unit) }}" wire:navigate class="btn btn-primary btn-sm">{{ __('common.edit') }}</a>
        @endcan
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">{{ __('unit.unit_details') }}</div>
            <div class="card-body">
                <dl class="row small mb-0">
                    <dt class="col-5 text-muted">{{ __('unit.unit_number') }}</dt><dd class="col-7">{{ $unit->unit_number }}</dd>
                    <dt class="col-5 text-muted">{{ __('floor.floor') }}</dt><dd class="col-7">{{ $unit->floor?->name ?? '—' }}</dd>
                    <dt class="col-5 text-muted">{{ __('unit.unit_type') }}</dt><dd class="col-7">{{ $unit->unitType?->name ?? '—' }}</dd>
                    <dt class="col-5 text-muted">{{ __('unit.bedrooms') }}</dt><dd class="col-7">{{ $unit->bedrooms ?? '—' }}</dd>
                    <dt class="col-5 text-muted">{{ __('unit.bathrooms') }}</dt><dd class="col-7">{{ $unit->bathrooms ?? '—' }}</dd>
                    <dt class="col-5 text-muted">{{ __('unit.size') }}</dt><dd class="col-7">{{ $unit->size ?? '—' }}</dd>
                </dl>
                @if ($unit->description)
                    <hr>
                    <p class="small text-muted mb-0">{{ $unit->description }}</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">{{ __('unit.monthly_rent') }} &amp; {{ __('unit.security_deposit') }}</div>
            <div class="card-body">
                <dl class="row small mb-0">
                    <dt class="col-6 text-muted">{{ __('unit.monthly_rent') }}</dt><dd class="col-6">৳{{ number_format((float) $unit->monthly_rent, 2) }}</dd>
                    <dt class="col-6 text-muted">{{ __('unit.security_deposit') }}</dt><dd class="col-6">৳{{ number_format((float) $unit->security_deposit, 2) }}</dd>
                    <dt class="col-6 text-muted">{{ __('unit.service_charge') }}</dt><dd class="col-6">৳{{ number_format((float) $unit->service_charge, 2) }}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection

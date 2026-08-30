@extends('admin::layouts.admin')

@section('title', $property->name)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h2 class="h5 mb-0">{{ $property->name }}</h2>
        <span class="text-muted small font-monospace">{{ $property->property_code }}</span>
        <span class="badge {{ $property->status === 'active' ? 'bg-success' : 'bg-secondary' }} ms-1">
            {{ __('property.status.'.$property->status) }}
        </span>
    </div>
    <div class="d-flex gap-2">
        @can('unit.create')
            <a href="{{ route('admin.units.create', ['property_id' => $property->id]) }}" wire:navigate class="btn btn-outline-primary btn-sm">+ {{ __('property.add_unit') }}</a>
        @endcan
        @can('floor.create')
            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addFloorModal">+ {{ __('property.add_floor') }}</button>
        @endcan
        @can('property.update')
            <a href="{{ route('admin.properties.edit', $property) }}" wire:navigate class="btn btn-primary btn-sm">{{ __('common.edit') }}</a>
        @endcan
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="card pms-stat-card shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">{{ __('property.total_floors') }}</div>
            <div class="stat-value">{{ $property->floors_count }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card pms-stat-card shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">{{ __('property.total_units') }}</div>
            <div class="stat-value">{{ $property->units_count }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card pms-stat-card shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">{{ __('property.occupied_units') }}</div>
            <div class="stat-value text-success">{{ $property->occupied_units_count }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card pms-stat-card shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">{{ __('property.vacant_units') }}</div>
            <div class="stat-value text-warning">{{ $property->vacant_units_count }}</div>
        </div></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold">{{ __('property.property_details') }}</div>
            <div class="card-body">
                <dl class="row small mb-0">
                    <dt class="col-5 text-muted">{{ __('property.property_type') }}</dt><dd class="col-7">{{ $property->propertyType?->name ?? '—' }}</dd>
                    <dt class="col-5 text-muted">{{ __('common.phone') }}</dt><dd class="col-7">{{ $property->phone ?? '—' }}</dd>
                    <dt class="col-5 text-muted">{{ __('common.email') }}</dt><dd class="col-7">{{ $property->email ?? '—' }}</dd>
                    <dt class="col-5 text-muted">{{ __('common.address') }}</dt><dd class="col-7">{{ $property->address }}</dd>
                    <dt class="col-5 text-muted">{{ __('common.area') }}</dt><dd class="col-7">{{ $property->area ?? '—' }}</dd>
                    <dt class="col-5 text-muted">{{ __('common.city') }}</dt><dd class="col-7">{{ $property->city ?? '—' }}</dd>
                    <dt class="col-5 text-muted">{{ __('common.district') }}</dt><dd class="col-7">{{ $property->district ?? '—' }}</dd>
                </dl>
                @if ($property->description)
                    <hr>
                    <p class="small text-muted mb-0">{{ $property->description }}</p>
                @endif
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="text-muted small">{{ __('property.monthly_rent_potential') }}</div>
                <div class="fs-4 fw-semibold">৳{{ number_format((float) $monthlyRentPotential, 2) }}</div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold">{{ __('floor.floors') }}</div>
            @if ($property->floors->isEmpty())
                <div class="card-body text-muted">{{ __('floor.no_floors') }}</div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>{{ __('floor.floor_name') }}</th>
                                <th>{{ __('floor.floor_number') }}</th>
                                <th>{{ __('unit.units') }}</th>
                                <th>{{ __('common.status') }}</th>
                                <th class="text-end">{{ __('common.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($property->floors as $floor)
                                <tr>
                                    <td>{{ $floor->name }}</td>
                                    <td>{{ $floor->floor_number }}</td>
                                    <td>{{ $floor->units_count }}</td>
                                    <td>
                                        @can('floor.update')
                                            <form method="POST" action="{{ route('admin.properties.floors.toggle', [$property, $floor]) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-sm {{ $floor->status === 'active' ? 'btn-success' : 'btn-secondary' }}">
                                                    {{ __('property.status.'.$floor->status) }}
                                                </button>
                                            </form>
                                        @else
                                            <span class="badge {{ $floor->status === 'active' ? 'bg-success' : 'bg-secondary' }}">{{ __('property.status.'.$floor->status) }}</span>
                                        @endcan
                                    </td>
                                    <td class="text-end">
                                        @can('floor.update')
                                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editFloorModal{{ $floor->id }}">{{ __('common.edit') }}</button>
                                        @endcan
                                        @can('floor.delete')
                                            <form method="POST" action="{{ route('admin.properties.floors.destroy', [$property, $floor]) }}" class="d-inline" onsubmit="return confirm('{{ __('common.confirm_delete') }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('common.delete') }}</button>
                                            </form>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">{{ __('unit.units') }}</div>
            @if ($property->units->isEmpty())
                <div class="card-body text-muted">{{ __('unit.no_units') }}</div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>{{ __('unit.unit_number') }}</th>
                                <th>{{ __('floor.floor') }}</th>
                                <th>{{ __('unit.unit_type') }}</th>
                                <th>{{ __('unit.monthly_rent') }}</th>
                                <th>{{ __('common.status') }}</th>
                                <th class="text-end">{{ __('common.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($property->units as $unit)
                                <tr>
                                    <td>{{ $unit->unit_number }}</td>
                                    <td>{{ $unit->floor?->name ?? '—' }}</td>
                                    <td>{{ $unit->unitType?->name ?? '—' }}</td>
                                    <td>৳{{ number_format((float) $unit->monthly_rent, 2) }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ __('unit.status.'.$unit->status) }}</span></td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.units.show', $unit) }}" wire:navigate class="btn btn-sm btn-outline-secondary">{{ __('common.view') }}</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

@can('floor.create')
    @include('property::properties.partials.floor-modal', ['modalId' => 'addFloorModal', 'action' => route('admin.properties.floors.store', $property), 'floor' => null])
@endcan

@can('floor.update')
    @foreach ($property->floors as $floor)
        @include('property::properties.partials.floor-modal', ['modalId' => 'editFloorModal'.$floor->id, 'action' => route('admin.properties.floors.update', [$property, $floor]), 'floor' => $floor])
    @endforeach
@endcan
@endsection

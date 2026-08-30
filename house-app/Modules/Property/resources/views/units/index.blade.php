@extends('admin::layouts.admin')

@section('title', __('unit.units'))

@section('content')
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.units.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small text-muted">{{ __('common.search') }}</label>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('unit.search_placeholder') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted">{{ __('unit.property') }}</label>
                <select name="property_id" class="form-select">
                    <option value="">{{ __('common.all') }}</option>
                    @foreach ($properties as $property)
                        <option value="{{ $property->id }}" @selected((string) $property->id === request('property_id'))>{{ $property->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted">{{ __('unit.unit_type') }}</label>
                <select name="unit_type_id" class="form-select">
                    <option value="">{{ __('common.all') }}</option>
                    @foreach ($unitTypes as $type)
                        <option value="{{ $type->id }}" @selected((string) $type->id === request('unit_type_id'))>{{ $type->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted">{{ __('common.status') }}</label>
                <select name="status" class="form-select">
                    <option value="">{{ __('common.all') }}</option>
                    @foreach (\Modules\Property\Models\Unit::STATUSES as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ __('unit.status.'.$status) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">{{ __('common.filter') }}</button>
                @if (request()->hasAny(['q', 'property_id', 'unit_type_id', 'status']))
                    <a href="{{ route('admin.units.index') }}" wire:navigate class="btn btn-outline-secondary">×</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">{{ __('unit.units') }} ({{ $units->total() }})</span>
        @can('unit.create')
            <a href="{{ route('admin.units.create') }}" wire:navigate class="btn btn-primary btn-sm">+ {{ __('unit.add_unit') }}</a>
        @endcan
    </div>

    @if ($units->isEmpty())
        <div class="card-body text-muted">{{ __('unit.no_units') }}</div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>{{ __('unit.unit_code') }}</th>
                        <th>{{ __('unit.unit_number') }}</th>
                        <th>{{ __('unit.property') }}</th>
                        <th>{{ __('unit.floor') }}</th>
                        <th>{{ __('unit.monthly_rent') }}</th>
                        <th>{{ __('common.status') }}</th>
                        <th class="text-end">{{ __('common.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($units as $unit)
                        <tr>
                            <td><span class="font-monospace small">{{ $unit->unit_code }}</span></td>
                            <td>
                                <a href="{{ route('admin.units.show', $unit) }}" wire:navigate class="fw-semibold text-decoration-none">{{ $unit->unit_number }}</a>
                                @if ($unit->title)<div class="text-muted small">{{ $unit->title }}</div>@endif
                            </td>
                            <td>{{ $unit->property->name }}</td>
                            <td>{{ $unit->floor?->name ?? '—' }}</td>
                            <td>৳{{ number_format((float) $unit->monthly_rent, 2) }}</td>
                            <td>
                                @php
                                    $statusColors = ['vacant' => 'bg-warning-subtle text-warning-emphasis', 'occupied' => 'bg-success-subtle text-success-emphasis', 'reserved' => 'bg-info-subtle text-info-emphasis', 'maintenance' => 'bg-danger-subtle text-danger-emphasis'];
                                @endphp
                                <span class="badge {{ $statusColors[$unit->status] ?? 'bg-light text-dark' }}">{{ __('unit.status.'.$unit->status) }}</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.units.show', $unit) }}" wire:navigate class="btn btn-sm btn-outline-secondary">{{ __('common.view') }}</a>
                                @can('unit.update')
                                    <a href="{{ route('admin.units.edit', $unit) }}" wire:navigate class="btn btn-sm btn-outline-primary">{{ __('common.edit') }}</a>
                                @endcan
                                @can('unit.delete')
                                    <form method="POST" action="{{ route('admin.units.destroy', $unit) }}" class="d-inline" onsubmit="return confirm('{{ __('common.confirm_delete') }}')">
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
        <div class="card-footer bg-white">
            {{ $units->links('pagination::admin-bootstrap-5') }}
        </div>
    @endif
</div>
@endsection

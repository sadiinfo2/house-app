@extends('admin::layouts.admin')

@section('title', __('property.properties'))

@section('content')
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.properties.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small text-muted">{{ __('common.search') }}</label>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('property.search_placeholder') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted">{{ __('property.property_type') }}</label>
                <select name="property_type_id" class="form-select">
                    <option value="">{{ __('common.all') }}</option>
                    @foreach ($propertyTypes as $type)
                        <option value="{{ $type->id }}" @selected((string) $type->id === request('property_type_id'))>{{ $type->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted">{{ __('common.status') }}</label>
                <select name="status" class="form-select">
                    <option value="">{{ __('common.all') }}</option>
                    <option value="active" @selected(request('status') === 'active')>{{ __('property.status.active') }}</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>{{ __('property.status.inactive') }}</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">{{ __('common.filter') }}</button>
                @if (request()->hasAny(['q', 'property_type_id', 'status']))
                    <a href="{{ route('admin.properties.index') }}" wire:navigate class="btn btn-outline-secondary">×</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">{{ __('property.all_properties') }} ({{ $properties->total() }})</span>
        @can('property.create')
            <a href="{{ route('admin.properties.create') }}" wire:navigate class="btn btn-primary btn-sm">+ {{ __('property.add_property') }}</a>
        @endcan
    </div>

    @if ($properties->isEmpty())
        <div class="card-body text-muted">{{ __('property.no_properties') }}</div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>{{ __('property.property_code') }}</th>
                        <th>{{ __('property.property_name') }}</th>
                        <th>{{ __('property.property_type') }}</th>
                        <th>{{ __('property.total_units') }}</th>
                        <th>{{ __('property.occupied_units') }}</th>
                        <th>{{ __('property.vacant_units') }}</th>
                        <th>{{ __('common.status') }}</th>
                        <th class="text-end">{{ __('common.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($properties as $property)
                        <tr>
                            <td><span class="font-monospace small">{{ $property->property_code }}</span></td>
                            <td>
                                <a href="{{ route('admin.properties.show', $property) }}" wire:navigate class="fw-semibold text-decoration-none">{{ $property->name }}</a>
                                <div class="text-muted small">{{ $property->address }}</div>
                            </td>
                            <td>{{ $property->propertyType?->name ?? '—' }}</td>
                            <td>{{ $property->units_count }}</td>
                            <td><span class="badge bg-success-subtle text-success-emphasis">{{ $property->occupied_units_count }}</span></td>
                            <td><span class="badge bg-warning-subtle text-warning-emphasis">{{ $property->vacant_units_count }}</span></td>
                            <td>
                                <span class="badge {{ $property->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ __('property.status.'.$property->status) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.properties.show', $property) }}" wire:navigate class="btn btn-sm btn-outline-secondary">{{ __('common.view') }}</a>
                                @can('property.update')
                                    <a href="{{ route('admin.properties.edit', $property) }}" wire:navigate class="btn btn-sm btn-outline-primary">{{ __('common.edit') }}</a>
                                @endcan
                                @can('property.delete')
                                    <form method="POST" action="{{ route('admin.properties.destroy', $property) }}" class="d-inline" onsubmit="return confirm('{{ __('common.confirm_delete') }}')">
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
            {{ $properties->links('pagination::admin-bootstrap-5') }}
        </div>
    @endif
</div>
@endsection

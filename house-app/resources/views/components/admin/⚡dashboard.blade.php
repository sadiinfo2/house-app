<?php

use Illuminate\View\View;
use Livewire\Component;
use Modules\Auth\Models\User;
use Modules\Property\Models\Property;
use Modules\Property\Models\Unit;

new class extends Component
{
    public function stats(): array
    {
        return [
            ['label' => __('dashboard.total_properties'), 'value' => Property::count(), 'route' => 'admin.properties.index'],
            ['label' => __('dashboard.total_units'), 'value' => Unit::count(), 'route' => 'admin.units.index'],
            ['label' => __('dashboard.occupied_units'), 'value' => Unit::where('status', 'occupied')->count(), 'route' => 'admin.units.index'],
            ['label' => __('dashboard.vacant_units'), 'value' => Unit::where('status', 'vacant')->count(), 'route' => 'admin.units.index'],
            ['label' => __('dashboard.total_tenants'), 'value' => User::role('tenant')->count(), 'route' => 'admin.tenants.index'],
            ['label' => __('dashboard.monthly_collection'), 'value' => '৳০', 'route' => 'admin.payments.index'],
            ['label' => __('dashboard.outstanding_due'), 'value' => '৳০', 'route' => 'admin.due-list.index'],
            ['label' => __('dashboard.maintenance_cost'), 'value' => '৳০', 'route' => 'admin.maintenance.index'],
        ];
    }

    public function render(): View
    {
        return $this->view(['stats' => $this->stats()])->extends('admin::layouts.admin');
    }
};
?>

<div>
    <div class="row g-3">
        @foreach ($stats as $stat)
            <div class="col-6 col-md-4 col-xl-3">
                <a href="{{ Route::has($stat['route']) ? route($stat['route']) : '#' }}" wire:navigate class="text-decoration-none text-reset">
                    <div class="card pms-stat-card h-100 shadow-sm">
                        <div class="card-body">
                            <div class="text-muted small">{{ $stat['label'] }}</div>
                            <div class="stat-value">{{ $stat['value'] }}</div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="row g-3 mt-1">
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">{{ __('dashboard.recent_payments') }}</div>
                <div class="card-body text-muted">
                    {{ __('dashboard.no_payments') }}
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">{{ __('dashboard.recent_complaints') }}</div>
                <div class="card-body text-muted">
                    {{ __('dashboard.no_complaints') }}
                </div>
            </div>
        </div>
    </div>
</div>

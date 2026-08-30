<?php

namespace Modules\Property\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Unit extends Model
{
    use SoftDeletes;

    public const STATUSES = ['vacant', 'occupied', 'reserved', 'maintenance'];

    protected $fillable = [
        'property_id', 'floor_id', 'unit_type_id', 'unit_code', 'unit_number', 'title',
        'bedrooms', 'bathrooms', 'size', 'monthly_rent', 'security_deposit',
        'service_charge', 'status', 'description',
    ];

    protected function casts(): array
    {
        return [
            'bedrooms' => 'integer',
            'bathrooms' => 'integer',
            'size' => 'decimal:2',
            'monthly_rent' => 'decimal:2',
            'security_deposit' => 'decimal:2',
            'service_charge' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::addGlobalScope('account', function (Builder $query) {
            if (! auth()->check() || auth()->user()->hasRole('super-admin')) {
                return;
            }

            $query->whereHas('property', fn ($q) => $q->where('account_id', auth()->user()->account_id));
        });

        static::creating(function (Unit $unit) {
            $unit->unit_code ??= static::generateCode();
        });
    }

    public static function generateCode(): string
    {
        return DB::transaction(function () {
            $last = static::withoutGlobalScopes()->lockForUpdate()->max('id') ?? 0;

            return 'UNIT-'.str_pad((string) ($last + 1), 5, '0', STR_PAD_LEFT);
        });
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function floor(): BelongsTo
    {
        return $this->belongsTo(Floor::class);
    }

    public function unitType(): BelongsTo
    {
        return $this->belongsTo(UnitType::class);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        return $query->when($term, fn ($q) => $q->where(fn ($q) => $q
            ->where('unit_number', 'like', "%{$term}%")
            ->orWhere('unit_code', 'like', "%{$term}%")
            ->orWhere('title', 'like', "%{$term}%")));
    }
}

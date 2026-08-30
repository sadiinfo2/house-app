<?php

namespace Modules\Property\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Floor extends Model
{
    use SoftDeletes;

    protected $fillable = ['property_id', 'name', 'floor_number', 'description', 'status'];

    protected function casts(): array
    {
        return ['floor_number' => 'integer'];
    }

    protected static function booted(): void
    {
        static::addGlobalScope('account', function (Builder $query) {
            if (! auth()->check() || auth()->user()->hasRole('super-admin')) {
                return;
            }

            $query->whereHas('property', fn ($q) => $q->where('account_id', auth()->user()->account_id));
        });
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function units(): HasMany
    {
        return $this->hasMany(Unit::class);
    }
}

<?php

namespace Modules\Property\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Modules\Billing\Models\Account;

class Property extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'account_id', 'property_type_id', 'property_code', 'name', 'phone', 'email',
        'address', 'city', 'district', 'area', 'description', 'total_floors', 'status',
    ];

    protected function casts(): array
    {
        return ['total_floors' => 'integer'];
    }

    protected static function booted(): void
    {
        static::addGlobalScope('account', function (Builder $query) {
            if (! auth()->check() || auth()->user()->hasRole('super-admin')) {
                return;
            }

            $query->where('account_id', auth()->user()->account_id);
        });

        static::creating(function (Property $property) {
            $property->account_id ??= auth()->user()?->account_id;
            $property->property_code ??= static::generateCode();
        });
    }

    public static function generateCode(): string
    {
        return DB::transaction(function () {
            $last = static::withoutGlobalScopes()->lockForUpdate()->max('id') ?? 0;

            return 'PROP-'.str_pad((string) ($last + 1), 5, '0', STR_PAD_LEFT);
        });
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function propertyType(): BelongsTo
    {
        return $this->belongsTo(PropertyType::class);
    }

    public function floors(): HasMany
    {
        return $this->hasMany(Floor::class);
    }

    public function units(): HasMany
    {
        return $this->hasMany(Unit::class);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        return $query->when($term, fn ($q) => $q->where(fn ($q) => $q
            ->where('name', 'like', "%{$term}%")
            ->orWhere('property_code', 'like', "%{$term}%")
            ->orWhere('address', 'like', "%{$term}%")));
    }
}

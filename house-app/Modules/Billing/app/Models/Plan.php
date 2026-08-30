<?php

namespace Modules\Billing\Models;

use App\Support\Num;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = [
        'slug', 'name', 'price', 'interval', 'flat_limit',
        'features', 'is_featured', 'is_active', 'position',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'price' => 'integer',
            'flat_limit' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('position')->orderBy('id');
    }

    public function accounts()
    {
        return $this->hasMany(Account::class);
    }

    public function priceLabel(): string
    {
        return $this->price === 0 ? '৳০' : Num::taka($this->price);
    }

    public function flatLimitLabel(): string
    {
        return $this->flat_limit === null
            ? 'আনলিমিটেড ফ্ল্যাট'
            : Num::bn($this->flat_limit) . 'টি ফ্ল্যাট পর্যন্ত';
    }

    /**
     * @return list<string>
     */
    public function featureList(): array
    {
        return array_values(array_filter((array) $this->features));
    }
}

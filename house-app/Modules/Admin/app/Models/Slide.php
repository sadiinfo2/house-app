<?php

namespace Modules\Admin\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Slide extends Model
{
    protected $fillable = [
        'eyebrow', 'title', 'body', 'bullets', 'cta_label', 'cta_url',
        'image_path', 'show_stamp', 'stamp_text', 'position', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'show_stamp' => 'boolean',
            'is_active' => 'boolean',
            'position' => 'integer',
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

    /**
     * @return list<string>
     */
    public function bulletLines(): array
    {
        return $this->splitLines($this->bullets);
    }

    /**
     * @return list<string>
     */
    public function stampLines(): array
    {
        return $this->splitLines(str_replace('|', "\n", (string) $this->stamp_text));
    }

    public function imageUrl(): ?string
    {
        return $this->image_path ? asset('storage/' . $this->image_path) : null;
    }

    /**
     * @return list<string>
     */
    protected function splitLines(?string $value): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $value))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }
}

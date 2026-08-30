<?php

namespace Modules\Admin\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    /**
     * Fallback values — every key the app reads must appear here.
     */
    public const DEFAULTS = [
        'site.name' => 'ভাড়াখাতা',
        'hero.eyebrow' => 'ডিজিটাল ভাড়ার খাতা',
        'hero.heading' => 'কাগজের খাতার দিন শেষ। ভাড়ার হিসাব এবার নিজেই মিলে যাক।',
        'hero.subheading' => 'ফ্ল্যাট, ভাড়াটিয়া, মাসিক ভাড়া, বকেয়া আর ইউটিলিটি বিল — সব এক জায়গায়। প্রতি মাসে শুধু টিক দিন, রশিদ চলে যাবে ভাড়াটিয়ার মোবাইলে।',
        'hero.cta_primary_label' => 'ফ্রি অ্যাকাউন্ট খুলুন',
        'hero.cta_secondary_label' => '২ মিনিটের ডেমো',
        'hero.trust_text' => 'ঢাকা, চট্টগ্রাম ও সিলেটের শত শত বাড়িওয়ালা এখন ভাড়াখাতা-য় হিসাব রাখছেন।',
        'slider.enabled' => '1',
        'slider.autoplay' => '1',
        'slider.interval' => '6000',
        'contact.email' => 'hi@varakhata.app',
        'contact.phone' => '০১৭XX–XXXXXX',
        'contact.address' => 'ঢাকা, বাংলাদেশ',
        'footer.note' => 'Cube Limited-এর একটি প্রোডাক্ট।',
    ];

    protected const CACHE_KEY = 'settings.all';

    /**
     * Every setting as [key => value], stored values layered over the defaults.
     *
     * @return array<string, string|null>
     */
    public static function allKeyed(): array
    {
        try {
            $stored = Cache::rememberForever(self::CACHE_KEY, fn () => static::query()->pluck('value', 'key')->all());
        } catch (\Throwable) {
            $stored = [];
        }

        return array_merge(self::DEFAULTS, array_filter($stored, fn ($v) => ! is_null($v)));
    }

    public static function get(string $key, string|null $default = null): ?string
    {
        return self::allKeyed()[$key] ?? $default ?? (self::DEFAULTS[$key] ?? null);
    }

    public static function bool(string $key): bool
    {
        return in_array(self::get($key), ['1', 'true', 'on', 'yes'], true);
    }

    /**
     * @param  array<string, string|null>  $values
     */
    public static function put(array $values): void
    {
        foreach ($values as $key => $value) {
            static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }

        Cache::forget(self::CACHE_KEY);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class HomepageSetting extends Model
{
    public const CACHE_KEY = 'homepage_settings.grouped';

    protected $fillable = ['setting_key', 'group_key', 'label', 'field_type', 'value', 'sort_order'];
    protected function casts(): array { return ['value' => 'array']; }

    protected static function booted(): void
    {
        // Wait for the commit so a concurrent request cannot re-cache the old values.
        $flush = static fn () => DB::afterCommit(static function (): void {
            Cache::forget(self::CACHE_KEY);
            app()->forgetInstance('homepage.settings');
        });

        static::saved($flush);
        static::deleted($flush);
    }

    /**
     * All settings as [group_key => [setting_key => value]], cached for 10 minutes.
     */
    public static function cachedGroups(): array
    {
        return Cache::remember(self::CACHE_KEY, now()->addMinutes(10), static function (): array {
            $groups = [];

            foreach (static::query()->get() as $setting) {
                $groups[$setting->group_key][$setting->setting_key] = $setting->value;
            }

            return $groups;
        });
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $setting = static::query()->where('setting_key', $key)->first();
        return $setting ? $setting->value : $default;
    }
}

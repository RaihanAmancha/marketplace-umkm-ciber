<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\SettingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    /** @use HasFactory<SettingFactory> */
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'group',
        'type',
    ];

    protected static function booted(): void
    {
        static::saved(fn (self $setting) => Cache::forget('settings.'.$setting->key));
        static::deleted(fn (self $setting) => Cache::forget('settings.'.$setting->key));
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        return Cache::rememberForever(
            'settings.'.$key,
            static fn (): ?string => static::query()->where('key', $key)->value('value')
        ) ?? $default;
    }

    public static function set(string $key, ?string $value, string $group = 'general', string $type = 'string'): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group, 'type' => $type]
        );
    }
}

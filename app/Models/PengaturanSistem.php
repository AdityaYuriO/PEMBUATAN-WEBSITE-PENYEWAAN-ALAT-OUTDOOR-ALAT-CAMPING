<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;

class PengaturanSistem extends Model
{
    public const CACHE_KEY = 'pengaturan_sistem';

    protected $table = 'pengaturan_sistems';

    protected $fillable = [
        'group',
        'key',
        'value',
        'type',
        'deskripsi',
        'updated_by',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => static::clearCache());
        static::deleted(fn () => static::clearCache());
    }

    /**
     * Relasi ke Super Admin terakhir yang mengubah pengaturan.
     */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Mengubah isi kolom `value` otomatis sesuai kolom `type`.
     */
    public function getTypedValueAttribute(): mixed
    {
        return match ($this->type) {
            'integer' => (int) $this->value,
            'decimal' => (float) $this->value,
            'boolean' => filter_var($this->value, FILTER_VALIDATE_BOOLEAN),
            'json'    => $this->value !== null ? (json_decode($this->value, true) ?? []) : [],
            default   => $this->value, // string, text, image
        };
    }

    /**
     * Ambil seluruh pengaturan (sudah ter-cast) dari cache.
     */
    public static function allCached(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            return static::query()
                ->get(['key', 'value', 'type'])
                ->mapWithKeys(fn (self $item) => [$item->key => $item->typed_value])
                ->toArray();
        });
    }

    /**
     * Ambil satu nilai pengaturan berdasarkan key.
     */
    public static function getValue(string $key, mixed $default = null): mixed
    {
        $all = static::allCached();

        return array_key_exists($key, $all) ? $all[$key] : $default;
    }

    /**
     * Hapus cache pengaturan.
     */
    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}

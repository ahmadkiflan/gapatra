<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;

class SocialLink extends Model
{
    public const PLATFORMS = [
        'instagram' => 'Instagram',
        'facebook' => 'Facebook',
        'tiktok' => 'TikTok',
        'youtube' => 'YouTube',
        'x' => 'X (Twitter)',
        'threads' => 'Threads',
        'whatsapp' => 'WhatsApp',
        'telegram' => 'Telegram',
        'linkedin' => 'LinkedIn',
        'website' => 'Situs web',
    ];

    protected $fillable = ['platform', 'label', 'url', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    /** Hanya tautan http/https yang boleh tampil (mencegah javascript: dan sejenisnya). */
    public function hasSafeUrl(): bool
    {
        return (bool) preg_match('#^https?://#i', (string) $this->url);
    }

    public function displayLabel(): string
    {
        return $this->label ?: (self::PLATFORMS[$this->platform] ?? ucfirst((string) $this->platform));
    }

    /** Tautan aktif yang aman, urut sesuai pengaturan admin. */
    public static function listed(): Collection
    {
        try {
            return static::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->filter(fn (self $s) => $s->hasSafeUrl())
                ->values();
        } catch (QueryException) {
            return new Collection; // tabel belum dimigrasi
        }
    }
}

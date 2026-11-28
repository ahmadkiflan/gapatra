<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;

class Logo extends Model
{
    public const PLACEMENTS = [
        'main' => 'Logo utama (header, footer, halaman Tentang)',
        'favicon' => 'Ikon tab browser (favicon)',
    ];

    protected $fillable = ['name', 'placement', 'image', 'show_name', 'is_active'];

    protected $casts = ['show_name' => 'boolean', 'is_active' => 'boolean'];

    protected function url(): Attribute
    {
        return Attribute::get(fn () => asset('storage/'.$this->image));
    }

    /** Logo aktif terbaru untuk sebuah penempatan; null bila belum ada. */
    public static function active(string $placement): ?self
    {
        try {
            return static::query()
                ->where('placement', $placement)
                ->where('is_active', true)
                ->latest('id')
                ->first();
        } catch (QueryException) {
            return null; // tabel belum dimigrasi: pakai logo bawaan
        }
    }

    public static function main(): ?self
    {
        return static::active('main');
    }

    public static function favicon(): ?self
    {
        return static::active('favicon');
    }
}

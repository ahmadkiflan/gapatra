<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;

class Banner extends Model
{
    /** Kunci halaman => nama yang tampil di admin. "all" dipakai sebagai cadangan. */
    public const PAGES = [
        'all' => 'Semua halaman (cadangan)',
        'home' => 'Beranda',
        'about' => 'Tentang',
        'programs' => 'Program',
        'structure' => 'Struktur',
        'news' => 'Berita',
        'documents' => 'Dokumen',
        'join' => 'Pendaftaran',
        'contact' => 'Kontak',
    ];

    protected $fillable = ['page', 'title', 'image', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    protected function url(): Attribute
    {
        return Attribute::get(fn () => asset('storage/'.$this->image));
    }

    /**
     * Banner aktif untuk sebuah halaman. Bila halaman itu belum punya banner,
     * dipakai banner "Semua halaman". Bila keduanya kosong, hasilnya kosong
     * dan tampilan memakai motif bawaan.
     */
    public static function forPage(string $page): Collection
    {
        try {
            $query = fn (string $key) => static::query()
                ->where('is_active', true)
                ->where('page', $key)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            $specific = $query($page);

            return ($specific->isNotEmpty() || $page === 'all') ? $specific : $query('all');
        } catch (QueryException) {
            return new Collection; // tabel belum dimigrasi: jangan merusak situs
        }
    }
}

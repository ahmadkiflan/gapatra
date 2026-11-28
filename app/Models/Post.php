<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    protected $fillable = ['title', 'slug', 'excerpt', 'body', 'cover', 'status', 'published_at'];

    protected $casts = ['published_at' => 'datetime'];

    protected static function booted(): void
    {
        static::saving(function (Post $p) {
            if (blank($p->slug)) {
                $base = Str::slug($p->title);
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->where('id', '!=', $p->id ?? 0)->exists()) {
                    $slug = $base.'-'.$i++;
                }
                $p->slug = $slug;
            }
            if ($p->status === 'published' && ! $p->published_at) {
                $p->published_at = now();
            }
        });
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('status', 'published')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at');
    }

    /** Markdown dirender aman: HTML mentah dibuang, link berbahaya ditolak. */
    public function renderedBody(): string
    {
        return Str::markdown($this->body, ['html_input' => 'strip', 'allow_unsafe_links' => false]);
    }
}

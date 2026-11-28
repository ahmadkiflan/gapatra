<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = ['title', 'description', 'file_path', 'sort_order', 'is_public'];

    protected $casts = ['is_public' => 'boolean'];
}

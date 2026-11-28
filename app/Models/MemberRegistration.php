<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberRegistration extends Model
{
    protected $fillable = [
        'full_name', 'email', 'phone', 'province', 'regency', 'district', 'village',
        'occupation', 'farm_type', 'motivation', 'status', 'consent_at',
    ];

    protected $casts = ['consent_at' => 'datetime'];
}

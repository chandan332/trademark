<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;
    use HasUuids;

    // Stored code => label shown in the admin dashboard.
    public const CATEGORIES = [
        'TRADEMARK_REGISTRATION' => 'Trademark registration',
        'COPYRIGHT_REGISTRATION' => 'Copyright registration',
        'CONSULTATION' => 'Consultation',
    ];

    protected $fillable = [
        'name',
        'phone',
        'state',
        'category',
        'is_contacted',
    ];

    protected $casts = [
        'is_contacted' => 'boolean',
    ];
}

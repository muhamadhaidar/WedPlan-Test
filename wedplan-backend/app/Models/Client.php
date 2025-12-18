<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'partner', 'email', 'phone', 
        'event_date', 'venue', 'budget', 'status', 'preferences'
    ];

    // Casting: Ubah JSON di database jadi Array PHP/JS otomatis
    protected $casts = [
        'preferences' => 'array',
        'event_date' => 'date',
    ];
}
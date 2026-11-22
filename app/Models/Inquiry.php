<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'subject',
        'message',
        'is_read',
        'is_starred',
        'ip_address',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'is_starred' => 'boolean',
    ];
}

<?php

namespace App\Models;

use App\Support\LucideIconHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    use HasFactory;

    protected $fillable = [
        'platform',
        'url',
        'icon',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function getIconHtml(string $class = 'w-4 h-4', array $attributes = []): string
    {
        return LucideIconHelper::renderSvg($this->icon ?: 'globe', $class, $attributes, 'globe');
    }
}

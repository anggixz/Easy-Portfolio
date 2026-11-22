<?php

namespace App\Models;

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
        try {
            $name = strtolower(trim($this->icon ?: 'globe'));
            $attrs = array_merge(['class' => $class], $attributes);
            return svg('lucide-' . $name, $attrs)->toHtml();
        } catch (\Throwable $e) {
            $attrs = array_merge(['class' => $class], $attributes);
            return svg('lucide-globe', $attrs)->toHtml();
        }
    }
}

<?php

namespace App\Models;

use App\Support\LucideIconHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = [
        'skill_category_id',
        'name',
        'icon_name',
        'sort_order',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(SkillCategory::class, 'skill_category_id');
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'project_skill');
    }

    public function getIconHtml(string $class = 'w-3.5 h-3.5', array $attributes = []): string
    {
        return LucideIconHelper::renderSvg($this->icon_name ?: 'code', $class, $attributes, 'check');
    }
}

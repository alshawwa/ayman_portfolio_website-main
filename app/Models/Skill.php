<?php

namespace App\Models;

use App\Enums\SkillIcon;
use App\Models\Concerns\FlushesSiteCache;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'description', 'icon', 'sort'])]
class Skill extends Model
{
    use FlushesSiteCache, HasTranslations;

    protected array $translatable = ['title', 'description'];

    protected function casts(): array
    {
        return ['icon' => SkillIcon::class];
    }

    protected static function booted(): void
    {
        static::addGlobalScope('ordered', fn (Builder $query) => $query->orderBy('sort'));
    }
}

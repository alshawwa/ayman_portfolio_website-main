<?php

namespace App\Models;

use App\Enums\EquipmentKind;
use App\Models\Concerns\FlushesSiteCache;
use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\InteractsWithImages;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;

#[Fillable(['name', 'kind', 'brand', 'specs', 'sort'])]
class Equipment extends Model implements HasMedia
{
    use FlushesSiteCache, HasTranslations, InteractsWithImages;

    protected array $translatable = ['specs'];

    protected function casts(): array
    {
        return ['kind' => EquipmentKind::class];
    }

    protected static function booted(): void
    {
        static::addGlobalScope('ordered', fn (Builder $query) => $query->orderBy('sort'));
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')->singleFile();
    }
}

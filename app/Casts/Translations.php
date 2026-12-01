<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

/**
 * Stores a locale => value map as JSON. Unicode is kept unescaped so Arabic
 * text stays readable in the database and remains searchable with LIKE.
 *
 * @implements CastsAttributes<array<string, mixed>, array<string, mixed>|null>
 */
class Translations implements CastsAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): array
    {
        return $value === null ? [] : (json_decode($value, true) ?: []);
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = array_filter((array) $value, fn ($item) => filled($item));

        return $value === [] ? null : json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}

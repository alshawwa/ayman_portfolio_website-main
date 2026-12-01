<?php

namespace App\Models\Concerns;

use App\Casts\Translations;

/**
 * Reading a translatable attribute returns the value for the current locale,
 * falling back to the default locale. Array serialisation (used by Filament
 * forms) still exposes the full locale map, so `title.ar` / `title.en` fields work.
 *
 * Models declare their translatable attributes in `protected array $translatable`.
 */
trait HasTranslations
{
    public function initializeHasTranslations(): void
    {
        $this->mergeCasts(array_fill_keys($this->translatable, Translations::class));
    }

    public function getAttributeValue($key): mixed
    {
        return $this->isTranslatable($key) ? $this->translate($key) : parent::getAttributeValue($key);
    }

    public function translate(string $key, ?string $locale = null): mixed
    {
        $values = $this->translations($key);

        return $values[$locale ?? app()->getLocale()]
            ?? $values[config('app.fallback_locale')]
            ?? null;
    }

    /** @return array<string, mixed> */
    public function translations(string $key): array
    {
        return parent::getAttributeValue($key) ?? [];
    }

    public function isTranslatable(string $key): bool
    {
        return in_array($key, $this->translatable, true);
    }
}

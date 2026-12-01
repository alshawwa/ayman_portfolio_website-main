<?php

namespace App\Filament\Support;

use Closure;
use Filament\Forms\Components\Field;
use Filament\Schemas\Components\Grid;

/**
 * Arabic and English inputs side by side for a translatable (JSON) attribute.
 * Arabic is the primary language: only it can be required, English falls back to it.
 */
final class Translatable
{
    /**
     * @param  Closure(string): Field  $field  Builds one input for the given state path.
     */
    public static function make(string $name, string $label, Closure $field, bool $required = false): Grid
    {
        return Grid::make(['default' => 1, 'md' => 2])
            ->schema([
                $field("{$name}.ar")->label("{$label} (عربي)")->required($required),
                $field("{$name}.en")->label("{$label} (English)")->extraInputAttributes(['dir' => 'ltr']),
            ])
            ->columnSpanFull();
    }
}

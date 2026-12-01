<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * Icons available for skills; each maps to resources/views/components/glyph.blade.php.
 */
enum SkillIcon: string implements HasLabel
{
    case Camera = 'camera';
    case Film = 'film';
    case Cut = 'cut';
    case Color = 'color';
    case Audio = 'audio';
    case Sparkles = 'sparkles';
    case Script = 'script';
    case Mic = 'mic';
    case Motion = 'motion';
    case Design = 'design';

    public function getLabel(): string
    {
        return __("enums.skill_icon.{$this->value}");
    }
}

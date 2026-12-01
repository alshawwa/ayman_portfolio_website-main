<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum WorkKind: string implements HasLabel
{
    case Photo = 'photo';
    case Video = 'video';

    public function getLabel(): string
    {
        return __("enums.work_kind.{$this->value}");
    }
}

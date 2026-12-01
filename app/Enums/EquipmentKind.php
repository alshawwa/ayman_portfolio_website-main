<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum EquipmentKind: string implements HasLabel
{
    case Shooting = 'shooting';
    case Editing = 'editing';

    public function getLabel(): string
    {
        return __("enums.equipment_kind.{$this->value}");
    }
}

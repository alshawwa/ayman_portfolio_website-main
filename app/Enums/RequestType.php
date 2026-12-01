<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum RequestType: string implements HasLabel
{
    case Photography = 'photography';
    case Video = 'video';
    case Motion = 'motion';
    case Design = 'design';
    case VoiceOver = 'voice_over';
    case Other = 'other';

    public function getLabel(): string
    {
        return __("enums.request_type.{$this->value}");
    }
}

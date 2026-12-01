<?php

namespace App\Filament;

use Filament\Support\Contracts\HasLabel;

/** Sidebar groups, mirroring the sections of the public site. */
enum NavigationGroup implements HasLabel
{
    case Portfolio;
    case About;
    case Inbox;
    case Settings;

    public function getLabel(): string
    {
        return match ($this) {
            self::Portfolio => 'معرض الأعمال',
            self::About => 'المهارات والخبرات',
            self::Inbox => 'التواصل',
            self::Settings => 'الإعدادات',
        };
    }
}

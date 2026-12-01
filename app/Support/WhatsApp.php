<?php

namespace App\Support;

final class WhatsApp
{
    /** Click-to-chat link; the phone may contain spaces, dashes or a leading +. */
    public static function url(string $phone, ?string $text = null): string
    {
        $url = 'https://wa.me/'.preg_replace('/\D/', '', $phone);

        return $text ? $url.'?text='.rawurlencode($text) : $url;
    }
}

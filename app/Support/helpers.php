<?php

if (! function_exists('localized_route')) {
    /**
     * Generate a URL for a public route in the given (or current) locale.
     * Public routes are registered once per locale as "{locale}.{name}".
     */
    function localized_route(string $name, array $parameters = [], ?string $locale = null, bool $absolute = true): string
    {
        return route(($locale ?? app()->getLocale()).'.'.$name, $parameters, $absolute);
    }
}

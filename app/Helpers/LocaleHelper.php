<?php

namespace App\Helpers;

class LocaleHelper
{
    public static function switchUrl(string $locale): string
    {
        $currentUrl = request()->url();
        $currentLocale = app()->getLocale();

        // Replace the locale segment in the URL
        $segments = request()->segments();

        if (!empty($segments) && in_array($segments[0], ['en', 'th'])) {
            $segments[0] = $locale;
        } else {
            array_unshift($segments, $locale);
        }

        $query = request()->getQueryString();
        $url = url(implode('/', $segments));

        return $query ? "{$url}?{$query}" : $url;
    }

    public static function localizedRoute(string $name, array $parameters = [], string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        return route($name, array_merge(['locale' => $locale], $parameters));
    }
}

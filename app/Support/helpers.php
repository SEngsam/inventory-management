<?php

if (! function_exists('text_direction')) {
    function text_direction(?string $locale = null): string
    {
        return in_array($locale ?? app()->getLocale(), config('app.rtl_locales', []), true) ? 'rtl' : 'ltr';
    }
}

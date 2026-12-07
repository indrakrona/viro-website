<?php

use App\Models\Setting;

if (! function_exists('localized_url')) {
    /** Build a URL for the given path in a locale. English (primary) has no prefix; Indonesian lives under /id. */
    function localized_url(string $path = '', ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $path = trim($path, '/');
        $prefix = $locale === config('viro.default_locale', 'en') ? '' : $locale;
        $full = trim($prefix.'/'.$path, '/');
        return url($full === '' ? '/' : $full);
    }
}

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        try {
            return Setting::get($key, $default);
        } catch (\Throwable) {
            return $default;
        }
    }
}

if (! function_exists('tsetting')) {
    function tsetting(string $key, ?string $default = null): ?string
    {
        try {
            return Setting::t($key, $default);
        } catch (\Throwable) {
            return $default;
        }
    }
}

if (! function_exists('tr')) {
    /** Pick the current-locale value from a {en:..., id:...} array (or return the string). */
    function tr(mixed $value, ?string $locale = null): mixed
    {
        if (is_array($value) && (array_key_exists('en', $value) || array_key_exists('id', $value))) {
            $locale ??= app()->getLocale();
            return $value[$locale] ?? $value['en'] ?? null;
        }
        return $value;
    }
}

if (! function_exists('asset_url')) {
    /** URL of a library Asset by id (used by page blocks). */
    function asset_url(mixed $id, string $conversion = 'card'): ?string
    {
        if (! $id) {
            return null;
        }
        $a = \App\Models\Asset::find(is_array($id) ? ($id[0] ?? null) : $id);
        return $a?->url($conversion);
    }
}

if (! function_exists('acc')) {
    /** Escape text, then turn *words* into the italic serif accent and line breaks into <br>. */
    function acc(?string $text): string
    {
        $t = e((string) $text);
        $t = preg_replace('/\*(.+?)\*/u', '<em class="acc">$1</em>', $t);
        return nl2br($t, false);
    }
}

if (! function_exists('href')) {
    /** Resolve CMS link values: absolute URLs, anchors, mailto/tel stay; site paths get the locale prefix. */
    function href(?string $url): string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return '#';
        }
        if (preg_match('#^(https?:|mailto:|tel:|\#)#', $url)) {
            return $url;
        }
        return localized_url($url);
    }
}

if (! function_exists('ph_img')) {
    /** Fallback photo shipped with the theme (used until editors upload their own). */
    function ph_img(string $name = 'living'): string
    {
        return asset('media/'.$name.'.jpg');
    }
}

if (! function_exists('plain')) {
    /** Text without the *accent* markers. */
    function plain(?string $text): string
    {
        return str_replace('*', '', (string) $text);
    }
}

if (! function_exists('rupiah')) {
    /** Format whole rupiah: Rp 149.900 */
    function rupiah(int|float|null $amount): string
    {
        return 'Rp '.number_format((float) $amount, 0, ',', '.');
    }
}

<?php

if (! function_exists('t')) {
    /**
     * Translate a Site.* language key with optional replacements.
     *
     * @param array<string, string|int|float> $replace
     */
    function t(string $key, array $replace = []): string
    {
        $line = lang('Site.' . $key);
        if ($line === 'Site.' . $key) {
            $line = $key;
        }

        foreach ($replace as $name => $value) {
            $line = str_replace('{' . $name . '}', (string) $value, $line);
        }

        return $line;
    }
}

if (! function_exists('current_locale')) {
    function current_locale(): string
    {
        return service('request')->getLocale() ?: config('Tellglass')->defaultLocale;
    }
}

if (! function_exists('locale_url')) {
    /**
     * Build a localized site URL. English stays unprefixed.
     */
    function locale_url(string $path = '', ?string $locale = null): string
    {
        $locale ??= current_locale();
        $config  = config('Tellglass');
        $path    = trim($path, '/');

        if ($locale === $config->defaultLocale) {
            return site_url($path);
        }

        return site_url($locale . ($path !== '' ? '/' . $path : ''));
    }
}

if (! function_exists('switch_locale_url')) {
    /**
     * Rewrite the current request path for a different locale.
     */
    function switch_locale_url(string $targetLocale): string
    {
        $config  = config('Tellglass');
        $uri     = service('uri');
        $segments = $uri->getSegments();

        if ($segments !== [] && in_array($segments[0], $config->supportedLocales, true)) {
            array_shift($segments);
        }

        $path = implode('/', $segments);

        if ($targetLocale === $config->defaultLocale) {
            return site_url($path);
        }

        return site_url($targetLocale . ($path !== '' ? '/' . $path : ''));
    }
}

if (! function_exists('canonical_url')) {
    /**
     * Absolute preferred URL for the current request (no query string).
     */
    function canonical_url(): string
    {
        $path = implode('/', service('uri')->getSegments());

        return $path === '' ? site_url('/') : site_url($path);
    }
}

if (! function_exists('seo_truncate')) {
    /**
     * Truncate SEO text to a max length without cutting mid-word when possible.
     */
    function seo_truncate(string $text, int $max = 155): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', $text) ?? $text);
        if (mb_strlen($text) <= $max) {
            return $text;
        }

        $slice = mb_substr($text, 0, $max - 1);
        $break = mb_strrpos($slice, ' ');
        if ($break !== false && $break > (int) ($max * 0.6)) {
            $slice = mb_substr($slice, 0, $break);
        }

        return rtrim($slice, '.,;: ') . '…';
    }
}

if (! function_exists('svg_icon')) {
    function svg_icon(string $name, string $class = 'w-5 h-5'): string
    {
        $icons = [
            'home' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1"/>',
            'chart' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3v18M7 11v10M15 7v14M3 21h18M19 13v8"/>',
            'database' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6c0 1.657 3.582 3 8 3s8-1.343 8-3-3.582-3-8-3-8 1.343-8 3zm0 6c0 1.657 3.582 3 8 3s8-1.343 8-3M4 6v12c0 1.657 3.582 3 8 3s8-1.343 8-3V6"/>',
            'book' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>',
            'upload' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>',
            'mail' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
            'phone' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>',
            'menu' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>',
            'x' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>',
            'shield' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
            'lock' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>',
            'brain' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
            'check' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>',
            'github' => '<path fill="currentColor" stroke="none" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/>',
            'arrow-right' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>',
            'arrow-left' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>',
            'refresh' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>',
            'scale' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/>',
            'users' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>',
            'file' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>',
            'alert' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>',
        ];

        $path = $icons[$name] ?? $icons['alert'];
        $fill = str_contains($path, 'fill="currentColor"') ? 'fill="currentColor" stroke="none"' : 'fill="none" stroke="currentColor"';

        return '<svg class="' . esc($class, 'attr') . '" viewBox="0 0 24 24" ' . $fill . ' aria-hidden="true">' . $path . '</svg>';
    }
}

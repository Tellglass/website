<?php

if (! function_exists('cdn_url')) {
    /**
     * Build a URL for a static asset from the CDN tree.
     *
     * Development serves the local clone under public/cdn.
     * Production uses App::$cdnBaseURL (Cloudflare R2 custom domain).
     */
    function cdn_url(string $path): string
    {
        $env = env('CI_ENVIRONMENT');
        $cdn = rtrim(config('App')->cdnBaseURL ?? base_url(), '/');

        if ($env === 'development') {
            return base_url('cdn/' . ltrim($path, '/'));
        }

        return $cdn . '/' . ltrim($path, '/');
    }
}

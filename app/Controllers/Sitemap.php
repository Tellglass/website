<?php

namespace App\Controllers;

use App\Libraries\CourseService;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Tellglass;

/**
 * Dynamic XML sitemap per https://www.sitemaps.org/protocol.html
 *
 * - UTF-8, urlset namespace, required <loc>, optional accurate <lastmod>
 * - Entity-escaped values; absolute same-host URLs
 * - xhtml:link hreflang alternates (allowed protocol extension)
 * - Omits changefreq/priority (optional; inventing values adds no signal)
 */
class Sitemap extends BaseController
{
    /**
     * Public indexable paths (no leading slash; empty string = home).
     *
     * @var list<string>
     */
    private array $staticPaths = [
        '',
        'about',
        'contact',
        // 'partners',
        'dataset',
        'license',
        'privacy',
        'terms',
        'security',
        'stats',
        'research',
        'research/api-docs',
        'submit/email',
        'submit/sms',
        'learn',
        'learn/individuals',
        'learn/professionals',
    ];

    /**
     * View / content files used for lastmod (relative to APPPATH Views or contentPath).
     *
     * @var array<string, list<string>>
     */
    private array $pathSources = [
        ''                   => ['home.php', 'partials/home/hero.php'],
        'about'              => ['pages/about.php'],
        'contact'            => ['pages/contact.php'],
        // 'partners'           => ['pages/partners.php'],
        'dataset'            => ['pages/dataset.php'],
        'license'            => ['pages/license.php'],
        'stats'              => ['stats.php'],
        'research'           => ['research/index.php'],
        'research/api-docs'  => ['research/api_docs.php'],
        'submit/email'       => ['submit/email.php'],
        'submit/sms'         => ['submit/sms.php'],
        'learn'               => ['learn/index.php'],
        'learn/individuals'   => ['learn/hub.php'],
        'learn/professionals' => ['learn/hub.php'],
    ];

    public function index(): ResponseInterface
    {
        $config  = config('Tellglass');
        $courses = new CourseService($config);
        $paths   = $this->staticPaths;

        foreach (['individuals', 'professionals'] as $courseId) {
            $meta = $courses->getMetadata($courseId);
            if ($meta === null) {
                continue;
            }
            foreach ($meta['chapters'] ?? [] as $chapter) {
                $slug = (string) ($chapter['slug'] ?? '');
                if ($slug === '') {
                    continue;
                }
                $paths[] = 'learn/' . $courseId . '/' . $slug;
            }
        }

        $paths   = array_values(array_unique($paths));
        $locales = $config->supportedLocales;
        $xml     = $this->buildXml($paths, $locales, $config);

        return $this->response
            ->setHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->setHeader('Cache-Control', 'public, max-age=3600')
            ->setBody($xml);
    }

    /**
     * @param list<string> $paths
     * @param list<string> $locales
     */
    private function buildXml(array $paths, array $locales, Tellglass $config): string
    {
        $xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"' . "\n";
        $xml .= '        xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"' . "\n";
        $xml .= '        xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9'
            . ' http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd"' . "\n";
        $xml .= '        xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";

        foreach ($paths as $path) {
            $alts = [];
            foreach ($locales as $locale) {
                $alts[$locale] = $this->normalizeLoc(locale_url($path, $locale));
            }
            $defaultLoc = $alts[$config->defaultLocale] ?? reset($alts);

            foreach ($locales as $locale) {
                $loc = $alts[$locale];
                if ($loc === '' || strlen($loc) >= 2048) {
                    continue;
                }

                $xml .= "  <url>\n";
                $xml .= '    <loc>' . $this->escape($loc) . "</loc>\n";

                foreach ($alts as $hreflang => $href) {
                    $xml .= '    <xhtml:link rel="alternate" hreflang="'
                        . $this->escape($hreflang) . '" href="'
                        . $this->escape($href) . "\"/>\n";
                }
                $xml .= '    <xhtml:link rel="alternate" hreflang="x-default" href="'
                    . $this->escape($defaultLoc) . "\"/>\n";

                $lastmod = $this->lastmodFor($path, $locale, $config);
                if ($lastmod !== null) {
                    $xml .= '    <lastmod>' . $this->escape($lastmod) . "</lastmod>\n";
                }

                $xml .= "  </url>\n";
            }
        }

        $xml .= '</urlset>';

        return $xml;
    }

    /**
     * Absolute URL under 2048 chars; strip fragment/query if any slipped in.
     */
    private function normalizeLoc(string $url): string
    {
        $url = strtok($url, '#') ?: $url;
        $url = strtok($url, '?') ?: $url;

        return $url;
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    /**
     * W3C Datetime (YYYY-MM-DD) from the linked page's content/view mtime — not
     * sitemap generation time (per protocol).
     */
    private function lastmodFor(string $path, string $locale, Tellglass $config): ?string
    {
        $mtime = $this->sourceMtime($path, $locale, $config);

        return $mtime !== null ? gmdate('Y-m-d', $mtime) : null;
    }

    private function sourceMtime(string $path, string $locale, Tellglass $config): ?int
    {
        $candidates = [];

        // Localized markdown pages
        if (in_array($path, ['privacy', 'terms', 'security'], true)) {
            $base = rtrim($config->contentPath, '/\\') . DIRECTORY_SEPARATOR . 'pages' . DIRECTORY_SEPARATOR;
            $candidates[] = $base . "{$path}.{$locale}.md";
            $candidates[] = $base . "{$path}.en.md";
        }

        // Learn chapter markdown
        if (preg_match('#^learn/(individuals|professionals)/([^/]+)$#', $path, $m) === 1) {
            $candidates[] = rtrim($config->contentPath, '/\\') . DIRECTORY_SEPARATOR . 'courses'
                . DIRECTORY_SEPARATOR . $m[1] . DIRECTORY_SEPARATOR . $m[2] . '.md';
            $candidates[] = rtrim($config->contentPath, '/\\') . DIRECTORY_SEPARATOR . 'courses'
                . DIRECTORY_SEPARATOR . $m[1] . DIRECTORY_SEPARATOR . 'metadata.json';
        }

        // Course hub: metadata drives chapter list
        if ($path === 'learn/individuals' || $path === 'learn/professionals') {
            $courseId     = substr($path, strlen('learn/'));
            $candidates[] = rtrim($config->contentPath, '/\\') . DIRECTORY_SEPARATOR . 'courses'
                . DIRECTORY_SEPARATOR . $courseId . DIRECTORY_SEPARATOR . 'metadata.json';
        }

        // PHP views
        foreach ($this->pathSources[$path] ?? [] as $relative) {
            $candidates[] = APPPATH . 'Views' . DIRECTORY_SEPARATOR
                . str_replace('/', DIRECTORY_SEPARATOR, $relative);
        }

        if ($path === 'privacy' || $path === 'terms' || $path === 'security') {
            $candidates[] = APPPATH . 'Views' . DIRECTORY_SEPARATOR . 'pages'
                . DIRECTORY_SEPARATOR . 'markdown.php';
        }

        if (str_starts_with($path, 'learn/') && substr_count($path, '/') === 2) {
            $candidates[] = APPPATH . 'Views' . DIRECTORY_SEPARATOR . 'learn'
                . DIRECTORY_SEPARATOR . 'chapter.php';
        }

        $latest = null;
        foreach ($candidates as $file) {
            if (! is_file($file)) {
                continue;
            }
            $t = filemtime($file);
            if ($t !== false && ($latest === null || $t > $latest)) {
                $latest = $t;
            }
        }

        return $latest;
    }
}

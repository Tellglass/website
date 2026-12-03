<?php

namespace App\Controllers;

use App\Libraries\CourseService;
use CodeIgniter\HTTP\ResponseInterface;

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
        'partners',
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

        $urls = [];
        foreach ($config->supportedLocales as $locale) {
            foreach ($paths as $path) {
                $urls[] = locale_url($path, $locale);
            }
        }

        $urls = array_values(array_unique($urls));

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $loc) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($loc, ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return $this->response
            ->setHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->setBody($xml);
    }
}

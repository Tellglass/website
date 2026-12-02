<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Tellglass;

/**
 * Detects /{de|fr}/... prefixes and sets the active locale.
 * English routes stay unprefixed; de/fr are registered via route groups.
 */
class LocaleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        /** @var Tellglass $config */
        $config  = config('Tellglass');
        $segment = $request->getUri()->getSegment(1);
        $locale  = $config->defaultLocale;

        if ($segment !== '' && in_array($segment, $config->supportedLocales, true)) {
            $locale = $segment;
        }

        $request->setLocale($locale);
        service('language')->setLocale($locale);

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}

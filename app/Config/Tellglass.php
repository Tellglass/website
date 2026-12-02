<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Tellglass extends BaseConfig
{
    public string $apiBaseURL = 'https://api.tellglass.org';
    public int $apiTimeout = 15;
    public string $submitEmail = 'submit@tellglass.org';
    public string $contentPath = '';

    /** @var list<string> */
    public array $supportedLocales = ['en', 'de', 'fr'];

    public string $defaultLocale = 'en';

    public function __construct()
    {
        parent::__construct();

        $this->apiBaseURL = rtrim((string) env('api.baseURL', $this->apiBaseURL), '/');
        $this->apiTimeout = (int) env('api.timeout', $this->apiTimeout);
        $this->submitEmail = (string) env('tellglass.submitEmail', $this->submitEmail);
        $this->contentPath = (string) env('tellglass.contentPath', ROOTPATH . 'content');
    }
}

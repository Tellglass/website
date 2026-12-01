<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Tellglass extends BaseConfig
{
    public string $apiBaseURL = 'https://api.tellglass.org';
    public int $apiTimeout = 15;
    public string $submitEmail = 'submit@tellglass.org';

    public function __construct()
    {
        parent::__construct();

        $this->apiBaseURL = rtrim((string) env('api.baseURL', $this->apiBaseURL), '/');
        $this->apiTimeout = (int) env('api.timeout', $this->apiTimeout);
        $this->submitEmail = (string) env('tellglass.submitEmail', $this->submitEmail);
    }
}

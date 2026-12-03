<?php

namespace App\Controllers;

class Research extends BaseController
{
    public function index(): string
    {
        return $this->render('research/index', [
            'title'       => t('research_title'),
            'description' => t('research_subtitle'),
        ]);
    }

    public function apiDocs(): string
    {
        return $this->render('research/api_docs', [
            'title'       => t('api_docs_title'),
            'description' => t('api_docs_subtitle'),
        ]);
    }
}

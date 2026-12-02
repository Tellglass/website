<?php

namespace App\Controllers;

class Research extends BaseController
{
    public function index(): string
    {
        return $this->render('research/index', [
            'title' => t('research_title'),
        ]);
    }

    public function apiDocs(): string
    {
        return $this->render('research/api_docs', [
            'title' => t('api_docs_title'),
        ]);
    }
}

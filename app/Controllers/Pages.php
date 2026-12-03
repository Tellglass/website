<?php

namespace App\Controllers;

use App\Libraries\MarkdownService;

class Pages extends BaseController
{
    public function about(): string
    {
        return $this->render('pages/about', [
            'title' => t('about_title'),
        ]);
    }

    public function contact(): string
    {
        return $this->render('pages/contact', [
            'title'       => t('contact_title'),
            'description' => t('contact_subtitle'),
            'success'     => false,
            'error'       => null,
            'old'         => [],
        ]);
    }

    public function partners(): string
    {
        return $this->render('pages/partners', [
            'title' => 'Partners',
        ]);
    }

    public function dataset(): string
    {
        return $this->render('pages/dataset', [
            'title' => t('dataset_title'),
        ]);
    }

    public function license(): string
    {
        return $this->render('pages/license', [
            'title' => t('license_title'),
        ]);
    }

    public function privacy(): string
    {
        return $this->markdownPage('privacy', 'Privacy Policy', 'shield');
    }

    public function terms(): string
    {
        return $this->markdownPage('terms', 'Terms of Service', 'file');
    }

    public function security(): string
    {
        return $this->markdownPage('security', 'Security', 'lock');
    }

    private function markdownPage(string $slug, string $title, string $icon): string
    {
        $md   = new MarkdownService();
        $html = $md->loadPage($slug, current_locale());

        return $this->render('pages/markdown', [
            'title'     => $title,
            'pageTitle' => $title,
            'icon'      => $icon,
            'html'      => $html,
            'slug'      => $slug,
        ]);
    }
}

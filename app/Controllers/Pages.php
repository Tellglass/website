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
            'success'     => session()->getFlashdata('contact_success') ? true : false,
            'error'       => session()->getFlashdata('contact_error'),
            'old'         => session()->getFlashdata('old') ?? [],
        ]);
    }

    /**
     * Accept contact form submissions.
     * AJAX clients (Accept: application/json / X-Requested-With) get JSON;
     * classic form posts redirect back with flash data.
     */
    public function contactPost()
    {
        $old = $this->request->getPost() ?? [];
        $name         = trim((string) $this->request->getPost('name'));
        $email        = trim((string) $this->request->getPost('email'));
        $organization = trim((string) $this->request->getPost('organization'));
        $inquiryType  = trim((string) $this->request->getPost('inquiryType'));
        $urgency      = trim((string) $this->request->getPost('urgency')) ?: 'normal';
        $subject      = trim((string) $this->request->getPost('subject'));
        $message      = trim((string) $this->request->getPost('message'));
        $newsletter   = (string) $this->request->getPost('subscribeNewsletter') !== '';

        $allowedInquiry = [
            'general', 'research', 'media', // 'partnership',
            'technical', 'data_request', 'bug_report', 'other',
        ];
        $allowedUrgency = ['low', 'normal', 'high'];

        $error = null;
        if ($name === '' || $email === '' || $inquiryType === '' || $subject === '' || $message === '') {
            $error = 'Please fill in all required fields.';
        } elseif (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } elseif (! in_array($inquiryType, $allowedInquiry, true)) {
            $error = 'Please select a valid inquiry type.';
        } elseif (! in_array($urgency, $allowedUrgency, true)) {
            $error = 'Please select a valid priority.';
        } elseif (mb_strlen($message) < 10) {
            $error = 'Message must be at least 10 characters.';
        }

        if ($error !== null) {
            return $this->contactResponse(false, $error, $old);
        }

        log_message(
            'info',
            'Contact form: {inquiry} from {email} ({name}) subject="{subject}" newsletter={newsletter}',
            [
                'inquiry'    => $inquiryType,
                'email'      => $email,
                'name'       => $name,
                'subject'    => $subject,
                'newsletter' => $newsletter ? 'yes' : 'no',
                'org'        => $organization,
                'urgency'    => $urgency,
            ]
        );

        // Delivery to inbox is not wired yet; accept and acknowledge (same as source mock).
        return $this->contactResponse(true, null, []);
    }

    /**
     * @param array<string, mixed> $old
     */
    private function contactResponse(bool $ok, ?string $error, array $old)
    {
        $wantsJson = $this->request->isAJAX()
            || str_contains(strtolower($this->request->getHeaderLine('Accept')), 'application/json');

        if ($wantsJson) {
            return $this->response
                ->setStatusCode($ok ? 200 : 422)
                ->setJSON($ok
                    ? ['ok' => true]
                    : ['ok' => false, 'message' => $error ?? 'Invalid submission']);
        }

        if (! $ok) {
            return redirect()->to(locale_url('contact'))
                ->with('contact_error', $error)
                ->with('old', $old);
        }

        return redirect()->to(locale_url('contact'))
            ->with('contact_success', true);
    }

    // Partnerships page temporarily disabled
    // public function partners(): string
    // {
    //     return $this->render('pages/partners', [
    //         'title' => 'Partners',
    //     ]);
    // }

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

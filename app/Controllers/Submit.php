<?php

namespace App\Controllers;

use App\Libraries\ApiClient;

class Submit extends BaseController
{
    public function index()
    {
        return redirect()->to('/submit/email');
    }

    public function email(): string
    {
        return view('submit/email', [
            'title'   => 'Submit email — Tellglass',
            'success' => false,
            'error'   => null,
            'old'     => [],
        ]);
    }

    public function emailPost()
    {
        $payload = [
            'type'               => 'email',
            'content'            => (string) $this->request->getPost('content'),
            'submitter_email'    => trim((string) $this->request->getPost('submitter_email')) ?: null,
            'submitter_nickname' => trim((string) $this->request->getPost('submitter_nickname')) ?: null,
            'metadata'           => array_filter([
                'from'    => trim((string) $this->request->getPost('from')) ?: null,
                'to'      => trim((string) $this->request->getPost('to')) ?: null,
                'subject' => trim((string) $this->request->getPost('subject')) ?: null,
                'date'    => trim((string) $this->request->getPost('date')) ?: null,
            ]),
        ];

        return $this->handleSubmission($payload, 'submit/email', 'Submit email — Tellglass');
    }

    public function sms(): string
    {
        return view('submit/sms', [
            'title'   => 'Submit SMS — Tellglass',
            'success' => false,
            'error'   => null,
            'old'     => [],
        ]);
    }

    public function smsPost()
    {
        $payload = [
            'type'               => 'sms',
            'content'            => (string) $this->request->getPost('content'),
            'submitter_email'    => trim((string) $this->request->getPost('submitter_email')) ?: null,
            'submitter_nickname' => trim((string) $this->request->getPost('submitter_nickname')) ?: null,
            'metadata'           => array_filter([
                'phone_number' => trim((string) $this->request->getPost('phone_number')) ?: null,
                'date'         => trim((string) $this->request->getPost('date')) ?: null,
            ]),
        ];

        return $this->handleSubmission($payload, 'submit/sms', 'Submit SMS — Tellglass');
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function handleSubmission(array $payload, string $view, string $title)
    {
        $content = (string) ($payload['content'] ?? '');
        if (mb_strlen(trim($content)) < 10) {
            return view($view, [
                'title'   => $title,
                'success' => false,
                'error'   => 'Message content must be at least 10 characters.',
                'old'     => $this->request->getPost() ?: [],
            ]);
        }

        // Drop null optional fields for a clean JSON body.
        if ($payload['submitter_email'] === null) {
            unset($payload['submitter_email']);
        }
        if ($payload['submitter_nickname'] === null) {
            unset($payload['submitter_nickname']);
        }

        $api  = new ApiClient();
        $resp = $api->post('/api/v1/submissions', $payload);

        if (! $resp['ok']) {
            $message = $resp['body']['message'] ?? 'Submission failed. Please try again.';

            return view($view, [
                'title'   => $title,
                'success' => false,
                'error'   => $message,
                'old'     => $this->request->getPost() ?: [],
            ]);
        }

        return view($view, [
            'title'      => $title,
            'success'    => true,
            'error'      => null,
            'old'        => [],
            'submission' => $resp['body'],
        ]);
    }
}

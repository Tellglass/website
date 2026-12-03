<?php

namespace App\Controllers;

use App\Libraries\ApiClient;

class Submit extends BaseController
{
    public function email(): string
    {
        return $this->render('submit/email', [
            'title'       => 'Submit Email',
            'description' => t('submit_email_description'),
            'success'     => session()->getFlashdata('submit_success') ? true : false,
            'error'       => session()->getFlashdata('submit_error'),
            'old'         => session()->getFlashdata('old') ?? [],
        ]);
    }

    public function emailPost()
    {
        return $this->handleSubmission('email');
    }

    public function sms(): string
    {
        return $this->render('submit/sms', [
            'title'       => 'Submit SMS',
            'description' => t('submit_sms_description'),
            'success'     => session()->getFlashdata('submit_success') ? true : false,
            'error'       => session()->getFlashdata('submit_error'),
            'old'         => session()->getFlashdata('old') ?? [],
        ]);
    }

    public function smsPost()
    {
        return $this->handleSubmission('sms');
    }

    private function handleSubmission(string $type)
    {
        $content = trim((string) $this->request->getPost('content'));
        $old     = $this->request->getPost() ?? [];

        if (strlen($content) < 10) {
            return redirect()->to(locale_url('submit/' . $type))
                ->with('submit_error', 'Content must be at least 10 characters.')
                ->with('old', $old);
        }

        $payload = [
            'type'    => $type,
            'content' => $content,
        ];

        $email = trim((string) $this->request->getPost('submitter_email'));
        $nick  = trim((string) $this->request->getPost('submitter_nickname'));
        if ($email !== '') {
            $payload['submitter_email'] = $email;
        }
        if ($nick !== '') {
            $payload['submitter_nickname'] = $nick;
        }

        $metadata = [];
        if ($type === 'email') {
            foreach (['from', 'to', 'subject', 'date'] as $field) {
                $val = trim((string) $this->request->getPost($field));
                if ($val !== '') {
                    $metadata[$field] = $val;
                }
            }
            $attachments = trim((string) $this->request->getPost('attachments'));
            if ($attachments !== '') {
                $metadata['attachments'] = array_values(array_filter(array_map('trim', explode(',', $attachments))));
            }
        } else {
            $phone = trim((string) $this->request->getPost('phoneNumber'));
            if ($phone !== '') {
                $metadata['phone_number'] = $phone;
            }
            $date = trim((string) $this->request->getPost('date'));
            if ($date !== '') {
                $metadata['date'] = $date;
            }
        }

        $urls = trim((string) $this->request->getPost('urls'));
        if ($urls !== '') {
            $metadata['urls'] = array_values(array_filter(array_map('trim', explode(',', $urls))));
        }

        if ($metadata !== []) {
            $payload['metadata'] = $metadata;
        }

        try {
            $api  = new ApiClient();
            $resp = $api->post('/api/v1/submissions', $payload);
            if (! $resp['ok']) {
                $message = is_array($resp['body'])
                    ? (string) ($resp['body']['message'] ?? 'Failed to submit')
                    : 'Failed to submit';

                return redirect()->to(locale_url('submit/' . $type))
                    ->with('submit_error', $message)
                    ->with('old', $old);
            }
        } catch (\Throwable $e) {
            return redirect()->to(locale_url('submit/' . $type))
                ->with('submit_error', $e->getMessage())
                ->with('old', $old);
        }

        return redirect()->to(locale_url('submit/' . $type))
            ->with('submit_success', true);
    }
}

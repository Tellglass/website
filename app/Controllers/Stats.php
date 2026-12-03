<?php

namespace App\Controllers;

use App\Libraries\ApiClient;

class Stats extends BaseController
{
    public function index(): string
    {
        $stats = null;

        try {
            $api  = new ApiClient();
            $resp = $api->get('/api/v1/stats');
            if ($resp['ok'] && is_array($resp['body']['statistics'] ?? null)) {
                $stats = $resp['body']['statistics'];
            }
        } catch (\Throwable $e) {
            // Render empty state
        }

        return $this->render('stats', [
            'title'       => t('stats_title'),
            'description' => t('stats_description'),
            'stats'       => $stats,
        ]);
    }
}

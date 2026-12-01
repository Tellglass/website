<?php

namespace App\Controllers;

use App\Libraries\ApiClient;

class Stats extends BaseController
{
    public function index(): string
    {
        $api = new ApiClient();
        $statsResp = $api->get('/api/v1/stats');
        $boardResp = $api->get('/api/v1/leaderboard');

        return view('stats', [
            'title'       => 'Statistics — Tellglass',
            'stats'       => $statsResp['ok'] ? ($statsResp['body']['statistics'] ?? null) : null,
            'leaderboard' => $boardResp['ok'] ? ($boardResp['body']['leaderboard'] ?? []) : [],
            'error'       => (! $statsResp['ok'] && ! $boardResp['ok'])
                ? 'Could not reach the Tellglass API.'
                : null,
        ]);
    }
}

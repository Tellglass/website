<?php

namespace App\Controllers;

use App\Libraries\ApiClient;

class Home extends BaseController
{
    public function index(): string
    {
        $stats = null;
        $leaderboard = [];

        try {
            $api = new ApiClient();
            $statsResp = $api->get('/api/v1/stats');
            if ($statsResp['ok'] && is_array($statsResp['body']['statistics'] ?? null)) {
                $stats = $statsResp['body']['statistics'];
            }
            $boardResp = $api->get('/api/v1/leaderboard');
            if ($boardResp['ok'] && is_array($boardResp['body']['leaderboard'] ?? null)) {
                $leaderboard = $boardResp['body']['leaderboard'];
            }
        } catch (\Throwable $e) {
            // Homepage still renders when API is down.
        }

        return view('home', [
            'title'       => 'Tellglass',
            'stats'       => $stats,
            'leaderboard' => array_slice($leaderboard, 0, 5),
            'submitEmail' => config('Tellglass')->submitEmail,
        ]);
    }
}

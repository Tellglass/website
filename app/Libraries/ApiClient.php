<?php

namespace App\Libraries;

use Config\Tellglass;
use RuntimeException;

class ApiClient
{
    private string $baseURL;
    private int $timeout;

    public function __construct(?Tellglass $config = null)
    {
        $config ??= config('Tellglass');
        $this->baseURL = $config->apiBaseURL;
        $this->timeout = $config->apiTimeout;
    }

    /**
     * @return array{ok: bool, status: int, body: array<string, mixed>|null, raw: string}
     */
    public function get(string $path): array
    {
        return $this->request('GET', $path);
    }

    /**
     * @param array<string, mixed> $payload
     * @return array{ok: bool, status: int, body: array<string, mixed>|null, raw: string}
     */
    public function post(string $path, array $payload): array
    {
        return $this->request('POST', $path, $payload);
    }

    /**
     * @param array<string, mixed>|null $payload
     * @return array{ok: bool, status: int, body: array<string, mixed>|null, raw: string}
     */
    private function request(string $method, string $path, ?array $payload = null): array
    {
        $url = $this->baseURL . '/' . ltrim($path, '/');
        $ch  = curl_init($url);
        if ($ch === false) {
            throw new RuntimeException('Unable to init HTTP client');
        }

        $headers = ['Accept: application/json'];
        $opts    = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => $this->timeout,
            CURLOPT_CUSTOMREQUEST  => $method,
            CURLOPT_HTTPHEADER     => $headers,
        ];

        if ($payload !== null) {
            $json      = json_encode($payload);
            $headers[] = 'Content-Type: application/json';
            $opts[CURLOPT_HTTPHEADER] = $headers;
            $opts[CURLOPT_POSTFIELDS] = $json;
        }

        curl_setopt_array($ch, $opts);
        $raw    = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error  = curl_error($ch);
        curl_close($ch);

        if ($raw === false) {
            return [
                'ok'     => false,
                'status' => 0,
                'body'   => ['message' => $error !== '' ? $error : 'API request failed'],
                'raw'    => '',
            ];
        }

        $decoded = json_decode($raw, true);

        return [
            'ok'     => $status >= 200 && $status < 300,
            'status' => $status,
            'body'   => is_array($decoded) ? $decoded : null,
            'raw'    => $raw,
        ];
    }
}

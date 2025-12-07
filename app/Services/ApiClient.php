<?php

namespace App\Services;

use GuzzleHttp\Client;

class ApiClient
{
    protected Client $http;
    protected string $baseUri;
    protected string $apiKey;

    public function __construct()
    {
        $this->baseUri = rtrim(env('API_HOST', ''), '/');
        $this->apiKey   = env('API_KEY', '');

        $this->http = new Client([
            'base_uri'    => $this->baseUri,
            'timeout'     => 30,
            'http_errors' => false,
        ]);
    }

    /**
     * Выполнить GET-запрос
     */
    public function get(string $path, array $params = [])
    {
        // API requires ?key=TOKEN in query
        $params['key'] = $this->apiKey;

        return $this->http->request('GET', ltrim($path, '/'), [
            'query' => $params,
            'headers' => [
                'Accept' => 'application/json',
            ],
        ]);
    }
}

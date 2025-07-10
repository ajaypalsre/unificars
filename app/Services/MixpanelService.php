<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MixpanelService
{
    protected $mixpanelApiUrl;
    protected $projectToken;
    protected $apiSecret;

    public function __construct()
    {
        $this->mixpanelApiUrl = 'https://mixpanel.com/api/2.0';
        $this->projectToken = env('MIXPANEL_PROJECT_TOKEN');
        $this->apiSecret = env('MAXPANEL_SECRE');
    }

    public function fetchEventData($eventName)
    {
        $url = $this->mixpanelApiUrl . '/events/properties/?event=' . urlencode($eventName) . '&name=token&values=' . urlencode($this->projectToken);

        $response = Http::withHeaders([
            'Authorization' => 'Basic ' . base64_encode($this->apiSecret . ':'),
            'Content-Type' => 'application/json'
        ])->get($url);

        if ($response->failed()) {
            Log::error('Failed to fetch event data from Mixpanel', [
                'status' => $response->status(),
                'response' => $response->body()
            ]);
            return ['status' => 'error', 'error' => 'Failed to fetch event data from Mixpanel', 'details' => $response->body()];
        }

        return $response->json();
    }
}

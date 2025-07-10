<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class IntegrationService
{
    protected $maxpanelApiUrl;
    protected $maxpanelUsername;
    protected $maxpanelSecret;
    protected $crmApiUrl;
    protected $crmApiKey;

    public function __construct()
    {
        $this->maxpanelApiUrl = env('MAXPANEL_API_URL');
        $this->maxpanelUsername = env('MAXPANEL_USERNAME');
        $this->maxpanelSecret = env('MAXPANEL_SECRET');
        $this->crmApiUrl = env('CRM_API_URL');
        $this->crmApiKey = env('CRM_API_KEY');
    }

    public function fetchDataFromMaxpanel()
    {
        $credentials = base64_encode($this->maxpanelUsername . ':' . $this->maxpanelSecret);
        $response = Http::withHeaders([
            'Authorization' => 'Basic ' . $credentials,
            'Content-Type' => 'application/json'
        ])->get($this->maxpanelApiUrl);

        if ($response->failed()) {
            return ['status' => 'error', 'error' => 'Failed to fetch data from MaxPanel'];
        }

        return $response->json();
    }

    public function sendDataToCrm($data)
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->crmApiKey,
            'Content-Type' => 'application/json'
        ])->post($this->crmApiUrl, $data);

        return $response->status();
    }

    public function integrate()
    {
        return  $maxpanelData = $this->fetchDataFromMaxpanel();
        
        // Process and map data as needed
        $crmData = [
            "customers" => $maxpanelData["customers"]
        ];
        
        $statusCode = $this->sendDataToCrm($crmData);
        if ($statusCode == 200) {
            return "Data successfully sent to CRM";
        } else {
            return "Failed to send data to CRM";
        }
    }
}


?>
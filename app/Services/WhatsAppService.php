<?php

namespace App\Services;

use GuzzleHttp\Client;

class WhatsAppService
{
    protected $client;
    protected $apiUrl;
    protected $accessToken;

    public function __construct()
    {
        $this->client = new Client();
        $this->apiUrl = 'https://live-mt-server.wati.io/301422';
        $this->accessToken = 'Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJqdGkiOiJlNzIxMGNjNC0zYWUyLTQxMWUtYjY3NC1kODNmNmVhM2E2NTQiLCJ1bmlxdWVfbmFtZSI6ImFtaXQuZ3VwdGFAdW5pZmljYXJzLmNvbSIsIm5hbWVpZCI6ImFtaXQuZ3VwdGFAdW5pZmljYXJzLmNvbSIsImVtYWlsIjoiYW1pdC5ndXB0YUB1bmlmaWNhcnMuY29tIiwiYXV0aF90aW1lIjoiMDMvMjYvMjAyNCAwNzowODozOSIsImRiX25hbWUiOiJtdC1wcm9kLVRlbmFudHMiLCJ0ZW5hbnRfaWQiOiIzMDE0MjIiLCJodHRwOi8vc2NoZW1hcy5taWNyb3NvZnQuY29tL3dzLzIwMDgvMDYvaWRlbnRpdHkvY2xhaW1zL3JvbGUiOiJBRE1JTklTVFJBVE9SIiwiZXhwIjoyNTM0MDIzMDA4MDAsImlzcyI6IkNsYXJlX0FJIiwiYXVkIjoiQ2xhcmVfQUkifQ.ZVFl1LvTc3uPMqwwXP6uADjZmeufBQpMdwAqQtyV5Uk';
    }

    public function sendMessage($phone, $message)
    {
        $response = $this->client->post("{$this->apiUrl}/sendMessage", [
            'headers' => [
                'Authorization' => $this->accessToken,
                'Content-Type' => 'application/json',
            ],
            'json' => [
                'phone' => $phone,
                'message' => $message,
            ],
        ]);

        return json_decode($response->getBody(), true);
    }

    public function receiveMessage()
    {
        // Logic to receive messages if the API supports it
    }

    public function getAllConversations($phone)
    {
        $response = $this->client->get("{$this->apiUrl}/api/v1/getMessages/".$phone, [
            'headers' => [
                'Authorization' => $this->accessToken,
            ],
           
        ]);

        return json_decode($response->getBody(), true);
    }
}

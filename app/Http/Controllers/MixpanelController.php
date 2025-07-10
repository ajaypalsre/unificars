<?php

namespace App\Http\Controllers;

use App\Services\MixpanelService;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class MixpanelController extends Controller
{
    protected $mixpanelService;

    public function __construct(MixpanelService $mixpanelService)
    {
        $this->mixpanelService = $mixpanelService;
    }

    public function getEventData()
    {
        $eventName = 'OnClick on the car';
        $eventData = $this->mixpanelService->fetchEventData($eventName);
        return response()->json($eventData);
    }

    // function fetchMixpanelEventData()
    // {
    //     // Project token and secret key
    //     $apiKey = '10645521c2145f53160b9d7e6e9c007e';
    //     $apiSecret = 'c68659f87d352684c57a37af94dfd0ff';

    //     // Calculate the date range
    //     $toDate = Carbon::now()->format('Y-m-d');
    //     $fromDate = Carbon::now()->subDays(10)->format('Y-m-d');

    //     // URL for Mixpanel API
    //     $url = "https://mixpanel.com/api/2.0/events/";

    //     // Parameters for the API request
    //     $params = [
    //         'event' => $eventName,
    //         'from_date' => $fromDate,
    //         'to_date' => $toDate,
    //         'limit' => 1000, // Optional: adjust as needed
    //     ];

    //     // Make the request
    //     $response = Http::withBasicAuth($apiKey, $apiSecret)->get($url, $params);

    //     // Check if the response is successful
    //     if ($response->successful()) {
    //         return $response->json();
    //     } else {
    //         return [
    //             'error' => true,
    //             'message' => $response->body()
    //         ]; // or handle error as needed
    //     }
    // }


    //     function fetchMixpanelEventData()
    // {
    //     $eventName = 'OnClick on the car';

    //     // Project token and secret key
    //     $apiKey = '10645521c2145f53160b9d7e6e9c007e';
    //     $apiSecret = 'c68659f87d352684c57a37af94dfd0ff';

    //     // Calculate the date range
    //     $toDate = Carbon::now()->format('Y-m-d');
    //     $fromDate = Carbon::now()->subDays(10)->format('Y-m-d');

    //     // URL for Mixpanel API
    //     $url = "https://mixpanel.com/api/2.0/events/";

    //     // Parameters for the API request
    //     $params = [
    //         'event' => json_encode([$eventName]), // Mixpanel expects events as a JSON array
    //         'from_date' => $fromDate,
    //         'to_date' => $toDate,
    //         'limit' => 1000, // Optional: adjust as needed
    //     ];

    //     // Make the request
    //     $response = Http::withBasicAuth($apiKey, $apiSecret)->get($url, $params);

    //     // Check if the response is successful
    //     if ($response->successful()) {
    //         return $response->json();
    //     } else {
    //         return [
    //             'error' => true,
    //             'message' => $response->body()
    //         ]; // or handle error as needed
    //     }
    // }



    function fetchMixpanelEventData2($eventName, $fromDate, $toDate, $unit = 'day', $interval = 1)
    {
        $apiSecret = 'c68659f87d352684c57a37af94dfd0ff';

        if (empty($apiSecret)) {
            throw new \Exception('Mixpanel API Secret is not set.');
        }

        // Encode the event parameter as a JSON string
        $event = json_encode([$eventName]);

        // URL-encode the JSON string
        $encodedEvent = urlencode($event);

        $url = "https://mixpanel.com/api/2.0/events/?event={$encodedEvent}&from_date={$fromDate}&to_date={$toDate}&unit={$unit}&interval={$interval}";

        $response = Http::withBasicAuth($apiSecret, '')->get($url);

        if ($response->successful()) {
            return $response->json();
        } else {
            return [
                'error' => 'Failed to fetch data from Mixpanel',
                'status' => $response->status(),
                'body' => $response->body(),
            ];
        }
    }

    function fetchMixpanelUserData($eventName, $fromDate, $toDate)
    {
        $apiSecret = 'c68659f87d352684c57a37af94dfd0ff';
        $apiKey = '10645521c2145f53160b9d7e6e9c007e';
    
        if (empty($apiSecret) || empty($apiKey)) {
            throw new \Exception('Mixpanel API credentials are not set.');
        }
    
        // Construct the Mixpanel query using proper syntax
        $query = urlencode("(properties[\"\$last_seen\"] >= \"{$fromDate}\" and properties[\"\$last_seen\"] <= \"{$toDate}\" and distinct_id in (select distinct_id from events where event=\"{$eventName}\"))");
    
        $url = "https://mixpanel.com/api/2.0/engage?where={$query}";
    
        $response = Http::withBasicAuth($apiKey, $apiSecret)->get($url);
    
        if ($response->successful()) {
            return $response->json();
        } else {
            return [
                'error' => 'Failed to fetch user data from Mixpanel',
                'status' => $response->status(),
                'body' => $response->body(),
            ];
        }
    }

    function trackMixpanelEvent( $eventName)
{
    $url = 'https://api.mixpanel.com/track';

    $response = Http::post($url, [
        'body' => json_encode([
            'event' => $eventName,
            'properties' => [
                'token' => '10645521c2145f53160b9d7e6e9c007e',
            ],
        ]),
        'headers' => [
            'accept' => 'text/plain',
            'content-type' => 'application/json',
        ],
    ]);

    return $response->json();
}
function fetchEngagedUsers($eventName)
{
    $url = 'https://api.mixpanel.com/engage';

    $response = Http::post($url, [
        'body' => json_encode([
            'where' => [
                'distinct_id' => [
                    '$in' => [
                        'select distinct_id from events where event="'.$eventName.'"',
                    ],
                ],
            ],
            'properties' => [
                'token' => '10645521c2145f53160b9d7e6e9c007e',
            ],
        ]),
        'headers' => [
            'content-type' => 'application/json',
        ],
    ]);

    return $response->json();
}
    function fetchMixpanelEventData()
    {
        $fromDate = Carbon::now()->format('Y-m-d');
        $toDate = Carbon::now()->format('Y-m-d');
        return $this->fetchEngagedUsers('onClick on the car');
        return $this->trackMixpanelEvent('onClick on the car');
        return $this->fetchMixpanelEventData2('OnClick on the car', $fromDate, $toDate);
        return $this->fetchMixpanelUserData('OnClick on the car', $fromDate, $toDate);

    }
}

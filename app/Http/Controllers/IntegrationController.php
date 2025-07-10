<?php
namespace App\Http\Controllers;

use App\Services\IntegrationService;

class IntegrationController extends Controller
{
    protected $integrationService;

    public function __construct(IntegrationService $integrationService)
    {
        $this->integrationService = $integrationService;
    }

    public function integrate()
    {
        // return env('MAXPANEL_API_URL');
        // return env('MAXPANEL_USERNAME');
       return  $message = $this->integrationService->integrate();
        return response()->json(['message' => $message]);
    }
}

?>

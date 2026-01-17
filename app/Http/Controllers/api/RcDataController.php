<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Services\RcDataService;


class RcDataController extends Controller
{

    public function getByRegNo($regNo, RcDataService $service)
    {
        $regNo = strtoupper(trim($regNo));

        if (!preg_match('/^[A-Z]{2}[0-9]{2}[A-Z]{2}[0-9]{4}$/', $regNo)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid registration number format'
            ], 422);
        }

        try {
            $rc = $service->getByRegNo($regNo);

            return response()->json([
                'success' => true,
                'data' => $rc
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}

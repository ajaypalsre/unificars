<?php

namespace App\Services;

use App\Models\RcData;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RcDataService
{
    /**
     * Get RC data (DB first, API fallback)
     */
    public function getByRegNo(string $regNo): RcData
    {
        // Normalize
        $regNo = strtoupper(trim($regNo));

        // 1️ Check DB first
        $rc = RcData::where('regNo', $regNo)->first();
        if ($rc) {
            return $rc;
        }

        // 2️ Fetch from Invincible API
        $apiResponse = $this->fetchFromInvincible($regNo);

        // 3️ Store & return
        return $this->storeFromApiResponse($apiResponse);
    }

    /**
     * Call Invincible RC V6 API
     */
    private function fetchFromInvincible(string $regNo): array
    {
        // Validate configuration
        $rcUrl = config('services.invincible.rc_url');
        $secretKey = config('services.invincible.secret_key');
        $clientId = config('services.invincible.client_id');

        if (!$rcUrl || !$secretKey || !$clientId) {
            throw new \Exception(
                'Invincible API configuration is missing. Please check your .env file and run: php artisan config:clear'
            );
        }

        $response = Http::timeout(15)
            ->withHeaders([
                'Content-Type' => 'application/json',
                'secretKey' => $secretKey,
                'clientId' => $clientId,
            ])
            ->post($rcUrl, [
                'vehicleNumber' => $regNo
            ]);

        if (!$response->successful()) {
            Log::error('Invincible RC API failed', [
                'regNo' => $regNo,
                'response' => $response->body()
            ]);

            throw new \Exception('RC service unavailable');
        }

        $json = $response->json();

        if (
            !isset($json['code']) ||
            $json['code'] !== 200 ||
            empty($json['result']['data'])
        ) {
            throw new \Exception('Invalid RC data received');
        }

        return $json;
    }

    /**
     * Store API response into DB
     */
    private function storeFromApiResponse(array $apiResponse): RcData
    {
        $data = $apiResponse['result']['data'];

        $regNo = strtoupper(str_replace([' ', '-'], '', $data['regNo']));

        return RcData::updateOrCreate(
            ['regNo' => $regNo],
            [
                'chassis' => $data['chassis'] ?? null,
                'engine' => $data['engine'] ?? null,
                'vehicleManufacturerName' => $data['vehicleManufacturerName'] ?? null,
                'model' => $data['model'] ?? null,
                'vehicleColour' => $data['vehicleColour'] ?? null,
                'type' => $data['type'] ?? null,
                'normsType' => $data['normsType'] ?? null,
                'bodyType' => $data['bodyType'] ?? null,
                'ownerCount' => $data['ownerCount'] ?? null,
                'owner' => $data['owner'] ?? null,
                'ownerFatherName' => $data['ownerFatherName'] ?? null,
                'mobileNumber' => $data['mobileNumber'] ?? null,
                'status' => $data['status'] ?? null,
                'statusAsOn' => $data['statusAsOn'] ?? null,
                'regAuthority' => $data['regAuthority'] ?? null,
                'regDate' => $data['regDate'] ?? null,
                'vehicleManufacturingMonthYear' => $data['vehicleManufacturingMonthYear'] ?? null,
                'rcExpiryDate' => $data['rcExpiryDate'] ?? null,
                'vehicleInsuranceCompanyName' => $data['vehicleInsuranceCompanyName'] ?? null,
                'vehicleInsuranceUpto' => $data['vehicleInsuranceUpto'] ?? null,
                'rcFinancer' => $data['rcFinancer'] ?? null,
                'presentAddress' => $data['presentAddress'] ?? null,
                'permanentAddress' => $data['permanentAddress'] ?? null,
                'vehicleCubicCapacity' => $data['vehicleCubicCapacity'] ?? null,
                'grossVehicleWeight' => $data['grossVehicleWeight'] ?? null,
                'unladenWeight' => $data['unladenWeight'] ?? null,
                'vehicleCategory' => $data['vehicleCategory'] ?? null,
                'rcStandardCap' => $data['rcStandardCap'] ?? null,
                'vehicleCylindersNo' => $data['vehicleCylindersNo'] ?? null,
                'vehicleSeatCapacity' => $data['vehicleSeatCapacity'] ?? null,
                'wheelbase' => $data['wheelbase'] ?? null,
                'blacklistStatus' => !empty($data['blacklistStatus']) ? 1 : 0,
                'isCommercial' => !empty($data['isCommercial']) ? 1 : 0,
                'dbResult' => !empty($data['dbResult']) ? 1 : 0,
                'partialData' => !empty($data['partialData']) ? 1 : 0,
                'class' => $data['class'] ?? null,
            ]
        );
    }
}

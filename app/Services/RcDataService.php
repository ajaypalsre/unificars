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

        // 2️ Fetch from SurePass API (formerly Invincible)
        $apiResponse = $this->fetchFromSurePass($regNo);

        // 3️ Store & return
        return $this->storeFromApiResponse($apiResponse);
    }

    /**
     * Call SurePass RC API and transform to Invincible format
     */
    private function fetchFromSurePass(string $regNo): array
    {
        $surePassService = app(\App\Services\SurePassService::class);
        $payload = [
            'id_number' => $regNo,
            'enrich' => true
        ];

        try {
            $surePassResponse = $surePassService->sendRequest('rc/rc-v2', $payload);
        } catch (\Exception $e) {
            Log::error('SurePass RC API failed', [
                'regNo' => $regNo,
                'error' => $e->getMessage()
            ]);
            throw new \Exception('RC service unavailable');
        }

        // Transform response using Adapter pattern
        $transformed = \App\Services\Transformers\RcTransformer::toInvincibleFormat($surePassResponse);

        if (
            !isset($transformed['code']) ||
            $transformed['code'] !== 200 ||
            empty($transformed['result']['data'])
        ) {
            throw new \Exception('Invalid RC data received');
        }

        return $transformed;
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

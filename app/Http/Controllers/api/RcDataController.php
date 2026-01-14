<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\RcData;
use Illuminate\Http\Request;

class RcDataController extends Controller
{
    public function storeFromApiResponse(Request $request)
    {
        // FULL third-party API response comes here
        // { code: 200, result: { data: { ... } } }

        $data = $request->input('result.data');

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid API response'
            ], 422);
        }

        $rc = RcData::create([
            'regNo' => $data['regNo'] ?? null,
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
            'vehicleTaxUpto' => $data['vehicleTaxUpto'] ?? null,
            'vehicleInsuranceCompanyName' => $data['vehicleInsuranceCompanyName'] ?? null,
            'vehicleInsuranceUpto' => $data['vehicleInsuranceUpto'] ?? null,
            'vehicleInsurancePolicyNumber' => $data['vehicleInsurancePolicyNumber'] ?? null,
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
            'vehicleSleeperCapacity' => $data['vehicleSleeperCapacity'] ?? null,
            'vehicleStandingCapacity' => $data['vehicleStandingCapacity'] ?? null,
            'wheelbase' => $data['wheelbase'] ?? null,
            'vehicleNumber' => $data['vehicleNumber'] ?? null,
            'puccNumber' => $data['puccNumber'] ?? null,
            'puccUpto' => $data['puccUpto'] ?? null,
            'blacklistStatus' => (int)($data['blacklistStatus'] ?? 0),
            'permitIssueDate' => $data['permitIssueDate'] ?? null,
            'permitNumber' => $data['permitNumber'] ?? null,
            'permitType' => $data['permitType'] ?? null,
            'permitValidFrom' => $data['permitValidFrom'] ?? null,
            'permitValidUpto' => $data['permitValidUpto'] ?? null,
            'nonUseStatus' => $data['nonUseStatus'] ?? null,
            'nonUseFrom' => $data['nonUseFrom'] ?? null,
            'nonUseTo' => $data['nonUseTo'] ?? null,
            'nationalPermitNumber' => $data['nationalPermitNumber'] ?? null,
            'nationalPermitUpto' => $data['nationalPermitUpto'] ?? null,
            'nationalPermitIssuedBy' => $data['nationalPermitIssuedBy'] ?? null,
            'isCommercial' => (int)($data['isCommercial'] ?? 0),
            'nocDetails' => $data['nocDetails'] ?? null,
            'dbResult' => (int)($data['dbResult'] ?? 0),
            'partialData' => (int)($data['partialData'] ?? 0),
            'mmvResponse' => $data['mmvResponse'] ?? null,
            'financed' => (int)($data['financed'] ?? 0),
            'class' => $data['class'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'id' => $rc->id
        ]);
    }

    public function getByRegNo(Request $request, $regNo)
    {
        $regNo = strtoupper(trim($regNo));

        // Validate format: UP12AB9999
        if (!preg_match('/^[A-Z]{2}[0-9]{2}[A-Z]{2}[0-9]{4}$/', $regNo)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid registration number format. Expected format: UP12AB9999'
            ], 422);
        }

        // Fetch record
        $rc = RcData::where('regNo', $regNo)->first();

        if (!$rc) {
            return response()->json([
                'success' => false,
                'message' => 'Record not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $rc
        ], 200);
    }
}

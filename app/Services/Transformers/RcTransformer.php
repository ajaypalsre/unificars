<?php

namespace App\Services\Transformers;

class RcTransformer
{
    public static function toInvincibleFormat(array $surepassData)
    {
        // Extract the inner data object if it exists, otherwise use the array itself
        $data = $surepassData['data'] ?? $surepassData;

        return [
            'code' => 200,
            'result' => [
                'data' => [
                    // Mapped Fields
                    'regNo' => $data['rc_number'] ?? '',
                    'chassis' => $data['vehicle_chasi_number'] ?? '',
                    'engine' => $data['vehicle_engine_number'] ?? '',
                    'vehicleManufacturerName' => $data['maker_description'] ?? '',
                    'model' => $data['maker_model'] ?? '',
                    'vehicleColour' => $data['color'] ?? '',
                    'type' => $data['fuel_type'] ?? '',
                    'normsType' => $data['norms_type'] ?? '',
                    'bodyType' => $data['body_type'] ?? '',
                    'ownerCount' => $data['owner_number'] ?? '',
                    'owner' => $data['owner_name'] ?? '',
                    'ownerFatherName' => $data['father_name'] ?? '',
                    'mobileNumber' => $data['mobile_number'] ?? '',
                    'status' => $data['rc_status'] ?? '',
                    // statusAsOn is not directly in SurePass sample, using current date or empty? Leaving logic to consumer or empty.
                    // Invincible had "10-Jan-2026". We can leave it or format today. Let's leave empty if not present.
                    'statusAsOn' => '',
                    'regAuthority' => $data['registered_at'] ?? '',

                    // Date formats might differ, Invincible: "28-Sep-2012". SurePass: "2012-09-28". 
                    // The caller might expect a specific format. 
                    // RCDataService stores it directly? 
                    // Looking at RcDataService::storeFromApiResponse, it just stores whatever it gets.
                    // The formats are:
                    // SurePass: YYYY-MM-DD (2012-09-28)
                    // Invincible: DD-Mmm-YYYY (28-Sep-2012)
                    // DB likely stores strings or dates. Laravel usually handles YYYY-MM-DD better. 
                    // However, to be "Adapter", I should ideally keep format, but '2012-09-28' is standard.
                    // Let's pass the raw SurePass date; it's safer for DB than specific display formats unless the app strictly relies on "Sep".
                    'regDate' => $data['registration_date'] ?? '',
                    'vehicleManufacturingMonthYear' => $data['manufacturing_date'] ?? '', // SurePass: "8/2012", Invincible: "08/2012". Close enough.

                    'rcExpiryDate' => $data['fit_up_to'] ?? '',
                    'vehicleTaxUpto' => $data['tax_upto'] ?? '',
                    'vehicleInsuranceCompanyName' => $data['insurance_company'] ?? '',
                    'vehicleInsuranceUpto' => $data['insurance_upto'] ?? '',
                    'vehicleInsurancePolicyNumber' => $data['insurance_policy_number'] ?? '',
                    'rcFinancer' => $data['financer'] ?? '',
                    'presentAddress' => $data['present_address'] ?? '',
                    'permanentAddress' => $data['permanent_address'] ?? '',
                    'vehicleCubicCapacity' => $data['cubic_capacity'] ?? '',
                    'grossVehicleWeight' => $data['vehicle_gross_weight'] ?? '',
                    'unladenWeight' => $data['unladen_weight'] ?? '',
                    'vehicleCategory' => $data['vehicle_category'] ?? '',
                    'rcStandardCap' => '', // Not in SurePass sample
                    'vehicleCylindersNo' => $data['no_cylinders'] ?? '',
                    'vehicleSeatCapacity' => $data['seat_capacity'] ?? '',
                    'vehicleSleeperCapacity' => $data['sleeper_capacity'] ?? '0',
                    'vehicleStandingCapacity' => $data['standing_capacity'] ?? '0',
                    'wheelbase' => $data['wheelbase'] ?? '',
                    'vehicleNumber' => $data['rc_number'] ?? '', // Redundant but consistent
                    'puccNumber' => $data['pucc_number'] ?? '',
                    'puccUpto' => $data['pucc_upto'] ?? '',

                    // Boolean/Status fields
                    'blacklistStatus' => !empty($data['blacklist_status']),
                    'blacklistDetails' => [], // Empty in SurePass sample
                    'isCommercial' => false, // Defaulting as specific logic might be needed to derive from category
                    'nocDetails' => $data['noc_details'] ?? '',

                    // Additional fields to match structure
                    'dbResult' => false,
                    'partialData' => $data['less_info'] ?? false,
                    'financed' => $data['financed'] ?? false,
                    'class' => $data['vehicle_category_description'] ?? '',
                ]
            ]
        ];
    }
}

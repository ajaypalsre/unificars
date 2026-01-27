<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class RcData extends Model
{
    protected $table = 'rc_data';

    protected $fillable = [
        'regNo','chassis','engine','vehicleManufacturerName','model','vehicleColour',
        'type','normsType','bodyType','ownerCount','owner','ownerFatherName',
        'mobileNumber','status','statusAsOn','regAuthority','regDate',
        'vehicleManufacturingMonthYear','rcExpiryDate','vehicleTaxUpto',
        'vehicleInsuranceCompanyName','vehicleInsuranceUpto',
        'vehicleInsurancePolicyNumber','rcFinancer','presentAddress',
        'permanentAddress','vehicleCubicCapacity','grossVehicleWeight',
        'unladenWeight','vehicleCategory','rcStandardCap','vehicleCylindersNo',
        'vehicleSeatCapacity','vehicleSleeperCapacity','vehicleStandingCapacity',
        'wheelbase','vehicleNumber','puccNumber','puccUpto','blacklistStatus',
        'permitIssueDate','permitNumber','permitType','permitValidFrom',
        'permitValidUpto','nonUseStatus','nonUseFrom','nonUseTo',
        'nationalPermitNumber','nationalPermitUpto','nationalPermitIssuedBy',
        'isCommercial','nocDetails','dbResult','partialData','mmvResponse',
        'financed','class'
    ];
}


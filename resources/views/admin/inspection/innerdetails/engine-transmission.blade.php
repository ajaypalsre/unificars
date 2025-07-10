<div class="row">
    @php
    $transmissionArray = ['Abnormal Noise','Tappet Noise','Timming Noise','repaired','ok','Over Heating'];
    $batterySArray = ['Good','Dead','Weak'];
    $dipstcikArray=['Broken','ok','Good'];
    $oilArray=['Low','Dirty','Leakage','ok'];
    $radiatorArray = ['Ok','Leakage','Over Heating'];
    $radiatorFanArray = ['Ok','Noise','Not Working'];
    $mountingArray = ['Good','Excess Vibration'];
    $engineSoundArray = ['Abnormal Noise','No Engine Sound'];
    $smokeArray = ['Blue Smoke','Black Smoke','White Smoke','No Smoke'];
    $PermissibleArray = ['Yes','No','Permissible Blow'];
    $clutchArray = ['Good','spongy','Hard','Weak'];
    $GearShiftingArray = ['Hard','Normal','Gear Not Engaging'];



    $transmissionCondition = [];
    $batterySCondition = [];
    $dipstcikCondition = [];
    $oilCondition = [];
    $coolantCondition = [];
    $raditorCondition = [];
    $raditorFCondition = [];
    $mountingCondition = [];
    $engineSoundCondition = [];
    $smokeCondition = [];
    $PermissibleCondition = [];
    $clutchCondition = [];
    $GearShiftingCondition = [];

    @endphp
    @if(!empty($item))
    @if($item->electrical_transmission_engine_condition !='')
    @php
    $transmissionCondition= ( StrinImplode($item->electrical_transmission_engine_condition))
    @endphp

    @endif()


    @if($item->electrical_transmission_batter_condition !='')
    @php
    $batterySCondition= ( StrinImplode($item->electrical_transmission_batter_condition))
    @endphp

    @endif()

    @if($item->electrical_transmission_engine_oil_level_dipstik_condition !='')
    @php
    $dipstcikCondition= ( StrinImplode($item->electrical_transmission_engine_oil_level_dipstik_condition))
    @endphp

    @endif()

    @if($item->electrical_transmission_engine_oil_condition !='')
    @php
    $oilCondition= ( StrinImplode($item->electrical_transmission_engine_oil_condition))
    @endphp

    @endif()

    @if($item->electrical_transmission_coolant_condition !='')
    @php
    $coolantCondition= ( StrinImplode($item->electrical_transmission_coolant_condition))
    @endphp

    @endif()

    @if($item->raditor_condition !='')
    @php
    $raditorCondition= ( StrinImplode($item->raditor_condition))
    @endphp

    @endif()


    @if($item->raditor_fan_condition !='')
    @php
    $raditorFCondition= ( StrinImplode($item->raditor_fan_condition))
    @endphp

    @endif()

    @if($item->electrical_transmission_engine_mounting_condition !='')
    @php
    $mountingCondition= ( StrinImplode($item->electrical_transmission_engine_mounting_condition))
    @endphp

    @endif()

    @if($item->electrical_transmission_engine_sound_condition !='')
    @php
    $engineSoundCondition= ( StrinImplode($item->electrical_transmission_engine_sound_condition))
    @endphp

    @endif()

    @if($item->electrical_transmission_exhaust_smoke_condition !='')
    @php
    $smokeCondition= ( StrinImplode($item->electrical_transmission_exhaust_smoke_condition))
    @endphp

    @endif()

    @if($item->electrical_transmission_engine_permissible_condition !='')
    @php
    $PermissibleCondition= ( StrinImplode($item->electrical_transmission_engine_permissible_condition))
    @endphp

    @endif()


    @if($item->electrical_transmission_engine_permissible_condition !='')
    @php
    $PermissibleCondition= ( StrinImplode($item->electrical_transmission_engine_permissible_condition))
    @endphp

    @endif()

    @if($item->electrical_transmission_clutch_condition !='')
    @php
    $clutchCondition= ( StrinImplode($item->electrical_transmission_clutch_condition))
    @endphp

    @endif()



    @if($item->electrical_transmission_gear_shifting_condition !='')
    @php
    $GearShiftingCondition= ( StrinImplode($item->electrical_transmission_gear_shifting_condition))
    @endphp

    @endif()


    @endif()


    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Engine </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_transmission_engine_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->electrical_transmission_engine_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->electrical_transmission_engine_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="electrical_transmission_engine_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_transmission_engine_condition[]" id="choices-multiple-remove-button" multiple>

                        @foreach($transmissionArray as $transmissionListing)
                        <option value="{{$transmissionListing}}" {{in_array($transmissionListing,$transmissionCondition) ? 'selected' :''}}>{{ucfirst($transmissionListing)}}</option>

                        @endforeach



                    </select>
                    <div class="error" id="electrical_transmission_engine_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Battery </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_transmission_batter_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->electrical_transmission_batter_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->electrical_transmission_batter_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="electrical_transmission_batter_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_transmission_batter_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($batterySArray as $batteryListing)
                        <option value="{{$batteryListing}}" {{in_array($batteryListing,$batterySCondition) ? 'selected' :''}}>{{ucfirst($batteryListing)}}</option>

                        @endforeach

                    </select>
                    <div class="error" id="electrical_transmission_batter_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Engine Oil Level Dipstik </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_transmission_engine_oil_level_dipstik_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->electrical_transmission_engine_oil_level_dipstik_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->electrical_transmission_engine_oil_level_dipstik_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="electrical_transmission_engine_oil_level_dipstik_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_transmission_engine_oil_level_dipstik_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($dipstcikArray as $dipstickListing)
                        <option value="{{$dipstickListing}}" {{in_array($dipstickListing,$dipstcikCondition) ? 'selected' :''}}>{{ucfirst($dipstickListing)}}</option>

                        @endforeach
                    </select>
                    <div class="error" id="electrical_transmission_engine_oil_level_dipstik_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Engine Oil </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_transmission_engine_oil_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->electrical_transmission_engine_oil_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->electrical_transmission_engine_oil_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="electrical_transmission_engine_oil_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_transmission_engine_oil_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($oilArray as $oilListing)
                        <option value="{{$oilListing}}" {{in_array($oilListing,$oilCondition) ? 'selected' :''}}>{{ucfirst($oilListing)}}</option>

                        @endforeach
                    </select>
                    <div class="error" id="electrical_transmission_engine_oil_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Coolant </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_transmission_coolant_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->electrical_transmission_coolant_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->electrical_transmission_coolant_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="electrical_transmission_coolant_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_transmission_coolant_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($oilArray as $coolantListing)
                        <option value="{{$coolantListing}}" {{in_array($coolantListing,$coolantCondition) ? 'selected' :''}}>{{ucfirst($coolantListing)}}</option>

                        @endforeach


                    </select>
                    <div class="error" id="electrical_transmission_coolant_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Radiator </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="raditor_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->raditor_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->raditor_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="raditor_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="raditor_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($radiatorArray as $radiatorListing)
                        <option value="{{$radiatorListing}}" {{in_array($radiatorListing,$raditorCondition) ? 'selected' :''}}>{{ucfirst($radiatorListing)}}</option>

                        @endforeach


                    </select>
                    <div class="error" id="electrical_transmission_coolant_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Radiator Fan</h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="raditor_fan_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->raditor_fan_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->raditor_fan_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="raditor_fan_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="raditor_fan_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($radiatorFanArray as $radiatorFListing)
                        <option value="{{$radiatorFListing}}" {{in_array($radiatorFListing,$raditorFCondition) ? 'selected' :''}}>{{ucfirst($radiatorFListing)}}</option>

                        @endforeach


                    </select>
                    <div class="error" id="electrical_transmission_coolant_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Engine Mounting </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_transmission_engine_mounting_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->electrical_transmission_engine_mounting_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->electrical_transmission_engine_mounting_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="electrical_transmission_engine_mounting_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_transmission_engine_mounting_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($mountingArray as $mountingListing)
                        <option value="{{$mountingListing}}" {{in_array($mountingListing,$mountingCondition) ? 'selected' :''}}>{{ucfirst($mountingListing)}}</option>

                        @endforeach

                    </select>
                    <div class="error" id="electrical_transmission_engine_mounting_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Engine Sound </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_transmission_engine_sound_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->electrical_transmission_engine_sound_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->electrical_transmission_engine_sound_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="electrical_transmission_engine_sound_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_transmission_engine_sound_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($engineSoundArray as $engineSoundListing)
                        <option value="{{$engineSoundListing}}" {{in_array($engineSoundListing,$engineSoundCondition) ? 'selected' :''}}>{{ucfirst($engineSoundListing)}}</option>

                        @endforeach

                    </select>
                    <div class="error" id="electrical_transmission_engine_sound_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Exhaust Smoke </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_transmission_exhaust_smoke_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->electrical_transmission_exhaust_smoke_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->electrical_transmission_exhaust_smoke_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="electrical_transmission_exhaust_smoke_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_transmission_exhaust_smoke_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($smokeArray as $smokeListing)
                        <option value="{{$smokeListing}}" {{in_array($smokeListing,$smokeCondition) ? 'selected' :''}}>{{ucfirst($smokeListing)}}</option>

                        @endforeach

                    </select>
                    <div class="error" id="electrical_transmission_exhaust_smoke_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Engine Permissible Blow by (Back Compression)
            </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_transmission_engine_permissible_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->electrical_transmission_engine_permissible_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->electrical_transmission_engine_permissible_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="electrical_transmission_engine_permissible_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_transmission_engine_permissible_condition[]" id="choices-multiple-remove-button" multiple>

                        @foreach($PermissibleArray as $PermissibleListing)
                        <option value="{{$PermissibleListing}}" {{in_array($PermissibleListing,$PermissibleCondition) ? 'selected' :''}}>{{ucfirst($PermissibleListing)}}</option>

                        @endforeach


                    </select>
                    <div class="error" id="electrical_transmission_engine_permissible_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Clutch</h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_transmission_clutch_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->electrical_transmission_clutch_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->electrical_transmission_clutch_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="electrical_transmission_clutch_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_transmission_clutch_condition[]" id="choices-multiple-remove-button" multiple>

                        @foreach($clutchArray as $clutchListing)
                        <option value="{{$clutchListing}}" {{in_array($clutchListing,$clutchCondition) ? 'selected' :''}}>{{ucfirst($clutchListing)}}</option>

                        @endforeach



                    </select>
                    <div class="error" id="electrical_transmission_clutch_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Gear Shifting </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_transmission_gear_shifting_status">
                        <option value="">Status </option>
                        <option value="Manual" @if(!empty($item)) @if($item->electrical_transmission_gear_shifting_status == 'Manual') {{ 'selected' }} @endif @endif>Manual </option>
                        <option value="Automatic" @if(!empty($item)) @if($item->electrical_transmission_gear_shifting_status == 'Automatic') {{ 'selected' }} @endif @endif>Automatic</option>
                    </select>
                    <div class="error" id="electrical_transmission_gear_shifting_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_transmission_gear_shifting_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($GearShiftingArray as $gearShiftinglisting)
                        <option value="{{$gearShiftinglisting}}" {{in_array($gearShiftinglisting,$GearShiftingCondition) ? 'selected' :''}}>{{ucfirst($gearShiftinglisting)}}</option>

                        @endforeach

                    </select>
                    <div class="error" id="electrical_transmission_gear_shifting_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="row">
    
    <div class="col-md-12" style="background-color:#f6f5fb;">
        <textarea class="form-control" placeholder="Comments" name="engine_comments">{{$item->engine_comments ?? ''}}</textarea>
    </div>
</div>
<div class="row">
    @php
    $powerWindowArray = ['Working','Not Available','Not Working','Switch Broken'];
    $airbags = ['Air Bag Deployed','Ok','Air Bag Light On','Air Bag Light Off'];
    $electricalArray = ['Damage','Ok'];
    $dashboardArray = ['scratched','Broken','Ok'];
    $airbags_feature = ['Available','Not Available','Working','Not Working'];
    $sunroofArray = ['Available','Not Available','Working','Noise','Damage','Not Working'];
    $musicArray = ['Not Available','Not Working','Working'];
    $seatArray = ['Torn','Ok','NA'];
    $stearingArray = ['Working','Not Working','Broken','NA','Ok'];
    $absArray = ['ABS Light ON','ABS Light OFF','Available','Not Available'];


    $powerWindowCondition = [];
    $airbagsCondition = [];
    $electricalCondtiton = [];
    $dashboardCondition = [];
    $airbagsFcondition = [];
    $musicCondition = [];
    $LeatherCondtion=[];
    $FabricCondtion=[];
    $absCondition=[];
    $stearingCondition=[];
    $interiorCondition=[];
    $defoggerCondition=[];
    $reverseCondition=[];
    $parkingCondition=[];


    @endphp
    @if(!empty($item))
    @if($item->electrical_interior_no_power_window_condition !='')
    @php
    $powerWindowCondition= ( StrinImplode($item->electrical_interior_no_power_window_condition))
    @endphp

    @endif()
    @if($item->electrical_interior_airbags_condition !='')
    @php
    $airbagsCondition= ( StrinImplode($item->electrical_interior_airbags_condition))
    @endphp

    @endif()


    @if($item->electrical_interior_electrical_condition !='')
    @php
    $electricalCondtiton= ( StrinImplode($item->electrical_interior_electrical_condition))
    @endphp

    @endif()
    @if($item->electrical_interior_interior_condition !='')
    @php
    $dashboardCondition= ( StrinImplode($item->electrical_interior_interior_condition))
    @endphp

    @endif()
    @if($item->electrical_interior_airbags_feature_condition !='')
    @php
    $airbagsFcondition= ( StrinImplode($item->electrical_interior_airbags_feature_condition))
    @endphp

    @endif()
    @if($item->electrical_interior_music_condition !='')
    @php
    $musicCondition= ( StrinImplode($item->electrical_interior_music_condition))
    @endphp

    @endif()
    @if($item->electrical_interior_leather_seat_condition !='')
    @php
    $LeatherCondtion= ( StrinImplode($item->electrical_interior_leather_seat_condition))
    @endphp

    @endif()
    @if($item->electrical_interior_fabric_seat_condition !='')
    @php
    $FabricCondtion= ( StrinImplode($item->electrical_interior_fabric_seat_condition))
    @endphp

    @endif()
    @if($item->electrical_interior_sunroof_condition !='')
    @php
    $interiorCondition= ( StrinImplode($item->electrical_interior_sunroof_condition))
    @endphp

    @endif()
    @if($item->electrical_interior_steering_mounted_audio_condition !='')
    @php
    $stearingCondition= ( StrinImplode($item->electrical_interior_steering_mounted_audio_condition))
    @endphp

    @endif()
    @if($item->electrical_interior_abs_condition !='')
    @php
    $absCondition= ( StrinImplode($item->electrical_interior_abs_condition))
    @endphp

    @endif()
    @if($item->electrical_interior_rear_deforgger_condition !='')
    @php
    $defoggerCondition= ( StrinImplode($item->electrical_interior_rear_deforgger_condition))
    @endphp

    @endif()
    @if($item->electrical_interior_reverse_camera_condition !='')
    @php
    $reverseCondition= ( StrinImplode($item->electrical_interior_reverse_camera_condition))
    @endphp

    @endif()
    @if($item->electrical_interior_parking_sensor_condition !='')
    @php
    $parkingCondition= ( StrinImplode($item->electrical_interior_parking_sensor_condition))
    @endphp

    @endif()

    @endif()
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>No. Of Power Windows </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <input type="number" name="electrical_interior_no_power_window_status" value="0" class="form-control">
                    <div class="error" id="electrical_interior_no_power_window_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_interior_no_power_window_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($powerWindowArray as $powerWindowlisting)
                        <option value="{{$powerWindowlisting}}" {{in_array($powerWindowlisting,$powerWindowCondition) ? 'selected' :''}}>{{ucfirst($powerWindowlisting)}}</option>

                        @endforeach

                    </select>
                    <div class="error" id="electrical_interior_no_power_window_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>No. Of Airbags </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <input type="number" name="electrical_interior_airbags_status" class="form-control">
                    <div class="error" id="electrical_interior_airbags_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_interior_airbags_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($airbags as $airbagsListing)
                        <option value="{{$airbagsListing}}" {{in_array($airbagsListing,$airbagsCondition) ? 'selected' :''}}>{{ucfirst($airbagsListing)}}</option>

                        @endforeach
                    </select>
                    <div class="error" id="electrical_interior_airbags_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <!-- <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Power Windows </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_interior_power_window_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->electrical_interior_power_window_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->electrical_interior_power_window_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="electrical_interior_power_window_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_interior_power_window_condition[]" id="choices-multiple-remove-button" multiple>
                        <option value=""> Work Done/ Current
                            Condition</option>
                        <option value="Working ">Working
                        </option>
                        <option value="Not Working">Not Working
                        </option>

                    </select>
                    <div class="error" id="electrical_interior_power_window_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div> -->
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Electrical </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_interior_electrical_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->electrical_interior_electrical_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->electrical_interior_electrical_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok </option>

                    </select>
                    <div class="error" id="electrical_interior_electrical_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_interior_electrical_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($electricalArray as $electricalLisiting)
                        <option value="{{$electricalLisiting}}" {{in_array($electricalLisiting,$electricalCondtiton) ? 'selected' :''}}>{{ucfirst($electricalLisiting)}}</option>

                        @endforeach

                    </select>
                    <div class="error" id="electrical_interior_electrical_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Interior Dashboard </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_interior_interior_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->bumper_front_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->bumper_front_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="electrical_interior_interior_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_interior_interior_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($dashboardArray as $dashboardLisiting)
                        <option value="{{$dashboardLisiting}}" {{in_array($dashboardLisiting,$dashboardCondition) ? 'selected' :''}}>{{ucfirst($dashboardLisiting)}}</option>

                        @endforeach


                    </select>
                    <div class="error" id="electrical_interior_interior_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Airbag Feature </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_interior_airbags_feature_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->electrical_interior_airbags_feature_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->electrical_interior_airbags_feature_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="electrical_interior_airbags_feature_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_interior_airbags_feature_condition[]" id="choices-multiple-remove-button" multiple>

                        @foreach($airbags_feature as $airFlisiting)
                        <option value="{{$airFlisiting}}" {{in_array($airFlisiting,$airbagsFcondition) ? 'selected' :''}}>{{ucfirst($airFlisiting)}}</option>

                        @endforeach


                    </select>
                    <div class="error" id="electrical_interior_airbags_feature_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Music System</h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_interior_music_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->electrical_interior_music_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->electrical_interior_music_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="electrical_interior_music_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_interior_music_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($musicArray as $musicListing)
                        <option value="{{$musicListing}}" {{in_array($musicListing,$musicCondition) ? 'selected' :''}}>{{ucfirst($musicListing)}}</option>

                        @endforeach

                    </select>
                    <div class="error" id="electrical_interior_music_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Leather Seat</h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_interior_leather_seat_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->electrical_interior_leather_seat_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->electrical_interior_leather_seat_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="electrical_interior_leather_seat_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_interior_leather_seat_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($seatArray as $seatLisiting)
                        <option value="{{$seatLisiting}}" {{in_array($seatLisiting,$LeatherCondtion) ? 'selected' :''}}>{{ucfirst($seatLisiting)}}</option>

                        @endforeach

                    </select>
                    <div class="error" id="electrical_interior_leather_seat_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Fabric Seat</h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_interior_fabric_seat_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->electrical_interior_fabric_seat_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->electrical_interior_fabric_seat_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="electrical_interior_fabric_seat_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_interior_fabric_seat_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($seatArray as $seatLisiting)
                        <option value="{{$seatLisiting}}" {{in_array($seatLisiting,$LeatherCondtion) ? 'selected' :''}}>{{ucfirst($seatLisiting)}}</option>

                        @endforeach


                    </select>
                    <div class="error" id="electrical_interior_fabric_seat_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Sunroof</h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_interior_sunroof_status">
                        <option value="">Status </option>
                        <option value="Yes" @if(!empty($item)) @if($item->electrical_interior_sunroof_status == 'Yes') {{ 'selected' }} @endif @endif>Yes </option>
                        <option value="No" @if(!empty($item)) @if($item->electrical_interior_sunroof_status == 'No') {{ 'selected' }} @endif @endif>No</option>
                    </select>
                    <div class="error" id="electrical_interior_sunroof_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_interior_sunroof_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($sunroofArray as $sunrooflisting)
                        <option value="{{$sunrooflisting}}" {{in_array($sunrooflisting,$interiorCondition) ? 'selected' :''}}>{{ucfirst($sunrooflisting)}}</option>

                        @endforeach
                    </select>
                    <div class="error" id="electrical_interior_sunroof_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Steering Mounted Audio Control</h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_interior_steering_mounted_audio_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->electrical_interior_steering_mounted_audio_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->electrical_interior_steering_mounted_audio_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="electrical_interior_steering_mounted_audio_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_interior_steering_mounted_audio_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($stearingArray as $stearingListing)
                        <option value="{{$stearingListing}}" {{in_array($stearingListing,$stearingCondition) ? 'selected' :''}}>{{ucfirst($stearingListing)}}</option>

                        @endforeach
                    </select>
                    <div class="error" id="electrical_interior_steering_mounted_audio_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>ABS</h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_interior_abs_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->electrical_interior_abs_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->electrical_interior_abs_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="electrical_interior_abs_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_interior_abs_condition[]" id="choices-multiple-remove-button" multiple>
                        <!-- <option value=""> Work Done/ Current
                            Condition</option> -->
                        @foreach($absArray as $absListings)
                        <option value="{{$absListings}}" {{in_array($absListings,$absCondition) ? 'selected' :''}}>{{ucfirst($absListings)}}</option>

                        @endforeach


                    </select>
                    <div class="error" id="electrical_interior_abs_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Rear Defogger </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_interior_rear_deforgger_status">
                        <option value="">Status </option>
                        <option value="Yes" @if(!empty($item)) @if($item->electrical_interior_rear_deforgger_status == 'Yes') {{ 'selected' }} @endif @endif>Yes </option>
                        <option value="No" @if(!empty($item)) @if($item->electrical_interior_rear_deforgger_status == 'No') {{ 'selected' }} @endif @endif>No</option>
                    </select>
                    <div class="error" id="electrical_interior_rear_deforgger_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_interior_rear_deforgger_condition[]" id="choices-multiple-remove-button" multiple>
                        <!-- <option value=""> Work Done/ Current
                            Condition</option> -->
                        @foreach($airbags_feature as $airFlisiting)
                        <option value="{{$airFlisiting}}" {{in_array($airFlisiting,$defoggerCondition) ? 'selected' :''}}>{{ucfirst($airFlisiting)}}</option>

                        @endforeach

                    </select>
                    <div class="error" id="electrical_interior_rear_deforgger_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Reverse Camera </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_interior_reverse_camera_status">
                        <option value="">Status </option>
                        <option value="Yes" @if(!empty($item)) @if($item->electrical_interior_reverse_camera_status == 'Yes') {{ 'selected' }} @endif @endif>Yes </option>
                        <option value="No" @if(!empty($item)) @if($item->electrical_interior_reverse_camera_status == 'No') {{ 'selected' }} @endif @endif>No</option>
                    </select>
                    <div class="error" id="electrical_interior_reverse_camera_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_interior_reverse_camera_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($airbags_feature as $airFlisiting)
                        <option value="{{$airFlisiting}}" {{in_array($airFlisiting,$reverseCondition) ? 'selected' :''}}>{{ucfirst($airFlisiting)}}</option>

                        @endforeach

                    </select>
                    <div class="error" id="electrical_interior_reverse_camera_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Parking Sensor </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_interior_parking_sensor_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->electrical_interior_parking_sensor_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->electrical_interior_parking_sensor_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="electrical_interior_parking_sensor_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="electrical_interior_parking_sensor_condition[]" id="choices-multiple-remove-button" multiple>

                        @foreach($airbags_feature as $airFlisiting)
                        <option value="{{$airFlisiting}}" {{in_array($airFlisiting,$parkingCondition) ? 'selected' :''}}>{{ucfirst($airFlisiting)}}</option>

                        @endforeach
                        <!-- <option value="Ok">Ok</option>
                        <option value="NA">NA</option>
                        <option value="Damaged">Damaged</option>
                        <option value="Rusting">Rusting</option>
                        <option value="Dented">Dented</option> -->

                    </select>
                    <div class="error" id="electrical_interior_parking_sensor_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>TPMS</h5>
            <div class="row">
                <div class="col-md-12 mt-2">
                    <select class="form-control" required name="tpms_light">
                        <option value="">Status </option>
                        <option value="Light Glowing" @if(!empty($item)) @if($item->tpms_light == 'Light Glowing') {{ 'selected' }} @endif @endif>Light Glowing </option>
                        <option value="Ok" @if(!empty($item)) @if($item->tpms_light == 'Ok') {{ 'selected' }} @endif @endif>Ok</option>
                        <option value="NA" @if(!empty($item)) @if($item->tpms_light == 'NA') {{ 'selected' }} @endif @endif>NA</option>
                    </select>
                    <div class="error" id="tpms_light_error" class="text-danger"></div>
                </div>

            </div>
        </div>
    </div>
    <div class="col-md-6 mt-2 ">
        <h5>Odometer </h5>
        <input type="file" class="form-control my-image-field" placeholder="Step Name" name="odometer_image[]" multiple accept="image/*">
        {!! getimagesonedit($item->id ?? 0,'Odometer') !!}

        <div class="error" id="odometer_image_error" class="text-danger"></div>


    </div>
    <div class="col-md-6 mt-2">
        <h5>Interior From Back Seat </h5>
        <input type="file" class="form-control my-image-field" placeholder="Step Name" name="interior_back_seat[]" multiple accept="image/*">
        {!! getimagesonedit($item->id ?? 0,'Interior Back Seat') !!}

        <div class="error" id="interior_back_seat_error" class="text-danger"></div>

    </div>
    <div class="col-md-6 mt-2">
        <h5>Interior From Right </h5>
        <input type="file" class="form-control my-image-field" placeholder="Step Name" name="interior_right[]" multiple accept="image/*">
        {!! getimagesonedit($item->id ?? 0,'Interior From Right') !!}

        <div class="error" id="interior_right_error" class="text-danger"></div>


    </div>
    <div class="col-md-6 mt-2">
        <h5>Interior From Rear Right </h5>
        <input type="file" class="form-control my-image-field" placeholder="Step Name" name="interior_rear_right[]" multiple accept="image/*">
        {!! getimagesonedit($item->id ?? 0,'Interior From Rear Right') !!}

        <div class="error" id="interior_rear_right_error" class="text-danger"></div>


    </div>
</div>


<!-- <div class="row">
    <div class="col-md-12">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>Interior</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="interior[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'Interior') !!}

        </div>
        <div class="error" id="interior_error" class="text-danger"></div>

    </div>
    <div class="col-md-12" style="background-color:#f6f5fb;">
        <textarea class="form-control" name="electrical_interior_comment" placeholder="Comments">{{$item->electrical_interior_comment??''}}</textarea>
    </div>
</div> -->
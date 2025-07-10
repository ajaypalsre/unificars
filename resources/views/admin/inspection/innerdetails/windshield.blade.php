<div class="row">
    @php
    $windsheildeArray = ['scratched','Broken','Ok','Spot','Replaced'];
    $WIPERARRAY = ['Working','Not Working','NA','Ok'];
    $windshieldfront= [];
    $windshieldRear= [];
    $wiperFront = [];
    $wiperRear = [];

    @endphp
    @if(!empty($item))
        @if($item->windshield_front_condition !='')
        @php
        $windshieldfront= ( StrinImplode($item->windshield_front_condition))
        @endphp
        @endif()

        @if($item->windshield_rear_condition !='')
        @php
        $windshieldRear= ( StrinImplode($item->windshield_rear_condition))
        @endphp

        @endif()


        @if($item->wiper_front_condition !='')
        @php
            $wiperFront= ( StrinImplode($item->wiper_front_condition))
        @endphp

        @endif()



        @if($item->wiper_rear_condition !='')
            @php
            $wiperRear= ( StrinImplode($item->wiper_rear_condition))
            @endphp

        @endif()

    @endif()
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Front </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="windshield_front_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->windshield_front_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->windshield_front_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="windshield_front_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="windshield_front_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($windsheildeArray as $windsheildcondition)
                        <option value="{{$windsheildcondition}}" {{in_array($windsheildcondition,$windshieldfront) ? 'selected' :''}}>{{ucfirst($windsheildcondition)}}</option>

                        @endforeach()


                    </select>
                    <div class="error" id="windshield_front_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Rear </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="windshield_rear_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->windshield_rear_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->windshield_rear_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="windshield_rear_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="windshield_rear_condition[]" id="choices-multiple-remove-button" multiple>

                        @foreach($windsheildeArray as $windsheildcondition)
                        <option value="{{$windsheildcondition}}" {{in_array($windsheildcondition,$windshieldRear) ? 'selected' :''}}>{{ucfirst($windsheildcondition)}}</option>

                        @endforeach()


                    </select>
                    <div class="error" id="windshield_rear_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Wiper Front </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="wiper_front_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->wiper_front_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->wiper_front_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="wiper_front_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="wiper_front_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($WIPERARRAY as $windsheildcondition)
                        <option value="{{$windsheildcondition}}" {{in_array($windsheildcondition,$wiperFront) ? 'selected' :''}}>{{ucfirst($windsheildcondition)}}</option>

                        @endforeach()



                    </select>
                    <div class="error" id="wiper_front_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Wiper Rear </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="wiper_rear_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->wiper_rear_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->wiper_rear_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="wiper_rear_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="wiper_rear_condition[]" id="choices-multiple-remove-button" multiple>

                        @foreach($WIPERARRAY as $windsheildcondition)
                        <option value="{{$windsheildcondition}}" {{in_array($windsheildcondition,$wiperRear) ? 'selected' :''}}>{{ucfirst($windsheildcondition)}}</option>

                        @endforeach()
                    </select>
                    <div class="error" id="wiper_rear_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>Front Image</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="windhseild_front_image[]" multiple accept="image/*">
        </div>
        <div class="error" id="windhseild_front_image_error" class="text-danger"></div>
        {!! getimagesonedit($item->id ?? 0,'Windshield Front') !!}


    </div>
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>Rear Image</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="windhseild_rear_image[]" multiple accept="image/*">
        </div>
        <div class="error" id="windhseild_rear_image_error" class="text-danger"></div>
        {!! getimagesonedit($item->id ?? 0,'Windshield Rear') !!}


    </div>
</div>
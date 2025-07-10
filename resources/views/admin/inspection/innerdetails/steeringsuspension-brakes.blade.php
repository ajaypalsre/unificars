<div class="row">
    @php
    $steeringSuspensionArray = ['Abnormal Noise','Good'];
    $steeringSuspensionBrakeArray = ['Noise','Effective','Not Effective'];
    $steeringArray=['Hard','Noise','Good'];

    $steeringCondition = [];
    $sCondition = [];
    $BrakeCondition = [];

    @endphp
    @if(!empty($item))
    @if($item->steering_suspension_brakes_steering_condition !='')
    @php
    $steeringCondition= ( StrinImplode($item->steering_suspension_brakes_steering_condition))
    @endphp

    @endif()


    @if($item->steering_suspension_brakes_suspension_condition !='')
    @php
    $sCondition= ( StrinImplode($item->steering_suspension_brakes_suspension_condition))
    @endphp

    @endif()

    @if($item->steering_suspension_brakes_braks_condition !='')
    @php
    $BrakeCondition= ( StrinImplode($item->steering_suspension_brakes_braks_condition))
    @endphp

    @endif()







    @endif()
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Steering </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="steering_suspension_brakes_steering_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->steering_suspension_brakes_steering_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->steering_suspension_brakes_steering_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="steering_suspension_brakes_steering_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="steering_suspension_brakes_steering_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($steeringArray as $steeringListing)
                        <option value="{{$steeringListing}}" {{in_array($steeringListing,$steeringCondition) ? 'selected' :''}}>{{ucfirst($steeringListing)}}</option>

                        @endforeach
                    </select>
                    <div class="error" id="steering_suspension_brakes_steering_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Suspension </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="steering_suspension_brakes_suspension_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->steering_suspension_brakes_suspension_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->steering_suspension_brakes_suspension_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="steering_suspension_brakes_suspension_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="steering_suspension_brakes_suspension_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($steeringSuspensionArray as $sListing)
                        <option value="{{$sListing}}" {{in_array($sListing,$sCondition) ? 'selected' :''}}>{{ucfirst($sListing)}}</option>

                        @endforeach
                    </select>
                    <div class="error" id="steering_suspension_brakes_suspension_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Brake </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="steering_suspension_brakes_braks_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->steering_suspension_brakes_braks_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->steering_suspension_brakes_braks_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="steering_suspension_brakes_braks_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="steering_suspension_brakes_braks_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($steeringSuspensionBrakeArray as $sblisting)
                        <option value="{{$sblisting}}" {{in_array($sblisting,$BrakeCondition) ? 'selected' :''}}>{{ucfirst($sblisting)}}</option>

                        @endforeach

                    </select>
                    <div class="error" id="steering_suspension_brakes_braks_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
</div>
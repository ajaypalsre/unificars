<div class="row">
    <div class="col-md-4">@php
        $acArray = ['Effective','Not Effective','Compressor Noise','Blower noise','Ac fan Noise'];
        $heaterArray = ['Effective','Not Effective'];
        $climateArray = ['Available','Not Available'];
        $acCondition = [];
        $heaterCondition = [];
        $climateCondition = [];

        @endphp
        @if(!empty($item))
        @if($item->air_coditioning_ac_cooling_condition !='')
        @php
        $acCondition= ( StrinImplode($item->air_coditioning_ac_cooling_condition))
        @endphp

        @endif()


        @if($item->air_coditioning_heater_condition !='')
        @php
        $heaterCondition= ( StrinImplode($item->air_coditioning_heater_condition))
        @endphp

        @endif()

        @if($item->air_coditioning_climate_control_ac_condition !='')
        @php
        $climateCondition= ( StrinImplode($item->air_coditioning_climate_control_ac_condition))
        @endphp

        @endif()







        @endif()
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>AC Cooling </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="air_coditioning_ac_cooling_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->air_coditioning_ac_cooling_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->air_coditioning_ac_cooling_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="air_coditioning_ac_cooling_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="air_coditioning_ac_cooling_condition[]" id="choices-multiple-remove-button" multiple>

                        @foreach($acArray as $acListing)
                        <option value="{{$acListing}}" {{in_array($acListing,$acCondition) ? 'selected' :''}}>{{ucfirst($acListing)}}</option>

                        @endforeach



                    </select>
                    <div class="error" id="air_coditioning_ac_cooling_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Heater </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="air_coditioning_heater_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->air_coditioning_heater_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->air_coditioning_heater_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="air_coditioning_heater_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="air_coditioning_heater_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($heaterArray as $heaterListing)
                        <option value="{{$heaterListing}}" {{in_array($heaterListing,$heaterCondition) ? 'selected' :''}}>{{ucfirst($heaterListing)}}</option>

                        @endforeach
                    </select>
                    <div class="error" id="air_coditioning_heater_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Climate Control AC </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="air_coditioning_climate_control_ac_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->air_coditioning_climate_control_ac_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->air_coditioning_climate_control_ac_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="air_coditioning_climate_control_ac_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="air_coditioning_climate_control_ac_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($climateArray as $climateListing)
                        <option value="{{$climateListing}}" {{in_array($climateListing,$climateCondition) ? 'selected' :''}}>{{ucfirst($climateListing)}}</option>

                        @endforeach
                    </select>
                    <div class="error" id="air_coditioning_climate_control_ac_condition_error" class="text-danger"></div>
                </div>

            </div>
        </div>
    </div>
</div>
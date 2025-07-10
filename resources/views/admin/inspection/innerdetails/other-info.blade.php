<div class="row">




    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <div class="row">
                <div class="col-md-6 mt-2">
                    <h5>Road Tax Paid status</h5>

                    <select class="form-control"  name="road_tax_status">
                        <option value="">Select </option>
                        <option value="OTT/LTT"@if(!empty($item)) @if($item->road_tax_status == 'OTT/LTT') {{ 'selected' }} @endif @endif>OTT/LTT</option>
                        <option value="Limited"@if(!empty($item)) @if($item->road_tax_status == 'Limited') {{ 'selected' }} @endif @endif>Limited</option>

                    </select>
                    <div class="error" id="road_tax_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <h5>Partipeshi Request</h5>

                    <select class="form-control"  name="partipeshi_request">
                        <option value="">Select </option>
                        <option value="Yes(For 100 Days)"@if(!empty($item)) @if($item->partipeshi_request == 'Yes(For 100 Days)') {{ 'selected' }} @endif @endif>Yes(For 100 Days)</option>
                        <option value="Not Required" @if(!empty($item)) @if($item->partipeshi_request == 'Not Required') {{ 'selected' }} @endif @endif>Not Required</option>

                    </select>
                    <div class="error" id="partipeshi_request_error" class="text-danger"></div>
                </div>
            </div>

        </div>
    </div>


    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <div class="row">
                <div class="col-md-6 mt-2">
                    <h5>Structural damage</h5>

                    <select class="form-control"  name="structural_damage">
                        <option value="">Select</option>
                        <option value="Structural damage" @if(!empty($item)) @if($item->structural_damage == 'Structural damage') {{ 'selected' }} @endif @endif>Yes</option>
                        <option value="No Structural damage"@if(!empty($item)) @if($item->structural_damage == 'No Structural damage') {{ 'selected' }} @endif @endif>No </option>
                    </select>
                    <div class="error" id="structural_damage_error" class="text-danger"></div>
                </div>

                <div class="col-md-6 mt-2">
                    <h5>Car Type</h5>

                    <select class="form-control"  name="car_type">
                        <option value="">Select</option>
                        <option value="Luxury" @if(!empty($item)) @if($item->car_type == 'Luxury') {{ 'selected' }} @endif @endif>Luxury</option>
                        <option value="Normal" @if(!empty($item)) @if($item->car_type == 'Normal') {{ 'selected' }} @endif @endif>Normal</option>
                        <option value="Scrap" @if(!empty($item)) @if($item->car_type == 'Scrap') {{ 'selected' }} @endif @endif>Scrap</option>
                    </select>
                    <div class="error" id="car_type_error" class="text-danger"></div>
                </div>

                <div class="col-md-6 mt-2">
                    <h5>Engine Rating</h5>

                    <select class="form-control"  name="engine_rating">
                    <option value="">Select</option>
                        <option value="1" @if(!empty($item)) @if($item->engine_rating == '1') {{ 'selected' }} @endif @endif>1</option>
                        <option value="1.5" @if(!empty($item)) @if($item->engine_rating == '1.5') {{ 'selected' }} @endif @endif>1.5</option>
                        <option value="2" @if(!empty($item)) @if($item->engine_rating == '2') {{ 'selected' }} @endif @endif>2</option>
                        <option value="2.5" @if(!empty($item)) @if($item->engine_rating == '2.5') {{ 'selected' }} @endif @endif>2.5</option>
                        <option value="3" @if(!empty($item)) @if($item->engine_rating == '3') {{ 'selected' }} @endif @endif>3</option>
                        <option value="3.5" @if(!empty($item)) @if($item->engine_rating == '3.5') {{ 'selected' }} @endif @endif>3.5</option>
                        <option value="4" @if(!empty($item)) @if($item->engine_rating == '4') {{ 'selected' }} @endif @endif>4</option>
                        <option value="4.5" @if(!empty($item)) @if($item->engine_rating == '4.5') {{ 'selected' }} @endif @endif>4.5</option>
                        <option value="5" @if(!empty($item)) @if($item->engine_rating == '5') {{ 'selected' }} @endif @endif>5</option>




                    </select>
                    <div class="error" id="engine_rating_error" class="text-danger"></div>
                </div>
            </div>

        </div>
    </div>


    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <div class="row">
                <div class="col-md-6 mt-2">
                    <h5>Chasis number embossing</h5>

                    <select class="form-control"  name="chassis_number">
                        <option value="">Select </option>
                        <option value="Ok" @if(!empty($item)) @if($item->chassis_number == 'Ok') {{ 'selected' }} @endif @endif>Ok</option>
                        <option value="Not Ok" @if(!empty($item)) @if($item->chassis_number == 'Not Ok') {{ 'selected' }} @endif @endif>Not Ok </option>
                        <option value="Rusted" @if(!empty($item)) @if($item->chassis_number == 'Rusted') {{ 'selected' }} @endif @endif>Rusted </option>
                        <option value="Not Tracesable" @if(!empty($item)) @if($item->chassis_number == 'Not Tracesable') {{ 'selected' }} @endif @endif>Not Tracesable </option>

                    </select>
                    <div class="error" id="chassis_number_error" class="text-danger"></div>
                    <span>CHASIS iMAGE</span>



{!! getimagesonedit($item->id ?? 0,'Chasis') !!}
                </div>
                
                <div class="col-md-6 mt-2">
                    <h5>Duplicate Key</h5>

                    <select class="form-control"  name="duplicate_key">
                        <option value="">Select </option>
                        <option value="No" @if(!empty($item)) @if($item->duplicate_key == 'No') {{ 'selected' }} @endif @endif>No</option>
                        <option value="Yes" @if(!empty($item)) @if($item->duplicate_key == 'Yes') {{ 'selected' }} @endif @endif>Yes </option>

                    </select>

                    <div class="error" id="duplicate_key_error" class="text-danger"></div>



                </div>
                <div class="col-md-6 mt-2">
                    <h5>if Duplicate Key</h5>
                    <input type="file" name="duplicate_key_image[]" accept="image/*" class="form-control">

                    {!! getimagesonedit($item->id ?? 0,'Duplicate Key') !!}

                 






                </div>

            </div>
        </div>



    </div>
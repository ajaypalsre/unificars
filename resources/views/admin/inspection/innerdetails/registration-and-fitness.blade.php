<div class="row">
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <div class="row">
                <div class="col-md-6 mt-2">
                    <h5>Manufacturing Date</h5>


                    <input type="date" class='form-control' value="{{$item->manufacturing_date ??''}}" name="manufacturing_date">
                    <div class="error" id="manufacturing_date_error" class="text-danger"></div>

                </div>
                <div class="col-md-6 mt-2">
                    <h5>Registration Date</h5>


                    <input type="date" class='form-control' value="{{$item->registration_date ?? ''}}" name="registration_date">
                    <div class="error" id="registration_date_error" class="text-danger"></div>

                </div>
                <div class="col-md-6 mt-2">
                    <h5>Registration Number</h5>


                    <input type="text" class='form-control' value="{{$item->registration_number ?? ''}}" name="registration_number">
                    <div class="error" id="registration_number_error" class="text-danger"></div>

                </div>
                <div class="col-md-6 mt-2">
                    <h5>Kilometer Driven</h5>

                    <input type="text" class='form-control' value="{{$item->km_driven ?? ''}}" name="km_driven">
                    <div class="error" id="km_driven_error" class="text-danger"></div>

                </div>

            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <div class="row">
                <div class="col-md-6 mt-2">
                    <h5>RTO </h5>
                    <input type="text" class='form-control' name="rto" value="{{$item->rto ??''}}">
                    <div class="error" id="rto_error" class="text-danger"></div>

                </div>
                <div class="col-md-6 mt-2">
                    <h5>Ownership </h5>
                    @if(empty($item))
                    @if(empty($item->ownership) && empty($item))
                    <select class="form-control" required name="ownership">
                        <option value="">Select Ownership</option>
                        @for($i=1;$i<=10;$i++) <option value="{{$i}} Owner" @if(!empty($item)) @if($item->ownership=='{{$i}} Owner') {{ 'selected' }} @endif @endif>{{$i}} Owner</option>
                            @endfor()
                    </select>
                    @endif()


                    @else()
                    <input type="text" class='form-control' name="ownership" value="{{$item->ownership ??''}}">

                    @endif()

                    <div class="error" id="ownership_error" class="text-danger"></div>

                </div>
                <div class="col-md-6 mt-2">
                    <h5>Fitness Upto </h5>
                    <input type="date" class='form-control' name="fitness_upto" value="{{$item->fitness_upto ??''}}">
                    <div class="error" id="fitness_upto_error" class="text-danger"></div>

                </div>
            </div>

        </div>
    </div>
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <div class="row">
                <div class="col-md-6 mt-2">
                    <h5>CNG/LPG fitment in RC </h5>
                    <select class="form-control" required name="cng_lpg_fitment">
                        <option value="">Select </option>
                        <option value="Available" @if(!empty($item)) @if($item->cng_lpg_fitment == 'Available') {{ 'selected' }} @endif @endif>Available</option>
                        <option value="Not Available" @if(!empty($item)) @if($item->cng_lpg_fitment == 'Not Available') {{ 'selected' }} @endif @endif >Not Available </option>

                    </select>
                    <div class="error" id="cng_lpg_fitment_error" class="text-danger"></div>

                </div>
                <div class="col-md-6 mt-2">
                    <h5>Varient </h5>
                    <input type="text" class='form-control' name="varient" value="{{$item->varient ??''}}">
                    <div class="error" id="varient_error" class="text-danger"></div>

                </div>

            </div>

        </div>
    </div>
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <div class="row">
                <div class="col-md-6 mt-2" id="imgcontainer">
                    <h5>Front Main </h5>
                    <input type="file" class='form-control my-image-field' placeholder="Step Name" name="front_main[]" multiple accept="image/*">
                    {!! getimagesonedit($item->id ?? 0 ?? 0,'Front Main') !!}

                    <div class="error" id="front_main_error" class="text-danger"></div>

                </div>
                <div class="col-md-6 mt-2">
                    <h5>Front From Left </h5>
                    <input type="file" class='form-control my-image-field' placeholder="Step Name" name="front_left[]" multiple accept="image/*">
                    {!! getimagesonedit($item->id ?? 0 ?? 0,'Front Left') !!}

                    <div class="error" id="front_left_error" class="text-danger"></div>

                </div>
                <div class="col-md-6 mt-2">
                    <h5>Rear Main </h5>
                    <input type="file" class='form-control my-image-field' placeholder="Step Name" name="rear_main[]" multiple accept="image/*">

                    <div class="error" id="rear_main_error" class="text-danger"></div>
                    {!! getimagesonedit($item->id ?? 0 ?? 0,'Rear Main') !!}

                </div>
                <div class="col-md-6 mt-2">
                    <h5>Rear From Right </h5>
                    <input type="file" class='form-control my-image-field ' placeholder="Step Name" name="rear_right[]" multiple accept="image/*">
                    {!! getimagesonedit($item->id ?? 0 ?? 0,'Rear Right') !!}</br>

                    <div class="error" id="rear_right_error" class="text-danger"></div>

                </div>


            </div>

        </div>
    </div>

</div>

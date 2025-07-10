<div class="row">
    @php
    $lightArray = ['scratched','Broken','repaired','Replaced','Damaged','Ok','Dented','Rusting','NA'];
    $lhsheadlightCondtion = [];
    $rhsheadlightCondtion = [];
    $lhstaillightCondtion = [];
    $rhstaillightCondtion = [];

    $lhsfoglightCondtion = [];
    $rhsfoglightCondtion = [];

    @endphp
    @if(!empty($item))
    @if($item->light_lhs_headlight_condition !='')
    @php
    $lhsheadlightCondtion= ( StrinImplode($item->light_lhs_headlight_condition))
    @endphp

    @endif()
    @if($item->light_lhs_taillight_condition !='')
    @php
    $lhstaillightCondtion= ( StrinImplode($item->light_lhs_taillight_condition))
    @endphp

    @endif()
    @if($item->light_rhs_headlight_condition !='')
    @php
    $rhsheadlightCondtion= ( StrinImplode($item->light_rhs_headlight_condition))
    @endphp

    @endif()
    @if($item->light_rhs_taillight_condition !='')
    @php
    $rhstaillightCondtion= ( StrinImplode($item->light_rhs_taillight_condition))
    @endphp

    @endif()

    @if($item->light_lhs_fog_light_condition !='')
    @php
    $lhsfoglightCondtion= ( StrinImplode($item->light_lhs_fog_light_condition))
    @endphp

    @endif()



    @if($item->light_rhs_fog_light_condition !='')
    @php
    $rhsfoglightCondtion= ( StrinImplode($item->light_rhs_fog_light_condition))
    @endphp

    @endif()


    @endif()
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>LHS Headlight</h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="light_lhs_headlight_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->light_lhs_headlight_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->light_lhs_headlight_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="light_lhs_headlight_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="light_lhs_headlight_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($lightArray as $headlights)
                        <option value="{{$headlights}}" {{in_array($headlights,$lhsheadlightCondtion) ? 'selected' :''}}>{{ucfirst($headlights)}}</option>

                        @endforeach


                    </select>
                    <div class="error" id="light_lhs_headlight_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>LHS Taillight </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="light_lhs_taillight_stauts">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->light_lhs_taillight_stauts == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->light_lhs_taillight_stauts == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="light_lhs_taillight_stauts_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="light_lhs_taillight_condition[]" id="choices-multiple-remove-button" multiple>

                        @foreach($lightArray as $headlights)
                        <option value="{{$headlights}}" {{in_array($headlights,$lhstaillightCondtion) ? 'selected' :''}}>{{ucfirst($headlights)}}</option>

                        @endforeach
                    </select>
                    <div class="error" id="light_lhs_taillight_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>RHS Headlight </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="light_rhs_headlight_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->light_rhs_headlight_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->light_rhs_headlight_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="light_rhs_headlight_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="light_rhs_headlight_condition[]" id="choices-multiple-remove-button" multiple>

                        @foreach($lightArray as $headlights)
                        <option value="{{$headlights}}" {{in_array($headlights,$rhsheadlightCondtion) ? 'selected' :''}}>{{ucfirst($headlights)}}</option>

                        @endforeach
                    </select>
                    <div class="error" id="light_rhs_headlight_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>RHS Taillight </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="light_rhs_taillight_stauts">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->light_rhs_taillight_stauts == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->light_rhs_taillight_stauts == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="light_rhs_taillight_stauts_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="light_rhs_taillight_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($lightArray as $headlights)
                        <option value="{{$headlights}}" {{in_array($headlights,$rhstaillightCondtion) ? 'selected' :''}}>{{ucfirst($headlights)}}</option>

                        @endforeach

                    </select>
                    <div class="error" id="light_rhs_taillight_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>LHS Fog Light </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="light_lhs_fog_light_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->light_lhs_fog_light_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->light_lhs_fog_light_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="light_lhs_fog_light_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="light_lhs_fog_light_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($lightArray as $headlights)
                        <option value="{{$headlights}}" {{in_array($headlights,$lhsfoglightCondtion) ? 'selected' :''}}>{{ucfirst($headlights)}}</option>

                        @endforeach

                    </select>
                    <div class="error" id="light_lhs_fog_light_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>RHS Fog Light</h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="light_rhs_fog_light_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->light_rhs_fog_light_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->light_rhs_fog_light_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="light_rhs_fog_light_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="light_rhs_fog_light_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($lightArray as $headlights)
                        <option value="{{$headlights}}" {{in_array($headlights,$rhsfoglightCondtion) ? 'selected' :''}}>{{ucfirst($headlights)}}</option>

                        @endforeach

                    </select>
                    <div class="error" id="light_rhs_fog_light_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>LHS Headlight Image</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="lhs_headlight_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'LHS Headlight') !!}

        </div>
        <div class="error" id="lhs_headlight_image_error" class="text-danger"></div>

    </div>
    <div class="col-md-3">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>LHS Taillight Image</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="lhs_tailight_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'LHS Tailight') !!}

        </div>
        <div class="error" id="lhs_tailight_image_error" class="text-danger"></div>

    </div>
    <div class="col-md-3">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>RHS Headlight Image</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="rhs_headlight_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'RHS Headlight') !!}

        </div>
        <div class="error" id="rhs_headlight_image_error" class="text-danger"></div>

    </div>
    <div class="col-md-3">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>RHS Taillight Image</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="rhs_tailight_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'RHS Tailight') !!}

        </div>
        <div class="error" id="rhs_tailight_image_error" class="text-danger"></div>

    </div>
    <div class="col-md-3">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>LHS Fog Light Image</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="lhs_fog_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'LHS FOG') !!}

        </div>
        <div class="error" id="lhs_fog_image_error" class="text-danger"></div>

    </div>
    <div class="col-md-3">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>RHS Fog Light Image</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="rhs_fog_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'RHS FOG') !!}

        </div>
    </div>
    <div class="error" id="rhs_fog_image_error" class="text-danger"></div>

</div>
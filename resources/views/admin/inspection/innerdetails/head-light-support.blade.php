<div class="row">
    @php
    $headlightArray = ['Damaged','Rusting','Repaired','Ok'];
    $headLightCondition = [];

    @endphp
    @if(!empty($item))
    @if($item->head_light_support_condition !='')
    @php
    $headLightCondition= ( StrinImplode($item->head_light_support_condition))
    @endphp

    @endif()

    @endif()
    <div class="col-md-12">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="head_light_support_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->head_light_support_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->head_light_support_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="head_light_support_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="head_light_support_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($headlightArray as $headlightListing)
                        <option value="{{$headlightListing}}" {{in_array($headlightListing,$headLightCondition) ? 'selected' :''}}>{{ucfirst($headlightListing)}}</option>

                        @endforeach
                    </select>
                    <div class="error" id="head_light_support_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>Choose Image</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="head_light_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'Headlight Support') !!}

        </div>
        <div class="error" id="head_light_image_error" class="text-danger"></div>

    </div>
</div>
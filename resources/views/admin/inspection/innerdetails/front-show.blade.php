@php
$frontshowArray = ['Broken','Ok','Damaged','Repaired','Rusted','Dented'];
$frontshowCondition = [];

@endphp
@if(!empty($item))
@if($item->front_show_condition !='')
@php
$frontshowCondition= ( StrinImplode($item->front_show_condition))
@endphp

@endif()

@endif()
<div class="row">
    <div class="col-md-12">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="front_show_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->front_show_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->front_show_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                        <option value="NA" @if(!empty($item)) @if($item->front_show_status == 'NA') {{ 'selected' }} @endif @endif>NA</option>
                    </select>
                    <div class="error" id="front_show_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="front_show_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($frontshowArray as $frontshowListing)
                        <option value="{{$frontshowListing}}" {{in_array($frontshowListing,$frontshowCondition) ? 'selected' :''}}>{{ucfirst($frontshowListing)}}</option>
                        @endforeach()
                    </select>
                    <div class="error" id="front_show_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>Front Show Image</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="front_show_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'Front Show') !!}

        </div>
        <div class="error" id="front_show_image_error" class="text-danger"></div>

    </div>
</div>
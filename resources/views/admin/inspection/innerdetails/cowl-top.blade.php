<div class="row">
    @php
    $cowltopArray = ['Damaged','Rusting','Repaired','Ok'];
    $cowltopCondition = [];

    @endphp
    @if(!empty($item))
    @if($item->cowl_top_condition !='')
    @php
    $cowltopCondition= ( StrinImplode($item->cowl_top_condition))
    @endphp

    @endif()

    @endif()
    <div class="col-md-12">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="cowl_top_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->cowl_top_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->cowl_top_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="cowl_top_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="cowl_top_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($cowltopArray as $cowltopListing)
                        <option value="{{$cowltopListing}}" {{in_array($cowltopListing,$cowltopCondition) ? 'selected' :''}}>{{ucfirst($cowltopListing)}}</option>

                        @endforeach
                    </select>
                    <div class="error" id="cowl_top_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <!-- <div class="col-md-12">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>Choose Image</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="image[]" multiple accept="image/*">
        </div>
    </div> -->
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>Cowl Top</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="cowl_top_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'Cowl Top') !!}

        </div>
        <div class="error" id="cowl_top_image_error" class="text-danger"></div>

    </div>
</div>
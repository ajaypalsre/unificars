<div class="row">
    @php
    $lowerCrosssArray = ['Damaged','Rusting','Repaired','Ok'];
    $lowerCrosssCondition = [];

    @endphp
    @if(!empty($item))
    @if($item->lower_cross_member_condition !='')
    @php
    $lowerCrosssCondition= ( StrinImplode($item->lower_cross_member_condition))
    @endphp

    @endif()

    @endif()
    <div class="col-md-12">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="lower_cross_member_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->lower_cross_member_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->lower_cross_member_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="lower_cross_member_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="lower_cross_member_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($lowerCrosssArray as $lowerCrossListing)
                        <option value="{{$lowerCrossListing}}" {{in_array($lowerCrossListing,$lowerCrosssCondition) ? 'selected' :''}}>{{ucfirst($lowerCrossListing)}}</option>

                        @endforeach
                    </select>
                    <div class="error" id="lower_cross_member_condition_error" class="text-danger"></div>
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
            <label>Lower Cross Member</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="lower_cross_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'Lower Cross Member') !!}

        </div>
        <div class="error" id="lower_cross_image_error" class="text-danger"></div>

    </div>
</div>
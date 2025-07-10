<div class="row">
    @php
    $uppercrossArray = ['Damaged','Rusting','Repaired','Ok','Replaced'];
    $upperCrosssCondition = [];

    @endphp
    @if(!empty($item))
    @if($item->upper_cross_member_boonet_condition !='')
    @php
    $upperCrosssCondition= ( StrinImplode($item->upper_cross_member_boonet_condition))
    @endphp

    @endif()

    @endif()
    <div class="col-md-12">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="upper_cross_member_boonet_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->upper_cross_member_boonet_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->upper_cross_member_boonet_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="upper_cross_member_boonet_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="upper_cross_member_boonet_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($uppercrossArray as $upperCrossListing)
                        <option value="{{$upperCrossListing}}" {{in_array($upperCrossListing,$upperCrosssCondition) ? 'selected' :''}}>{{ucfirst($upperCrossListing)}}</option>

                        @endforeach
                    </select>
                    <div class="error" id="upper_cross_member_boonet_condition_error" class="text-danger"></div>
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
            <label>Upper Cross Member</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="upper_cross_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'Upper Cross Memberr') !!}

        </div>
        <div class="error" id="upper_cross_image_error" class="text-danger"></div>

    </div>
</div>
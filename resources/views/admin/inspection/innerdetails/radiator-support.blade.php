<div class="row">
    @php
    $radiatingSuportArray = ['Damaged','Rusting','Repaired','Ok'];
    $radiatingSuportCondition = [];

    @endphp
    @if(!empty($item))
    @if($item->radiator_support_condition !='')
    @php
    $radiatingSuportCondition= ( StrinImplode($item->radiator_support_condition))
    @endphp

    @endif()

    @endif()
    <div class="col-md-12">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="radiator_support_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->radiator_support_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->radiator_support_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="radiator_support_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="radiator_support_condition[]" id="choices-multiple-remove-button" multiple>

                    @foreach($radiatingSuportArray as $radiatingSuportLisiting)
                    <option value="{{$radiatingSuportLisiting}}" {{in_array($radiatingSuportLisiting,$radiatingSuportCondition) ? 'selected' :''}}>{{ucfirst($radiatingSuportLisiting)}}</option>

                    @endforeach()

                    </select>
                    <div class="error" id="radiator_support_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="row">
    <div class="col-md-12">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>Radiator Support Image</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="radiator_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'Radiator Support') !!}

        </div>
        <div class="error" id="radiator_image_error" class="text-danger"></div>

    </div>
</div>
<div class="row">
    @php
    $bootFloorArray = ['repainted','repaired','Damaged','Rusting','Ok'];
    $bootFloorCondition = [];

    @endphp
    @if(!empty($item))
    @if($item->boot_floor_condition !='')
    @php
    $bootFloorCondition= ( StrinImplode($item->boot_floor_condition))
    @endphp

    @endif()

    @endif()
    <div class="col-md-12">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="boot_floor_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->boot_floor_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->boot_floor_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="boot_floor_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="boot_floor_condition[]" id="choices-multiple-remove-button" multiple>
                        <!-- <option value=""> Work Done/ Current
                            Condition</option> -->
                        <!-- <option value="scratched">Scratched
                        </option> -->
                        @foreach($bootFloorArray as $bootFloorListing)
                        <option value="{{$bootFloorListing}}" {{in_array($bootFloorListing,$bootFloorCondition) ? 'selected' :''}}>{{ucfirst($bootFloorListing)}}</option>

                        @endforeach

                    </select>
                    <div class="error" id="boot_floor_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>Choose Image</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="boot_floor_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'Boot Floor') !!}

        </div>
        <div class="error" id="boot_floor_image_error" class="text-danger"></div>

    </div>
</div>
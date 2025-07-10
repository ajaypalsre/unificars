<div class="row">
    @php
    $dickyDoorArray = ['scratched','repainted','repaired','Replaced','Rusting','Faded','Ok','Dented','Damaged'];
    $dickyCondtion = [];

    @endphp
    @if(!empty($item))
    @if($item->dicky_boot_door_condition !='')
    @php
    $dickyCondtion= ( StrinImplode($item->dicky_boot_door_condition))
    @endphp

    @endif()

    @endif()
    <div class="col-md-12">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="dicky_boot_door_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->dicky_boot_door_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->dicky_boot_door_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="dicky_boot_door_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="dicky_boot_door_condition[]" id="choices-multiple-remove-button" multiple>
                    @foreach($dickyDoorArray as $dickyDoorListing)
                    <option value="{{$dickyDoorListing}}" {{in_array($dickyDoorListing,$dickyCondtion) ? 'selected' :''}}>{{ucfirst($dickyDoorListing)}}</option>

                    @endforeach

                    </select>
                    <div class="error" id="dicky_boot_door_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>Dicky Door Image</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="dicky_door_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'Dicky Door') !!}

        </div>
        <div class="error" id="dicky_door_image_error" class="text-danger"></div>

    </div>
</div>
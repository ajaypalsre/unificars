<div class="row">
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Front</h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="bumper_front_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->bumper_front_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->bumper_front_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="bumper_front_status_error" class="text-danger"></div>
                </div>

                <div class="col-md-6 mt-2">
                @php
                    $bumperFrontArray = ['Scratched','repainted','repaired','Replaced','Faded','Ok','Damaged','Dented'];
                    $itemBumperArray = [];
                    $itemBumperRearArray = [];
                @endphp
                @if(!empty($item))
                     @if($item->bumper_front_condition !='')
                     @php
                        $itemBumperArray= ( StrinImplode($item->bumper_front_condition))
                        @endphp

                     @endif()
                     @if($item->bumper_rear_condition !='')
                     @php
                        $itemBumperRearArray= ( StrinImplode($item->bumper_rear_condition))
                        @endphp

                     @endif()
                @endif()

                    <select class="form-control" required name="bumper_front_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($bumperFrontArray as $bumperlist)
                            <option value="{{$bumperlist}}" {{in_array($bumperlist,$itemBumperArray) ? 'selected' :''}}>{{ucfirst($bumperlist)}}</option>
                        @endforeach
                    </select>
                    <div class="error" id="bumper_front_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Rear</h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="bumper_rear_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->bumper_rear_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->bumper_rear_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="bumper_rear_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="bumper_rear_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($bumperFrontArray as $bumperlist)
                            <option value="{{$bumperlist}}" {{in_array($bumperlist,$itemBumperRearArray) ? 'selected' :''}}>{{ucfirst($bumperlist)}}</option>
                        @endforeach
                    </select>
                    <div class="error" id="bumper_rear_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>

</div>


<div class="row">
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>Front Bumper</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="front_bumper[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'Front Bumper') !!}

            <div class="error" id="front_bumper_error" class="text-danger"></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>Rear Bumper</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="rear_bumper[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'Rear Bumper') !!}

            <div class="error" id="rear_bumper_error" class="text-danger"></div>
        </div>
    </div>

</div>
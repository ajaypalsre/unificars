<div class="row">
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>LHS Front</h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="door_lhs_front_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->door_lhs_front_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->door_lhs_front_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="door_lhs_front_status_error" class="text-danger"></div>
                </div>
                @php
                    $doorArray = ['scratched','repainted','repaired','Replaced','Ok','Dented','Rusting'];
                    $lhsFrontArray = [];
                    $rhsFrontArray = [];
                    $lhsRearArray = [];
                    $rhsRearArray = [];
                @endphp
                @if(!empty($item))
                     @if($item->door_lhs_front_condition !='')
                     @php
                        $lhsFrontArray= ( StrinImplode($item->door_lhs_front_condition))
                        @endphp

                     @endif()
                     @if($item->door_lhs_rear_condition !='')
                     @php
                        $lhsRearArray= ( StrinImplode($item->door_lhs_rear_condition))
                        @endphp

                     @endif()
                     @if($item->door_rhs_front_condition !='')
                     @php
                        $rhsFrontArray= ( StrinImplode($item->door_rhs_front_condition))
                        @endphp

                     @endif()
                     @if($item->door_rhs_rear_status !='')
                     @php
                        $rhsRearArray= ( StrinImplode($item->door_rhs_rear_condition))
                        @endphp

                     @endif()
                @endif()

                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="door_lhs_front_condition[]" id="choices-multiple-remove-button" multiple>
                    @foreach($doorArray as $doorList)
                    <option value="{{$doorList}}" {{in_array($doorList,$lhsFrontArray) ? 'selected' :''}}>{{ucfirst($doorList)}}</option>

                    @endforeach

                    </select>
                    <div class="error" id="door_lhs_front_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>LHS Rear </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="door_lhs_rear_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->door_rhs_rear_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->door_rhs_rear_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="door_lhs_rear_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="door_lhs_rear_condition[]" id="choices-multiple-remove-button" multiple>
                    @foreach($doorArray as $doorList)
                    <option value="{{$doorList}}" {{in_array($doorList,$lhsRearArray) ? 'selected' :''}}>{{ucfirst($doorList)}}</option>

                        @endforeach

                    </select>
                    <div class="error" id="door_lhs_rear_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>RHS Front</h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="door_rhs_front_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->door_rhs_front_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->door_rhs_front_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="door_rhs_front_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="door_rhs_front_condition[]" id="choices-multiple-remove-button" multiple>
                    @foreach($doorArray as $doorList)
                    <option value="{{$doorList}}" {{in_array($doorList,$rhsFrontArray) ? 'selected' :''}}>{{ucfirst($doorList)}}</option>

                        @endforeach

                    </select>
                    <div class="error" id="door_rhs_front_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>RHS Rear</h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="door_rhs_rear_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->pillar_rhs_rear_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->pillar_rhs_rear_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="door_rhs_rear_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="door_rhs_rear_condition[]" id="choices-multiple-remove-button" multiple>

                    @foreach($doorArray as $doorList)
                    <option value="{{$doorList}}" {{in_array($doorList,$rhsRearArray) ? 'selected' :''}}>{{ucfirst($doorList)}}</option>

                        @endforeach
                    </select>
                    <div class="error" id="door_rhs_rear_condition_error" class="text-danger"></div>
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
            <label>LHS Front</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="lhs_front_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'LHS Front Door') !!}

            <div class="error" id="lhs_front_image_error" class="text-danger"></div>
        </div>

    </div>
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>LHS Rear</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="lhs_rear_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'LHS Rear Door') !!}

            <div class="error" id="lhs_rear_image_error" class="text-danger"></div>

        </div>
    </div>
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>RHS Front</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="rhs_front_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'RHS Front Door') !!}

        </div>
        <div class="error" id="rhs_front_image_error" class="text-danger"></div>

    </div>
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>RHS Rear</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="rhs_rear_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'RHS Rear Door') !!}

        </div>
        <div class="error" id="rhs_rear_image_error" class="text-danger"></div>

    </div>
</div>
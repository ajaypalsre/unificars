<div class="row">
    @php
    $runningBorder = ['scratched','repainted','repaired','Rusting','Faded','Ok','Dented'];
    $rhsrunningBorder = [];
    $lhsrunningBorder = [];

    @endphp
    @if(!empty($item))
    @if($item->running_border_rhs_condition !='')
    @php
    $rhsrunningBorder= ( StrinImplode($item->running_border_rhs_condition))
    @endphp

    @endif()
    @if($item->running_border_lhs_condition !='')
    @php
    $lhsrunningBorder= ( StrinImplode($item->running_border_lhs_condition))
    @endphp

    @endif()

    @endif()
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>RHS </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="running_border_rhs_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->running_border_rhs_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->running_border_rhs_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="running_border_rhs_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="running_border_rhs_condition[]" id="choices-multiple-remove-button" multiple>
                        @foreach($runningBorder as $runningBorderList)
                        <option value="{{$runningBorderList}}" {{in_array($runningBorderList,$rhsrunningBorder) ? 'selected' :''}}>{{ucfirst($runningBorderList)}}</option>

                        @endforeach

                    </select>
                    <div class="error" id="running_border_rhs_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>LHS </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="running_border_lhs_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->running_border_lhs_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->running_border_lhs_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="running_border_lhs_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="running_border_lhs_condition[]" id="choices-multiple-remove-button" multiple>
                        <!-- <option value=""> Work Done/ Current
                            Condition</option> -->
                        @foreach($runningBorder as $runningBorderList)
                        <option value="{{$runningBorderList}}" {{in_array($runningBorderList,$lhsrunningBorder) ? 'selected' :''}}>{{ucfirst($runningBorderList)}}</option>

                        @endforeach

                    </select>
                    <div class="error" id="running_border_lhs_condition_error" class="text-danger"></div>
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
            <label>LHS Running Border</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="lhs_running_border_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'LHS Running Border') !!}

        </div>
        <div class="error" id="lhs_running_border_image_error" class="text-danger"></div>

    </div>
    <div class="col-md-6">

        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>RHS Running Border</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="rhs_running_border_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'RHS Running Border') !!}

        </div>
        <div class="error" id="rhs_running_border_image_error" class="text-danger"></div>

    </div>
</div>
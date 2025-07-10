<div class="row">
    @php
    $fenderArray = ['scratched','repainted','repaired','Replaced','Faded','Ok','Dented','Rusting'];
    $lhsfender = [];
    $rhsfender = [];

    @endphp
    @if(!empty($item))
    @if($item->fender_lhs_condition !='')
    @php
    $lhsfender= ( StrinImplode($item->fender_lhs_condition))
    @endphp

    @endif()
    @if($item->fender_rhs_condition !='')
    @php
    $rhsfender= ( StrinImplode($item->fender_rhs_condition))
    @endphp

    @endif()

    @endif()
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>LHS</h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="fender_lhs_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->fender_lhs_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->fender_lhs_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="fender_lhs_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="fender_lhs_condition[]" id="choices-multiple-remove-button" multiple>
                    @foreach($fenderArray as $fenderListing)
                    <option value="{{$fenderListing}}" {{in_array($fenderListing,$lhsfender) ? 'selected' :''}}>{{ucfirst($fenderListing)}}</option>

                    @endforeach

                    </select>
                    <div class="error" id="fender_lhs_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>RHS</h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="fender_rhs_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->fender_rhs_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->fender_rhs_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="fender_rhs_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="fender_rhs_condition[]" id="choices-multiple-remove-button" multiple>
                    @foreach($fenderArray as $fenderListing)
                    <option value="{{$fenderListing}}" {{in_array($fenderListing,$rhsfender) ? 'selected' :''}}>{{ucfirst($fenderListing)}}</option>

                    @endforeach

                    </select>
                    <div class="error" id="fender_rhs_condition_error" class="text-danger"></div>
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
            <label>LHS Fender</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="lhs_fender_image[]" multiple accept="image/*">
                    {!! getimagesonedit($item->id ?? 0,'LHS Fender') !!}

        </div>
        <div class="error" id="lhs_fender_image_error" class="text-danger"></div>

    </div>
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>RHS Fender</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="rhs_fender_image[]" multiple accept="image/*">
                    {!! getimagesonedit($item->id ?? 0,'RHS Fender') !!}

        </div>
        <div class="error" id="rhs_fender_image_error" class="text-danger"></div>

    </div>
</div>
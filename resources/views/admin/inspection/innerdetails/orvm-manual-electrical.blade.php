<div class="row">
    @php
    $orvmArray = ['Broken','Ok','Mirror Missing','scratched'];
    $lhsorvmCondition = [];
    $rhsorvmCondition = [];

    @endphp
    @if(!empty($item))
        @if($item->orvm_lhs_condition !='')
            @php
            $lhsorvmCondition= ( StrinImplode($item->orvm_lhs_condition))
            @endphp
        @endif()
        @if($item->orvm_rhs_condition !='')
            @php
            $rhsorvmCondition= ( StrinImplode($item->orvm_rhs_condition))
            @endphp
        @endif()

    @endif()
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <div class="row">
                <div class="col-md-6 mt-2">
                    <h5>LHS</h5>

                    <select class="form-control" required name="orvm_lhs_status">
                        <option value="">Status </option>
                        <option value="Manual" @if(!empty($item)) @if($item->orvm_lhs_status == 'Manual') {{ 'selected' }} @endif @endif>Manual </option>
                        <option value="Electrical" @if(!empty($item)) @if($item->orvm_lhs_status == 'Electrical') {{ 'selected' }} @endif @endif>Electrical</option>
                    </select>
                    <div class="error" id="orvm_lhs_status_error" class="text-danger"></div>
                </div>

                <div class="col-md-6 mt-2">
                    <h5>Sub Status</h5>

                    <select class="form-control" required name="orvm_lhs_condition[]" id="choices-multiple-remove-button" multiple>

                    @foreach($orvmArray as $orvmListing)
                        <option value="{{$orvmListing}}" {{in_array($orvmListing,$lhsorvmCondition) ? 'selected' :''}}>{{ucfirst($orvmListing)}}</option>

                    @endforeach


                    </select>
                    <div class="error" id="orvm_lhs_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <div class="row">
                <div class="col-md-6 mt-2">
                    <h5>RHS</h5>

                    <select class="form-control" required name="orvm_rhs_status">
                        <option value="">Status </option>
                        <option value="Manual" @if(!empty($item)) @if($item->orvm_rhs_status == 'Manual') {{ 'selected' }} @endif @endif>Manual </option>
                        <option value="Electrical" @if(!empty($item)) @if($item->orvm_rhs_status == 'Electrical') {{ 'selected' }} @endif @endif>Electrical</option>
                    </select>
                    <div class="error" id="orvm_rhs_status_error" class="text-danger"></div>
                </div>

                <div class="col-md-6 mt-2">
                    <h5>Sub Status</h5>

                    <select class="form-control" required name="orvm_rhs_condition[]" id="choices-multiple-remove-button" multiple>
                    @foreach($orvmArray as $orvmListing)
                        <option value="{{$orvmListing}}" {{in_array($orvmListing,$rhsorvmCondition) ? 'selected' :''}}>{{ucfirst($orvmListing)}}</option>

                    @endforeach
                        <!-- <option value="Damaged">Damaged</option>
                        <option value="Rusting">Rusting</option> -->
                    </select>
                    <div class="error" id="orvm_rhs_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>LHS orvm Image</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="lhs_orvm_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'LHS ORVM') !!}

        </div>
        <div class="error" id="lhs_orvm_image_error" class="text-danger"></div>

    </div>
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>RHS orvm Image</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="rhs_orvm_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'RHS ORVM') !!}

        </div>
        <div class="error" id="rhs_orvm_image_error" class="text-danger"></div>

    </div>
</div>
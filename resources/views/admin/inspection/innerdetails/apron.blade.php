<div class="row">
    @php
    $apronArray = ['scratched','repaired','Rusting','Dented','Ok'];
    $lhsapron = [];
    $rhsapron = [];
    $lhsapronleg = [];
    $rhsapronleg = [];

    @endphp
    @if(!empty($item))
    @if($item->lhs_appron_condition !='')
    @php
    $lhsapron= ( StrinImplode($item->lhs_appron_condition))
    @endphp

    @endif()
    @if($item->rhs_appron_condition !='')
    @php
    $rhsapron= ( StrinImplode($item->rhs_appron_condition))
    @endphp

    @endif()
    @if($item->lhs_appron_leg_condition !='')
    @php
    $lhsapronleg= ( StrinImplode($item->lhs_appron_leg_condition))
    @endphp

    @endif()
    @if($item->rhs_appron_leg_condition !='')
    @php
    $rhsapronleg= ( StrinImplode($item->rhs_appron_leg_condition))
    @endphp

    @endif()

    @endif()
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <div class="row">
                <h5>LHS</h5>

                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="lhs_appron_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->apron_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->apron_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="lhs_appron_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="lhs_appron_condition[]" id="choices-multiple-remove-button" multiple>
                    @foreach($apronArray as $apronListing)
                    <option value="{{$apronListing}}" {{in_array($apronListing,$lhsapron) ? 'selected' :''}}>{{ucfirst($apronListing)}}</option>

                    @endforeach


                    </select>
                    <div class="error" id="lhs_appron_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <div class="row">
                <h5>RHS</h5>

                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="rhs_appron_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->apron_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->apron_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="rhs_appron_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="rhs_appron_condition[]" id="choices-multiple-remove-button" multiple>

                    @foreach($apronArray as $apronListing)
                    <option value="{{$apronListing}}" {{in_array($apronListing,$rhsapron) ? 'selected' :''}}>{{ucfirst($apronListing)}}</option>

                    @endforeach


                    </select>
                    <div class="error" id="rhs_appron_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <div class="row">
                <h5>LHS Apron Leg</h5>

                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="lhs_appron_leg_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->apron_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->apron_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="lhs_appron_leg_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="lhs_appron_leg_condition[]" id="choices-multiple-remove-button" multiple>
                    @foreach($apronArray as $apronListing)
                    <option value="{{$apronListing}}" {{in_array($apronListing,$lhsapronleg) ? 'selected' :''}}>{{ucfirst($apronListing)}}</option>

                    @endforeach


                    </select>
                    <div class="error" id="lhs_appron_leg_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <div class="row">
                <h5>RHS Apron Leg</h5>

                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="rhs_appron_leg_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->apron_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->apron_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="rhs_appron_leg_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="rhs_appron_leg_condition[]" id="choices-multiple-remove-button" multiple>


                    @foreach($apronArray as $apronListing)
                    <option value="{{$apronListing}}" {{in_array($apronListing,$rhsapronleg) ? 'selected' :''}}>{{ucfirst($apronListing)}}</option>

                    @endforeach
                    </select>
                    <div class="error" id="rhs_appron_leg_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <!-- <div class="col-md-12">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>Choose Image</label>
            <input type="file" class='form-control my-image-field' placeholder="Step Name" name="image[]" multiple accept="image/*">
        </div>
    </div> -->
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>LHS Apron</label>
            <input type="file" class='form-control my-image-field' placeholder="Step Name" name="lhs_apron_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'LHS Appron') !!}

        </div>
        <div class="error" id="lhs_apron_image_error" class="text-danger"></div>

    </div>
    <div class="col-md-6">

        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>RHS Apron</label>
            <input type="file" class='form-control my-image-field' placeholder="Step Name" name="rhs_apron_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'RHS Appron') !!}

        </div>
        <div class="error" id="rhs_apron_image_error" class="text-danger"></div>

    </div>
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>LHS Apron Leg</label>
            <input type="file" class='form-control my-image-field' placeholder="Step Name" name="lhs_apron_leg_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'LHS Appron Leg') !!}

        </div>
        <div class="error" id="lhs_apron_leg_image_error" class="text-danger"></div>

    </div>
    <div class="col-md-6">

        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>RHS Apron Leg</label>
            <input type="file" class='form-control my-image-field' placeholder="Step Name" name="rhs_apron_leg_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'RHS Appron Leg') !!}

        </div>
        <div class="error" id="rhs_apron_leg_image_error" class="text-danger"></div>

    </div>
</div>
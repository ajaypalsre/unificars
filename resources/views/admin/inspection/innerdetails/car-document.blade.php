<div class="row">
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>RC Availiblity</h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="rc_availibility">
                        <option value="">Select </option>
                        <option value="Orignal Condition" @if(!empty($item)) @if($item->rc_availibility == 'Orignal Condition') {{ 'selected' }} @endif @endif>Orignal Condition</option>
                        <option value="notok" @if(!empty($item)) @if($item->rc_availibility == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                        <option value="Ok" @if(!empty($item)) @if($item->rc_availibility == 'ok') {{ 'selected' }} @endif @endif> Ok</option>
                        <option value="Rc Lost" @if(!empty($item)) @if($item->rc_availibility == 'Rc Lost') {{ 'selected' }} @endif @endif> Rc Lost</option>
                        <option value="Duplicate" @if(!empty($item)) @if($item->rc_availibility == 'Duplicate') {{ 'selected' }} @endif @endif> Duplicate</option>
                    </select>
                    <div class="error" id="rc_availibility_error" class="text-danger"></div>
                </div>
                <div class="col-md-6">
                    <label>RC Image</label>
                    <input type="file" class="form-control my-image-field" placeholder="Step Name" name="rc_image[]" multiple accept="image/*">
                    {!! getimagesonedit($item->id ?? 0,'RC Image') !!}

                </div>

            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <div class="row">

                <div class="col-md-6 mt-2">
                    <h5>Mismatch In RC</h5>

                    <select class="form-control" required name="mismatched_in_rc">
                        <option value="">Select </option>
                        <option value="No Mismatch" @if(!empty($item)) @if($item->mismatched_in_rc == 'No Mismatch') {{ 'selected' }} @endif @endif>No Mismatch</option>
                        <option value="Mismatch" @if(!empty($item)) @if($item->mismatched_in_rc == 'Mismatch') {{ 'selected' }} @endif @endif>Mismatch</option>
                    </select>
                    <div class="error" id="mismatched_in_rc_error" class="text-danger"></div>
                </div>
                <div class="col-md-6">
                    <h5>RTO NOC issued ? </h5>

                    <select class="form-control" required name="rto_noc_issued">
                        <option value="">Select </option>
                        <option value="Yes" @if(!empty($item)) @if($item->rto_noc_issued == 'Yes') {{ 'selected' }} @endif @endif>Yes</option>
                        <option value="No" @if(!empty($item)) @if($item->rto_noc_issued == 'No') {{ 'selected' }} @endif @endif>No </option>
                    </select>
                    <div class="error" id="rto_noc_issued_error" class="text-danger"></div>
                </div>
                <div class="col-md-6">
                    <div class="alert " style="background-color:#f6f5fb;">
                        <label>RTO NOC if issued </label>
                        <input type="file" class="form-control my-image-field" placeholder="Step Name" name="rto_noc_issued_image[]" multiple accept="image/*">
                        {!! getimagesonedit($item->id ?? 0,'RTO NOC') !!}

                    </div>
                </div>

            </div>
        </div>


    </div>

    <div class="col-md-12">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Insurance Availiblity</h5>
            <div class="row">
                <div class="col-md-3 mt-2">
                    <select class="form-control" required name="insaurance_availibility">
                        <option value="">Select </option>
                        <option value="Available" @if(!empty($item)) @if($item->insaurance_availibility == 'Available') {{ 'selected' }} @endif @endif>Available</option>
                        <option value="Not Available" @if(!empty($item)) @if($item->insaurance_availibility == 'Not Available') {{ 'selected' }} @endif @endif>Not Available</option>
                    </select>
                    <div class="error" id="insaurance_availibility_error" class="text-danger"></div>
                </div>
                <div class="col-md-3 mt-2">
                    <select class="form-control" required name="insaurance_availibility_condition" >

                        <option value="Comprehensive" @if(!empty($item)) @if($item->insaurance_availibility_condition == 'Comprehensive') {{ 'selected' }} @endif @endif>Comprehensive
                        </option>

                        <option value="Third Party" @if(!empty($item)) @if($item->insaurance_availibility_condition == 'Third Party') {{ 'selected' }} @endif @endif>Third Party</option>
                        <option value="Zero Dept" @if(!empty($item)) @if($item->insaurance_availibility_condition == 'Zero Dept') {{ 'selected' }} @endif @endif>Zero Dept</option>
                        <option value="Expired" @if(!empty($item)) @if($item->insaurance_availibility_condition == 'Expired') {{ 'selected' }} @endif @endif>Expired</option>
                    </select>
                    <div class="error" id="insaurance_availibility_condition_error" class="text-danger"></div>
                </div>
                <div class="col-md-3 mt-2">
                    <label>Insurance image if available</label>
                    <input type="file" class="form-control my-image-field" placeholder="Step Name" name="insaurance_image[]" multiple accept="image/*">
                    {!! getimagesonedit($item->id ?? 0,'Insaurance') !!}

                </div>
                <div class="col-md-3 mt-2">
                    <label>Insurance Validity</label>
                    <input type="text" value="{{$item->insaurance_validity ?? '0'}}" class='form-control' placeholder="Validity" name="insaurance_validity">
                </div>
                <div class="error" id="insaurance_validity_error" class="text-danger"></div>


            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Under Hyphothication </h5>
            <div class="row">
                <div class="col-md-12 mt-2">
                    <select class="form-control" required name="hyphothication">
                        <option value="">Select </option>
                        <option value="Yes" @if(!empty($item)) @if($item->hyphothication == 'Yes') {{ 'selected' }} @endif @endif>Yes</option>
                        <option value="No" @if(!empty($item)) @if($item->hyphothication == 'No') {{ 'selected' }} @endif @endif>No</option>
                    </select>
                    <div class="error" id="hyphothication_error" class="text-danger"></div>
                </div>

            </div>
        </div>

    </div>
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Loan Status </h5>
            <div class="row">
                <div class="col-md-12 mt-2">
                    <select class="form-control" required name="loan_status">
                        <option value="">Select </option>
                        <option value="Open" @if(!empty($item)) @if($item->loan_status == 'Open') {{ 'selected' }} @endif @endif>Open</option>
                        <option value="Closed" @if(!empty($item)) @if($item->loan_status == 'Closed') {{ 'selected' }} @endif @endif>Closed</option>
                    </select>
                    <div class="error" id="loan_status_error" class="text-danger"></div>
                </div>

            </div>
        </div>

    </div>
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>If Loan Closed </h5>
                    <input type="file" class="form-control my-image-field" placeholder="Step Name" name="loan_closed[]" multiple accept="image/*">
                    {!! getimagesonedit($item->id ?? 0,'Loan Closed') !!}

                </div>
            </div>
        </div>

    </div>


</div>
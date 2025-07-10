<div class="row">
    @php
    $pillerArrray = ['scratched','repainted','repaired','Replaced','Faded','Damaged','Dented','Rusting','ok'];
    $lhsapillers = [];
    $lhsbpillers = [];
    $lhscpillers = [];
    $rhsapillers = [];
    $rhsbpillers = [];
    $rhscpillers = [];

    @endphp
    @if(!empty($item))
    @if($item->pillar_lhs_a_condition !='')
    @php
    $lhsapillers= ( StrinImplode($item->pillar_lhs_a_condition))
    @endphp

    @endif()
    @if($item->pillar_lhs_b_condition !='')
    @php
    $lhsbpillers= ( StrinImplode($item->pillar_lhs_b_condition))
    @endphp

    @endif()
    @if($item->pillar_lhs_c_condition !='')
    @php
    $lhscpillers= ( StrinImplode($item->pillar_lhs_c_condition))
    @endphp

    @endif()


    @if($item->pillar_rhs_a_condition !='')
    @php
    $rhsapillers= ( StrinImplode($item->pillar_rhs_a_condition))
    @endphp

    @endif()

    @if($item->pillar_rhs_b_condition !='')
    @php
    $rhsbpillers= ( StrinImplode($item->pillar_rhs_b_condition))
    @endphp

    @endif()

    @if($item->pillar_rhs_c_condition !='')
    @php
    $rhscpillers= ( StrinImplode($item->pillar_rhs_c_condition))
    @endphp

    @endif()

    @endif()
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>LHS A </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="pillar_lhs_a_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->pillar_lhs_a_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->pillar_lhs_a_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="pillar_lhs_a_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="pillar_lhs_a_condition[]" id="choices-multiple-remove-button" multiple>
                    @foreach($pillerArrray as $pillersList)
                    <option value="{{$pillersList}}" {{in_array($pillersList,$lhsapillers) ? 'selected' :''}}>{{ucfirst($pillersList)}}</option>

                    @endforeach

                    </select>
                    {!! getimagesonedit($item->id ?? 0,'LHS A Pillar') !!}

                    <div class="error" id="pillar_lhs_a_condition_error" class="text-danger"></div>
                </div>

            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>LHS B</h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="pillar_lhs_b_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->pillar_lhs_b_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->pillar_lhs_b_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="pillar_lhs_b_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="pillar_lhs_b_condition[]" id="choices-multiple-remove-button" multiple>
                    @foreach($pillerArrray as $pillersList)
                    <option value="{{$pillersList}}" {{in_array($pillersList,$lhsbpillers) ? 'selected' :''}}>{{ucfirst($pillersList)}}</option>

                    @endforeach


                    </select>
                    {!! getimagesonedit($item->id ?? 0,'LHS B Pillar') !!}

                    <div class="error" id="pillar_lhs_b_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>LHS C </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="pillar_lhs_c_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->pillar_lhs_c_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->pillar_lhs_c_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="pillar_lhs_c_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="pillar_lhs_c_condition[]" id="choices-multiple-remove-button" multiple>

                    @foreach($pillerArrray as $pillersList)
                    <option value="{{$pillersList}}" {{in_array($pillersList,$lhscpillers) ? 'selected' :''}}>{{ucfirst($pillersList)}}</option>

                    @endforeach

                    </select>
                    {!! getimagesonedit($item->id ?? 0,'LHS C Pillar') !!}

                    <div class="error" id="pillar_lhs_c_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>RHS A</h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="pillar_rhs_a_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->pillar_rhs_a_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->pillar_rhs_a_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="pillar_rhs_a_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="pillar_rhs_a_condition[]" id="choices-multiple-remove-button" multiple>
                    @foreach($pillerArrray as $pillersList)
                    <option value="{{$pillersList}}" {{in_array($pillersList,$rhsapillers) ? 'selected' :''}}>{{ucfirst($pillersList)}}</option>

                    @endforeach


                    </select>
                    {!! getimagesonedit($item->id ?? 0,'RHS A Pillar') !!}

                    <div class="error" id="pillar_rhs_a_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>RHS B</h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="pillar_rhs_b_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->pillar_rhs_b_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->pillar_rhs_b_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="pillar_rhs_b_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="pillar_rhs_b_condition[]" id="choices-multiple-remove-button" multiple>
                    @foreach($pillerArrray as $pillersList)
                    <option value="{{$pillersList}}" {{in_array($pillersList,$rhsbpillers) ? 'selected' :''}}>{{ucfirst($pillersList)}}</option>

                    @endforeach


                    </select>
                    {!! getimagesonedit($item->id ?? 0,'RHS B Pillar') !!}

                    <div class="error" id="pillar_rhs_b_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>RHS C </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="pillar_rhs_c_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->pillar_rhs_c_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->pillar_rhs_c_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="pillar_rhs_c_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="pillar_rhs_c_condition[]" id="choices-multiple-remove-button" multiple>

                    @foreach($pillerArrray as $pillersList)
                    <option value="{{$pillersList}}" {{in_array($pillersList,$rhscpillers) ? 'selected' :''}}>{{ucfirst($pillersList)}}</option>

                    @endforeach


                    </select>
                    {!! getimagesonedit($item->id ?? 0,'RHS C Pillar') !!}

                    <div class="error" id="pillar_rhs_c_condition_error" class="text-danger"></div>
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
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>LHS A</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="lhs_a_piller_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'LHS A Piller') !!}

        </div>
        <div class="error" id="lhs_a_piller_image_error" class="text-danger"></div>

    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>LHS B</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="lhs_b_piller_image[]" multiple accept="image/*">
                        {!! getimagesonedit($item->id ?? 0,'LHS B Piller') !!}

        </div>
        <div class="error" id="lhs_b_piller_image_error" class="text-danger"></div>

    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>LHS C</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="lhs_c_piller_image[]" multiple accept="image/*">
                        {!! getimagesonedit($item->id ?? 0,'LHS C Piller') !!}

        </div>
        <div class="error" id="lhs_c_piller_image_error" class="text-danger"></div>

    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>RHS A</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="rhs_a_piller_image[]" multiple accept="image/*">
                        {!! getimagesonedit($item->id ?? 0,'RHS A Piller') !!}

        </div>
        <div class="error" id="rhs_a_piller_image_error" class="text-danger"></div>

    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>RHS B</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="rhs_b_piller_image[]" multiple accept="image/*">
                        {!! getimagesonedit($item->id ?? 0,'RHS B Piller') !!}

        </div>
        <div class="error" id="rhs_b_piller_image_error" class="text-danger"></div>

    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>RHS C</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="rhs_c_piller_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'RHS C Panel') !!}

        </div>
        <div class="error" id="rhs_c_piller_image_error" class="text-danger"></div>

    </div>
    <div class="col-md-12">
        <textarea class="form-control" placeholder="comments" name="pillar_comments">{{$item->pillar_comments ?? ''}}</textarea>
    </div>


</div>
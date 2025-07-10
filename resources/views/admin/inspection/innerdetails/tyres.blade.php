<div class="row">
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>LHS Front Tyre </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <input type="text" value="{{$item->tyre_lhs_front_status ?? ''}}"  class="form-control" name="tyre_lhs_front_status" placeholder="4-5 mm">
                    <div class="error" id="tyre_lhs_front_status_error" class="text-danger" required></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="tyre_lhs_front_condition">
                        <option value=""> Work Done/ Current
                            Condition</option>
                            <option value="Average" @if(!empty($item)) @if($item->tyre_lhs_front_condition == 'Average') {{ 'selected' }} @endif @endif>Average (0 TO 30%)
                        </option>
                        <option value="Good" @if(!empty($item)) @if($item->tyre_lhs_front_condition == 'Good') {{ 'selected' }} @endif @endif> Good (40
                            TO 70%)</option>
                        <option value="Very Good" @if(!empty($item)) @if($item->tyre_lhs_front_condition == 'Very Good') {{ 'selected' }} @endif @endif>Very Good (80
                            TO 100%)</option>
                            <option value="Damage" @if(!empty($item)) @if($item->tyre_lhs_front_condition == 'Damage') {{ 'selected' }} @endif @endif>Damage</option>
                    </select>
                    <div class="error" id="tyre_lhs_front_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>RHS Front Tyre </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <input type="text" value="{{$item->tyre_rhs_front_status ?? ''}}" class="form-control" name="tyre_rhs_front_status" placeholder="4-5 mm">
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="tyre_rhs_front_condition">
                    <option value=""> Work Done/ Current
                            Condition</option>
                            <option value="Average" @if(!empty($item)) @if($item->tyre_rhs_front_condition == 'Average') {{ 'selected' }} @endif @endif>Average (0 TO 30%)
                        </option>
                        <option value="Good" @if(!empty($item)) @if($item->tyre_rhs_front_condition == 'Good') {{ 'selected' }} @endif @endif> Good (40
                            TO 70%)</option>
                        <option value="Very Good" @if(!empty($item)) @if($item->tyre_rhs_front_condition == 'Very Good') {{ 'selected' }} @endif @endif>Very Good (80
                            TO 100%)</option>
                            <option value="Damage" @if(!empty($item)) @if($item->tyre_rhs_front_condition == 'Damage') {{ 'selected' }} @endif @endif>Damage</option>

                    </select>
                    <div class="error" id="tyre_rhs_front_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>LHS Rear Tyre </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <input type="text" value="{{$item->tyre_lhs_rear_status ?? ''}}" class="form-control" name="tyre_lhs_rear_status" placeholder="4-5 mm">
                    <div class="error" id="tyre_lhs_rear_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="tyre_lhs_rear_condition">
                    <option value=""> Work Done/ Current
                            Condition</option>
                            <option value="Average" @if(!empty($item)) @if($item->tyre_lhs_rear_condition == 'Average') {{ 'selected' }} @endif @endif>Average (0 TO 30%)
                        </option>
                        <option value="Good" @if(!empty($item)) @if($item->tyre_lhs_rear_condition == 'Good') {{ 'selected' }} @endif @endif> Good (40
                            TO 70%)</option>
                        <option value="Very Good" @if(!empty($item)) @if($item->tyre_lhs_rear_condition == 'Very Good') {{ 'selected' }} @endif @endif>Very Good (80
                            TO 100%)</option>
                            <option value="Damage" @if(!empty($item)) @if($item->tyre_lhs_rear_condition == 'Damage') {{ 'selected' }} @endif @endif>Damage</option>

                    </select>
                    <div class="error" id="tyre_lhs_rear_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>RHS Rear Tyre </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <input type="text"  value="{{$item->tyre_rhs_rear_status ?? ''}}" class="form-control" name="tyre_rhs_rear_status" placeholder="4-5 mm">
                    <div class="error" id="tyre_rhs_rear_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="tyre_rhs_rear_condition">
                        <option value=""> Work Done/ Current
                            Condition</option>
                            <option value="Average" @if(!empty($item)) @if($item->tyre_rhs_rear_condition == 'Average') {{ 'selected' }} @endif @endif>Average (0 TO 30%)
                        </option>
                        <option value="Good" @if(!empty($item)) @if($item->tyre_rhs_rear_condition == 'Good') {{ 'selected' }} @endif @endif> Good (40
                            TO 70%)</option>
                        <option value="Very Good" @if(!empty($item)) @if($item->tyre_rhs_rear_condition == 'Very Good') {{ 'selected' }} @endif @endif>Very Good (80
                            TO 100%)</option>
                            <option value="Damage" @if(!empty($item)) @if($item->tyre_rhs_rear_condition == 'Damage') {{ 'selected' }} @endif @endif>Damage</option>

                    </select>
                    <div class="error" id="tyre_rhs_rear_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Spare Tyre </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <input type="text"   value="{{$item->tyre_spare_status ?? ''}}" class="form-control" name="tyre_spare_status" placeholder="4-5 mm">
                    <div class="error" id="tyre_spare_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="tyre_spare_condition">
                    <option value=""> Work Done/ Current
                            Condition</option>
                        <option value="Average" @if(!empty($item)) @if($item->tyre_spare_condition == 'Average') {{ 'selected' }} @endif @endif>Average (0 TO 30%)
                        </option>
                        <option value="Good" @if(!empty($item)) @if($item->tyre_spare_condition == 'Good') {{ 'selected' }} @endif @endif> Good (40
                            TO 70%)</option>
                        <option value="Very Good" @if(!empty($item)) @if($item->tyre_spare_condition == 'Very Good') {{ 'selected' }} @endif @endif>Very Good (80
                            TO 100%)</option>
                            <option value="Damage" @if(!empty($item)) @if($item->tyre_spare_condition == 'Damage') {{ 'selected' }} @endif @endif>Damage</option>

                    </select>
                    <div class="error" id="tyre_spare_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Grill </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="tyre_grill_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->tyre_grill_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->tyre_grill_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="tyre_grill_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                @php
                    $grillArray = ['Damaged','Missing','Ok'];
                    $grillCondition = [];

                @endphp
                @if(!empty($item))
                     @if($item->tyre_grill_condition !='')
                     @php
                        $grillCondition= ( StrinImplode($item->tyre_grill_condition))
                        @endphp

                     @endif()


                @endif()

                    <select class="form-control" required name="tyre_grill_condition[]" id="choices-multiple-remove-button" multiple>
                    @foreach($grillArray as $grillList)
                    <option value="{{$grillList}}" {{in_array($grillList,$grillCondition) ? 'selected' :''}}>{{ucfirst($grillList)}}</option>

                    @endforeach

                    </select>
                    <div class="error" id="tyre_grill_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="row">
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>LHS Front Tyre Image</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="lhs_front_tyre_image[]" multiple accept="image/*">
                    {!! getimagesonedit($item->id ?? 0,'Upper Cross Memberr') !!}

            {!! getimagesonedit($item->id ?? 0,'LHS Front Tyre') !!}

        </div>
        <div class="error" id="lhs_front_tyre_image_error" class="text-danger"></div>

    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>RHS Front Tyre Image</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="rhs_front_tyre_image[]" multiple accept="image/*">
                    {!! getimagesonedit($item->id ?? 0,'RHS Front Tyre') !!}

        </div>
        <div class="error" id="rhs_front_tyre_image_error" class="text-danger"></div>

    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>LHS Rear Tyre Image</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="lhs_rear_tyre_image[]" multiple accept="image/*">
                    {!! getimagesonedit($item->id ?? 0,'LHS Rear Tyre') !!}

        </div>
        <div class="error" id="lhs_rear_tyre_image_error" class="text-danger"></div>

    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>RHS Rear Tyre Image</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="rhs_rear_tyre_image[]" multiple accept="image/*">
                    {!! getimagesonedit($item->id ?? 0,'RHS Rear Tyre') !!}

        </div>
        <div class="error" id="rhs_rear_tyre_image_error" class="text-danger"></div>

    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>Spare Tyre Image</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="spare_tyre_image[]" multiple accept="image/*">
                    {!! getimagesonedit($item->id ?? 0,'Spare Tyre') !!}

        </div>
        <div class="error" id="spare_tyre_image_error" class="text-danger"></div>

    </div>
    <div class="col-md-4">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>Grill Image</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="grill_image[]" multiple accept="image/*">
                    {!! getimagesonedit($item->id ?? 0,'Grill') !!}

        </div>
        <div class="error" id="grill_image_error" class="text-danger"></div>

    </div>

</div>
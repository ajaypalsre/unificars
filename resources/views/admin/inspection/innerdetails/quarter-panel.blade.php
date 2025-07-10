<div class="row">
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>RHS </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="quarter_panel_rhs_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->quarter_panel_rhs_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->quarter_panel_rhs_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="quarter_panel_rhs_status_error" class="text-danger"></div>
                </div>
                @php
                    $quarterPanelArray = ['scratched','repainted','repaired','Replaced','Faded','Ok','Dented','Rusting'];
                    $lhsquarterPanelArray = [];
                    $rhsquarterPanelArray = [];

                @endphp
                @if(!empty($item))
                     @if($item->quarter_panel_rhs_condition !='')
                     @php
                        $rhsquarterPanelArray= ( StrinImplode($item->quarter_panel_rhs_condition))
                        @endphp

                     @endif()
                     @if($item->quarter_panel_lhs_condition !='')
                     @php
                        $lhsquarterPanelArray= ( StrinImplode($item->quarter_panel_lhs_condition))
                        @endphp

                     @endif()

                @endif()

                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="quarter_panel_rhs_condition[]" id="choices-multiple-remove-button" multiple>
                    @foreach($quarterPanelArray as $quarterList)
                    <option value="{{$quarterList}}" {{in_array($quarterList,$rhsquarterPanelArray) ? 'selected' :''}}>{{ucfirst($quarterList)}}</option>

                    @endforeach

                    </select>
                    <div class="error" id="quarter_panel_rhs_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>LHS </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="quarter_panel_lhs_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->quarter_panel_lhs_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->quarter_panel_lhs_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="quarter_panel_lhs_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="quarter_panel_lhs_condition[]" id="choices-multiple-remove-button" multiple>
                    @foreach($quarterPanelArray as $quarterList)
                    <option value="{{$quarterList}}" {{in_array($quarterList,$lhsquarterPanelArray) ? 'selected' :''}}>{{ucfirst($quarterList)}}</option>

                    @endforeach

                    </select>
                    {!! getimagesonedit($item->id ?? 0,'LHS Quarter Panel') !!}

                    <div class="error" id="quarter_panel_lhs_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">

            <div class= "col-md-6">
                <div class="m-1 alert " style="background-color:#f6f5fb;">
                    <label>RHS Quarter Panel</label>
                    <input type="file" class="form-control my-image-field" placeholder="Step Name" name="rhs_quarter_panel_image[]" multiple accept="image/*">
                    {!! getimagesonedit($item->id ?? 0,'Radiator Support') !!}

                </div>
                <div class="error" id="rhs_quarter_panel_image_error" class="text-danger"></div>

            </div>
            <div class= "col-md-6">

            <div class="m-1 alert " style="background-color:#f6f5fb;">
                <label>LHS Quarter Panel</label>
                <input type="file" class="form-control my-image-field" placeholder="Step Name" name="lhs_quarter_panel_image[]" multiple accept="image/*">
                {!! getimagesonedit($item->id ?? 0,'LHS Quarter Panel') !!}

            </div>
            <div class="error" id="lhs_quarter_panel_image_error" class="text-danger"></div>

         </div>
</div>
<div class="row">
    <div class="col-lg-12 col-12 col-sm-12 col-xm-12">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Subpart</h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="roof_subpart_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->roof_subpart_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->roof_subpart_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="roof_subpart_status_error" class="text-danger"></div>
                </div>
                @php
                    $roofArray = ['scratched','repainted','repaired','Rusted','Faded','Ok','Dented'];
                    $roofArraylist = [];
                @endphp
                @if(!empty($item))
                     @if($item->roof_subpart_condition !='')
                     @php
                        $roofArraylist= ( StrinImplode($item->roof_subpart_condition))
                        @endphp

                     @endif()

                @endif()

                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="roof_subpart_condition[]" id="choices-multiple-remove-button" multiple>
                    @foreach($roofArray as $roofA)
                    <option value="{{$roofA}}" {{in_array($roofA,$roofArraylist) ? 'selected' :''}}>{{ucfirst($roofA)}}</option>
                        </option>
                    @endforeach




                    </select>
                    <div class="error" id="roof_subpart_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>Roof</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="roof_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'Roof') !!}

        </div>
        <div class="error" id="roof_image_error" class="text-danger"></div>

    </div>
</div>
<div class="row">
    <div class="col-lg-12 col-12 col-sm-12 col-xm-12">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>Subpart</h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="boonet_subpart_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->boonet_subpart_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->boonet_subpart_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="boonet_subpart_status_error" class="text-danger"></div>
                </div>
                @php
                    $boonetSubpartArrray = ['scratched','repainted','repaired','Replaced','Rusting','Faded','Ok','Damaged','Dented'];
                    $boonetSubpartCondition = [];
                @endphp
                @if(!empty($item))
                     @if($item->boonet_subpart_condition !='')
                     @php
                        $boonetSubpartCondition= ( StrinImplode($item->boonet_subpart_condition))
                        @endphp

                     @endif()

                @endif()
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="boonet_subpart_condition[]" id="choices-multiple-remove-button" multiple>
                    @foreach($boonetSubpartArrray as $BonnetList)
                    <option value="{{$BonnetList}}" {{in_array($BonnetList,$boonetSubpartCondition) ? 'selected' :''}}>{{ucfirst($BonnetList)}}</option>

                    @endforeach




                    </select>
                    <div class="error" id="boonet_subpart_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>Choose Image</label>
            <input type="file" class='form-control my-image-field' placeholder="Step Name" name="bonnet_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'Bonet Hood') !!}

            <div class="error" id="bonnet_image_error" class="text-danger"></div>

        </div>
    </div>
</div>
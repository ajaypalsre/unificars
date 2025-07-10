<div class="row">
@php
    $firewallArray = ['Damaged','Rusting','Repaired','Ok'];
    $firewallCondtion = [];

    @endphp
    @if(!empty($item))
    @if($item->firewall_condition !='')
    @php
    $firewallCondtion= ( StrinImplode($item->firewall_condition))
    @endphp

    @endif()

    @endif()
    <div class="col-md-12">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="firewall_status">
                        <option value="">Status </option>
                        <option value="ok" @if(!empty($item)) @if($item->firewall_status == 'ok') {{ 'selected' }} @endif @endif>Ok </option>
                        <option value="notok" @if(!empty($item)) @if($item->firewall_status == 'notok') {{ 'selected' }} @endif @endif>Not Ok</option>
                    </select>
                    <div class="error" id="firewall_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="firewall_condition[]" id="choices-multiple-remove-button" multiple>
                    @foreach($firewallArray as $firewallListing)
                    <option value="{{$firewallListing}}" {{in_array($firewallListing,$firewallCondtion) ? 'selected' :''}}>{{ucfirst($firewallListing)}}</option>

                    @endforeach
                    </select>
                    <div class="error" id="firewall_condition_error" class="text-danger"></div>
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
            <label>Firewall Image</label>
            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="firewall_image[]" multiple accept="image/*">
            {!! getimagesonedit($item->id ?? 0,'Firewall') !!}

        </div>
        <div class="error" id="firewall_image_error" class="text-danger"></div>

    </div>
</div>
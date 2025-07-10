<input type="hidden" name="rowid" value="{{ $item->id }}">

<div class="row">
    <div class="col-lg-12">
        <div class="mb-3">
            <label class="form-label" for="steparrow-gen-info-email-input">Category Name</label>
            <input type="text" class="form-control" name="category_name" value="{{ $item->category_name ?? '' }}">
            <div class="error" id="category_name_error2"></div>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="mb-3">
            <label class="form-label" for="steparrow-gen-info-email-input">Category Name</label>
            <input type="file" class="form-control" id="icon" name="icon">
            @if(!empty($item->icon)) 
            <img src="{{ asset('uploads/category/'.$item->icon) }}" style="width: 120px;">
            @endif
        </div>
    </div>

    <div class="col-lg-12">
        <div class="mb-3">
            <label class="form-label" for="steparrow-gen-info-email-input">Location</label>
            <select class="form-control mb-3" name="location">
                <option value="">Select location</option>
                @foreach($locations as $location)
                <option value="{{$location->id}}" @php if(!empty($item->locationId)) { if($item->locationId == $location->id) { echo 'selected'; } } @endphp >{{$location->location_name}}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>
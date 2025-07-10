<input type="hidden" class="form-control" name="rowid" value="{{ $id }}">
<input type="hidden" class="form-control" name="table" value="{{ $table }}">

<div class="row">
    <div class="col-lg-12 mb-3">
        <div class="">
            <label for="teammembersName" class="form-label">Refurbished Price</label>
            <input type="number" class="form-control" value="{{ $refurbished_price }}" name="refurbished_price" id="refurbished_price" placeholder="Enter Refurbished Price">
        </div>
        <div class="">
            <label for="teammembersName" class="form-label">Set Selling Price</label>
            <input type="number" class="form-control" value="{{ $website }}" name="website_price" id="website_price" placeholder="Enter Selling Price">
        </div>

        <div class="">
            <label for="teammembersName" class="form-label">Mark as Featured Car</label></br>
            <input type="checkbox" style="margin: 10px;scale: 1.9;"  value="1" @if($featured == 1) {{'checked'}} @endif()  name="featured" id="featured" placeholder="Enter Selling Price">
        </div>
        <div class="error" id="featured_error"></div>
    </div>
   
</div>
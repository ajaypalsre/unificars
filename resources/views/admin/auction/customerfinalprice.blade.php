@extends('admin.layout')

@section('content')
<div class="card ">
    <div class="card-body">
        <h6>Customer Price To Be Offer</h6>
        <span class="badge bg-info">Last Offer Price : ₹ {{$leadinfo->finalpriceoffer ?? ''}} </span>
        <span class="badge bg-dark">Last Offer Price Date : {{$leadinfo->customer_offer_date ?? ''}} </span>
        <a href="{{url('admin/chats/'.$leadinfo->id)}}"><img src ="{{asset('WhatsApp_icon.png.webp')}}" style="width: 45px;"></a> 

    </div>



    <div class="row p-4">
        <div class="col-md-6">
            <div>
                <label for="basiInput" class="form-label">Enter Customer Offer price</label>
                <input type="number" class="form-control" placeholder="Enter Customer Offer price" id="basiInput" name="customer_offer_price">

                <input type="hidden" name="lead_id" value="{{$leadinfo->id}}" id="leadid">
                <div class="text-danger" id="customerOfferPriceError"></div>
            </div>
        </div>
        <div class="col-md-6 mt-3">
            <div>
                <button type="submit" class="btn btn-primary" id="submitButton">Submit</button>
            </div>
        </div>
    </div>

    <div class="card-body">

        <table id="examplesss" class="table table-bordered dt-responsive nowrap table-striped align-middle">

            <thead>

                <tr>

                    <th data-ordering="false">S.no.</th>
                    <th data-ordering="false">Released By</th>

                    <th data-ordering="false">Last Offer Price</th>
                    <th data-ordering="false">Date</th>

                </tr>

            </thead>

            <tbody>
                @if(!empty($previousprice))

                @foreach($previousprice as $key=> $list)
                <tr>
                    <td>{{++$key}}</td>
                    <td>
                        @php

                        $assigned = DB::table('users')->where('id',$list->add_by)->first();

                        @endphp

                        {{$assigned->name ?? ''}}



                    </td>
                    <td>{{$list->finalpriceoffer ?? ''}}</td>
                    <td>{{$list->customer_offer_date ?? ''}}</td>
                </tr>



                @endforeach()
                @endif()



            </tbody>

        </table>


    </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#submitButton').click(function(e) {
            e.preventDefault();

            let customerOfferPrice = $('#basiInput').val();
            let lead_id = $('#leadid').val();
            $('#customerOfferPriceError').text(''); // Clear previous errors

            $.ajax({
                url: '{{ route("customerpriceoffer") }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    customer_offer_price: customerOfferPrice,
                    lead_id: lead_id
                },
                success: function(response) {

                    alert('Offer submitted successfully!');
                    window.location.href = window.location.href;
                },
                error: function(response) {
                    if (response.status === 422) {
                        // Handle validation errors
                        var errors = response.responseJSON.errors;

                        $('#customerOfferPriceError').text(errors.customer_offer_price);

                    } else {
                        alert('Failed to submit offer. Please try again.');
                    }
                }
            });
        });
    });
</script>
@endsection()
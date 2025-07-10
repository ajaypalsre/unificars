@extends('admin.layout')

@section('content')

@push('live-auction')
<script type="text/javascript" src="{{ URL::asset ('admin/js/live-auction.js') }}"></script>
@endpush()

<div class="card p-2">
    
<div class="row">
    <center>
        <h4 class="card-title mb-0 flex-grow-1">OCB List</h4>
    </center>
    <form id="dateForm">
        <div class="row">
            <div class="col-md-6">
                @csrf <!-- Laravel Blade directive to include CSRF token -->
                <div class="form-group">
                    <label for="fromDate">From</label>
                    <input type="date" class="form-control" id="fromDate" name="fromDate" required>
                </div>
            </div>
            <div class="col-md-6" style="margin-top: 19px;">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </div>
    </form>
</div>



<div class="mt-5" id="showdatable" >

    <!--end col-->
    <div class="row">

    @if(!empty($auction) )
    @foreach($auction as $key=>$listings)

    <div class="col-xxl-3 col-lg-4 col-md-6 product-item upto-30">
        <div class="card explore-box card-animate">
            <div class="rounded overflow-hidden p-2">

                <div class="position-relative">
                    @php
                    $inspected_image = DB::table('inspect_details')
                    ->where('lead_id', $listings->lead_id)
                    ->first('id');

                    $mainimage = DB::table('inspected_images')
                    ->where('inspect_detail_id', $inspected_image->id)
                    ->where('title', 'Front Main')
                    ->limit(1)
                    ->get();
                    @endphp









                    @if(count($mainimage) >0)


                    @if (strpos($mainimage[0]->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false)
                    @php

                    $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $mainimage[0]->image);


                    @endphp
                    <img src="{{$url}}" alt="" style="width:400px;  object-fit: contain; height:400px;">


                    @else
                    <img src="{{asset('uploads/inpectedImages/'.$mainimage[0]->image)}}" alt="" style="width:100%;  object-fit: contain; height:400px;">

                    @endif







                    @else()
                    <img src="https://img.themesbrand.com/velzon/images/img-1.gif" alt="" style="position: absolute">
                    @endif()

                    @if(!empty($listings->winner))
                    <img src="{{ asset('images/winner.png') }}" alt="" style="position: absolute; top: 25px; width: 60%; left: 18%;">
                    @endif
                </div>

                @if(!empty($listings->id))
                <div class="row mt-2">
                    <div class="col-md-6" >
                        <b>Closure Amount:</b> ₹{{ number_format($listings->closure_amount,2) }}/-
                    </div>
                    <div class="col-md-6" >
                        Ocb Start Date: </br> <b> {{ $listings->ocb_send_date ?? ''}} </b>
                    </div>
                </div>

                @endif

            </div>
            <div class="card-body">
                <h6 class="fs-16 mb-3">
                    <a href="{{url('admin/live-auction/'.strtolower($listings->auction_id ?? 0))}}">{{$listings->brand ?? ''}} {{$listings->model ?? ''}}</a>
                </h6>
                <div>
                    <span class="text-muted float-end">{{$listings->engine_type ?? ''}} {{$listings->colour ?? ''}}</span>
                    <span class="text-muted">{{$listings->km_driven ?? ''}}</span>
                    <span class="text-muted">{{$listings->unique_id ?? ''}}</span>
                </div>
            </div>
        </div>
    </div>

    @endforeach()
    @endif()

    </div>

    <!--end col-->
</div>



<div class="modal fade zoomIn" id="openpopup" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-soft-info p-3">
                <h3>Add Closure Amount for <span id="ocbauction_idname"></span></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="btn-close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" id="sendtoocb">
                    @csrf()
                    <input type="hidden" name="auction_id" id="ocbauction_id">

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-4">
                                <label for="formFile" class="form-label">Closure Amount</label>
                                <input type="text" class="form-control" id="closure_amount" name="closure_amount">
                            </div>
                            <div class="error" id="closure_amount_editor"></div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                        <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn w-sm btn-success">Send to OCB</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>




<!--end row-->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>
<script>
    @if(!empty($auction))
    @foreach($auction as $keys => $setintervers)
    $(document).ready(function() {
        $(window).load(function() {
            TimeStamp("{{$keys}}",
                "{{date('M d,Y',strtotime($setintervers->auction[0]->start_date ?? '')) }} {{$setintervers->auction[0]->start_time ?? ''}}",
                "{{date('M d,Y',strtotime($setintervers->auction[0]->start_date ?? '')) }} {{$setintervers->auction[0]->end_time ?? ''}}"
            );
        });
    });
    @endforeach()
    @endif()
</script>

<script>
    function changepopupvalue(id, name) {
        $("#ocbauction_id").val(id);
        $("#ocbauction_idname").html(name);
    }



    $(document).ready(function() {
        $("#sendtoocb").on('submit', (function(e) {
            e.preventDefault();
            err = 0;
            var formData = new FormData(this);
            formData.append('action', "enqdet");

            $.ajax({
                url: "{{ url('admin/liveauction/sendtoocb') }}",
                type: "POST",
                data: formData,
                contentType: false,
                cache: false,
                processData: false,
                beforeSend: function() {
                    $("#editdetailsbtn").attr('disabled', true);
                },
                success: function(response) {
                    if (response.status == true) {
                        setTimeout(function() {
                            window.location.reload();
                        }, 1500)
                    }
                }
            });
        }));
    });
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    // Set CSRF token in AJAX header
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('#dateForm').on('submit', function(event){
        $('#showdatable').html('please wait .......');
        event.preventDefault(); // Prevent the default form submission

        var formData = new FormData(this); // Create FormData object with form data

        $.ajax({
            url: "{{ route('datewiseocb') }}", // Replace with your route URL
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                $('#showdatable').html(response);
                // Handle the response from the server
                // You can update the UI with the response data here
            },
            error: function(xhr, status, error) {
                // Handle any errors that occur during the request
                console.error(error);
            }
        });
    });
});
</script>
@endsection()
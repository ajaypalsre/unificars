@extends('admin.layout')

@section('content')

@push('live-auction')
<script type="text/javascript" src="{{ URL::asset('admin/js/live-auction.js') }}"></script>
@endpush()
<meta name="csrf-token" content="{{ csrf_token() }}" />

<!-- start page title -->

<!-- end page title -->


<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center flex-wrap gap-2">

                    <div class="flex-shrink-0">
                        <div class="hstack text-nowrap gap-2">

                            <a href="{{ url('admin/live-auctions') }}" class="btn btn-soft-success " @if ($ending==1) style="
                            background: green;
                            color: white;
                        " @endif()>All
                                Auctions</a>


                            <a href="{{ url('admin/live-auctions/today-auction') }}" class="btn btn-soft-success " @if ($ending==6) style="
                                        background: green;
                                        color: white;
                                    " @endif()>Today
                                Auctions</a>
                            <a href="{{ url('admin/live-auctions/ending-soon') }}" class="btn btn-soft-success" @if ($ending==2) style="
                            background: green;
                            color: white;
                        " @endif()>Ending
                                Soon</a>
                            <a href="{{ url('admin/live-auctions/recent-bids') }}" @if ($ending==3) style=" background: green;color: white;" @endif() class="btn btn-soft-success">Latest Bids</a>
                            <a href="{{ url('admin/live-auctions/ended-auctions') }}" @if ($ending==4) style="background: green;color: white;" @endif() class="btn btn-soft-success">Auction Ended</a>



                            <a href="{{ url('admin/live-auctions/my-dealers-bids') }}" @if ($ending==5) style="background: green;color: white;" @endif() class="btn btn-soft-success">My Dealers Bid</a>







                            <input type="text" onkeyup="searchauction(this.value)" class="form-control" placeholder="Search Auction">

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="row" id="showliveauctionssearchbar">



        <!--end col-->

        @if (!empty($auction))
        @foreach ($auction as $key => $listings)
        <div class="col-xxl-4 col-lg-4 col-md-6 product-item upto-30">
            <div class="card ">
                <div class="rounded  p-2">

                    <div class="">
                        <a href="{{ url('admin/live-auction/' . strtolower($listings->auction[0]->auction_id ?? 0)) }}">

                            @php
                            $inspected_image = DB::table('inspect_details')
                            ->where('lead_id', $listings->id)
                            ->first('id');

                            $mainimage = DB::table('inspected_images')
                            ->where('inspect_detail_id', $inspected_image->id)
                            ->where('title', 'Front Main')
                            ->get();
                            @endphp
                            @if (count($mainimage) > 0)

                            @if (strpos($mainimage[0]->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false)
                            @php

                            $url = $mainimage[0]->image;


                            @endphp

                            @else
                            @php

                            $url = asset('uploads/inpectedImages/' . $mainimage[0]->image);


                            @endphp

                            @php


                            @endphp


                            @endif()
                            <img src="{{$url }}" style=" width: 100%; object-fit: contain; " alt="" class="card-img-top explore-img">
                            @else()
                            <img src="https://img.themesbrand.com/velzon/images/img-1.gif" alt="" style="position: absolute">
                            @endif()

                            @if (!empty($listings->auction))
                            @if (!empty($listings->auction[0]->winner))
                            <img src="{{ asset('images/winner.png') }}" alt="" style="position: absolute; top: 25px; width: 60%; left: 18%;">
                            @endif
                            @endif
                        </a>
                    </div>
                    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel" style="width:600px !important; ">




                    </div>

                    @php
                    $totalbids = DB::table('bid_amounts')
                    ->where('auction_id', $listings->auction[0]->id)
                    ->count();

                    @endphp
                    <div class="alert alert-info text-center">Total Bids : {{ $totalbids ?? 0 }} <a href="javascript:void(0)" onclick="gettotalbids('{{ $listings->auction[0]->id }}')" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">View</a></div>


                    <div class="discount-time text-center mt-2 ">
                        <p class="text-success" id="changestatus{{ $key }}">Time Remaining to start
                            auction</p>
                        <div class="showstatus{{ $key }} row  text-center">

                            <div class="col-lg-3 col-sm-6">
                                <div class="p-2 border border-dashed rounded text-center">
                                    <div>
                                        <p class="text-muted fw-medium mb-1">D :</p>
                                        <h5 class="fs-17 text-success mb-0" id="showdays{{ $key }}">
                                        </h5>
                                    </div>
                                </div>
                            </div>
                            <!-- end col -->
                            <div class="col-lg-3 col-sm-6">
                                <div class="p-2 border border-dashed rounded text-center">
                                    <div>
                                        <p class="text-muted fw-medium mb-1">H</p>
                                        <h5 class="fs-17 mb-0  text-success " id="showhours{{ $key }}"></h5>
                                    </div>
                                </div>
                            </div>
                            <!-- end col -->
                            <div class="col-lg-3 col-sm-6">
                                <div class="p-2 border border-dashed rounded text-center">
                                    <div>
                                        <p class="text-muted fw-medium mb-1">M</p>
                                        <h5 class="fs-17 mb-0  text-success " id="showminutes{{ $key }}"></h5>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6">
                                <div class="p-2 border border-dashed rounded text-center">
                                    <div>
                                        <p class="text-muted fw-medium mb-1">S</p>
                                        <h5 class="fs-17 mb-0  text-success " id="showseconds{{ $key }}"></h5>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    @if (!empty($listings->auction))
                    @if (!empty($listings->auction[0]->id))
                    @if (empty($listings->auction[0]->winner))
                    <div class="row mt-2">

                        @if(getlogindetail('role')=='admin' || getlogindetail('role')=='subadmin' ||
                        getlogindetail('role')=='Operation Manager' || getlogindetail('role')=='Manager' ||

                        getlogindetail('role')=='Price Discovery' || getlogindetail('role')=='Quality Check' )
                        <div class="col-md-12" style="text-align:center">
                            <button class="btn btn-sm btn-success" data-bs-target="#openpopup" data-bs-toggle="modal" onclick="changepopupvalue('{{ $listings->auction[0]->id }}', '{{ $listings->auction[0]->auction_id }}')">Send
                                Auction to OCB</button>
                        </div>

                        @endif()
                    </div>
                    @endif

                    <div class="row mt-3">
                        <div class="col-md-4">
                            <b>TP Amount:</b>
                            ₹{{ number_format($listings->vahan[0]->pd_tcp, 2) }}/-
                        </div>
                        <div class="col-md-4">
                            <b>FMV Amount:</b>
                            ₹{{ number_format($listings->auction[0]->fmv_amount, 2) }}/-
                        </div>
                        <div class="col-md-4" style="text-align:right">
                            <b>Ancher Amount:</b>
                            ₹{{ number_format($listings->auction[0]->ancheramount, 2) }}/-
                        </div>
                    </div>
                    @endif
                    @endif

                </div>
                <div class="card-body">
                    <h6 class="fs-16 mb-3">
                        <a href="{{ url('admin/live-auction/' . strtolower($listings->auction[0]->auction_id ?? 0)) }}">{{ $listings->brand ?? '' }}
                            {{ $listings->model ?? '' }} </a>
                    </h6>

                    <div>
                        <span class="text-muted float-end">Auction Id :
                            ({{ $listings->auction[0]->auction_id ?? '' }})</span>
                        <span class="text-muted">Lead Id : ({{ $listings->unique_id ?? '' }})</span>
                    </div>
                    <div>
                        <span class="text-muted float-end">{{ $listings->engine_type ?? '' }}
                            {{ $listings->colour ?? '' }}</span>
                        <span class="text-muted">{{ $listings->km_driven ?? '' }}</span>
                    </div>
                </div>
            </div>
        </div>
        @endforeach()
        @endif()


        {{ $auction->links() }}

        <!--end col-->
    </div>



    <div class="modal fade zoomIn" id="openpopup" tabindex="-1" aria-hidden="true" style="        top : -424px !important;">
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
                            <button type="submit" class="btn w-sm btn-success" id="ocbtn">Send to OCB</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="openpopup12" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="        top : -524px !important;">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    ...
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Save changes</button>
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
                TimeStamp("{{ $keys }}",
                    "{{ date('M d,Y', strtotime($setintervers->auction[0]->start_date ?? '')) }} {{ $setintervers->auction[0]->start_time ?? '' }}",
                    "{{ date('M d,Y', strtotime($setintervers->auction[0]->start_date ?? '')) }} {{ $setintervers->auction[0]->end_time ?? '' }}"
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

        function searchauction(value) {
            $.ajax({
                url: "{{ url('admin/searchauction') }}",
                type: "POST",
                data: {
                    "_token": "{{ csrf_token() }}",
                    value: value
                },

                success: function(response) {
                    // alert(response);
                    $('#showliveauctionssearchbar').html(response);

                }
            });
        }

        function changepopupvalue12(value) {
            $.ajax({
                url: "{{ url('admin/getauctionbids') }}",
                type: "POST",
                data: {
                    "_token": "{{ csrf_token() }}",
                    value: value
                },

                success: function(response) {

                }
            });
        }



        $(document).ready(function() {
            $("#sendtoocb").on('submit', (function(e) {
                $('#ocbtn').html("Please wait .....");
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
                        $('#ocbtn').html("Send to ocb");

                        if (response.status == true) {
                            setTimeout(function() {
                                window.location.reload();
                            }, 1500)
                        }
                    }
                });
            }));
        });

        function gettotalbids(leadid) {

            $.ajax({
                url: "{{ url('admin/getauctionbids') }}",
                type: 'post',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    id: leadid,
                },
                success: function(result) {
                    $("#offcanvasRight").html(result);
                }
            })
        }
    </script>

    @endsection()
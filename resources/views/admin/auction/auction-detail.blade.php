@extends('admin.layout')

@section('content')
<style>
    .home-demo .item {
        background: #ff3f4d;
    }

    tr {
        border-width: initial !important;
    }

    .home-demo h2 {
        color: #FFF;
        text-align: center;
        padding: 5rem 0;
        margin: 0;
        font-style: italic;
        font-weight: 300;
    }

    th {
        font-weight: 700;
        text-align: left;
        color: #272838;
        border-bottom: 2px solid #EB9486;
        position: sticky;
        top: 0;
        background-color: #F9F8F8;
        padding: 0.75rem;
        font-size: 0.9375rem;
    }

    td {
        color: #7E7F9A;
        padding: 0.75rem;
        font-size: 0.9375rem;
    }

    #custom-progress-bar .nav-item {
        width: auto;
    }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
<meta name="csrf-token" content="{{ csrf_token() }}">

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script>
    $(window).on("load", function() {
        gethighestbideverysecond("{{$info->id}}");
    });
    var intervalId = window.setInterval(function() {
        gethighestbideverysecond("{{$info->id}}")
    }, 20000);
</script>

<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Product Details</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Ecommerce</a></li>
                    <li class="breadcrumb-item active">Product Details</li>
                </ol>
            </div>

        </div>
    </div>
</div>
<!-- end page title -->

<div class="row">
    <div class="card">
        <div class="card-header">
            @if(getlogindetail('role')=='admin'|| getlogindetail('role')=='subadmin' )

            <h2><b class="text-info">CURRENT MARGIN ON THIS DEAL </b> </h2>

            <form id="settlementamountform" method="post">
                @csrf()
                <div class="row mb-2">

                    <!-- <div class="col-md-3">

                        <input type="text" class="form-control" onkeyup="setmargin(this.value)" onkeydown="setmargin(this.value)" value="{{$info->settlement_amout??''}}" name="amount" required placeholder="Enter Settlment Amount" width="10px">


                    </div> -->
                    <div class="col-md-3">
                        <input type="hidden" name="auction_id" value="{{$info->id}}">

                        <input type="number" id="marginid" class="form-control p-2" value="0" name="magin" required placeholder="Margin" width="10px">

                    </div>
                    <div class="col-md-3">
                        <div id="settlementamountmessage"></div>

                        <button type="submit" class="btn btn-primary ">Submit</button>

                    </div>

                    <div class="col-md-6">
                        <!-- Success Alert -->
                        <div class="alert alert-success alert-dismissible bg-success  text-white alert-label-icon fade show material-shadow" role="alert">
                            <i class="ri-notification-off-line label-icon"></i>CUSTOMER PRICE <strong> ₹ <span id="customerprice"></span> </strong>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>

                </div>
            </form>
            @endif()

        </div>
    </div>
</div>
<div class="col-md-12">
    <div class="row">
        @if(!empty($deals))
        @if($deals->status == 2)
        <div class="alert alert-danger">Customer Expected Price :
            <b>₹ {{ $customer_price}}</b> <span> So please make bid higher </span>
        </div>
        @endif()
        @else
        @endif()
    </div>

</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row gx-lg-5">
                    <div class="col-xl-4 col-md-8 mx-auto">
                        <div class="home-demo">
                            <h3>Car Image</h3>
                            <div class="owl-carousel owl-theme">
                                @foreach($carimages as $image)
                                <div>

                                    @if (strpos($image->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false)
                                    @php
                                    $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $image->image);
                                    @endphp

                                    @else
                                    @php
                                    $url = asset('uploads/inpectedImages/' . $image->image);
                                    @endphp
                                    @endif

                                    <img src="{{$url}}" style="width:100%; height:250px;object-fit:contain;" alt="">
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- end col -->

                    <div class="col-xl-8">
                        <div class="mt-xl-0 mt-5">
                            <div class="d-flex">
                                <div class="flex-grow-1">
                                    <h4>{{ ucfirst($lead->colour) }} {{ ucfirst($lead->brand) }}
                                        {{ ucfirst($lead->model) }}<span class="text-warning"> ( {{$lead->unique_id ?? ''}}) </span>
                                    </h4>
                                    ( <span class="text-warning">Auction Id : {{$lead->unique_id ?? ''}}</span>)
                                    <div class="hstack gap-3 flex-wrap">
                                        <div class="text-muted">Kilometer Driven : <span class="text-body fw-medium">{{ ucfirst($lead->km_driven) }}</span></div>
                                        <div class="vr"></div>
                                        <div class="text-muted">Ownership : <span class="text-body fw-medium">{{ ucfirst($lead->ownership) ?? '' }}</span></div>
                                    </div>
                                </div>
                            </div>

                            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel"></div>



                            <div class="row mt-4">
                                <div class="col-lg-3 col-sm-6">
                                    <div class="p-2 border border-dashed rounded">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-2">
                                                <div class="avatar-title rounded bg-transparent text-success fs-24">
                                                    <i class="ri-money-dollar-circle-fill"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1">
                                                <p class="text-muted mb-1">Highest Bid:</p>

                                                <a id="hrefelement">
                                                    <h5 class="mb-0" id="showauctionvalue"> </h5>
                                                </a>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end col -->
                                <div class="col-lg-3 col-sm-6">
                                    <div class="p-2 border border-dashed rounded">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-2">
                                                <div class="avatar-title rounded bg-transparent text-success fs-24">
                                                    <i class="ri-file-copy-2-fill"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1">
                                                <p class="text-muted mb-1">FMV :</p>
                                                <h5 class="mb-0">{{$info->fmv_amount}}</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end col -->
                                <div class="col-lg-3 col-sm-6">
                                    <div class="p-2 border border-dashed rounded">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-2">
                                                <div class="avatar-title rounded bg-transparent text-success fs-24">
                                                    <i class="ri-stack-fill"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1">
                                                <p class="text-muted mb-1">Anchor Amount :</p>
                                                <h5 class="mb-0">{{$info->ancheramount}}</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-sm-6">
                                    <div class="p-2 border border-dashed rounded">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-2">
                                                <div class="avatar-title rounded bg-transparent text-success fs-24">
                                                    <i class="ri-stack-fill"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1">
                                                <p class="text-muted mb-1">Final Negotitate Amount :</p>
                                                <h5 class="mb-0">{{$info->winner_amount ?? ''}}</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="product-content mt-5">
                                <h5 class="fs-14 mb-3">Current Status :
                                    <b>
                                        @if($info->status == '1')
                                        In Negotiation
                                        @elseif($info->status == '2')
                                        In Procured
                                        @elseif($info->status == '3')
                                        RC Transfer
                                        @endif
                                    </b>
                                </h5>
                            </div>

                            @if($info->status == '1')

                            <button class="btn btn-sm btn-success" data-bs-target="#openpopup" data-bs-toggle="modal">Generate token regards this auction</button>

                            <div class="modal fade zoomIn" id="openpopup" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header bg-soft-info p-3">
                                            <h3>Are you sure or want to change amount in negotiation</h3>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="btn-close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="POST" id="amountchangeinnegotiation">
                                                @csrf()
                                                <input type="hidden" name="auction_id" value="{{ $info->id }}">

                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <div class="mb-4">
                                                            <label for="formFile" class="form-label">Final Amount</label>
                                                            <input type="text" class="form-control" id="winner_amount" name="winner_amount" value="{{ $info->winner_amount }}">
                                                        </div>
                                                        <div class="error" id="winner_amount_error"></div>
                                                    </div>
                                                </div>

                                                <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                                                    <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Close</button>
                                                    <button type="submit" class="btn w-sm btn-success">Generate Token</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            @elseif($info->status == '2')

                            <div class="card bg-primary">
                                <div class="card-body p-0">
                                    <div class="row align-items-end">
                                        <div class="col-sm-8">
                                            <div class="p-3">
                                                <p class="fs-16 lh-base text-white">User have to pay the <span class="fw-semibold">Token Amount</span> <i class="mdi mdi-arrow-right"></i></p>
                                                <h3 class="mt-3 text-white">
                                                    <b>Maximum Bid Amount:</b> {{ number_format($info->winner_amount,2) }}
                                                    <br>
                                                    <b>Token Amount: </b> 10% of {{ number_format($info->winner_amount,2 )}} = {{ number_format(($info->winner_amount/10),2) }}
                                                </h3>
                                                <br>
                                                <a onclick=" updatestatus('{{ $info->id}}','3')" class="btn btn-success btn-sm">If paid, then click here for RC Transfer</a>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="px-3">
                                                <img src="{{ asset('images/user-illustarator-1.png') }}" class="img-fluid" alt="">
                                            </div>
                                        </div>
                                    </div>
                                </div> <!-- end card-body-->
                            </div>

                            @elseif($info->status == '3')

                            @if(!empty($info->rc_image))
                            <img src="{{ asset('uploads/rcimages/'.$info->rc_image) }}" width="50%">
                            <br><br>
                            <a onclick="updatestatus('{{ $info->id}}','4')" class="btn btn-success btn-sm">RC Uploaded, Check and click here to Verify if amount totally paid</a>
                            @endif
                            @endif


                            <div class="product-content mt-5">
                                <h5 class="fs-14 mb-3">Auction Information :</h5>
                                <button class="btn btn-success mt-1 btn-sm" id="tab4css" onclick="tab4()">Bid History</button>
                                @if( getlogindetail('role')=='admin' || getlogindetail('role')=='subadmin' || getlogindetail('role')=='Manager' || getlogindetail('role')=='Operation Manager' || getlogindetail('role')=='Drm Manager' )

                                <button class="btn btn-success mt-1 btn-sm" id="tab1css" onclick="tab1()">Winner History</button>

                                @endif()
                                <button class="btn btn-success mt-1 btn-sm" id="tab2css" onclick="tab2()">Status Management</button>

                                @if(getlogindetail('role')=='admin' || getlogindetail('role')=='subadmin' || getlogindetail('role') =='Manager' || getlogindetail('role')=='Quality Check' || getlogindetail('role')=='Price Discovery' || getlogindetail('role')=='Drm Manager' )
                                <a href="{{url('/admin/status/reauction/'.$lead->id)}}" class="btn btn-success mt-1 btn-sm">Re Auction</a>

                                @endif()
                                <button class="btn btn-success mt-1 btn-sm" id="tab3css" onclick="tab78()">Your Dealer Involvement</button>
                                @if(getlogindetail('role')=='admin' || getlogindetail('role')=='subadmin'  )
                                <button class="btn btn-success mt-1 btn-sm" id="tab3css" onclick="tab79()">All Dealer Recordings</button>

                                @endif
                                @if(getlogindetail('role')=='admin' || getlogindetail('role')=='subadmin'|| getlogindetail('role')=='Drm'  || getlogindetail('role')=='Drm Manager' )

                                <a href="{{url('/admin/carsettlement/'.$info->id)}}" class="btn btn-success btn-sm" id="tab3css" onclick="tab79()">Car Settlement</a>

                                @endif()
                                @if(getlogindetail('role')=='admin' || getlogindetail('role')=='subadmin' || getlogindetail('role')=='Retail Associate' || getlogindetail('role')=='Manager'  )

                                <a href="{{url('/admin/realeasecustomerprice/'.$info->lead_id)}}" class="btn btn-success btn-sm" id="tab3css" onclick="tab79()">Release Customer Price</a>

                                @endif()






                                <div class="mt-3">
                                    <div id="tab4" style="display: none;">
                                        <div class="row">
                                            <div class="col-xxl-12">
                                                <div class="card">
                                                    <div class="card-header align-items-center d-flex">
                                                        <h4 class="card-title mb-0 flex-grow-1">Bid History</h4>
                                                        <div class="flex-shrink-0">
                                                            <!-- <button type="button" class="btn btn-soft-info btn-sm">
                                                                    <i class="ri-file-list-3-line align-bottom"></i> Generate Report
                                                                </button> -->
                                                        </div>
                                                    </div><!-- end card header -->

                                                    <div class="card-body">
                                                        <div class="table-responsive table-card">
                                                            <table class="table table-borderless table-centered align-middle table-nowrap mb-0" style="width:100%">
                                                                <thead class="text-muted table-light">
                                                                    <tr>
                                                                        <th scope="col">ID</th>
                                                                        <th scope="col">Dealer code</th>
                                                                        <th scope="col">Dealer Name</th>
                                                                        <th scope="col">Bid Attempt</th>
                                                                        <th scope="col">Bid Amount</th>
                                                                        <th scope="col">Bid Time</th>
                                                                        @if( getlogindetail('role')=='admin' || getlogindetail('role')=='subadmin' || getlogindetail('role')=='Manager' || getlogindetail('role')=='Operation Manager' )

                                                                        <th scope="col">Action</th>

                                                                        @endif()
                                                                    </tr>
                                                                </thead>
                                                                <tbody>

                                                                    @if (getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin' || getlogindetail('role')=='Manager' || getlogindetail('role')=='Operation Manager')

                                                                    @php

                                                                    $auctionResult = DB::table('bid_amounts')->join('delears', 'delears.id', '=', 'bid_amounts.dealer_id')->where('auction_id', $info->id)->orderby('bid_amounts.id', 'desc')->select('bid_amounts.*','delears.name','delears.contact','delears.dealer_code')->get();

                                                                    @endphp


                                                                    @else

                                                                    @php

                                                                    $auctionResult= DB::table('bid_amounts')
                                                                    ->join('delears', 'delears.id', '=', 'bid_amounts.dealer_id')
                                                                    ->leftJoin('assigndelear', function ($join) {
                                                                    $join->on('assigndelear.delear_id', '=', 'delears.id')
                                                                    ->where('assigndelear.assigned_id', '=', getlogindetail('id')); // Replace $your_assigned_dealer_id with the ID of your assigned dealer
                                                                    })
                                                                    ->select(
                                                                    'bid_amounts.*',
                                                                    'delears.name',
                                                                    'delears.contact',
                                                                    DB::raw("CASE WHEN assigndelear.assigned_id IS NOT NULL THEN delears.dealer_code ELSE 'xxxxx' END AS dealer_code"),
                                                                    DB::raw("CASE WHEN assigndelear.assigned_id IS NOT NULL THEN delears.email ELSE 'xxxxx' END AS email"),
                                                                    DB::raw("CASE WHEN assigndelear.assigned_id IS NOT NULL THEN delears.name ELSE 'xxxxx' END AS name"),
                                                                    DB::raw("CASE WHEN assigndelear.assigned_id IS NOT NULL THEN delears.name_of_dealership ELSE 'xxxxx' END AS name_of_dealership")

                                                                    )
                                                                    ->where('auction_id', $info->id)
                                                                    ->orderBy('bid_amounts.id', 'desc')
                                                                    ->get();

                                                                    @endphp

                                                                    @endif()






                                                                    @if(!empty($auctionResult))
                                                                    @foreach($auctionResult as $key=>$bidhist)
                                                                    <tr>
                                                                        <td> {{++$key}}</td>
                                                                        <td>
                                                                            {{$bidhist->dealer_code ?? ''}}
                                                                        </td>
                                                                        <td>
                                                                            <div class="d-flex align-items-center">
                                                                                <div class="flex-shrink-0 me-2">
                                                                                    <img src="{{asset('admin/images/users/avatar-1.jpg')}}" alt="" class="avatar-xs rounded-circle">
                                                                                </div>

                                                                                <div class="flex-grow-1 link-primary">{{$bidhist->name ?? ''}}</div>

                                                                            </div>
                                                                        </td>
                                                                        <td>{{$bidhist->auction_count ?? ''}}</td>
                                                                        <td>
                                                                            <span class="text-success">{{ number_format($bidhist->auction_amount) ?? ''}}</span>
                                                                        </td>
                                                                        <td>
                                                                            <span class="text-dark">{{ date('Y m-d h-i-s a', strtotime($bidhist->bidtime)) ?? ''}}</span>
                                                                        </td>
                                                                        <td>
                                                                            @if( getlogindetail('role')=='admin' || getlogindetail('role')=='subadmin' || getlogindetail('role')=='Manager' || getlogindetail('role')=='Operation Manager' || getlogindetail('role')=='Price Discovery' )
                                                                            <a href="javascript:void(0)" data-bs-target="#deletepopup" data-bs-toggle="modal" onclick="deletepopup({{ $bidhist->id }},'bid_amounts','delete')" class="btn btn-sm btn-danger">Delete</a>

                                                                            @endif()

                                                                        </td>

                                                                    </tr>
                                                                    @endforeach()
                                                                    @endif()

                                                                </tbody><!-- end tbody -->
                                                            </table><!-- end table -->
                                                        </div>
                                                    </div>
                                                </div> <!-- .card-->
                                            </div> <!-- .col-->

                                            <!-- end col -->
                                        </div>
                                    </div>
                                    <div id="tab1" style="display: none;">
                                        <div class="table-responsive">
                                            @php
                                            $auctionResult = DB::table('auctions')->join('delears', 'delears.id', '=', 'auctions.winner')->where('auctions.id',$info->id)->first();
                                            @endphp

                                            @if(!empty($auctionResult))
                                            <table style="width:100%">
                                                <thead>
                                                    <tr>
                                                        <th>Dealer Code</th>
                                                        <th>Name</th>
                                                        <th>Deleaship Name</th>
                                                        <th>Son Of/Daughter of</th>
                                                        <th>Bid Date and Time</th>
                                                        <th>Winner Amount</th>
                                                        <th>FROM OCB OR BIDDING</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>{{ $auctionResult->dealer_code ?? '' }}</td>
                                                        <td>{{ $auctionResult->name }}</td>
                                                        <td>{{ $auctionResult->name_of_dealership }}</td>
                                                        <td>{{ $auctionResult->son }}</td>
                                                        <td>{{ !empty($auctionResult->winner_date) ? date('Y-m-d h:i:s a', strtotime($auctionResult->winner_date)) : '' }}</td>
                                                        <td>{{ $auctionResult->winner_amount ?? '' }}</td>

                                                        <td>{{$auctionResult->is_ocb ==1 ? 'From OCB' : 'Bidding'}}</td>
                                                    </tr>
                                                </tbody>
                                                <tr class="mt-2">
                                                    <th colspan="3">Permanent Address</th>
                                                </tr>
                                                <tr>
                                                    <td colspan="3">{{ $auctionResult->permanent_address }}, {{ $auctionResult->permanent_pincode }}</td>
                                                </tr>
                                                <tr class="mt-2">
                                                    <th colspan="3">Present Address</th>
                                                </tr>
                                                <tr>
                                                    <td colspan="3">{{ $auctionResult->present_address }}, {{ $auctionResult->present_pincode }}</td>
                                                </tr>
                                                <tr class="mt-2">
                                                    <th>E-mail Address</th>
                                                    <th>Mobile Number</th>
                                                    <th>Alternate Mobile Number</th>
                                                </tr>
                                                <tr>
                                                    <td>{{ $auctionResult->email }}</td>
                                                    <td>{{ $auctionResult->contact }}</td>
                                                    <td>{{ $auctionResult->aleternate_mobile }}</td>

                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                    @endif

                                </div>
                            </div>
                            <div id="tab2" style="display: none;">
                                <div class="step-arrow-nav mb-4">

                                    <ul class="nav nav-pills custom-nav nav-justified" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link done" id="steparrow-gen-info-tab" data-bs-toggle="pill" data-bs-target="#steparrow-gen-info" type="button" role="tab" aria-controls="steparrow-gen-info" aria-selected="true">In Negotiation</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="steparrow-description-info-tab" data-bs-toggle="pill" data-bs-target="#steparrow-description-info" type="button" role="tab" aria-controls="steparrow-description-info" aria-selected="false">Procured</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="pills-experience-tab" data-bs-toggle="pill" data-bs-target="#pills-experience" type="button" role="tab" aria-controls="pills-experience" aria-selected="false">RC Transfer</button>
                                        </li>
                                    </ul>
                                </div>

                                <div class="tab-content">
                                    <div class="tab-pane fade" id="steparrow-gen-info" role="tabpanel" aria-labelledby="steparrow-gen-info-tab">

                                        <!-- <div class="d-flex align-items-start gap-3 mt-4">
                                            <button type="button" class="btn btn-success btn-label right ms-auto nexttab nexttab" data-nexttab="steparrow-description-info-tab"><i class="ri-arrow-right-line label-icon align-middle fs-16 ms-2"></i>Go to more info</button>
                                        </div> -->
                                    </div>
                                    <!-- end tab pane -->

                                    <div class="tab-pane fade show active" id="steparrow-description-info" role="tabpanel" aria-labelledby="steparrow-description-info-tab">

                                        @if($info->status >= 2)
                                        <div class="card bg-primary">
                                            <div class="card-body p-0">
                                                <div class="row align-items-end">
                                                    <div class="col-sm-8">
                                                        <div class="p-3">
                                                            <p class="fs-16 lh-base text-white">User have to pay the <span class="fw-semibold">Token Amount</span> <i class="mdi mdi-arrow-right"></i></p>
                                                            <h3 class="mt-3 text-white">
                                                                @php
                                                                $details = DB::table('bid_amounts')->where('auction_id', $info->id)->max('auction_amount');
                                                                @endphp
                                                                <b>Maximum Bid Amount:</b> {{ number_format($details,0,2) }}
                                                                <br>
                                                                <b>Token Amount: </b> 10% of {{ number_format($details,0,2 )}} = {{ number_format(($details/10),0,2) }}

                                                            </h3>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <div class="px-3">
                                                            <img src="{{ asset('images/user-illustarator-1.png') }}" class="img-fluid" alt="">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> <!-- end card-body-->
                                        </div>
                                        @endif

                                    </div>
                                    <!-- end tab pane -->

                                    <div class="tab-pane fade" id="pills-experience" role="tabpanel">
                                        @if($info->status >= 3)
                                        <img src="{{ asset('uploads/rcimages/'.$info->rc_image) }}" width="50%">
                                        @endif
                                    </div>
                                    <!-- end tab pane -->
                                </div>
                            </div>
                            <div id="tab3" style="display: none;">
                                <div class="table-responsive" style="overflow-y: hidden; overflow-x: hidden;">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <table class="table mb-0">
                                                <tbody>
                                                    <tr>
                                                        <th scope="row" style="width: 200px;">OdoMeter</th>
                                                        <td>----</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">Fuel Type</th>
                                                        <td>{{ $lead->engine_type ?? '' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">Color</th>
                                                        <td>{{ $lead->colour ?? '' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">Ownership</th>
                                                        <td>{{ $lead->ownership ?? '' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">Insurance</th>
                                                        <td>---</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">Insurance Type</th>
                                                        <td>---</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="col-lg-6">
                                            <table class="table mb-0">
                                                <tbody>
                                                    <tr>
                                                        <th scope="row" style="width: 200px;">Registration City</th>
                                                        <td>----</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">Registration Number</th>
                                                        <td>{{ $lead->registration_in ?? '' }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="tab74" style="display: none;">
                                <div class="table-responsive" style="overflow-y: hidden; overflow-x: hidden;">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="card-body">
                                                <div class="table-responsive table-card">
                                                    <table class="table table-borderless table-centered align-middle table-nowrap mb-0" style="width:100%">
                                                        <thead class="text-muted table-light">
                                                            <tr>
                                                                <th scope="col">S.No</th>
                                                                <th scope="col">Dealer code</th>
                                                                <th scope="col">Dealer Name</th>
                                                                <th scope="col">Bid Attempt</th>
                                                                <th scope="col">Bid Amount</th>
                                                                <th scope="col">Bid Time</th>
                                                                <th scope="col">Call Records</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @php
                                                            $auctionResult = DB::table('bid_amounts')
                                                            ->join('delears', 'delears.id', '=', 'bid_amounts.dealer_id')
                                                            ->join('assigndelear', 'assigndelear.delear_id', '=', 'delears.id')
                                                            ->select(
                                                            'bid_amounts.*',
                                                            'delears.name',
                                                            'delears.id as DID',
                                                            'delears.contact',
                                                            'delears.dealer_code',
                                                            'delears.email',
                                                            'delears.name_of_dealership'
                                                            )
                                                            ->where('auction_id', $info->id)
                                                            ->where('assigndelear.assigned_id', getlogindetail('id'))
                                                            ->orderBy('bid_amounts.id', 'desc')
                                                            ->get();
                                                            @endphp
                                                            @if(!empty($auctionResult))
                                                            @foreach($auctionResult as $key=>$bidhist)
                                                            <tr>
                                                                <td> {{++$key}}</td>
                                                                <td>
                                                                    <a href="{{url('admin/dealers/profile/'.$bidhist->DID)}}" class="fw-medium link-primary">{{$bidhist->dealer_code ?? ''}}</a>
                                                                </td>
                                                                <td>
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="flex-shrink-0 me-2">
                                                                            <img src="{{asset('admin/images/users/avatar-1.jpg')}}" alt="" class="avatar-xs rounded-circle">
                                                                        </div>
                                                                        <a href="{{url('admin/dealers/profile/'.$bidhist->DID)}}">
                                                                            <div class="flex-grow-1 link-primary">{{$bidhist->name ?? ''}}</div>
                                                                        </a>
                                                                    </div>
                                                                </td>
                                                                <td>{{$bidhist->auction_count ?? ''}}</td>
                                                                <td>
                                                                    <span class="text-success">{{ number_format($bidhist->auction_amount) ?? ''}}</span>
                                                                </td>
                                                                <td>
                                                                    <span class="text-dark">{{ date('Y m-d h-i-s a', strtotime($bidhist->bidtime)) ?? ''}}</span>
                                                                </td>
                                                                <td>

                                                                    @if(getlogindetail('role')=='admin'|| getlogindetail('role')=='subadmin' || getlogindetail('role')== 'Manager' || getlogindetail('role')== 'Operation Manager' )


                                                                    <a onclick="getcallhistory('{{ $bidhist->contact }}')" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight" class="btn btn-sm btn-info">Call Records</a>

                                                                    @endif()
                                                                </td>


                                                            </tr>
                                                            @endforeach()
                                                            @endif()

                                                        </tbody><!-- end tbody -->
                                                    </table><!-- end table -->

                                                    <hr>
                                                    <h3>Dealers that are not involved</h3>

                                                    <table class="table table-borderless table-centered align-middle table-nowrap mb-0" style="width:100%">
                                                        <thead class="text-muted table-light">
                                                            <tr>
                                                                <th scope="col">S.No</th>
                                                                <th scope="col">Dealer code</th>
                                                                <th scope="col">Dealer Name</th>
                                                                <th scope="col">Call Now</th>
                                                                <th scope="col">Call Records</th>

                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @php


                                                            $notInvolvedDealers = DB::table('delears')
                                                            ->leftJoin('assigndelear', function ($join) use ($info) {
                                                            $join->on('assigndelear.delear_id', '=', 'delears.id')
                                                            ->where('assigndelear.assigned_id', getlogindetail('id'));
                                                            })
                                                            ->select(
                                                            'delears.id as DID',
                                                            'delears.name',
                                                            'delears.contact',
                                                            'delears.dealer_code',
                                                            'delears.email',
                                                            'delears.name_of_dealership'
                                                            )
                                                            ->whereNotExists(function ($query) use ($info) {
                                                            $query->select(DB::raw(1))
                                                            ->from('bid_amounts')
                                                            ->whereRaw('bid_amounts.dealer_id = delears.id')
                                                            ->where('bid_amounts.auction_id', $info->id);
                                                            })
                                                            ->where('assigndelear.assigned_id', getlogindetail('id'))
                                                            ->distinct()
                                                            ->orderBy('delears.id', 'desc') // Order by dealer's ID or any other desired field
                                                            ->get();



                                                            @endphp
                                                            @if(!empty($notInvolvedDealers ))
                                                            @foreach($notInvolvedDealers as $key=>$bidhist)
                                                            <tr>
                                                                <td> {{++$key}}</td>
                                                                <td>
                                                                    <a href="{{url('admin/dealers/profile/'.$bidhist->DID)}}" class="fw-medium link-primary">{{$bidhist->dealer_code ?? ''}}</a>
                                                                </td>
                                                                <td>
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="flex-shrink-0 me-2">
                                                                            <img src="{{asset('admin/images/users/avatar-1.jpg')}}" alt="" class="avatar-xs rounded-circle">
                                                                        </div>
                                                                        <a href="{{url('admin/dealers/profile/'.$bidhist->DID)}}">
                                                                            <div class="flex-grow-1 link-primary">{{$bidhist->name ?? ''}}</div>
                                                                        </a>
                                                                    </div>
                                                                </td>

                                                                <td><button onclick="callnow('{{$bidhist->contact ?? 0}}' ,'{{$bidhist->DID }}')" class="btn btn-primary btn-sm hstackloader{{$bidhist->DID }}">Call Now</button><span id="error{{$bidhist->DID}}"></span></td>

                                                                <td>

                                                                    @if(getlogindetail('role')=='admin'|| getlogindetail('role')=='subadmin' || getlogindetail('role')== 'Manager' || getlogindetail('role')== 'Operation Manager' )

                                                                    <a onclick="getcallhistory('{{$bidhist->contact ?? 0}}')" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight" class="btn btn-sm btn-info">Call Records</a>

                                                                    @endif()
                                                                </td>







                                                            </tr>
                                                            @endforeach()
                                                            @endif()

                                                        </tbody><!-- end tbody -->
                                                    </table><!-- end table -->


                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>



                            <div id="tab79" style="display: none;">
                                <div class="table-responsive" style="overflow-y: hidden; overflow-x: hidden;">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="card-body">
                                                <div class="table-responsive table-card">
                                                    <table class="table table-borderless table-centered align-middle table-nowrap mb-0" style="width:100%">
                                                        <thead class="text-muted table-light">
                                                            <tr>
                                                                <th scope="col">S.No</th>
                                                                <th scope="col">Dealer code</th>
                                                                <th scope="col">Dealer Name</th>
                                                                <th scope="col">Call Records</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @php
                                                            $auctionResult1 = DB::table('bid_amounts')->join('delears', 'delears.id', '=', 'bid_amounts.dealer_id')->where('auction_id',$info->id)->get();
                                                            @endphp
                                                            @if(!empty($auctionResult1))
                                                            @foreach($auctionResult1 as $key=>$bidhist)
                                                            <tr>
                                                                <td> {{++$key}}</td>
                                                                <td>
                                                                    <a href="{{url('admin/dealers/profile/'.$bidhist->id)}}" class="fw-medium link-primary">{{$bidhist->dealer_code ?? ''}}</a>
                                                                </td>
                                                                <td>
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="flex-shrink-0 me-2">
                                                                            <img src="{{asset('admin/images/users/avatar-1.jpg')}}" alt="" class="avatar-xs rounded-circle">
                                                                        </div>
                                                                        <a href="{{url('admin/dealers/profile/'.$bidhist->id)}}">
                                                                            <div class="flex-grow-1 link-primary">{{$bidhist->name ?? ''}}</div>
                                                                        </a>
                                                                    </div>
                                                                </td>


                                                                <td>

                                                                    <a onclick="getcallhistory('{{ $bidhist->contact }}')" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight" class="btn btn-sm btn-info">Call Records</a>
                                                                </td>

                                                            </tr>
                                                            @endforeach()
                                                            @endif()

                                                        </tbody><!-- end tbody -->
                                                    </table><!-- end table -->



                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- product-content -->


                </div>

            </div>
            <!-- end col -->

            <div class="row p-4">

                <h4>Customer Negotiation History</h4>





                @php

                $negotitaion =
                DB::table('customer_negotitions')
                ->join('users','users.id','=','customer_negotitions.add_by')
                ->select('users.id','users.email','users.name','customer_negotitions.*')

                ->where('customer_negotitions.lead_id',$lead->id)
                ->orderby('customer_negotitions.id','desc')
                ->get();
                @endphp
                <a href="{{url('admin/inspections/report/'.$lead->id)}}" class="btn btn-success"><i class="ri-printer-line align-bottom me-1"></i> View Report</a>
                @if(getlogindetail('role')=='admin'|| getlogindetail('role')=='subadmin'|| getlogindetail('role')== 'Drm' )


                <a href="{{url('admin/downloadPDF/inspection-report/'.$lead->id)}}" class="btn btn-primary"><i class="ri-download-2-line align-bottom me-1"></i>Download Report</a>

                @endif()
                @if(getlogindetail('role')=='admin'|| getlogindetail('role')=='subadmin' || getlogindetail('role')== 'Operation Manager' || getlogindetail('role')== 'Retail Manager' )



                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">S.no</th>
                            <th scope="col"> Customer Remark </th>
                            <th scope="col">Customer Expected Price </th>
                            <th scope="col">Add By</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(!empty($negotitaion))
                        @foreach($negotitaion as $key=> $customerlisting)
                        <tr>
                            <th scope="row">{{ ++$key}}</th>
                            <td>{{ $customerlisting->customer_remark ?? ''}}</td>
                            <td>{{ $customerlisting->customer_price ?? ''}}</td>
                            <td>{{ $customerlisting->name ?? ''}}</td>
                        </tr>
                        @endforeach
                        @endif()

                    </tbody>
                </table>

                @endif()
                <!-- end row -->
            </div>

            <!-- end card body -->
        </div>

        <!-- end card -->
    </div>
    <!-- end col -->
</div>
<!-- end row -->
@include('admin.deactivate')

@push('product-detail')


@endpush()
<script>
    $(function() {
        // Owl Carousel
        var owl = $(".owl-carousel");
        owl.owlCarousel({
            items: 1,
            margin: 10,
            autoplay: true,
            loop: true,
            nav: true
        });
    });


    function tab1() {
        $('#tab1').show();
        $('#tab2').hide();
        $('#tab3').hide();
        $('#tab4').hide();
        $('#tab74').hide();

        document.getElementById("tab1css").style.backgroundColor = "blue";
        document.getElementById("tab2css").style.backgroundColor = "green";
        document.getElementById("tab3css").style.backgroundColor = "green";
        document.getElementById("tab3css").style.backgroundColor = "green";
    }

    function tab2() {
        $('#tab1').hide();
        $('#tab2').show();
        $('#tab3').hide();
        $('#tab4').hide();
        $('#tab74').hide();

        document.getElementById("tab2css").style.backgroundColor = "blue";
        document.getElementById("tab1css").style.backgroundColor = "green";
        document.getElementById("tab3css").style.backgroundColor = "green";
        document.getElementById("tab4css").style.backgroundColor = "green";
    }

    function tab3() {
        $('#tab1').hide();
        $('#tab2').hide();
        $('#tab3').show();
        $('#tab4').hide();
        $('#tab74').hide();

        document.getElementById("tab3css").style.backgroundColor = "blue";
        document.getElementById("tab1css").style.backgroundColor = "green";
        document.getElementById("tab2css").style.backgroundColor = "green";
        document.getElementById("tab4css").style.backgroundColor = "green";
    }

    function tab4() {
        $('#tab1').hide();
        $('#tab2').hide();
        $('#tab3').hide();
        $('#tab4').show();
        $('#tab74').hide();

        document.getElementById("tab4css").style.backgroundColor = "blue";
        document.getElementById("tab1css").style.backgroundColor = "green";
        document.getElementById("tab2css").style.backgroundColor = "green";
        document.getElementById("tab3css").style.backgroundColor = "green";
    }

    function tab78() {
        $('#tab1').hide();
        $('#tab2').hide();
        $('#tab3').hide();
        $('#tab4').hide();
        $('#tab74').show();
        document.getElementById("tab4css").style.backgroundColor = "blue";
        document.getElementById("tab1css").style.backgroundColor = "green";
        document.getElementById("tab2css").style.backgroundColor = "green";
        document.getElementById("tab3css").style.backgroundColor = "green";
    }

    function tab79() {
        $('#tab1').hide();
        $('#tab2').hide();
        $('#tab3').hide();
        $('#tab4').hide();
        $('#tab78').hide();

        $('#tab79').show();
        document.getElementById("tab4css").style.backgroundColor = "blue";
        document.getElementById("tab1css").style.backgroundColor = "green";
        document.getElementById("tab2css").style.backgroundColor = "green";
        document.getElementById("tab3css").style.backgroundColor = "green";
    }

    function gethighestbideverysecond(auctionid) {

        $.ajax({
            url: "{{ url('admin/getlatesthighestbid') }} ",
            type: 'post',
            data: {
                auctionid: auctionid
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },

            success: function(result) {
                if (result.code == 200) {
                    $('#showauctionvalue').html(result.currentbid);
                    $('#marginid').val(result.margin);
                    $('#customerprice').html(result.customerprice);
                    // $('#hrefelement').attr('href', result.href);
                }
            },

        });
    }

    function updatestatus(id, status) {
        $.ajax({
            url: "{{ url('admin/liveauction/updateauctionstatus') }} ",
            type: 'post',
            data: {
                auctionid: id,
                status: status
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },

            success: function(result) {
                window.location.reload();
            },

        });
    }


    $(document).ready(function() {
        $("#amountchangeinnegotiation").on('submit', (function(e) {
            e.preventDefault();
            err = 0;
            var formData = new FormData(this);
            formData.append('action', "enqdet");

            $.ajax({
                url: "{{ url('admin/liveauction/amountchangeinnegotiation') }}",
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



        $("#settlementamountform").on('submit', (function(e) {
            e.preventDefault();
            err = 0;
            var formData = new FormData(this);
            formData.append('action', "enqdet");

            $.ajax({
                url: "{{ url('admin/auction-settlement') }}",
                type: "POST",
                data: formData,
                contentType: false,
                cache: false,
                processData: false,
                beforeSend: function() {
                    $("#editdetailsbtn").attr('disabled', true);
                },
                success: function(response) {
                    if (response.code == 200) {
                        $('#settlementamountmessage').html(`<p  style="color:green;">${response.message}</p>`);
                    } else {
                        $('#settlementamountmessage').html(`<p  style="color:red;">${response.message}</p>`);

                    }
                }
            });
        }));
    });

    function getcallhistory(mobile) {
        $.ajax({
            url: "{{ url('admin/callrecordings') }}",
            type: 'post',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                mobile: mobile,
            },
            success: function(result) {
                $("#offcanvasRight").html(result);
            }
        })
    }

    function setmargin(value) {
        if (value > 0 && value <= 100000) {
            $('#marginid').val(10000);

        }
        if (value > 100000 && value <= 300000) {
            $('#marginid').val(25000);
        }
        if (value > 300000 && value <= 500000) {
            $('#marginid').val(35000);

        }
        if (value > 500000 && value <= 1000000) {
            $('#marginid').val(45000);
        }
        if (value > 1000000) {
            $('#marginid').val(65000);
        }
    }
</script>
@endsection()
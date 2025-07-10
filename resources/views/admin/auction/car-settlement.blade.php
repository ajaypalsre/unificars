@extends('admin.layout')

@section('content')
<style>
    .home-demo .item {
        background: #ff3f4d;
    }

    .invoice-table tbody:last-child {
        border: aliceblue !important;
    }

    .fontw {
        font-weight: 800;
    }

    .teble tr td {
        font-weight: 800;
    }

    .teble tr td {
        border: 2px solid black;
    }

    .teble tr {
        border: 1px solid gray;

    }

    .table-borderless>tbody>tr>td,
    .table-borderless>tbody>tr>th,
    .table-borderless>tfoot>tr>td,
    .table-borderless>tfoot>tr>th,
    .table-borderless>thead>tr>td,
    .table-borderless>thead>tr>th {
        border: none;
    }

    .teble tr {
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

    .teble th {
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

    .teble td {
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


<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Car Settlement</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Car Settlement</a></li>
                    <li class="breadcrumb-item active">Car Settlement</li>
                </ol>
            </div>

        </div>
    </div>
</div>
<!-- end page title -->

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row gx-lg-5">
                    <div class="col-xl-12">
                        <div class="mt-xl-0 mt-5">
                            <div class="d-flex">
                                <div class="flex-grow-1">
                                    <h4>{{$leadinfo->brand ?? '' }} {{$vahan_detail->varient ?? '' }} {{ $lead->info->model ?? '' }}
                                        <span class="text-warning"> ({{$leadinfo->unique_id ?? '' }}) </span>
                                    </h4>
                                    ( <span class="text-warning">Auction Id : {{$auction_id->auction_id ?? '' }}</span>)
                                    <div class="hstack gap-3 flex-wrap">
                                        <div class="text-muted">Kilometer Driven : <span class="text-body fw-medium"> {{$leadinfo->km_driven ?? '' }}</span></div>
                                        <div class="vr"></div>
                                        <div class="text-muted">Ownership : <span class="text-body fw-medium"> {{$leadinfo->ownership ?? '' }}</span></div>
                                    </div>
                                </div>
                            </div>

                            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel"></div>

                            <div class="row mt-4">
                                <div class="col-lg-12 col-sm-6">
                                    <div class="p-2 border border-dashed rounded">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-2">
                                                <div class="avatar-title rounded bg-transparent text-success fs-24">
                                                    <i class="ri-money-dollar-circle-fill"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1">
                                                <p class="text-muted mb-1">Highest Bid:</p>

                                                <a id="hrefelement" href="#">
                                                    <h5 class="mb-0" id="showauctionvalue">₹ {{ $highestbid->auction_amount ?? 'No Bid Placed yet' }}</h5>
                                                </a>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end col -->
                              
                                <!-- end col -->

                            </div>


                        </div>
                    </div>

                </div>

            </div>
            <!-- end col -->
        </div>
        @php 

            $getstatus =  DB::table('vehiclechallan')->where('lead_id',$auction_id->lead_id)->first();
            $tokenStatus = 'Pending';
        @endphp
        @if(empty($getstatus))
        @php 
            $tokenStatus = 'PENDING';
            @endphp

        @elseif($getstatus->notify == 1)

        @php 
            $tokenStatus = 'TOKEN IS IN PROCESSSING';
            @endphp

        @elseif($getstatus->notify  > 1)
        @php 
            $tokenStatus = 'TOKEN PAID BY UNIFICARS';
            @endphp
        @endif()

        <div class="alert alert-dark "> 

           CURRENT TOKEN STATUS BY UNIFICARS  :  <b > {{$tokenStatus}}</b>



</div>


        @if(!empty($highestbid->auction_amount))
        @php $auctionamt = $highestbid->auction_amount; @endphp
        @else
        @php $auctionamt = 0; @endphp
        @endif

        @if($auction_id->settlement_amout >= $auctionamt ?? 0 )

        <div class="alert alert-warning"><b>Please beat the settlement amount!</b> </div>

        @else

        @if(getlogindetail('role') ==  'Drm' ||  getlogindetail('role') ==  'Drm Manager' )
       
        <div class="card">
            <div class="card-header border-0">
                <div class="d-flex align-items-center">
                    <h4 class="mb-0 flex-grow-1">Dealers Settlement</h4>
                </div>
            </div>
            <div class="card-body p-4  teble">

                <form method="post" id="submitcarsettlement">
                    @csrf()
                    <!-- if(!empty($vehicallist)) -->
                    @if(!empty($vehicallist))

                    <table class="table  table-borderless" style="border: white;">
                        <thead>
                            <tr style="border: 2px solid black;">
                                <th scope="col">#</th>
                                <th scope="col">Detail</th>
                                <th scope="col">Occurance</th>
                                <th scope="col">Amount</th>
                            </tr>
                        </thead>
                        <tbody>

                            @php
                            $challanindfo = !empty($vehicallist->challan_details) ? json_decode($vehicallist->challan_details) : [];
                            @endphp


                            <tr>
                                <th scope="row">1</th>
                                <td>Dealer Settlement Amount</td>
                                <td>-</td>
                                <td>
                                    ₹<b id="auctionamt">
                                        {{ $highestbid->auction_amount ?? 'No Bid Placed yet' }}
                                    </b>

                                    <input type="hidden" id="auctionamount" value="{{ $highestbid->auction_amount ?? 0 }}">
                                </td>
                            </tr>
                            
                            <tr>
                                <th scope="row">2</th>
                                <td>Service charge</td>
                                <td>-</td>
                                <td><input type="number" onkeydown="totalamount()" onkeyup="totalamount()" id="servicecharege" class="form-control" name="servicecharege" placeholder=" Service charge" value="{{ $carsettlement->service_charge ?? 0 }}"></td>
                            </tr>
                            

                            <tr>
                                <th scope="row">3</th>
                                <td>RSD Hold Amount</td>
                                <td>-</td>
                                
                                <td>

                                    ₹<b id="rsdamount">
                                        5000
                                    </b>
                                </td>
                            </tr>
                            @if($highestbid->auction_amount >= 1000000)
                            <tr>
                                <th scope="row">3</th>
                                <td>TCS Amount</td>
                                <td>-</td>
                                
                                <td>

                                    ₹<b id="tcsamount">
                                        {{ $highestbid->auction_amount * 1 / 100 }}
                                    </b>
                                </td>
                            </tr>
                            @else
                            <tr style="display:none;">
                                <th scope="row">3</th>
                                <td>TCS Amount</td>
                                <td>-</td>
                                <td>
                                    ₹<b id="tcsamount">0</b>
                                </td>
                            </tr>
                            @endif
                            {{-- <tr>
                                <th scope="row">7</th>

                                <td>
                                    Hypothecation
                                </td>
                                <td>
                                    <b>
                                        @if(!empty($vehicallist->hypothecation))
                                        {{
                                            $vehicallist->hypothecation == 1 ? 'Yes their is Hypothecation on this car' :  'No Hypothecation' 
                                        }}

                                    </b>
                                    </br>
                                    @if($vehicallist->hypothecation == 1)

                                    Hypothication Amount :
                                    </br>
                                    Hypothication Bank name : <b> {{$vehicallist->hypothecation_bank_name }}</b>
                                    @endif
                                </td>
                                <td>
                                    @if($vehicallist->hypothecation == 1)
                                    <br>
                                    ₹
                                    <b id="hypothecationamt"> {{$vehicallist->hypothecation_amount }}</b>
                                    </br>

                                    @endif
                                    @else
                                    No Hypothecation
                                    @endif
                                </td>

                            </tr>
                            <tr>
                                <th scope="row">3</th>
                                <td>
                                    Theft
                                </td>
                                <td>
                                    @if(!empty($vehicallist->hypothecation))
                                    {{ $vehicallist->theft == 1 ? 'theft' :  'No theft' }}
                                    @else
                                    No theft
                                    @endif
                                </td>

                            </tr>
                            <tr>
                                <th scope="row">4</th>
                                <td>
                                    Top up loan
                                </td>
                                <td>
                                    @if(!empty($vehicallist->top_up_load))
                                    <b>{{ $vehicallist->top_up_load == 1 ? '  Yes their is  Top up loan on this car  ' :  'No Top up loan' }}</b>
                                    </br>
                                    @if($vehicallist->top_up_load == 1)

                                    Top up loan Amount :
                                    </br>
                                    Top up loan Bank name : <b> {{$vehicallist->top_up_load_bank_name }}</b>
                                    @endif
                                    @else
                                    No Top up loan
                                    @endif
                                </td>
                                <td>
                                    @if(!is_null($vehicallist) && $vehicallist->top_up_load == 1)
                                    <br>₹
                                    <b id="topupamt">{{$vehicallist->top_up_load_amount }}</b>
                                    </br>

                                    @endif
                                </td>

                            </tr>
                            <tr>
                                <th scope="row">5</th>
                                <td>
                                    Party Pheshi
                                </td>
                                <td>
                                    @if(!empty($vehicallist->party_pheshi))
                                    {{ $vehicallist->party_pheshi == 1 ? 'Party Pheshi' :  'No Party Pheshi' }}

                                    </br>
                                    @if(!is_null($vehicallist) && $vehicallist->party_pheshi == 1)
                                    <b>Party Pheshi Amount :</b>
                                    @endif
                                    @else
                                    No Party Pheshi
                                    @endif
                                </td>
                                <td>
                                    @if(!is_null($vehicallist) && $vehicallist->party_pheshi == 1)
                                    <br>
                                    ₹ <b id="ptyamt">{{$vehicallist->party_pheshi_amount }}</b>
                                    @endif
                                </td>

                            </tr>
                            <tr>
                                <th scope="row">6</th>
                                <td>
                                    NOC Availibility
                                </td>
                                <td>
                                    @if(!empty($vehicallist->noc_availiblity))
                                    {{ $vehicallist->noc_availiblity == 1 ? 'Yes NOC Availibility' :  'No NOC Availibility' }}

                                    </br>

                                    @if($vehicallist->noc_availiblity == 1)

                                    NOC Availibility Image :
                                    <a href="{{ asset('uploads/noc_image/'.$vehicallist->noc_availiblity_image) }}" target="_blank"><img src="{{ asset('uploads/noc_image/'.$vehicallist->noc_availiblity_image) }}" alt="" width="100"></a>
                                    @else
                                    <br>
                                    <b> Amount Hold :</b>
                                    @endif
                                    @else
                                    No NOC Availibility
                                    @endif
                                </td>
                                <td>
                                    @if(!is_null($vehicallist) && $vehicallist->noc_availiblity == 1)

                                    @else<br>
                                    <br>
                                    <b id="nocamt"> {{$vehicallist->noc_availiblity_amount ?? 0  }}</b>
                                    @endif
                                </td>

                            </tr> --}}
                            <tr>
                                <th scope="row">4</th>
                                <td>Total Amount</td>
                                <td>-</td>
                                <td>₹ <span id="totalamountsettlement" style="font-size: 18px; color:black;font-weight:800"></span></td>
                            </tr>


                        </tbody>
                    </table>

                        @if(!empty($carsettlement->remaining_balance))
                            {{-- <div class="d-flex justify-content-end py-3">
                                <input type="submit" class="btn btn-primary">
                            </div> --}}
                        @else
                            <div class="d-flex justify-content-end py-3">
                                <input type="submit" class="btn btn-primary">
                            </div>
                        @endif
                    @else
                    <h5 class="alert alert-info ">Legal Check is in under process for this settlement </h5>
                    @endif()

                    <!-- @endif() -->
                </form>



            </div>
        </div>

        @endif()

        @if(!empty($highestbid) )

        @if(empty($tokenconfirmation))
        @if(getlogindetail('role') ==  'Drm' || getlogindetail('role') ==  'Drm Manager' )
        @if(!empty($carsettlement->remaining_balance))



        <div class="card">
            <div class="card-body p-4 ">
                <form method="post" action="{{url('admin/raisedtokenrequest')}}" id="tokenRequestForm" enctype="multipart/form-data">
                    @csrf()
                    <b>
                        <h5 class="text-center text-uppercase fontw">Raise Token confirmation Request</h5>
                    </b>

                    <input type="hidden" name="10percentamount" value="{{$highestbid->auction_amount*0.10}}">
                    <input type="hidden" name="lead_id" value="{{ $lead_id }}">

                    <div class="alert alert-info material-shadow" role="alert">


                        <b>
                            <h5 class="fontw"> Raise request for the token confirmation from the accounts! </h5>
                        </b>
                        <p class="fontw">Note *: <b class="text-danger"> Token amount should be atleast 10% of the settlment amount</b></p>
                        <div class="row">
                            <div class="col-md-3">
                                <label class="fontw">1. Token Amount : </label>
                            </div>
                            <div class="col-md-3">

                                <input type="number" name="tokenamount" class="form-control" onkeyup="calculatetokenamount(this.value)" class="p-1" placeholder="Enter Token amount">

                            </div>
                            <div class="col-md-12">

                            </div>
                            <div class="col-md-3 mt-2">
                                <label class="fontw">2. Name of Dealer on receipt: </label>
                            </div>
                            <div class="col-md-3 mt-2">

                                <input type="text" name="delearname" class="form-control" value="{{$highestbid->name_of_dealership ?? ''}}" required class="p-1" placeholder="Enter  Name of Dealer  on receipt">

                            </div>
                            <div class="col-md-12">

                            </div>
                            <div class="col-md-3 mt-2">
                                <label class="fontw">3. Transaction Receipt : </label>
                            </div>
                            <div class="col-md-3 mt-2">
                                <input type="file" name="receiptimage" accept="image/png, image/gif, image/jpeg" class="form-control" required class="p-1" placeholder="Enter Token amount">

                            </div>
                            <div class="col-md-12 mt-2">

                            </div>
                            <div class="col-md-3 mt-2">

                            </div>
                            <div class="col-md-3 mt-2">
                                <button type="submit" id="confirmationButton" disabled class="btn btn-info btn-sm">Raise Confirmation Request</button>

                            </div>
                            <div class="col-md-1">

                            </div>
                            <div class="col-md-12 mt-2">

                            </div>
                            <div class="col-md-3">

                            </div>
                            <div class="col-md-3">
                                <div class="flex" id="carimage" style="display: none;">
                                    <div>
                                        <img src="{{asset('images/car-loading-animation-unscreen.gif')}}" width="100px">

                                    </div>
                                    <div>
                                        <h5>Please wait...</h5>

                                    </div>
                                </div>
                            </div>
                        </div>








                    </div>
                </form>

            </div>
        </div>
        @endif()
        @endif()
        @else
        @php
        $color="warning";
        $msg = 'Pending Token confirmation';

        @endphp
        @if($tokenconfirmation->confirm_by == 0 )
        @php
        $color="warning";
        $msg = ' Pending Token confirmation';

        @endphp



        @elseif($tokenconfirmation->confirm_by == 1 )
        @php
        $color="success";
        $msg = ' Token confirmed';


        @endphp
        @elseif($tokenconfirmation->confirm_by == 3 )
        @php
        $color="danger";
        $msg = 'Token Confirmation denied';
        @endphp


        @elseif($tokenconfirmation->confirm_by == 2 )
        @php
        $color="success";
        $msg = 'Notified Drm for remaining balance amount!';

        @endphp

        @elseif($tokenconfirmation->confirm_by == 4 )
        @php
        $color="warning";
        $msg = 'Pending remaining Amount confirmation from accounts!';

        @endphp

        @elseif($tokenconfirmation->confirm_by == 5 )
        @php
        $color="danger";
        $msg = 'Remaining Balance Confirmation denied';
        @endphp


        @elseif($tokenconfirmation->confirm_by == 6)
        @php
        $color="success";
        $msg = 'Remaining Balance Confirmed successfully!';
        @endphp


        @endif()
        <div class="col-lg-12">

            <div class="card">

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title mb-0"><b class="text-dark">Dealer Payment Process has been initiated! </b><span class="badge bg-dark text-body text-white" style="color:white !important"></b></span></h3>
                    </div><!-- end card header -->
                    <div class="card-body form-steps">
                        <div class="vertical-navs-step">
                            <div class="row gy-5">
                                <div class="col-lg-5">
                                    <div class="nav flex-column custom-nav nav-pills" role="tablist" aria-orientation="vertical">
                                        <button class="nav-link @if(in_array($tokenconfirmation->confirm_by, [0, 1, 2, 3, 4, 5, 6])) active @endif" id="v-pills-bill-info-tab" data-bs-toggle="pill" data-bs-target="#v-pills-bill-info" type="button" role="tab" aria-controls="v-pills-bill-info" aria-selected="@in_array($tokenconfirmation->confirm_by, [0, 1, 2, 3, 5, 6]) ? 'true' : 'false'">
                                            <span class="step-title me-2">
                                                <i class="ri-close-circle-fill step-icon me-2"></i> Step 1
                                            </span>
                                            <b> Token Confirmation Request
                                                @if(in_array($tokenconfirmation->confirm_by, [0, 1, 3]))
                                                <span class="badge badge-label bg-{{$color}}" style="color:black !important;font-weight:900"><i class="mdi mdi-circle-medium"></i> {{$msg ?? ''}}</span>
                                                @else
                                                <span class="badge badge-label bg-success" style="color:black !important;font-weight:900"><i class="mdi mdi-circle-medium"></i> Token confirmed</span>
                                                @endif
                                            </b>
                                        </button>
                                        <button class="nav-link @if(in_array($tokenconfirmation->confirm_by, [2, 4, 5, 6])) active @endif" id="v-pills-bill-address-tab" data-bs-toggle="pill" data-bs-target="#v-pills-bill-address" type="button" role="tab" aria-controls="v-pills-bill-address" aria-selected="@in_array($tokenconfirmation->confirm_by, [2, 4]) ? 'true' : 'false'">
                                            <span class="step-title me-2">
                                                <i class="ri-close-circle-fill step-icon me-2"></i> Step 2
                                            </span>
                                            <b>Remaining Amount instruction from accounts
                                                @if($tokenconfirmation->confirm_by == 2)
                                                <span class="badge badge-label bg-{{$color}}" style="color:black !important;font-weight:900"><i class="mdi mdi-circle-medium"></i> {{$msg ?? ''}}</span>
                                                <span class="badge badge-label bg-warning" style="color:black !important;font-weight:900"><i class="mdi mdi-circle-medium"></i>Note: Upload Remaining Balance amount Receipt</span>
                                                @endif
                                                @if(in_array($tokenconfirmation->confirm_by, [4, 5, 6]))
                                                <span class="badge badge-label bg-success" style="color:black !important;font-weight:900"><i class="mdi mdi-circle-medium"></i>Remaining Balance receipt uploaded successfully!</span>
                                                @endif
                                            </b>
                                        </button>
                                        <button class="nav-link @if(in_array($tokenconfirmation->confirm_by, [4, 5, 6])) active @endif" id="v-pills-payment-tab" data-bs-toggle="pill" data-bs-target="#v-pills-payment" type="button" role="tab" aria-controls="v-pills-payment" aria-selected="true" data-position="2" tabindex="-1">
                                            <span class="step-title me-2">
                                                <i class="ri-close-circle-fill step-icon me-2"></i> Step 3
                                            </span>
                                            Remaining Amount confirmation from accounts
                                            @if(in_array($tokenconfirmation->confirm_by, [4, 5, 6]))
                                            <span class="badge badge-label bg-{{$color}}" style="color:black !important;font-weight:900"><i class="mdi mdi-circle-medium"></i>{{$msg}}</span>
                                            @endif
                                        </button>
                                        <!-- <button class="nav-link" id="v-pills-finish-tab" data-bs-toggle="pill" data-bs-target="#v-pills-finish" type="button" role="tab" aria-controls="v-pills-finish" aria-selected="false" data-position="3" tabindex="-1">
                                            <span class="step-title me-2">
                                                <i class="ri-close-circle-fill step-icon me-2"></i> Step 4
                                            </span>
                                            Deal closed
                                        </button> -->
                                    </div>
                                    <!-- end nav -->
                                </div> <!-- end col-->
                                <div class="col-lg-7">
                                    <div class="px-lg-4">
                                        <div class="tab-content">
                                            <div class="tab-pane fade @if($tokenconfirmation->confirm_by == 0 || $tokenconfirmation->confirm_by == 1 || $tokenconfirmation->confirm_by == 3) active show @endif" id="v-pills-bill-info" role="tabpanel" aria-labelledby="v-pills-bill-info-tab">
                                                <div>
                                                    <h3>Dealer Token Confirmation Request</h3>
                                                    <p class="text-muted">Status: <span class="badge badge-label bg-{{$color}}" style="color:black !important;font-weight:900"><i class="mdi mdi-circle-medium"></i>{{$msg ?? ''}}</span></p>
                                                </div>
                                                <div>
                                                    <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col">Name on Payment Receipt</th>
                                                                <th scope="col">{{$tokenconfirmation->delearname ?? 'Not added'}}</th>
                                                            </tr>
                                                            <tr>
                                                                <th scope="col">Dealer Highest Bid</th>
                                                                <th scope="col">₹ {{$tokenconfirmation->totalamountfromdealer ?? 0}}</th>
                                                            </tr>
                                                            <tr>
                                                                <th scope="col">After Service Charge and RSD</th>
                                                                <th scope="col">₹ {{$tokenconfirmation->afterlegalhecamount ?? 0}}</th>
                                                            </tr>
                                                            <tr>
                                                                <th scope="col">Token Amount</th>
                                                                <th scope="col">₹ {{$tokenconfirmation->tokenamount ?? 0}}</th>
                                                            </tr>
                                                            <tr>
                                                                <th scope="col">Transaction Receipt</th>
                                                                <th scope="col">
                                                                    <a href="{{ asset('uploads/prdocx/'.$tokenconfirmation->receiptimage) }}" target="_blank">
                                                                        <img src="{{ asset('uploads/prdocx/'.$tokenconfirmation->receiptimage) }}" alt="" width="100">
                                                                    </a>
                                                                </th>
                                                            </tr>
                                                            <tr>
                                                                <th scope="col">Status</th>
                                                                <th scope="col">
                                                                    <span class="badge badge-label bg-{{$color}}" style="color:black !important;font-weight:900">
                                                                        <i class="mdi mdi-circle-medium"></i>{{$msg ?? ''}}
                                                                    </span>
                                                                </th>
                                                            </tr>
                                                            @if($color =='danger')
                                                            <tr>
                                                                <th scope="col">Reject Reason</th>
                                                                <th scope="col">
                                                                    <div class="alert alert-danger">
                                                                        <b>{{strtoupper($tokenconfirmation->reason)}}<br>
                                                                            <span class="badge badge-label bg-light" style="color:black !important;font-weight:900">
                                                                                <i class="mdi mdi-circle-medium"></i>Date: {{date('Y -M-d', strtotime($tokenconfirmation->statusupdated_at))}}
                                                                            </span>
                                                                        </b>
                                                                    </div>
                                                                </th>
                                                            </tr>
                                                            @endif
                                                            @if(in_array(getlogindetail('role'), ['admin', 'subadmin', 'Accounts']) && in_array($tokenconfirmation->confirm_by, [0, 3]))
                                                            <tr>
                                                                <th scope="col">Approved or Reject</th>
                                                                <th scope="col">
                                                                    <form id="approveRejectForm" action="{{url('admin/approveRejectTokenConfirmation')}}" method="post">
                                                                        @csrf
                                                                        <input type="hidden" name="token_confirmation_id" value="{{$tokenconfirmation->id}}">
                                                                        <button type="submit" class="btn btn-danger btn-sm" id="rejectBtn">Reject</button>
                                                                        <button type="submit" class="btn btn-success btn-sm" id="approveBtn">Approve</button>
                                                                    </form>
                                                                </th>
                                                            </tr>
                                                            @endif
                                                        </thead>
                                                    </table>
                                                </div>
                                            </div>
                                            <!-- end tab pane -->

                                            <div class="tab-pane fade @if($tokenconfirmation->confirm_by == 2) active show @endif" id="v-pills-bill-address" role="tabpanel" aria-labelledby="v-pills-bill-address-tab">
                                                @php
                                                $remaingmount = $tokenconfirmation->afterlegalhecamount - $tokenconfirmation->tokenamount;
                                                @endphp
                                                @if($tokenconfirmation->confirm_by == 2)
                                                <div class="alert alert-warning">
                                                    <b style="font-size: 20px;">Remaining Balance Amount is: ₹ {{$remaingmount ?? 0}}</b>
                                                </div>
                                                <form id="remaingreceiptform" action="{{url('admin/uploadremaingbalance')}}" id="uploadreceipt" method="post">
                                                    @csrf
                                                    <div class="row g-3">
                                                        <div class="col-12">
                                                            <label for="address" class="form-label">Upload Remaining Balance Receipt</label>
                                                            <input type="file" name="remainigreceiptimage" accept="image/png, image/gif, image/jpeg" class="form-control" required>
                                                        </div>
                                                    </div>
                                                    <hr class="my-4 text-muted">
                                                    <div class="d-flex align-items-start gap-3 mt-4">
                                                        <button type="submit" class="btn btn-success btn-label right ms-auto btn-sm">Upload Receipt</button>
                                                    </div>
                                                </form>
                                                @endif
                                            </div>
                                            <!-- end tab pane -->

                                            <div class="tab-pane fade @if(in_array($tokenconfirmation->confirm_by, [4, 5, 6])) active show @endif" id="v-pills-payment" role="tabpanel" aria-labelledby="v-pills-payment-tab">
                                                <div>
                                                    <h3>Dealer Remaining Balance Confirmation</h3>
                                                    <p class="text-muted">Status: <span class="badge badge-label bg-{{$color}}" style="color:black !important;font-weight:900"><i class="mdi mdi-circle-medium"></i>{{$msg ?? ''}}</span></p>
                                                    @if($tokenconfirmation->reason  != '' && $tokenconfirmation->confirm_by ==5)
                                                    <p class="text-muted">Reason: <span class="badge badge-label bg-info" style="color:black !important;font-weight:900"><i class="mdi mdi-circle-medium"></i>{{$tokenconfirmation->reason ?? ''}}</span></p>
                                                    @endif()
                                                </div>
                                                <div>
                                                    <!-- Your content for payment tab goes here -->
                                                </div>
                                                @if(in_array(getlogindetail('role'), ['admin', 'subadmin', 'Accounts']) && in_array($tokenconfirmation->confirm_by, [4, 5, 6]))
                                                <div>
                                                    <form id="approveRejectRemainForm" action="{{url('admin/approveRejectRemainingBalance')}}" method="post">
                                                        @csrf
                                                        <input type="hidden" name="token_confirmation_id" value="{{$tokenconfirmation->id}}">
                                                        <button type="submit" class="btn btn-danger btn-sm" id="rejectBtnremining">Reject</button>
                                                        <button type="submit" class="btn btn-success btn-sm" id="approveBtnremining">Approve</button>
                                                    </form>
                                                </div>
                                                @endif
                                            </div>
                                            <!-- end tab pane -->

                                            <div class="tab-pane fade" id="v-pills-finish" role="tabpanel" aria-labelledby="v-pills-finish-tab">
                                                <div class="text-center pt-4 pb-2">
                                                    <!-- end col -->


                                                </div>
                                                <!-- end row -->
                                                </form>
                                            </div>
                                        </div>


                                    </div>

                                    <!--end col-->

                                </div>


                                @endif()


                                @else

                                <div class="alert alert-primary material-shadow" role="alert">
                                    No Bid Placed yet here !

                                </div>
                                @endif()


                                <!-- end card body -->
                            </div>

                            <!-- end card -->
                        </div>
                        <!-- end col -->
                    </div>
                </div>
            </div>
        </div>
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


                        function calculatetokenamount(value) {
                            var percentagevalue =  parseInt("{{($carsettlement->remaining_balance ?? 0)*0.1}}");
                            if(value >= percentagevalue){
                                $('#confirmationButton').attr('disabled', false);
                            }else{

                                $('#confirmationButton').attr('disabled', true)
                            }

                        }

                        $('#tokenRequestForm').on('submit', function(e) {
                            e.preventDefault();

                            // Show preloader
                            $('#carimage').show();
                            $('#confirmationButton').hide();
                            var totalamount = Number($('#auctionamount').val());
                            var amountafterlegalcheck = $('#totalamountsettlement').html();


                            var formData = new FormData(this);
                            formData.append('totalamount', totalamount);
                            formData.append('amountafterlegalcheck', amountafterlegalcheck);

                            $.ajax({
                                type: "POST",
                                url: $(this).attr('action'),
                                data: formData,
                                contentType: false,
                                processData: false,
                                success: function(response) {
                                    // Handle success response
                                    if (response.code == 200) {

                                        swal(response.message, ' ', 'success');



                                        setTimeout(function() {
                                            $('#carimage').hide();
                                            $('#confirmationButton').show();
                                            window.location.reload();

                                        }, 1000)


                                    } else {
                                        swal(response.message, ' ', 'error');

                                    }
                                    // Hide preloader

                                },
                                error: function(xhr, status, error) {
                                    // Handle error response
                                    console.error(xhr.responseText);
                                    // Hide preloader
                                    $('#carimage').hide();
                                }
                            });


                        });
                        $('#remaingreceiptform').on('submit', function(e) {
                            e.preventDefault();

                            // Show preloader



                            var formData = new FormData(this);
                            formData.append('lead_id', '{{ $lead_id }}');

                            $.ajax({
                                type: "POST",
                                url: $(this).attr('action'),
                                data: formData,
                                contentType: false,
                                processData: false,
                                success: function(response) {
                                    // Handle success response
                                    if (response.code == 200) {

                                        swal(response.message, ' ', 'success');



                                        setTimeout(function() {
                                            $('#carimage').hide();
                                            $('#confirmationButton').show();
                                            window.location.reload();

                                        }, 1000)


                                    } else {
                                        swal(response.message, ' ', 'error');

                                    }
                                    // Hide preloader

                                },
                                error: function(xhr, status, error) {
                                    // Handle error response
                                    console.error(xhr.responseText);
                                    // Hide preloader
                                    $('#carimage').hide();
                                }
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
                                        $('#hrefelement').attr('href', result.href);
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
                    </script>
                    <script>
                        $(document).on('submit', '#sellthiscar', function(ev) {
                            $('.error').html('');

                            ev.preventDefault(); // Prevent browers default submit.
                            // alert("show");
                            var formData = new FormData(this);

                            _url = $(this).attr('action');


                            $.ajax({
                                url: _url,
                                type: 'post',
                                data: formData,
                                cache: false,
                                contentType: false,
                                processData: false,

                                success: function(result) {
                                    if (result.code == 200) {
                                        swal(result.status, ' ', 'success');
                                        setTimeout(function() {
                                            window.location.href = window.location.href;
                                        }, 2000);

                                    } else {
                                        $.each(result.message, function(prefix, val) {
                                            $('#' + prefix + '_error').text(val[0]);
                                        });
                                    }


                                },
                                error: function(show) {
                                    $(".hstack").css('display', 'flex');


                                },
                                complete: function() {
                                    $(".hstack").css('display', 'flex');
                                    $(".hstackloader").text('');
                                },
                            })

                        });
                    </script>

                    <script>
                        function addNewRow() {
                            // get the row count

                            var rowcount = Number($('#showIdCount').val());
                            $('#showIdCount').val(rowcount + 1);
                            var counted = Number($('#showIdCount').val());

                            var html = '<tr id="currentRow' + counted + '"> <th scope="row" class="product-id">' + counted +
                                '</th><td class="text-start"><div class="mb-2"><input type="text" name="material[]" class="form-control bg-light border-0" id="productName-1" placeholder="Refurbishment Material" required />    </div></td><td>    <input type="number" class="form-control product-price bg-light border-0" id="productRate-1" name="quantity[]" onkeyup="calculation()" placeholder="000" required />    </td><td class="product-removal">    <a href="javascript:void(0)" class="btn btn-success" onclick="deleteRow(' +
                                counted + ')">Delete</a></td></tr>';


                            $('#newlink').append(html);
                        }

                        function deleteRow(countedRow) {
                            $('#currentRow' + countedRow).html('');
                            calculation();
                        }

                        calculation = () => {
                            const $elements = $('input[name="quantity[]"]');
                            let sum = Number($('#ownedprice').val()) ?? 0;
                            let rfc = 0;
                            for (let i = 0; i < $elements.length; i++) {
                                var inp = $elements[i];
                                sum += Number(inp.value);
                                rfc += Number(inp.value);

                            }
                            $('#cart-subtotal').val(sum);
                            $('#rfc-subtotal').val(rfc);

                            // $('#total').html(sum);
                        }
                        $(document).on('submit', '#inventoryform', function(ev) {
                            $('.error').html('');

                            ev.preventDefault(); // Prevent browers default submit.
                            var formData = new FormData(this);
                            var error = false;
                            _url = $(this).attr('action');
                            let material = [];
                            let quantity = [];

                            $('#newlink [name^= "material"]').each(function() {
                                if (jQuery(this).val() !== '') {

                                    material.push(jQuery(this).val());
                                }
                            });
                            $('#newlink [name^= "quantity"]').each(function() {
                                if (jQuery(this).val() !== '') {

                                    quantity.push(jQuery(this).val());
                                }
                            });

                            // console.log(material);
                            // console.log(quantity);
                            formData.append('materialss', material);
                            formData.append('quantityss', quantity);




                            if (error == false) {
                                $.ajax({
                                    url: _url,
                                    type: 'post',
                                    data: formData,
                                    cache: false,
                                    contentType: false,
                                    processData: false,
                                    beforeSend: function() {
                                        $(".hstackloader").html(
                                            '<lord-icon src="https://cdn.lordicon.com/dpinvufc.json" trigger="loop" colors="primary:#4bb543,secondary:#4bb543" style="width:50px;"> </lord-icon>'
                                        );
                                        $(".hstack").css('display', 'none');
                                        $(".error").text('');
                                    },
                                    success: function(result) {
                                        if (result.code == 200) {
                                            $(".hstackloader").html('');
                                            swal(result.message, ' ', 'success');
                                            setTimeout(function() {
                                                window.location.href = window.location.href;
                                            }, 2000);

                                        } else {
                                            $.each(result.message, function(prefix, val) {
                                                $('#' + prefix + '_error').text(val[0]);
                                            });
                                        }


                                    },
                                    error: function(show) {
                                        $(".hstack").css('display', 'flex');


                                    },
                                    complete: function() {
                                        $(".hstack").css('display', 'flex');
                                        $(".hstackloader").text('');
                                    },
                                })
                            }
                        })

                        function challan(value) {
                            totalamount();
                            if (value == 1) {
                                $('#challanid').show();
                            } else {
                                $('#challanid').hide();

                            }
                        }


                        function partypeshi(value) {

                            if (value == 1) {
                                $('#partypeshiamount').html(20000);
                                totalamount();

                            } else {
                                $('#partypeshiamount').html(0);

                            }

                        }

                        function noc(value) {

                            if (value == 2) {
                                $('#nocamount').html(10000);
                                totalamount();


                            } else {
                                $('#nocamount').html(0);

                            }

                        }
                        totalamount()
                        function totalamount(){
                            
                          var settlementamount =  Number($('#auctionamount').val());
                        //   var challanid =  Number($('#challanid').val());
                        //   console.log(challanid + 'challanid');
                        //   var partypeshiamount =  Number( $('#partypeshiamount').text());
                        //   var nocamount =  Number($('#nocamount').text());
                            var rsdamount = parseInt($('#rsdamount').html());
                            var tcsamount = parseInt($('#tcsamount').html());

                            var servuceamount = Number($('#servicecharege').val());

                            var totalamount  = settlementamount + (servuceamount) + (rsdamount) + (tcsamount) ;

                            $('#totalamountsettlement').html(totalamount);
                        }

                        $(document).on('submit', '#submitcarsettlement', function(ev) {
                            $('.error').html('');
                            var remainingamt = $('#totalamountsettlement').html();
                            ev.preventDefault();
                            var formData = new FormData(this);
                            formData.append('lead_id', '{{ $lead_id }}');
                            formData.append('settlement_amount', '{{ $auction_id->settlement_amout}}');
                            formData.append('remaining_amount', remainingamt);

                            var error = false;

                            if (error == false) {
                                $.ajax({
                                    url: "{{ url('admin/submitcarsettlement') }} ",
                                    type: 'post',
                                    data: formData,
                                    cache: false,
                                    contentType: false,
                                    processData: false,
                                    beforeSend: function() {
                                        $(".hstackloader").html('<lord-icon src="https://cdn.lordicon.com/dpinvufc.json" trigger="loop" colors="primary:#4bb543,secondary:#4bb543" style="width:50px;"> </lord-icon>');
                                        $(".hstack").css('display', 'none');
                                        $(".error").text('');
                                    },
                                    success: function(result) {
                                        // alert(result);
                                        if (result.code == 200) {
                                            swal(result.message, ' ', 'success');
                                            window.location.reload();
                                        } else if (result.code == 401) {
                                            $.each(result.message, function(prefix, val) {
                                                $('#' + prefix + '_error').text(val[0]);
                                            });
                                            swal(result.message, ' ', 'error');
                                        } else {
                                            swal(result.message, ' ', 'error');
                                        }
                                    },
                                    error: function(xhr) {
                                        $(".hstack").css('display', 'flex');
                                    },
                                    complete: function() {
                                        $(".hstack").css('display', 'flex');
                                        $(".hstackloader").text('');
                                    },
                                })
                            }
                        })
                    </script>
                    <script>
                        // Get the elements
                        var auctionamt = $('#auctionamt').html();
                        var servicecharege = $('#servicecharege').val();
                        var hypothecationamt = $('#hypothecationamt').html();
                        var topupamt = $('#topupamt').html();
                        var ptyamt = $('#ptyamt').html();
                        var nocamt = $('#nocamt').html();
                        var resultElement = $('#totalamountsettlement').html();

                        // Get the values
                        function updateResult() {
                            var auctionAmt = parseFloat(auctionamt);

                            var subtractAmt = parseFloat(hypothecationamt);
                            var subtractAmt2 = parseFloat(topupamt);
                            var subtractAmt3 = parseFloat(ptyamt);
                            var subtractAmt4 = parseFloat(nocamt);
                            var subtractAmt5 = parseFloat(servicecharege);
                            // Perform subtraction
                            var result = auctionAmt - subtractAmt - subtractAmt2 - subtractAmt3 - subtractAmt4 - subtractAmt5;
                            // Display the result
                            resultElement = result;
                        }

                        servicecharege.addEventListener('input', updateResult);

                        // Initial update
                        updateResult();
                    </script>

                    @endsection()
@extends('admin.layout')
<link href="{{asset('admin/css/progress.css')}}" rel="stylesheet" type="text/css" />

@section('content')
@section('leads','active')
<meta name="csrf-token" content="{{ csrf_token() }}" />

<!-- start page title -->
<div class="bg-white">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Lead Information</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Update Lead</a></li>
                        <li class="breadcrumb-item active">Update Lead</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- end page title -->
    <div class="row" style="padding:1rem; box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;">

        @if(getlogindetail('role')=='admin' || getlogindetail('role')=='Retail Associate' || getlogindetail('role')=='Manager' || getlogindetail('role')=='Senior Retail Associate'|| getlogindetail('role')=='Retail Associate' )
        @if($customer_price >0)
        <div class="col-md-6">
            <!-- Success Alert -->
            <div class="alert alert-success alert-dismissible bg-success  text-white alert-label-icon fade show material-shadow" role="alert">
                <i class="ri-notification-off-line label-icon"></i>CUSTOMER MAX PRICE TO BE OFFER <strong> ₹ {{$customer_price ?? '' }}</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>

        @php
        $deals = DB::table('radeals')->where('lead_id',$lead->id)->exists();


        @endphp
        @endif()


        @php
        $deals = DB::table('radeals')->where('lead_id',$lead->id)->first();
        $currenStatus = $deals->status ?? '';
        @endphp
        <div class="col-md-6">
            <div class="row">
                @if($currenStatus =='')
                <div class="col-md-6">
                    <button class="btn btn-info w-100" onclick="customerprice('1')">IF CUSTOMER AGREE </button>
                </div>
                <div class="col-md-6">
                    <button class="btn btn-danger w-100" data-bs-toggle="collapse" data-bs-target="#collapseWithicon2" aria-expanded="false" aria-controls="collapseWithicon2" onclick="sendIdToForm('2')">IF CUSTOMER DENY</button>
                </div>

                @else

                @if($currenStatus == 1)
                <div class="alert alert-success"> Current Status : Approved and request for legal check for futher process <b>{{ date('Y-m-d' ,strtotime($deals->created_at))}}</div>

                @else <div class="alert alert-danger"> Current Status : Rjected ! Because customer want {{$deals->expected_price ?? ''}} {{ date('Y-m-d' ,strtotime($deals->created_at) ?? '')}}</div> @endif
                </b>
                @endif()
            </div>

        </div>
        @endif()

        <div class="col-md-12">
            <!-- Collapse with Icon -->

            <div class="collapse" id="collapseWithicon2">
                <div class="card mb-0">
                    <div class="card-body">
                        <form id="customerexpected" method="post">
                            <div class="col-md-6 mx-auto">
                                <!-- Basic Input -->
                                <input type="hidden" class="form-control" id="status" name="status">
                                <div>
                                    <label for="basiInput" class="form-label">Customer Expected Price</label>
                                    <input type="number" class="form-control" id="expected_price" name="expected_price">
                                </div>
                                <div class="mt-2">
                                    <button class="btn btn-info w-100" type="submit">Submit </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- <div class="collapse" id="collapseWithicon">
                <div class="card mb-0">
                    <div class="card-body">
                        <form id="customerexpected">
                            <div class="col-md-6 mx-auto">
                                <!-- Basic Input -->
                                <input type="text" class="form-control" id="status" name="status" >
                                <div>
                                    <label for="basiInput" class="form-label">Customer Expected Price</label>
                                    <input type="number" class="form-control" id="customer_expected" name="customer_expected">
                                </div>
                                <div class="mt-2">
                                    <button class="btn btn-info w-100" type="submit">Submit </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div> --}}


        </div>

        @php
        $checklegalrequest = DB::table('legalcheckrequest')->where('lead_id',$lead->id)->first();
        $tokenconfiramtion = DB::table('tokenconfirmation')->where('lead_id',$lead->id)->first();
        @endphp

        @if(getlogindetail('role') =='admin' || getlogindetail('role')=='subadmin' || getlogindetail('role')=='Retail Associate' ||getlogindetail('role') =='Accounts'|| getlogindetail('role')=='Manager' )


        @if(!empty($tokenconfiramtion))
        @if($tokenconfiramtion->confirm_by == 1 || $tokenconfiramtion->confirm_by == 2 || $tokenconfiramtion->confirm_by > 3 )
        @if(getlogindetail('role')=='admin' || getlogindetail('role')=='Retail Associate' || getlogindetail('role')=='Manager' || getlogindetail('role')=='Senior Retail Associate' || getlogindetail('role')=='Manager')
        <div class="row">

            <div class="col-md-9">

                <div class="alert alert-success">

                    <b>Current Status : Token Has been received by DRM </b>


                </div>
            </div>

            <div class="col-md-3">

                <div class="alert alert-success">

                    <b><a href="{{url('admin/requestforclienttoken/'.$lead->id)}}" class="btn btn-info btn-sm">Request For Client Token </a></b>


                </div>
            </div>


        </div>
        @endif()
        @endif()

        @else
        <div class="col-md-12">

            <div class="alert alert-info">

                <b>Current Status : Token Pending from dealer </b>


            </div>
        </div>
        @endif()
        <div class="row">

            <div class="col-md-12">
                @if(empty($checklegalrequest))
                <div class="alert alert-info">
                    <h3><b>Want to raise request for legal check ?</b> <button id="legalCheckBtn" class="btn btn-primary  btn-sm">
                            Raise Legal check
                        </button></h3>


                </div>
                @else
                @php
                $color = 'info';
                if($checklegalrequest->status == 'Pending'){
                $color = 'warning';

                }else{
                $color = 'success';

                }





                @endphp

                <div class="alert alert-{{ $color }}">
                    <h3><b>Request has been Sent to the legal department</b>







                    </h3>
                    <h5><b>Current Status : </b> <span style="font-weight:900">{{$checklegalrequest->status ?? ''}} </span>

                        <div class="accordion" id="accordionExample">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        View Detail
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse " aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        @php
                                        $vehicallist = DB::table('vehiclechallan')->where('lead_id',$lead->id)->first();


                                        @endphp
                                        @if(!empty($vehicallist))

                                        <div class="col-xxl-9 alert alert-info">
                                                <a  href="{{url('/admin/realeasecustomerprice/'.$lead->id)}}" class="btn btn-sm btn-primary">View Customer Offered Prices</a>

                                                @php
    if ($lead->customer_acceptence == 1) {
        $custmerMessage = 'Accepted';
    } elseif ($lead->customer_acceptence == 2) {
        $custmerMessage = 'Rejected';
    } else {
        $custmerMessage = 'Pending';
    }
@endphp


                                                <h3 class="btn btn float-end">Customer Price Acceptence  Status:<b>{{$custmerMessage}} {{$lead->customer_acceptence_date}}</b>
                                            
                                                
                                                

                                        </div>

                                        <div class="col-xxl-9 ">
                                            <div class="card-body">
                                                <div class="tab-content">
                                                    <div class="tab-pane active" id="personalDetails" role="tabpanel">
                                                        <div class="row">
                                                            <h6 class="title mb-4 ps-0"><b>Challan Information</b></h6>
                                                            <div id="getchallandetails">
                                                                <div class="table-responsive table-bordered table-card">
                                                                    <table class="table table-nowrap mb-0" style="font-size: 80%;">
                                                                        <thead class="table-light">
                                                                            <tr>

                                                                                <th scope="col">Id</th>
                                                                                <th scope="col">State</th>
                                                                                <th scope="col">Violation</th>
                                                                                <th scope="col">Amount</th>
                                                                                <th scope="col">Status</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>

                                                                            @php
                                                                            $vehicleinfo = !empty($vehicallist->challan_details) ? json_decode($vehicallist->challan_details) : [];
                                                                            @endphp

                                                                            @if(!empty( $vehicleinfo))
                                                                            @foreach($vehicleinfo as $key => $challan)
                                                                            <tr>
                                                                                <td>
                                                                                    {{++$key}}
                                                                                </td>
                                                                                <td>{{ $challan->challanNumber  }}</td>
                                                                                <td>{{ $challan->offenseDetails}}</td>
                                                                                <td>{{ $challan->amount}}</td>
                                                                                <td><span class="badge bg-danger">{{ $challan->challanStatus }}</span></td>

                                                                            </tr>
                                                                            @endforeach
                                                                            @endif()

                                                                        </tbody>
                                                                    </table>
                                                                    <h6 class="title mb-2 mt-3 ps-0"><b>Hypothecation/ Theft/ Top up loan</b></h6>
                                                                    <table class="table table-nowrap mb-0" style="font-size: 80%;">
                                                                        <thead class="table-light">
                                                                            <tr>

                                                                                <th scope="col">Id</th>
                                                                                <th scope="col">Details</th>
                                                                                <th scope="col">Occurance</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>

                                                                            @php
                                                                            $challanindfo = !empty($vehicallist->challan_details) ? json_decode($vehicallist->challan_details) : [];
                                                                            @endphp


                                                                            <tr>
                                                                                <td>
                                                                                    1
                                                                                </td>
                                                                                <td class="text-nowrap">
                                                                                    Hypothecation
                                                                                </td>
                                                                                <td><b> {{ $vehicallist->hypothecation == 1 ? 'Yes their is Hypothecation on this car' :  'No Hypothecation' }}</b>
                                                                                    </br>

                                                                                    @if($vehicallist->hypothecation == 1)

                                                                                    Hypothication Amount : <b> ₹ {{$vehicallist->hypothecation_amount }}</b>
                                                                                    </br>
                                                                                    Hypothication Bank name : <b> {{$vehicallist->hypothecation_bank_name }}</b>
                                                                                    @endif</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>
                                                                                    2
                                                                                </td>
                                                                                <td class="text-nowrap">
                                                                                    Theft
                                                                                </td>

                                                                                <td>{{ $vehicallist->theft == 1 ? 'theft' :  'No theft' }}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>
                                                                                    2
                                                                                </td>
                                                                                <td class="text-nowrap">
                                                                                    Top up loan
                                                                                </td>
                                                                                <td>
                                                                                    <b> {{ $vehicallist->top_up_load == 1 ? '  Yes their is  Top up loan on this car  ' :  'No Top up loan' }}
                                                                                    </b>
                                                                                    </br>

                                                                                    @if($vehicallist->top_up_load == 1)

                                                                                    Top up loan Amount : <b>₹ {{$vehicallist->top_up_load_amount ?? 0  }}</b>
                                                                                    </br>
                                                                                    Top up loan Bank name : <b> {{$vehicallist->top_up_load_bank_name ?? 0 }}</b>
                                                                                    @endif
                                                                                </td>
                                                                            </tr>

                                                                        </tbody>
                                                                    </table>



                                                                    @if(!empty($vehicallist))
                                                                    <h6 class="title mt-3"><b>Full Information</b></h6>
                                                                    <div class="table-responsive">
                                                                        <table class="table table-bordered table-nowrap mb-0" style="font-size: 80%;">
                                                                            <thead class="table-light">
                                                                                <tr>
                                                                                    <th scope="col">Id</th>
                                                                                    <th scope="col">Detail</th>
                                                                                    <th scope="col">Occurance</th>

                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>

                                                                                @php
                                                                                $challanindfo = !empty($vehicallist->challan_details) ? json_decode($vehicallist->challan_details) : [];
                                                                                @endphp

                                                                                <form id="submitlegalformservicecharge" method="post">
                                                                                    @csrf()
                                                                                    <tr>
                                                                                        <td>1</td>
                                                                                        <td>
                                                                                            Final Settlement
                                                                                        </td>
                                                                                        <td>
                                                                                            <input type="number" value="{{$customer_price ?? '0' }}" name="final_settlement" required onkeydown="totalamount()" onkeyup="totalamount()" placeholder=" Your Customer Settlement Amount" id="final_settlement" readonly>
                                                                                            {{-- @if($vehicallist->status == 0)
                                                                                            <a type="button" class="btn btn-primary btn-sm" onclick="customerprice('1')">Approve</a>
                                                                                            <a type="button" class="btn btn-danger btn-sm" onclick="customerprice('2')">Reject</a>
                                                                                            @elseif($vehicallist->status  == 2)
                                                                                            <a type="button" class="btn btn-danger btn-sm" >Rejected</a >
                                                                                            @else
                                                                                            <a type="button" class="btn btn-primary btn-sm">Approved</a>
                                                                                            @endif --}}
                                                                                        </td>

                                                                                    </tr>
                                                                                    @if($vehicallist->status == 2)
                                                                                    <tr>
                                                                                        <td>1</td>
                                                                                        <td>
                                                                                            Customer Expected price
                                                                                        </td>
                                                                                        <td>
                                                                                            <input type="number" value="0" name="customer_expected_price" required if="customer_expected_price">
                                                                                        </td>
                                                                                    </tr>
                                                                                    @else
                                                                                    <tr id="showcustomerprice" style="display:none;">
                                                                                        <td>1</td>
                                                                                        <td>
                                                                                            Customer price
                                                                                        </td>
                                                                                        <td>
                                                                                            <input type="number" value="0" name="customer_expected_price" required if="customer_expected_price">
                                                                                        </td>
                                                                                        {{-- <button type="submit" class="btn btn-primary btn-sm mb-3" >submit</button> --}}
                                                                                    </tr>
                                                                                    @endif


                                                                                    <!-- <tr>
                                                                                        <td>2</td>

                                                                                        <td class="text-nowrap">
                                                                                            Hypothecation
                                                                                        </td>
                                                                                        <td>
                                                                                            <b> {{ $vehicallist->hypothecation == 1 ? 'Yes their is Hypothecation on this car' :  'No Hypothecation' }}</b>
                                                                                            </br>

                                                                                            @if($vehicallist->hypothecation == 1)

                                                                                            Hypothication Amount : <b> ₹ {{$vehicallist->hypothecation_amount }}</b>
                                                                                            </br>
                                                                                            Hypothication Bank name : <b> {{$vehicallist->hypothecation_bank_name }}</b>
                                                                                            @endif
                                                                                        </td>

                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>3</td>
                                                                                        <td>
                                                                                            Theft
                                                                                        </td>
                                                                                        <td>
                                                                                            {{ $vehicallist->theft == 1 ? 'theft' :  'No theft' }}
                                                                                        </td>

                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>4</td>
                                                                                        <td>
                                                                                            Top up loan
                                                                                        </td>
                                                                                        <td>
                                                                                            <b> {{ $vehicallist->top_up_load == 1 ? '  Yes their is  Top up loan on this car  ' :  'No Top up loan' }}
                                                                                            </b>
                                                                                            </br>

                                                                                            @if($vehicallist->top_up_load == 1)

                                                                                            Top up loan Amount : <b>₹ {{$vehicallist->top_up_load_amount ?? 0  }}</b>
                                                                                            </br>
                                                                                            Top up loan Bank name : <b> {{$vehicallist->top_up_load_bank_name ?? 0 }}</b>
                                                                                            @endif
                                                                                        </td>

                                                                                    </tr>  -->

                                                                                    <tr>
                                                                                        <td>2</td>
                                                                                        <td>
                                                                                            Party Pheshi
                                                                                        </td>
                                                                                        <td>
                                                                                            {{ $vehicallist->party_pheshi == 1 ? 'Party Pheshi' :  'No Party Pheshi' }}

                                                                                            </br>

                                                                                            @if($vehicallist->party_pheshi == 1)

                                                                                            <b> Party Pheshi Amount : {{$vehicallist->party_pheshi_amount }}</b>


                                                                                            @endif
                                                                                        </td>

                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>3</td>
                                                                                        <td>
                                                                                            NOC Availibility
                                                                                        </td>
                                                                                        <td>
                                                                                            {{ $vehicallist->noc_availiblity == 1 ? 'Yes NOC Availibility' :  'No NOC Availibility' }}

                                                                                            </br>

                                                                                            @if($vehicallist->noc_availiblity == 1)

                                                                                            NOC Availibility Image :
                                                                                            <a href="{{ asset('uploads/noc_image/'.$vehicallist->noc_availiblity_image) }}" target="_blank"><img src="{{ asset('uploads/noc_image/'.$vehicallist->noc_availiblity_image) }}" alt="" width="100"></a>
                                                                                            @else
                                                                                            <br>
                                                                                            <b> Amount Hold : {{$vehicallist->noc_availiblity_amount }}</b>
                                                                                            @endif
                                                                                        </td>

                                                                                    </tr>

                                                                                    <tr>
                                                                                        <td>4</td>
                                                                                        <td>
                                                                                            Service Charge taken from the customer ?
                                                                                        </td>
                                                                                        <td>

                                                                                            <input type="number" placeholder="enter service charge" onkeyup="totalamount()" onkeydown="totalamount()" value="{{ $vehicallist->service_charge ?? '0'}}" name="service_charge" id="service_charge">

                                                                                            {{-- @if(getlogindetail('role')=='Retail Associate')
                                                                                            <button type="submit" class="btn btn-secondary btn-sm waves-effect Fwaves-light">Submit</button>

                                                                                            @endif() --}}

                                                                                        </td>

                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>5</td>
                                                                                        <td>
                                                                                            RC Lost
                                                                                        </td>
                                                                                        <td>

                                                                                            <input type="number" placeholder="enter rc lost amount" onkeyup="totalamount()" onkeydown="totalamount()" value="{{ $vehicallist->rc_lost_amount ?? '0'}}" name="rc_lost" id="rc_lost">

                                                                                        </td>

                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>6</td>
                                                                                        <td>
                                                                                            <select class="form-select mb-3" aria-label="Default select example" id="challanstatus" name="challanstatus" required>
                                                                                                <option value="1" selected>Deduction</option>
                                                                                                <option value="2">Hold Back</option>
                                                                                            </select>
                                                                                        </td>
                                                                                        <td>
                                                                                            @php
                                                                                            $vehicleinfo = !empty($vehicallist->challan_details) ? json_decode($vehicallist->challan_details) : [];
                                                                                            $vahanapitotalchallan = 0;

                                                                                            @endphp

                                                                                            @if(!empty( $vehicleinfo))
                                                                                            @foreach($vehicleinfo as $key => $challan)
                                                                                            @php

                                                                                            $vahanapitotalchallan += $challan->amount;


                                                                                            @endphp


                                                                                            @endforeach
                                                                                            @endif()
                                                                                            <input type="number" placeholder="enter challan amount" onkeyup="totalamount()" onkeydown="totalamount()" value="{{ $vehicallist->challan_amount + $vehicallist->other_challan + $vahanapitotalchallan ?? '0'}}" name="challan_amount" id="challan_amount" readonly>


                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>7</td>
                                                                                        <td>
                                                                                            Insaurance if Expire
                                                                                        </td>
                                                                                        <td>
                                                                                            <input type="number" placeholder="enter insurance if expire" onkeyup="totalamount()" onkeydown="totalamount()" value="{{ $vehicallist->insurance_expire_amount ?? '0'}}" name="insurance_expected" id="insurance_expected">
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>8</td>
                                                                                        <td>
                                                                                            Second Key Lost
                                                                                        </td>
                                                                                        <td>
                                                                                            <input type="number" placeholder="enter second key lost" onkeyup="totalamount()" onkeydown="totalamount()" value="{{ $vehicallist->second_key_lost_amount ?? '0'}}" name="second_key_lost" id="second_key_lost">

                                                                                            @if(empty($vehicallist->second_key_lost_amount))
                                                                                            <button type="submit" class="btn btn-secondary btn-sm waves-effect Fwaves-light">Submit</button>
                                                                                            @endif()

                                                                                        </td>

                                                                                    </tr>
                                                                                </form>
                                                                                <tr>
                                                                                    <td></td>
                                                                                    <td>
                                                                                        Total
                                                                                    </td>
                                                                                    <td>
                                                                                        <b>₹<span id="totalamountsettlement"> {{$vehicallist->totalfinalamount ?? 0}}</span></b>
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>

                                                                    @endif()
                                                                </div>
                                                            </div>
                                                        </div>


                                                        <!--end row-->
                                                        {{-- </form> --}}
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                        @endif()
                                    </div>
                                </div>
                            </div>






                    </h5>

                </div>
                @endif()
            </div>
        </div>
        @endif()
        <div class="col-md-9">
            <h1 class="text-center text-success">{{$lead->unique_id ?? ''}}

            </h1> </br>
            @if($lead->request_for == 'Car Health Report')
            @php
            $orderPaymentStatus = DB::table('carhealthorders')->where('pdi_id',$lead->id)->first();

            @endphp
            @if(!empty($orderPaymentStatus))

            <h3 class="text-center text-@if($orderPaymentStatus->status=='Pending'){{'danger'}}@else{{'success'}}@endif()">Payment Status: {{$orderPaymentStatus->status ?? '  '}}</h3>

            @endif()

            @endif()
        </div>

        @if(getlogindetail('role')=='admin' || getlogindetail('role')=='Retail Associate' || getlogindetail('role')=='Manager' || getlogindetail('role')=='Senior Retail Associate' )
        <div class="col-md-3 mt-3">
            <a href="{{url('admin/generate-pr/'.$lead->id)}}" class="btn btn-primary"> Purchase Request</a>
        </div>




        @endif()


    </div>

    <div class="row">

        @if(getlogindetail('name') !='SAURAV SARAN')


        <div class="col-md-8">

            <div class="crmprogress">
                <div class="mainWrapper">
                    <div class="statusBar">
                        <span class="pBar"></span>
                        <div class="node n0 done nConfirm0">
                            <div class="main done m0 done nConfirm0"></div>
                            <span class="text t0 done nConfirm0">Not In Action</span>
                        </div>
                        <div class="node n1 nConfirm1">
                            <div class="main m1 nConfirm1"></div>

                            <span class="text t1 nConfirm1">Interesed</span>
                        </div>
                        <div class="node n2 nConfirm2">
                            <div class="main m2 nConfirm2"></div>

                            <span class="text t2 nConfirm2">Inspection</span>
                        </div>
                        <div class="node n3 nConfirm3">
                            <div class="main m3 nConfirm3"></div>
                            <span class="text t3 nConfirm3">Report Generated</span><br>
                            <span id="showinspectionreport" style="display:none;">

                                <a href="{{url('admin/inspections/report/'.$lead->id)}}" class="btn"></a>
                            </span>
                        </div>
                        <div class="node n4 nConfirm4">
                            <div class="main m4 nConfirm4"></div>
                            <span class="text t4 nConfirm4">UCP</span>
                        </div>
                        <div class="node n5 nConfirm5">
                            <div class="main m5 nConfirm5"></div>
                            <span class="text t5 nConfirm5">In Negotiation</span>
                        </div>
                        <div class="node n6 nConfirm6">
                            <div class="main m6 nConfirm6"></div>
                            <span class="text t6 nConfirm6">Precured</span>
                        </div>
                        <div class="node n7 nConfirm7">
                            <div class="main m7 nConfirm7"></div>
                            <span class="text t7 nConfirm7">Auction</span>
                        </div>
                    </div>
                    <!-- <div class="buttonHolder">
			<div class="progressbutton b-back disabled" id="back">Back</div>
			<div class="progressbutton b-next" id="next">Next</div>
		</div> -->
                </div>

            </div>
        </div>

        @endif()
        <div class="col-md-4 mt-3">

            <div class="card mx-3" style="border-radius:10px; box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;">
                <table class="table table-bordered">
                    <thead style="background: #454a56; color: white;">
                        <tr>
                            <th> From </th>
                            <th> To </th>
                            <th> TimeStamp </th>
                        </tr>
                    </thead>
                    <tbody>

                        @php
                        $arr = array();
                        $assign = App\Models\Assign_lead::where('lead_id',$lead->id)->first();

                        if(!empty($assign)) {
                        array_push($arr, array('user_id' => $assign->user_id, 'assigned_by' => $assign->asigned_by, 'created_at' => $assign->created_at));
                        }

                        $assign = App\Models\AssignLeadToCJ::where('lead_id',$lead->id)->first();
                        if(!empty($assign)) {
                        array_push($arr, array('user_id' => $assign->cj_id, 'assigned_by' => $assign->assigned_by, 'created_at' => $assign->created_at));
                        }

                        $assign = App\Models\AssignToB2B::where('lead_id',$lead->id)->first();
                        if(!empty($assign)) {
                        array_push($arr, array('user_id' => $assign->user_id, 'assigned_by' => $assign->assigned_by, 'created_at' => $assign->created_at));
                        }

                        $assign = App\Models\LeadAssignToQc::where('lead_id',$lead->id)->first();
                        if(!empty($assign)) {
                        array_push($arr, array('user_id' => $assign->qc_id, 'assigned_by' => $assign->assigned_by, 'created_at' => $assign->created_at));
                        }

                        $assign = App\Models\FurtherAssigned::where('lead_id',$lead->id)->first();
                        if(!empty($assign)) {
                        array_push($arr, array('user_id' => $assign->assigned_user, 'assigned_by' => $assign->assigned_by, 'created_at' => $assign->created_at));
                        }

                        $assign = App\Models\SraAssign::where('lead_id',$lead->id)->first();
                        if(!empty($assign)) {
                        array_push($arr, array('user_id' => $assign->assigned_user, 'assigned_by' => $assign->assigned_by, 'created_at' => $assign->created_at));
                        }

                        $assign = DB::table('assign_lead_to_drm')->where('lead_id',$lead->id)->first();

                        if(!empty($assign)) {
                        array_push($arr, array('user_id' => $assign->drm_id, 'assigned_by' => $assign->assigned_by, 'created_at' => $assign->created_at));
                        }
                        $assign = DB::table('assign_lead_to_fbca')->where('lead_id',$lead->id)->first();

                        if(!empty($assign)) {
                        array_push($arr, array('user_id' => $assign->ca_id, 'assigned_by' => $assign->assigned_by, 'created_at' => $assign->created_at));
                        }


                        if(!empty($arr)) {
                        $newarr = array_multisort(array_column($arr, 'created_at'), SORT_ASC, $arr);
                        }





                        @endphp

                        @if(!empty($arr))
                        @foreach($arr as $value)
                        <tr class="prescription-row">
                            <td style="font-size: 12px">
                                @php $user = App\Models\User::where('id',$value['assigned_by'])->first(); @endphp
                                {{ $user->name ?? '' }} <br>
                                ({{ $user->role ?? '' }})
                            </td>
                            <td style="font-size: 12px">
                                @php $user = App\Models\User::where('id',$value['user_id'])->first(); @endphp
                                {{ $user->name ?? '' }} <br>
                                ({{ $user->role ?? '' }})
                            </td>
                            <td style="font-size: 12px">
                                @php
                                $date = $value['created_at'];
                                $date = strtotime($date);
                                echo date('d M, Y h:i a', $date);
                                @endphp
                            </td>
                        </tr>
                        @endforeach
                        @endif
                    </tbody>
                </table>
            </div>


        </div>
    </div>
    <div class="row">
        <div class="col-md-7">
            <form method="post" action="{{route('leads.update',$lead->id)}}" id="addleader" enctype="multipart/form-data">
                @csrf()
                @method('PATCH')
                <div class="card">
                    <div class="text-muted">
                        <div id="demographics" class="mb-5 mx-3" style="border-radius:10px; box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;">
                            <div class="accordion custom-accordionwithicon" id="accordionWithicon">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="accordionwithiconExample1">
                                        <button class="accordion-button text-success" type="button" data-bs-toggle="collapse" data-bs-target="#accor_iconExamplecollapse1" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">
                                            <i class="ri-global-line"></i> Basic Information
                                        </button>
                                    </h2>
                                    <div id="accor_iconExamplecollapse1" class="accordion-collapse collapse show" aria-labelledby="accordionwithiconExample1" data-bs-parent="#accordionWithicon">
                                        <div class="accordion-body">
                                            <div class="row">
                                                <div class="col-md-3 mb-3">
                                                    <label>Client Name</label>
                                                    <input type="text" {{$disabled}} class="form-control" value="{{$lead->cli_name}}" name="cli_name" placeholder="Enter First Name">
                                                    @error('cli_name')
                                                    <div class="text-danger">{{$message}}</div>
                                                    @enderror()
                                                </div>
                                                @if(getlogindetail('role')!='admin')
                                                @php $type = 'hidden';
                                                $label = "";


                                                @endphp

                                                @else()
                                                @php $type = 'number';
                                                $label = "<label>Mobile Number</label>";


                                                @endphp
                                                @endif()


                                                <div class="col-md-3 mb-3">
                                                    {!! $label !!}
                                                    <input {{$disabled}} oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" type="{{$type}}" maxlength="10" value="{{$lead->mobile}}" class="form-control" name="mobile" placeholder="Enter Mobile Number">
                                                    @error('mobile')
                                                    <div class="text-danger">{{$message}}</div>
                                                    @enderror()
                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label>Email</label>
                                                    <input type="email" value="{{$lead->email}}" class="form-control" name="email" {{$disabled}} placeholder="Enter First Name">
                                                </div>
                                                <div class="col-md-3 mb-3 ">
                                                    <label> Request For</label>
                                                    <select class="form-control" {{$disabled}} name="request_for">
                                                        <option value="">Select </option>
                                                        <option value="Buy" {{($lead->request_for == 'Buy') ?  'selected' : ''}}>Buy
                                                        </option>
                                                        <option value="Sell" {{($lead->request_for == 'Sell') ?  'selected' : ''}}>Sell
                                                        </option>
                                                        <option value="Buy and Sell Both" {{($lead->request_for == 'Buy and Sell Both') ?  'selected' : ''}}>
                                                            Buy and Sell Both</option>
                                                        <option value="Car Health Report" {{($lead->request_for == 'Car Health Report') ?  'selected' : ''}}>
                                                            Car Health Report</option>
                                                    </select>
                                                    @error('request_for')
                                                    <div class="text-danger">{{$message}}</div>
                                                    @enderror()
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label> Address</label>
                                                    <input {{$disabled}} class="form-control" name="address" placeholder="Enter Address" value="{{$lead->address}}">
                                                    <div class="row mt-2">
                                                        <div class="col-md-3">
                                                            <input {{$disabled}} class="form-control" name="city" value="{{$lead->city}}" placeholder=" City" required>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <input {{$disabled}} class="form-control" name="state" placeholder=" State" value="{{$lead->state}}">
                                                        </div>
                                                        <div class="col-md-5">
                                                            <input {{$disabled}} class="form-control" value="{{$lead->postel_code}}" name="postel_code" placeholder="Postel Code">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <label> Country</label>
                                                    <input {{$disabled}} class="form-control" value="{{$lead->country}}" name="country" placeholder="Enter Country">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="shodetailss" class="mb-4 mx-3" style="border-radius:10px; box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;">
                            <div class="accordion custom-accordionwithicon" id="address">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="address">
                                        <button class="accordion-button text-success" type="button" data-bs-toggle="collapse" data-bs-target="#accor_iconExamplecollapse1" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">
                                            <i class="ri-global-line"></i> Car Detail
                                        </button>
                                    </h2>
                                    <div id="accor_iconExamplecollapse1" class="accordion-collapse collapse show" aria-labelledby="address1" data-bs-parent="#address">
                                        <div class="accordion-body">
                                            <div class="row">
                                                <div class="col-md-3 mb-3">
                                                    <label>Brand</label>
                                                    <input {{$disabled}} type="text" class="form-control" value="{{$lead->brand}}" name="brand" placeholder="Enter Brand Name">
                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label>Model</label>
                                                    <input type="text" {{$disabled}} class="form-control" value="{{$lead->model}}" name="model" placeholder="Enter Model ">
                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label>Colour </label>
                                                    <input type="text" {{$disabled}} class="form-control" value="{{$lead->colour}}" name="colour" placeholder="Enter Colour ">
                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label>Kilometer Driven </label>
                                                    <input type="text" {{$disabled}} class="form-control" value="{{$lead->km_driven}}" name="km_driven" placeholder="Enter Kilometer Driven ">
                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label>Expected Price </label>
                                                    <input type="text" {{$disabled}} class="form-control" value="{{$lead->expected_price}}" name="expected_price" placeholder="Enter Expected Price  ">
                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label>Budget Price </label>
                                                    <input type="text" {{$disabled}} class="form-control" value="{{$lead->budget_price}}" name="budget_price" placeholder="Enter Budget Price  ">
                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label>Ownership </label>
                                                    <select class="form-control" name="ownership" {{$disabled}} placeholder="Assign To Team">
                                                        <option value=""> Select</span>
                                                        <option value="1st Ownership" {{($lead->ownership == '1st Ownership') ?  'selected' : ''}}>
                                                            1st Ownership </span>
                                                        <option value="2nd Ownership" {{($lead->ownership == '2nd Ownership') ?  'selected' : ''}}>
                                                            2nd Ownership </span>
                                                        <option value="3rd Ownership" {{($lead->ownership == '3rd Ownership') ?  'selected' : ''}}>
                                                            3rd Ownership </span>
                                                        <option value="4th Ownership" {{($lead->ownership == '4th Ownership') ?  'selected' : ''}}>
                                                            4th Ownership </span>
                                                        <option value="5th Ownership" {{($lead->ownership == '5th Ownership') ?  'selected' : ''}}>
                                                            5th Ownership </span>
                                                    </select>
                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label>Engine Type </label>
                                                    <select class="form-control" name="engine_type" {{$disabled}} placeholder="Assign To Team">
                                                        <option value=""> Select</span>
                                                        <option value="Petrol" {{($lead->engine_type == 'Petrol') ?  'selected' : ''}}>
                                                            Petrol </span>
                                                        <option value="Diesel" {{($lead->engine_type == 'Diesel') ?  'selected' : ''}}>
                                                            Diesel </span>
                                                        <option value="Electric" {{($lead->engine_type == 'Electric') ?  'selected' : ''}}>
                                                            Electric</span>
                                                        <option value="CNG" {{($lead->engine_type == 'CNG') ?  'selected' : ''}}>
                                                            CNG</span>
                                                        <option value="CNG/Petrol" {{($lead->engine_type == 'CNG/Petrol') ?  'selected' : ''}}>
                                                            CNG/Petrol</span>
                                                    </select>
                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label>Registration In</label>
                                                    <input type="text" {{$disabled}} class="form-control" name="registration_in" value="{{$lead->registration_in}}" placeholder="Enter Registration In">
                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label>Transmission</label>
                                                    <select {{$disabled}} class="form-control" name="transmission" placeholder="Assign To Team">
                                                        <option value=""> Select</span>
                                                        <option value="Automatic"> Automatic </span>
                                                        <option value="Manual"> Manual </span>
                                                        <option value="Semi-Automatic"> Semi-Automatic</span>
                                                    </select>
                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label>Lead Generated Date </label>
                                                    <input type="date" {{$disabled}} value="{{$lead->lead_date}}" class="form-control" name="lead_date" value="{{date('Y-m-d')}}">
                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label>Source</label>
                                                    <select class="form-control" name="source" placeholder="Assign To Team" {{$disabled}}>
                                                        <option value=""> Source </span>
                                                            @foreach($source as $listing)
                                                        <option value="{{$listing->name}}" {{($listing->name == $lead->source) ? 'selected' : ''}}> {{$listing->name}}</span>
                                                            @endforeach()
                                                    </select>
                                                    @error('source')
                                                    <div class="text-danger">{{$message}}</div>
                                                    @enderror()
                                                </div>

                                                <input type="hidden" name="lead_ids" value="{{$lead->id}}">

                                                <div class="col-md-12 mb-3">
                                                    <label>Description
                                                        <a onclick="getdescriptionhistory('{{$lead->id}}')" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">
                                                            <i class="ri-information-fill"></i>
                                                        </a>
                                                        <a onclick="getcallhistory('{{$lead->mobile}}')" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight" class="btn btn-sm btn-info">Call Records</a>

                                                    </label>
                                                    <textarea {{$disabled}} class="form-control" name="car_description" rows="3" cols="20">{{$lead->car_description}}</textarea>

                                                    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="user_id" value="{{$lead->user_id}}">
                        <div class="col-md-12 p-2">
                            <div class="text-left">
                                <input type="submit" value=" Submit" class="btn btn-success ">
                            </div>
                        </div>
                        <!-- @if(getlogindetail('role')=='Senior Manager' || getlogindetail('role')=='Manager' || getlogindetail('role')=='admin' || getlogindetail('role')=='Retail Associate' || getlogindetail('role')=='Customer Executive') -->

                        <!-- @endif() -->
                    </div>
                </div>
            </form>
        </div>





        @php
        $managestatus = DB::table('lead_statuses')->where('lead_id',$lead->id)->orderby('id','desc')->limit(1)->get();

        $settlemementamount = DB::table('auctions')->where('lead_id',$lead->id)->first();

        $negotitaion =
        DB::table('customer_negotitions')
        ->join('users','users.id','=','customer_negotitions.add_by')
        ->select('users.id','users.email','users.name','customer_negotitions.*')

        ->where('customer_negotitions.lead_id',$lead->id)
        ->orderby('customer_negotitions.id','desc')
        ->limit(1)->get();

        $bookInspection = DB::table('book_inspections')->where('lead_id',$lead->id)->orderby('id','desc')->limit(1)->get();
        $assigneduser = DB::table('lead_assign_to_qcs')->where('lead_id',$lead->id)->orderby('id','desc')->limit(1)->get();
        $call = DB::table('lead_next_calls')->where('lead_id',$lead->id)->orderby('id','desc')->limit(1)->get();
        @endphp
        <div class="col-md-5" id="showorhiddenucp">
            <!-- Success Alert -->
            <div class="alert alert-success alert-dismissible alert-additional fade show" role="alert">
                <div class="alert-body">

                    <div class="d-flex">
                        <div class="flex-shrink-0 me-3">
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="alert-heading">UNIFICARS price <b><span class="showpriceucp"></span></b></h5>

                            @if(!empty($settlemementamount))

                            <h5 class="alert-heading">Settlement Amount : <b>{{ $settlemementamount->settlement_amout ?? 'Not Decided Yet!' }}</b></h5>
                            @endif()



                        </div>
                        <!-- Placement Offcanvas -->
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn btn-info btn-sm" onclick="gethistory('{{$lead->id}}')" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">View History</button>
                        </div>
                        <!-- right offcanvas -->
                        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel"></div>

                    </div>

                </div>


                <form method="post" class="remark" action="{{url('admin/customer-negotitation')}}" id="remarks-form">
                    @csrf()
                    <input type="hidden" name="lead_id" value="{{$lead->id}}">
                    <div class="card mx-3" style="border-radius:10px; box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;">
                        <table class="table table-bordered">
                            <thead style="background: #454a56;    color: white;">
                                <tr>
                                    <th style="font-size:0.8rem;"> Customer Remark</th>
                                    <th style="font-size:0.8rem;">Customer Expected price</th>
                                    <th style="font-size:0.8rem;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="prescription-row">
                                    <td>
                                        <textarea type="text" data-bs-toggle="tooltip" class='form-control' data-bs-placement="top" title="{{ $negotitaion[0]->name ??'' }}" placeholder="Enter Remark" name="customer_remark" required>{{ $negotitaion[0]->customer_remark  ?? ''}}</textarea>
                                    </td>
                                    <td>
                                        <textarea type="text" data-bs-toggle="tooltip" class='form-control' data-bs-placement="top" title="{{ $negotitaion[0]->name ??'' }}" placeholder="Enter Price" name="customer_price" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>{{ $negotitaion[0]->customer_price  ?? ''}}</textarea>

                                    </td>
                                    <td>
                                        <select class="form-control" name="leadstatus" required>
                                            <option value="">Select Status</option>
                                            <option value="1">Hot Lead</option>
                                            <option value="2">Warm Lead</option>
                                            <option value="3">Cold Leads</option>
                                            <option value="4">Customer Sold this car</option>
                                        </select>
                                    </td>
                                </tr>
                                @php
                                $statusremark = DB::table('raleadremarks')->where('lead_id',$lead->id)->orderby('id','desc')->first();

                                @endphp

                                @if(!empty($statusremark))

                                <tr>
                                    <div class="alert alert-warning">
                                        Lead Current Status :

                                        @if($statusremark->status == 1)
                                        <b>Hot Lead</b>

                                        @endif()
                                        @if($statusremark->status == 2)
                                        <b>Warm Lead</b>

                                        @endif()
                                        @if($statusremark->status == 3)
                                        <b>Cold Lead</b>

                                        @endif()
                                        @if($statusremark->status == 4)
                                        <b>Customer Sold this car</b>

                                        @endif()



                                    </div>
                                </tr>
                                @endif()
                            </tbody>
                        </table>


                        <div class="row p-3">
                            <div class="col-md-10"></div>
                            <div class=" col-md-2 ">
                                <div class="hstackloader"></div>
                                <div class="hstack gap-2 justify-content-end">
                                    <input type="submit" class="btn btn-success" value="submit">
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-md-5" id="showorhiddenappointment">

            <form method="post" class="remark" action="{{route('lead-remarks.store')}}" id="remarks-form">
                @csrf()
                <input type="hidden" name="lead_id" value="{{$lead->id}}">
                <div class="card mx-3" style="border-radius:10px; box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;">
                    <table class="table table-bordered">
                        <thead style="background: #454a56;    color: white;">
                            <tr>
                                <th> Comments


                                    <button class="btn btn-info btn-sm" onclick="getcommenttshistory('{{$lead->id}}')" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">View History</button>

                                </th>
                                <th> Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="prescription-row">
                                <td>
                                    <textarea type="text" class='form-control' placeholder="Enter Remark" name="remark" required>{{$managestatus[0]->remark ?? ''}}</textarea>
                                </td>
                                <td>
                                    <select class="form-control" required name="status" onchange="viewstatus(this.value)">
                                        <option value="">select status</option>
                                        <option value="pending" {{selectedOption($managestatus[0]->status ?? '' ,'pending') }}>Busy and arrange call</option>
                                        <option value="declined" {{selectedOption($managestatus[0]->status ?? '' ,'declined')}}>Not Interested</option>
                                        <option value="interested" {{selectedOption($managestatus[0]->status ?? '' ,'interested')}}>Interested</option>
                                        <option value="materialised" {{ selectedOption($managestatus[0]->status ?? '' ,'materialised')}}>Materialised</option>
                                        <option value="cancel" {{selectedOption($managestatus[0]->status ?? '' ,'Out of Location') }}>Out of Location</option>
                                        @if(getlogindetail('role') !='Drm')
                                        <option value="inspection" {{ selectedOption($managestatus[0]->status ?? '' ,'inspection')}}> Book Inspection</option>
                                        <option value="cancel" {{selectedOption($managestatus[0]->status ?? '' ,'cancel') }}>Canceled Inspection</option>
                                        @endif()
                                    </select>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="appointment" id="book" style="display: none;">
                        <div class="col-md-12 mt-3">
                            <div class="card">
                                <table class="table table-bordered table-prescription">
                                    <thead style="background: #454a56;    color: white;">
                                        <tr>
                                            <th> Appointment Date</th>
                                            <th> Appointment Time</th>
                                            @php $array = ['Manager', 'admin', 'Retail Associate']; @endphp
                                            @if(in_array(getlogindetail('role'),$array))
                                            <th> Assign to</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="prescription-row">
                                            <td>
                                                <input type="date" value="{{$bookInspection[0]->inspection_date ?? ''}}" class="form-control" id="validationCustom02" name="inspection_date" placeholder="Appointment Date">
                                            </td>
                                            <td>
                                                <input type="time" value="{{$bookInspection[0]->inspection_time ?? ''}}" class="form-control" id="validationCustom02" name="inspection_time" placeholder="Appointment Time">
                                            </td>
                                            @if(in_array(getlogindetail('role'),$array))
                                            <td>
                                                <select class="form-control" name="assign_to">
                                                    <option value="">select status</option>
                                                    @if(count($staff) > 0 ))
                                                    @foreach($staff as $stafflisting)
                                                    <option value="{{$stafflisting->users->id ?? ''}}" {{selectedOption($stafflisting->users->id ?? -19 ,$assigneduser[0]->qc_id ?? -2)}}>{{$stafflisting->users->name ?? ''}} - {{$stafflisting->users->role ?? ''}}</option>
                                                    @endforeach()
                                                    @endif()
                                                </select>
                                            </td>
                                            @endif
                                        </tr>


                                        <tr class="prescription-row">
                                            @if(getlogindetail('role') == 'Quality Check')
                                            @php $assignedd =DB::table('assign_lead_to_c_j_s')->where('lead_id',$lead->id ?? 0)->get()

                                            @endphp
                                            @if( count($assignedd) > 0 )
                                            @php $selectedCjId =$assignedd[0]->cj_id ; @endphp

                                            @else
                                            @php $selectedCjId =0; @endphp
                                            @endif()
                                            <td colspan="2">
                                                <label>Assigned to Car Jockey</label>
                                                <select class="form-control" name="assign_to" onchange="changestatus('{{ $lead->id }}', this.value)">
                                                    <option value="">select status</option>
                                                    @if(count($staff) > 0 ))
                                                    @foreach($staff as $stafflisting)
                                                    <option value="{{$stafflisting->users->id ?? ''}}" {{selectedOption($stafflisting->users->id ?? -19 ,$selectedCjId)}}>{{$stafflisting->users->name ?? ''}} - {{$stafflisting->users->role ?? ''}}</option>
                                                    @endforeach()
                                                    @endif()
                                                </select>

                                                <span id="status_{{$lead->id}}"></span>
                                            </td>
                                            @endif
                                        </tr>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="arrangecall" id="call" style="display: none ;">
                        <div class="col-md-12 mt-3">
                            <div class="card">
                                <table class="table table-bordered table-prescription">
                                    <thead style="background: #454a56;    color: white;">
                                        <tr>
                                            <th> Next Call Date </th>
                                            <th> Next Call Time</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="prescription-row">
                                            <td>
                                                <input type="date" value="{{$call[0]->nextcall_date ?? date('Y m d')}}" class="form-control" id="validationCustom02" name="nextcall_date" placeholder="Next Call Date">
                                            </td>
                                            <td>
                                                <input type="time" value="{{$call[0]->nextcall_time ?? ''}}" class="form-control" id="validationCustom02" name="nextcall_time" placeholder="Next Call time">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="row p-3">
                        <div class="col-md-10"></div>
                        <div class=" col-md-2 ">
                            <div class="hstackloader"></div>
                            <div class="hstack gap-2 justify-content-end">
                                <input type="submit" class="btn btn-success" value="submit">
                            </div>
                        </div>
                    </div>
                    <!-- @if(getlogindetail('role')=='Manager' || getlogindetail('role')=='admin' || getlogindetail('role')=='Retail Associate' || getlogindetail('role')=='Senior Retail Associate'|| getlogindetail('role')=='Customer Executive') -->

                    <!-- @endif() -->
                </div>







            </form>

        </div>










    </div>

    @if($lead->request_for =='Scrap')
    @php 


    $scrapstatus = DB::table('scrap_updates')->where('lead_id',$lead->id)->first();

    @endphp
    <div class="row">
        <div class="col-md-6"></div>
        <div class="col-md-5 card P-3">
            <div class="card">
                <h3>Update Scrap Info</h3>
            </div>
            </hr>
            <form method="post" action="{{route('leads.scrapstatus')}}" enctype="multipart/form-data">
                @csrf()
                <input type="hidden" name="lead_id" value="{{$lead->id}}"> 
                <div style="margin-top:20px;">
                    <label>Pickup Done</label>
                    <select class="form-control" name="is_pickup">
                        <option value="">Select Pickup</option>
                        <option value="1" @if(!empty($scrapstatus)) @if($scrapstatus->is_pickup ==1) {{'selected'}} @endif()@endif()>Yes</option>
                        <option value="0" @if(!empty($scrapstatus))@if($scrapstatus->is_pickup ==0) {{'selected'}} @endif() @endif()>NO</option>

                    </select>
                </div>

                <div style="margin-top:20px;">
                    <label>Payment Done</label>
                    <select class="form-control" name="payment_done">
                        <option value="">Select Payment</option>
                        <option value="1" @if(!empty($scrapstatus)) @if($scrapstatus->payment_done ==1) {{'selected'}} @endif()@endif()>Yes</option>
                        <option value="0" @if(!empty($scrapstatus)) @if($scrapstatus->payment_done ==0) {{'selected'}} @endif()@endif()>NO</option>

                    </select>
                </div>
                <div style="margin-top:20px;">
                    <label>Payment Amount!</label>
                    <input type="number" class="form-control" value="@if(!empty($scrapstatus)){{$scrapstatus->payment_amount}}@endif()" name="payment_amount" placeholder="Enter Amount !">
                </div>
                <div style="margin-top:20px;">
                    <label>Disposed Ceritificate </label>
                    <input type="file" class="form-control" name="disposed_image" accept="image/*" placeholder="Enter Amount of disposed!">
                </div>
                @if(!empty($scrapstatus))
                        @if(!empty($scrapstatus->disposed_ceritficate))
                            <a href="{{asset('uploads/prdocx/'.$scrapstatus->disposed_ceritficate)}}" target="__blank">
                            <img src="{{asset('uploads/prdocx/'.$scrapstatus->disposed_ceritficate)}}" height="100" width="200">
                            </a>
                        @endif()
                
                
                @endif()
                <div style="margin-top:20px;">
                    <button class="btn btn-primary " type="submit">Submit</button>

                </div>
            </form>


        </div>
    </div>

    @endif()




    <!-- for Retail associate -->


</div>
@php
$pducpriceshow = DB::table('vahaan_details')->where('lead_id',$lead->id)->select('id','pd_tcp')->first();

@endphp
<script>
    window.onload = function() {
        viewstatus("{{$managestatus[0]->status ?? ''}}");
    };
</script>

<script src="https://code.jquery.com/jquery-3.6.1.js" integrity="sha256-3zlB5s2uwoUzrXK3BT7AX3FyvojsraNFxCc2vC/7pNI=" crossorigin="anonymous"></script>
<script>
    // remark
    $(document).on('submit', '#remarks-form', function(ev) {
        $('.error').html('');
        ev.preventDefault(); // Prevent browers default submit.
        var formData = new FormData(this);
        var error = false;
        var _url = $(this).attr('action');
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
                        '<lord-icon src="https://cdn.lordicon.com/dpinvufc.json" trigger="loop" colors="primsary:#4bb543,secondary:#4bb543" style="width:50px;"> </lord-icon>'
                    );
                    $(".hstack").css('display', 'none');
                    $(".error").text('');
                },
                success: function(result) {
                    if (result.code == 200) {
                        swal(result.message, ' ', 'success');
                        setTimeout(() => {
                            window.location.href = window.location.href;
                        }, 2000)();
                    } else {
                        swal(result.message, ' ', 'error');
                    }
                },
                error: function(show) {
                    $.each(show.responseJSON.errors, function(prefix, val) {
                        $('#' + prefix + '_error').text(val[0]);
                    });
                },
                complete: function() {
                    $(".hstack").css('display', 'flex');
                    $(".hstackloader").text('');
                },
            })
        }
    })

    // negogitition
    $(document).on('submit', '#negogitition-form', function(ev) {
        $('.error').html('');
        ev.preventDefault(); // Prevent browers default submit.
        var formData = new FormData(this);
        var error = false;
        var _url = $(this).attr('action');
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
                        swal(result.message, ' ', 'success');
                        setTimeout(() => {
                            window.location.href = window.location.href;
                        }, 2000)();
                    } else {
                        swal(result.message, ' ', 'error');
                    }
                },
                error: function(show) {
                    $.each(show.responseJSON.errors, function(prefix, val) {
                        $('#' + prefix + '_error').text(val[0]);
                    });
                },
                complete: function() {
                    $(".hstack").css('display', 'flex');
                    $(".hstackloader").text('');
                },
            })
        }
    })


    function gethistory(leadid) {

        $.ajax({
            url: "{{ url('admin/getcustomernegociationhistory') }}",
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

    function getcommenttshistory(leadid) {

        $.ajax({
            url: "{{ url('admin/ce/getcommenttshistory') }}",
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


    function getdescriptionhistory(leadid) {
        $.ajax({
            url: "{{ url('admin/getdescriptionhistory') }}",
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

    function viewstatus(value) {
        $("[name='remark']").val("");


        if (value == 'inspection') {
            $('#book').show();
            $('#call').hide();
            $("[name='inspection_date']").prop("required", true);
            $("[name='inspection_time']").prop("required", true);
            $("[name='assign_to']").prop("required", true);
        } else
        if (value == 'pending') {
            $('#call').show();
        } else {
            $('#book').hide();
            $('#call').hide();
            $("[name='inspection_date']").prop("required", false);
            $("[name='inspection_time']").prop("required", false);
        }
    }
</script>

<script>
    function changestatus(id, value) {

        $.ajax({
            url: "{{ url('admin/assignedFurtherCJ1') }}",
            type: 'post',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                id: id,
                flag: value
            },
            success: function(result) {
                $("#status_" + id).html(result.message);
            }
        })

    }
    var state = 0;

    function showgreebar(state1) {
        // Adds class to make nodes green
        $(".nConfirm" + state1).each(function() {
            $(this).addClass("done");
        });

        // Progress bar animation
        var pBar = (state1 / 6) * 100;
        $(".pBar").css("width", `${pBar}%`);


    }
    @if(!empty($pducpriceshow))

    $('#showorhiddenappointment').hide();
    $('.showpriceucp').html("{{ IND_money_format($pducpriceshow->pd_tcp)}}");
    $('#showorhiddenucp').show();

    @else()
    $('#showorhiddenappointment').show();
    $('#showorhiddenucp').hide();
    @endif()
    var jsLang = '{{$lead->status}}';
    switch (jsLang) {
        case 'inspection':
            state += 2;

            $(".nConfirm1").addClass("done");
            showgreebar(state);
            break;
        case 'inspected':
            state += 3;

            $(".nConfirm2").addClass("done");
            $(".nConfirm1").addClass("done");
            $('#showinspectionreport').show();

            showgreebar(state);


            break;



        case 'interested':
            state += 1;
            $(".nConfirm1").addClass("done");
            (state);
            break;
        case 'In Negotitation':
        case 'Inventory':

            state += 5;
            $(".nConfirm2").addClass("done");
            $(".nConfirm1").addClass("done");
            $(".nConfirm3").addClass("done");
            $(".nConfirm4").addClass("done");
            $(".nConfirm5").addClass("done");
            $('#showinspectionreport').show();


            showgreebar(state);
            break;
        case 'Precured':
        case 'Inventory':
            state += 6;
            $(".nConfirm2").addClass("done");
            $(".nConfirm1").addClass("done");
            $(".nConfirm3").addClass("done");
            $(".nConfirm4").addClass("done");
            $(".nConfirm5").addClass("done");
            $(".nConfirm6").addClass("done");
            $('#showinspectionreport').show();


            showgreebar(state);


            break;

        case 'Auction':
            state += 6;
            $(".nConfirm2").addClass("done");
            $(".nConfirm1").addClass("done");
            $(".nConfirm3").addClass("done");
            $(".nConfirm4").addClass("done");
            $(".nConfirm5").addClass("done");
            $(".nConfirm6").addClass("done");
            $(".nConfirm7").addClass("done");
            $('#showinspectionreport').show();


            showgreebar(state);


            break;
        default:
            console.log('Nobody Wins!');


    }
    $('#legalCheckBtn').click(function() {
        if (confirm("Are you sure you want to raise a legal check?")) {
            $.ajax({
                url: '{{url("admin/raisedlegalcheck")}}',
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    lead_id: '{{$lead->id}}'
                },
                success: function(result) {

                    swal(result.message, ' ', 'success');
                    setTimeout(() => {
                        window.location.href = window.location.href;
                    }, 2000)();


                    // Handle success
                },
                error: function(xhr, status, error) {
                    // Handle error
                    swal(result.message, ' ', 'error');
                }
            });
        }
    });
</script>
<script>
    $('#submitlegalformservicecharge').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        formData.append('lead_id', "{{$lead->id}}"); // Add lead_id to formData
        formData.append('totalfinalamount', $('#totalamountsettlement').html()); // Add lead_id to formData

        $.ajax({
            url: "{{ url('admin/saveservicecharge') }}",
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            processData: false,
            contentType: false,
            data: formData,
            success: function(result) {

                if (result.code == 200) {
                    swal(result.message, ' ', 'success');
                    window.location.reload();

                } else {
                    swal(result.message, ' ', 'error');
                }
            },
            error: function(xhr, status, error) {
                // Handle error response
                console.error(xhr.responseText);
                alert('An error occurred while saving service charge data.');
            }
        });
    });


    function savesc() {

    }

    function finalsettlement() {
        var value = document.getElementById('final_settlement').value;
        $.ajax({
            url: "{{ url('admin/finalsettlement') }}",
            type: 'post',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                lead_id: "{{$lead->id}}",
                final_settlement: value
            },
            success: function(result) {
                if (result.code == 200) {
                    swal(result.message, ' ', 'success');

                } else {
                    swal(result.message, ' ', 'error');
                }
            }
        })
    }
</script>

<script>
    function totalamount() {
        var settlementamount = Number($('#final_settlement').val());
        // var hypothecation = Number("{{$vehicallist->hypothecation_amount ?? 0  }}");
        // var topuploan = Number("{{$vehicallist->top_up_load_amount ?? 0  }}");
        var partypesi = Number("{{$vehicallist->party_pheshi_amount ?? 0  }}");
        var nocamount = Number("{{$vehicallist->noc_availiblity_amount  ?? 0 }}");
        var servuceamount = Number($('#service_charge').val());
        var rclost = Number($('#rc_lost').val());
        var challanamount = Number($('#challan_amount').val());
        var insurance = Number($('#insurance_expected').val());
        var secondkey = Number($('#second_key_lost').val());
        var totalamount = settlementamount - (partypesi + nocamount + servuceamount + rclost + challanamount + insurance + secondkey);
        $('#totalamountsettlement').html(totalamount);
    }

    function totalamountsubmit() {
        var value = $('#totalamountsettlement').html();
        $.ajax({
            url: "{{ url('admin/totalamountsubmit') }}",
            type: 'post',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                lead_id: "{{$lead->id}}",
                totalamount: value
            },
            success: function(result) {
                if (result.code == 200) {
                    swal(result.message, ' ', 'success');

                } else {
                    swal(result.message, ' ', 'error');
                }
            }
        })
    }
</script>
<script>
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

    function customerprice(id) {

        // alert(id);
        if (id == '1') {

            if (confirm("Are you sure you want to be proceed further?")) {


                $.ajax({
                    url: "{{ url('admin/customerexpected') }} ",
                    type: 'post',
                    data: {
                        lead_id: "{{$lead->id}}",
                        status: id
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },

                    success: function(result) {
                        if (result.code == 200) {
                            swal(result.message, ' ', 'success');
                            window.location.reload();

                        } else {
                            swal(result.message, ' ', 'error');
                        }
                    },

                });

            }

        } else if (id == '2') {
            $("#showcustomerprice").css('display', 'contents');

        }
    }
</script>
<script>
    function sendIdToForm(id) {
        // Get the id of the button
        // var buttonId = document.getElementById("agreeButton").id;
        // Set the value of the hidden input field to the button's id
        document.getElementById("status").value = id;
    }
</script>
<script>
    $('#customerexpected').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        formData.append('lead_id', "{{$lead->id}}");
        $.ajax({
            url: "{{ url('admin/customerexpected') }}",
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            processData: false,
            contentType: false,
            data: formData,
            success: function(result) {

                if (result.code == 200) {
                    swal(result.message, ' ', 'success');
                    window.location.reload();

                } else {
                    swal(result.message, ' ', 'error');
                    window.location.reload();
                }
            },
            error: function(xhr, status, error) {
                // Handle error response
                console.error(xhr.responseText);
                alert('An error occurred while saving service charge data.');
            }
        });
    });
</script>

@endsection()
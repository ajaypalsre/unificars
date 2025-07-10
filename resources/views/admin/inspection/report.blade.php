@extends('admin.layout')
@section('leads','active')
@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}" />
<style>
    .container1 {
        width: 102%;
    }

    tr:nth-child(even) {
        background-color: #dddddd;
    }


    .container {
        width: 100%;
    }


    .row {
        --bs-gutter-x: 1.5rem;
        --bs-gutter-y: 0;
        display: flex;
        flex-wrap: wrap;
        margin-top: calc(var(--bs-gutter-y) * -1);
        margin-right: calc(var(--bs-gutter-x) * -.5);
        margin-left: calc(var(--bs-gutter-x) * -.5)
    }

    body {
        font-family: 'Open Sans', sans-serif;
        font-size: 12px !important;
    }

    .card-header {
        padding: 10px 15px 10px 15px;
    }

    .col-md-8 {
        width: 70%;
    }

    .col-md-4 {
        width: 30%;
    }

    .mt--20 {
        margin-top: -15px;
    }

    .p-2 {
        padding: 0px 5px 0px 5px;
    }

    .container_1 {
        width: 100%;
        margin-left: 12px;
        margin-right: 12px;
    }

    .container_2 {
        width: 100%;
        padding: 20px 20px 20px 20px;
    }

    .h4 {
        font-size: 20px;
    }

    .table {
        width: 100%;
    }

    .th_width {
        width: 40%;
        text-align: left;
    }

    .table_1 {
        width: 100%;

    }

    .th_color {
        background-color: #26477a;
        padding: 10px 0px 10px 0px;
        color: #fff;
    }

    .td_color {
        padding: 5px 5px 5px 5px;
    }

    .h5 {
        font-size: 18px;
        text-align: center;
        margin-top: -3px;
    }

    .form_line_2 {
        line-height: 20px;
    }

    p {
        margin: 0px;
    }

    h4,
    h5 {
        margin: 5px 0px;
    }

    table {
        table-layout: fixed;
        width: 100%;
        text-align: "center";
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.1.js" integrity="sha256-3zlB5s2uwoUzrXK3BT7AX3FyvojsraNFxCc2vC/7pNI=" crossorigin="anonymous"></script>
<!-- start page title -->
<div class="row">

    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Report </h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Report</a></li>
                    <li class="breadcrumb-item active">Your Report </li>
                </ol>
            </div>
        </div>
    </div>
</div>
<!-- end page title -->
@if(!empty($report[0]))
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header" style="width: 100%; background-color:#26477a;margin: 26px 0px;">
                <div class="row g-2">
                    <div class="col-3 col-lg-6 col-sm-4 col-xm-4">
                        <img src="{{asset('admin/images/Taca-logo.png')}}" alt="" height="70" style="margin-top:-15px;">
                    </div>


                    <div class="col-4 col-lg-3 col-sm-4 col-xm-4">
                        <div class="text-end ">
                            <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                                <div class="flex-grow-1">
                                    <h4 class="fs-16 mb-1 white">INSPECTION REPORT</h4>
                                    <p class="text-muted fs-12 mb-0 white">{{$leadsdata->unique_id?? ''}}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-5 col-lg-3 col-sm-4 col-xm-4">
                        <div class="text-end">
                            <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                                <div class="flex-grow-1">
                                    <h5 class="fs-13 mb-1 white">By {{$inspector[0]->email ?? ''}}</h5>
                                    <p class="text-muted mb-0 white"> {{ !empty($report[0]->created_at) ? date('Y M d h:i:s',  strtotime($report[0]->created_at)) : ''}}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>



                <div class="card-body">
                    <div class="row mt-2">
                        <div class="col-12 col-lg-6 col-sm-12 col-xm-12">
                            <div class="mt-2">
                                @php

                                $mainimage = DB::table('inspected_images')->where('inspect_detail_id',$report[0]->id )->where('title','Front Main')->orderby('id','desc')->limit(1)->get();
                                @endphp
                                @if(count($mainimage) >0)

                                @if (strpos($mainimage[0]->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) 
                                        @php 

                                       $url =  str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $mainimage[0]->image);


                                        @endphp
                                    <img src="{{$url}}" alt="" style="width:100%;  object-fit: contain; height:400px;">

                              
                                @else  
                                <img src="{{asset('uploads/inpectedImages/'.$mainimage[0]->image)}}" alt="" style="width:100%;  object-fit: contain; height:400px;">
                               
                                @endif
                                @endif()
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 col-sm-12 col-xm-12">
                            <div class="mt-2">
                                <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                                    <div class="flex-grow-1">
                                        <h4 class="fs-16 mb-1 " style="color:#151529;"><b>{{$cars[0]->brand ?? ''}} {{$report[0]->varient ?? $cars[0]->model }}</b></h4>
                                        <!-- <p class="text-muted fs-12 mb-0 ">1.0 TURBO GDI SX+ AT - 2019</p> -->
                                    </div>
                                </div><br>
                                <table class="table ">
                                    <tbody>
                                        <tr class="form_line_2">
                                            <td>Variant</td>
                                            <th>: {{$report[0]->varient ??  ''}} </th>
                                        </tr>
                                        <tr class="form_line_2">
                                            <td>Year Of Manufacturing</td>
                                            <th>: {{ !empty($report[0]->manufacturing_date) ? $report[0]->manufacturing_date  : ''}} </th>
                                        </tr>
                                        <tr class="form_line_2">
                                            <td>Year Of Registration</td>
                                            <th>:{{ $report[0]->registration_date ?? '' }}  </th>
                                        </tr>
                                        @if( getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin'  || getlogindetail('role')=='Legal Check' )
                                        <tr class="form_line_2">
                                            <td> Registration Number</td>
                                            <th>: {{ !empty($report[0]->registration_number) ?    $report[0]->registration_number:   ''}} </th>
                                        </tr>
                                        @else

                                        <tr class="form_line_2">
                                            <td> Registration Number</td>
                                            <th>: {{ !empty($report[0]->registration_number) ? substr($report[0]->registration_number, 0, 4) : '' }} </th>
                                        </tr>

                                     
                                        @endif

                                        <tr class="form_line_2">
                                            <td>No. Of Owner(S) </td>
                                            <th>: {{$report[0]->ownership ?? ''}}</th>
                                        </tr>
                                        <tr class="form_line_2">
                                            <td>Kilometer Driven </td>
                                            <th>: {{$report[0]->km_driven ?? ''}}</th>
                                        </tr>
                                        <tr class="form_line_2">
                                            <td scope="row">Fuel Type</td>
                                            <th>: {{$cars[0]->engine_type ?? ''}}</th>
                                        </tr>

                                    
                                        <tr class="form_line_2">
                                            <td scope="row">RC Availability </td>
                                            <th>: {{$report[0]->rc_availibility ?? ''}}



                                            </th>

                                            @if(getlogindetail('role')=='admin' || getlogindetail('role')=='subadmin' || getlogindetail('role')=='Legal Check'|| getlogindetail('role')=='Admin Support' )
                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','rc')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>
                                            @endif()
                                        </tr>
                                        <tr class="form_line_2">
                                            <td scope="row">Mismatch In RC </td>
                                            <th>: {{$report[0]->mismatched_in_rc ?? ''}}</th>
                                        </tr>
                                        <tr class="form_line_2">
                                            <td scope="row">RTO </td>
                                            <th>: {{$report[0]->rto ?? ''}}</th>

                                        </tr>
                                        <tr class="form_line_2">
                                            <td scope="row">RTO NOC issued ?</td>
                                            <th>: {{$report[0]->rto_noc_issued ?? ''}}</th>
                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','RTO NOC')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>

                                        </tr>
                                        <tr class="form_line_2">
                                            <td scope="row">Insurance Availiblity</td>

                                            <th>: {{$report[0]->insaurance_availibility ?? ''}}</th>
                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','Insaurance')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>

                                        </tr>
                                        <tr class="form_line_2">
                                            <td scope="row">Insurance Validity</td>
                                            <th>: {{$report[0]->insaurance_validity ?? ''}}</th>
                                        </tr>
                                        <tr class="form_line_2">
                                            <td scope="row">Hyphothication</td>
                                            <th>:{{$report[0]->hyphothication ?? ''}} </th>
                                        </tr>
                                        <tr class="form_line_2">
                                            <td scope="row">Loan Status</td>
                                            <th>:{{$report[0]->loan_status ?? ''}} </th>
                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','Loan Closed')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>

                                        </tr>
                                        <tr class="form_line_2">
                                            <td scope="row">Road Tax Paid </td>
                                            <th>:{{$report[0]->road_tax_status ?? ''}} </th>
                                        </tr>
                                        <tr class="form_line_2">
                                            <td scope="row">Chasis number embossing </td>
                                            <th>:{{$report[0]->chassis_number ?? ''}} </th>
                                        </tr>
                                        <tr class="form_line_2">
                                            <td scope="row">Duplicate Key</td>
                                            <th>:{{$report[0]->duplicate_key ?? ''}} </th>

                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','Duplicate Key')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a>

                                            </td>
                                        </tr>
                                        <tr>
                                            <th>
                                                Engine video
                                            </th>
                                            <td>
                                                @php
                                                $ENGINVIDEO = DB::table('inspected_images')->where('inspect_detail_id',$report[0]->id)->where('title','Engine Video')->orderby('id','desc')->first();

                                                @endphp
                                                @if(!empty($ENGINVIDEO) && !empty($ENGINVIDEO->image))

                                                @if (strpos($ENGINVIDEO->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) 

                                                    <a href="{{$ENGINVIDEO->image}}">View</a>
                                                @else 
                                                <a href="{{asset('uploads/inpectedImages/'.$ENGINVIDEO->image ?? '')}}">View</a>

                                                @endif()
                                                @endif()




                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-12 col-lg-12 col-sm-12 col-xm-12">
                            <!-- <div class="mt-2">
                                <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                                    <div class="flex-grow-1">
                                        <h4 class="fs-18 mb-2 " style="color:#151529;"><b> Positive Highlights</b></h4>
                                        <div class="alert alert-success" style="padding:20px; ">
                                            <ul>
                                                <li class="text-muted fs-14 mb-0 black">4 Tyres in Excellent Condition |
                                                    Engine Exhaust is
                                                    colorless | No Back Compression | Auto Climate Control | Sun Roof | Car
                                                    with Safety AirBag | Car with ABS | Power Windows | Music System |
                                                    Steering
                                                    Mounted Audio Controls | Reverse Camera |
                                                    Rear Defogger | Leather Seats
                                                </li>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                            <!-- <div class="col-12 col-lg-6 col-sm-12 col-xm-12">
                            <div class="mt-2">
                                <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                                    <div class="flex-grow-1">
                                        <h4 class="fs-18 mb-2 " style="color:#151529;"><b>Car Details</b></h4>
                                        <div class="" style="padding:20px; ">
                                            <table class="table table-bordered">
                                                <tr>
                                                    <th>Registration Number</th>
                                                    <th>DL1CXXXXXX</th>
                                                </tr>
                                                <tbody>
                                                    <tr>
                                                        <td>City</td>
                                                        <th>New Delh</th>
                                                    </tr>
                                                    <tr>
                                                        <td>Inspection At</td>
                                                        <th>Store</th>
                                                    </tr>
                                                    <tr>
                                                        <td>Branch</td>
                                                        <th>Rohini Sector-7</th>
                                                    </tr>
                                                    <tr>
                                                        <td>Registration Year</td>
                                                        <th>2022</th>
                                                    </tr>
                                                    <tr>
                                                        <td>RTO</td>
                                                        <th>L-01 Mall Road</th>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                            -->
                        </div>
                        <form class="mt-3" id="rejectOrImporve" method="post">
                            @csrf()
                            @method('POST')
                            <div class="col-12 col-lg-12 col-sm-12 col-xm-12">
                                <div class="mt-2">
                                    <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                                        <div class="flex-grow-1">
                                            <h4 class="fs-18 mb-2 " style="color:#151529;"><b>Exterior + Tyres</b></h4>
                                            <div class="" style="padding:20px; ">
                                                <table class="table bg-red table-bordered">
                                                    <thead style="width: 100%; background-color:#26477a;margin: 26px 0px; color:white">
                                                        <tr>
                                                            <th>Part</th>
                                                            <th> Subpart Part</th>
                                                            <th>Status</th>
                                                            <th>Work Done / Current Condtion</th>
                                                            <th>View</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>Bumper</td>
                                                            <td>Front</td>
                                                            <td>{{$report[0]->bumper_front_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->bumper_front_condition ?? ''}}</td>
                                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','Bumper')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>
                                                        </tr>
                                                        <tr class="bg-muted">
                                                            <td></td>
                                                            <td>Rear</td>
                                                            <td>{{$report[0]->bumper_rear_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->bumper_rear_condition ?? ''}}</td>
                                                        </tr>
                                                        </tr>
                                                        <tr>
                                                            <td>Bonet</td>
                                                            <td>-</td>
                                                            <td>{{$report[0]->boonet_subpart_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->boonet_subpart_condition ?? ''}}</td>
                                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','Bonet')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>

                                                        </tr>
                                                        <tr>
                                                            <td>Roof</td>
                                                            <td>-</td>
                                                            <td>{{$report[0]->roof_subpart_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->roof_subpart_condition ?? ''}}</td>
                                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','Roof')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>

                                                        </tr>
                                                        <tr>
                                                            <td>Fender</td>
                                                            <td>LHS</td>
                                                            <td>{{$report[0]->fender_lhs_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->fender_lhs_condition ?? ''}}</td>
                                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','Fender')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>

                                                        </tr>
                                                        <tr class="bg-muted">
                                                            <td></td>
                                                            <td>RHS</td>
                                                            <td>{{$report[0]->fender_rhs_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->fender_rhs_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Door</td>
                                                            <td>LHS Front </td>
                                                            <td>{{$report[0]->door_lhs_front_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->door_lhs_front_condition ?? ''}}</td>
                                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','Door')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>

                                                        </tr>
                                                        <tr class="bg-muted">
                                                            <td></td>
                                                            <td>LHS Rear</td>
                                                            <td>{{$report[0]->door_lhs_rear_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->door_lhs_rear_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr class="bg-muted">
                                                            <td></td>
                                                            <td>RHS Front</td>
                                                            <td>{{$report[0]->door_rhs_front_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->door_rhs_front_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr class="bg-muted">
                                                            <td></td>
                                                            <td>RHS Rear</td>
                                                            <td>{{$report[0]->door_rhs_rear_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->door_rhs_rear_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Pillar</td>
                                                            <td>LHS A</td>
                                                            <td>{{$report[0]->pillar_lhs_a_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->pillar_lhs_a_condition ?? ''}}</td>
                                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','pillar')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>

                                                        </tr>
                                                        <tr class="bg-muted">
                                                            <td></td>
                                                            <td>LHS B</td>
                                                            <td>{{$report[0]->pillar_lhs_b_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->pillar_lhs_b_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr class="bg-muted">
                                                            <td></td>
                                                            <td>LHS C</td>
                                                            <td>{{$report[0]->pillar_lhs_c_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->pillar_lhs_c_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr class="bg-muted">
                                                            <td></td>
                                                            <td>RHS A</td>
                                                            <td>{{$report[0]->pillar_rhs_a_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->pillar_rhs_a_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr class="bg-muted">
                                                            <td></td>
                                                            <td>RHS B</td>
                                                            <td>{{$report[0]->pillar_rhs_b_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->pillar_rhs_b_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr class="bg-muted">
                                                            <td></td>
                                                            <td>RHS C</td>
                                                            <td>{{$report[0]->pillar_rhs_c_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->pillar_rhs_c_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Running Border </td>
                                                            <td>LHS </td>
                                                            <td>{{$report[0]->running_border_lhs_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->running_border_lhs_condition ?? ''}}</td>
                                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','Running Border')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>

                                                        </tr>
                                                        <tr class="bg-muted">
                                                            <td></td>
                                                            <td>RHS </td>
                                                            <td>{{$report[0]->running_border_rhs_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->running_border_rhs_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Quarter Panel </td>
                                                            <td>LHS </td>
                                                            <td>{{$report[0]->quarter_panel_lhs_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->quarter_panel_lhs_condition ?? ''}}</td>
                                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','Quarter Panel')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>

                                                        </tr>
                                                        <tr class="bg-muted">
                                                            <td> </td>
                                                            <td>RHS </td>
                                                            <td>{{$report[0]->quarter_panel_rhs_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->quarter_panel_rhs_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Dicky Door / Boot Door </td>
                                                            <td> </td>
                                                            <td>{{$report[0]->dicky_boot_door_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->dicky_boot_door_condition ?? ''}}</td>
                                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','Dicky Door')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>

                                                        </tr>
                                                        <tr>
                                                            <td>Boot Floor </td>
                                                            <td> </td>
                                                            <td>{{$report[0]->boot_floor_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->boot_floor_condition ?? ''}}</td>
                                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','Boot Floor')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>


                                                        </tr>
                                                        <tr>
                                                            <td>Apron </td>
                                                            <td> LHS </td>
                                                            <td>{{$report[0]->lhs_appron_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td> {{$report[0]->lhs_appron_condition ?? ''}}</td>
                                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','LHS Appron')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>

                                                        </tr>
                                                        <tr>
                                                            <td> </td>
                                                            <td> RHS </td>
                                                            <td>{{$report[0]->rhs_appron_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td> {{$report[0]->rhs_appron_condition ?? ''}}</td>
                                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','RHS Appron')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>

                                                        </tr>
                                                        <tr>
                                                            <td>Apron Leg </td>
                                                            <td> LHS </td>
                                                            <td>{{$report[0]->lhs_appron_leg_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td> {{$report[0]->lhs_appron_leg_condition ?? ''}}</td>
                                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','LHS Appron Leg')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>

                                                        </tr>
                                                        <tr>
                                                            <td> </td>
                                                            <td> RHS </td>
                                                            <td>{{$report[0]->rhs_apron_leg_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td> {{$report[0]->rhs_appron_leg_condition ?? ''}}</td>
                                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','RHS Appron Leg')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>

                                                        </tr>
                                                        <tr>
                                                            <td>Firewall </td>
                                                            <td> </td>
                                                            <td>{{$report[0]->firewall_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->firewall_condition ?? ''}}</td>
                                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','Firewall')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>

                                                        </tr>
                                                        <tr>
                                                            <td>Cowl Top </td>
                                                            <td> </td>
                                                            <td>{{$report[0]->cowl_top_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->cowl_top_condition ?? ''}}</td>
                                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','Cowl Top')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>

                                                        </tr>
                                                        <tr>
                                                            <td>Lower Cross Member </td>
                                                            <td> </td>
                                                            <td>{{$report[0]->lower_cross_member_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->lower_cross_member_condition ?? ''}}</td>
                                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','Lower Cross Member')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>

                                                        </tr>
                                                        <tr>
                                                            <td>Upper Cross Member(Bonnet Patti) </td>
                                                            <td> </td>
                                                            <td>{{$report[0]->upper_cross_member_boonet_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->upper_cross_member_boonet_condition ?? ''}}</td>
                                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','Upper Cross Member')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>

                                                        </tr>
                                                        <tr>
                                                            <td>Head Light Support </td>
                                                            <td> </td>
                                                            <td>{{$report[0]->head_light_support_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->head_light_support_condition ?? ''}}</td>
                                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','Head Light Support')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>

                                                        </tr>
                                                        <tr>
                                                            <td>Radiator Support </td>
                                                            <td> </td>
                                                            <td>{{$report[0]->radiator_support_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->radiator_support_condition ?? ''}}</td>
                                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','Radiator Support')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>

                                                        </tr>
                                                        <tr>
                                                            <td>Front Show </td>
                                                            <td> </td>
                                                            <td>{{$report[0]->front_show_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->front_show_condition ?? ''}}</td>
                                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','Front Show')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>

                                                        </tr>
                                                        <tr>
                                                            <td>Windshield </td>
                                                            <td>Front </td>
                                                            <td>{{$report[0]->windshield_front_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->windshield_front_condition ?? ''}}</td>
                                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','Windshield')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>

                                                        </tr>
                                                        <tr class="bg-muted">
                                                            <td> </td>
                                                            <td>Rear </td>
                                                            <td>{{$report[0]->windshield_rear_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->windshield_rear_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>RHS ORVM - Manual / Electrical </td>
                                                            <td> </td>
                                                            <td>{{$report[0]->orvm_rhs_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->orvm_rhs_condition ?? ''}}</td>
                                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','RHS ORVM')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>

                                                        </tr>
                                                        <tr>
                                                            <td>LHS ORVM - Manual / Electrical </td>
                                                            <td> </td>
                                                            <td>{{$report[0]->orvm_lhs_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->orvm_lhs_condition ?? ''}}</td>
                                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','LHS ORVM')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>

                                                        </tr>
                                                        <tr>
                                                            <td>Light </td>
                                                            <td> LHS Headlight</td>
                                                            <td>{{$report[0]->light_lhs_headlight_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->light_lhs_headlight_condition ?? ''}}</td>
                                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','Light')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>

                                                        </tr>
                                                        <tr class="bg-muted">
                                                            <td> </td>
                                                            <td> LHS Tailligh</td>
                                                            <td>{{$report[0]->light_lhs_taillight_stauts == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->light_lhs_taillight_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr class="bg-muted">
                                                            <td> </td>
                                                            <td> RHS Headlightt</td>
                                                            <td>{{$report[0]->light_rhs_headlight_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->light_rhs_headlight_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr class="bg-muted">
                                                            <td> </td>
                                                            <td> RHS Taillight</td>
                                                            <td>{{$report[0]->light_rhs_taillight_stauts == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->light_rhs_taillight_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr class="bg-muted">
                                                            <td> </td>
                                                            <td> LHS Fog Light</td>
                                                            <td>{{$report[0]->light_lhs_fog_light_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->light_lhs_fog_light_condition ?? ''}}</td>
                                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','Fog')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>

                                                        </tr>
                                                        <tr class="bg-muted">
                                                            <td> </td>
                                                            <td> RHS Fog Light</td>
                                                            <td>{{$report[0]->light_rhs_fog_light_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->light_rhs_fog_light_condition ?? ''}}</td>
                                                        </tr>
                                                        {{-- <tr>
                                                            <td> </td>
                                                            <td> RHS Fog Light</td>
                                                            <td>{{$report[0]->alloy_wheel_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->alloy_wheel_condition ?? ''}}</td>

                                                        </tr> --}}
                                                        <tr>
                                                            <td>LHS Front Tyre </td>
                                                            <td> </td>
                                                            <td>{{$report[0]->tyre_lhs_front_status ?? ''  }}</td>
                                                            <td>{{$report[0]->tyre_lhs_front_condition ?? ''}}</td>
                                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','tyre')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>


                                                        </tr>
                                                        <tr>
                                                            <td>RHS Front Tyre </td>
                                                            <td> </td>
                                                            <td>{{$report[0]->tyre_rhs_front_status ?? ''  }}</td>
                                                            <td>{{$report[0]->tyre_rhs_front_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td> LHS REAR Tyre </td>
                                                            <td> </td>
                                                            <td>{{$report[0]->tyre_lhs_rear_status ?? ''  }}</td>
                                                            <td>{{$report[0]->tyre_lhs_rear_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td> RHS REAR Tyre </td>
                                                            <td> </td>
                                                            <td>{{$report[0]->tyre_rhs_rear_status ?? ''  }}</td>
                                                            <td>{{$report[0]->tyre_rhs_rear_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td> Spare Tyre </td>
                                                            <td> </td>
                                                            <td>{{$report[0]->tyre_spare_status ?? ''  }}</td>
                                                            <td>{{$report[0]->tyre_spare_condition ?? ''}}</td>
                                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','Spare Tyre')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>
                                                        </tr>
                                                        <tr>
                                                            <td> Grill </td>
                                                            <td> </td>
                                                            <td>{{$report[0]->tyre_grill_status ?? ''  }}</td>
                                                            <td>{{$report[0]->tyre_grill_condition ?? ''}}</td>
                                                            <td class="text-center"><a href="javascript:void(0)" onclick="showImages('{{$report[0]->id}}','Grill')" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">View</a></td>

                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="col-md-12 p-3">
                                                <textarea class="form-control" placeholder="Exterior + Tyres Comment" name="qc_comment_exterior"> {{$report[0]->qc_comment_exterior ?? ''}}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Electricals + Interior -->
                            <div class="col-12 col-lg-12 col-sm-12 col-xm-12">
                                <div class="mt-2">
                                    <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                                        <div class="flex-grow-1">
                                            <h4 class="fs-18 mb-2 " style="color:#151529;"><b>Electricals + Interior</b></h4>
                                            <div class="" style="padding:20px; ">
                                                <table class="table bg-red table-bordered">
                                                    <thead style="width: 100%; background-color:#26477a;margin: 26px 0px; color:white">
                                                        <tr>
                                                            <th>Part</th>
                                                            <th> Subpart Part</th>
                                                            <th>Status</th>
                                                            <th>Work Done / Current Condtion</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>No. Of Power Window</td>
                                                            <td></td>
                                                            <td>{{$report[0]->electrical_interior_no_power_window_status ?? '' }}</td>
                                                            <td>{{$report[0]->electrical_interior_no_power_window_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>No. Of Airbags</td>
                                                            <td></td>
                                                            <td>{{$report[0]->electrical_interior_airbags_status ?? '' }}</td>
                                                            <td>{{$report[0]->electrical_interior_airbags_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Power Windows</td>
                                                            <td></td>
                                                            <td>{{$report[0]->electrical_interior_power_window_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->electrical_interior_power_window_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td></td>
                                                            <td>Front Right</td>
                                                            <td>@if(!empty($report[0]->electrical_interior_no_power_window_front_right)){{$report[0]->electrical_interior_no_power_window_front_right == 'Not Working' ? '❌' : '✔' }}@endif()</td>
                                                            <td>{{$report[0]->electrical_interior_no_power_window_front_right ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td></td>
                                                            <td>Front Left</td>
                                                            <td>@if(!empty($report[0]->electrical_interior_no_power_window_front_left)){{$report[0]->electrical_interior_no_power_window_front_left == 'Not Working' ? '❌' : '✔' }}@endif()</td>
                                                            <td>{{$report[0]->electrical_interior_no_power_window_front_left ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td></td>
                                                            <td>Rear Right</td>
                                                            <td>@if(!empty($report[0]->electrical_interior_no_power_window_rear_right)){{$report[0]->electrical_interior_no_power_window_rear_right == 'Not Working' ? '❌' : '✔' }}@endif()</td>
                                                            <td>{{$report[0]->electrical_interior_no_power_window_rear_right ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td></td>
                                                            <td>Rear Left</td>
                                                            <td>@if(!empty($report[0]->electrical_interior_no_power_window_rear_left)){{$report[0]->electrical_interior_no_power_window_rear_left == 'Not Working' ? '❌' : '✔' }}@endif()</td>
                                                            <td>{{$report[0]->electrical_interior_no_power_window_rear_left ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Electrical</td>
                                                            <td></td>
                                                            <td>{{$report[0]->electrical_interior_electrical_status == 'Not Ok' ? '❌' : '✔'}}</td>
                                                            <td>{{$report[0]->electrical_interior_electrical_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Interior</td>
                                                            <td></td>
                                                            <td>{{$report[0]->electrical_interior_interior_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->electrical_interior_interior_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Airbag Feature</td>
                                                            <td></td>
                                                            <td>{{$report[0]->electrical_interior_airbags_feature_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->electrical_interior_airbags_feature_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Music System </td>
                                                            <td></td>
                                                            <td>{{$report[0]->electrical_interior_music_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->electrical_interior_music_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Leather Seat</td>
                                                            <td></td>
                                                            <td>{{$report[0]->electrical_interior_leather_seat_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->electrical_interior_leather_seat_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Fabric Seat</td>
                                                            <td></td>
                                                            <td>{{$report[0]->electrical_interior_fabric_seat_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->electrical_interior_fabric_seat_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Sunroof </td>
                                                            <td></td>
                                                            <td>{{$report[0]->electrical_interior_sunroof_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->electrical_interior_sunroof_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Steering Mounted Audio Control</td>
                                                            <td></td>
                                                            <td>{{$report[0]->electrical_interior_steering_mounted_audio_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->electrical_interior_steering_mounted_audio_condition ?? ''}}</td>
                                                        </tr>
                                                        </tr>
                                                        <tr>
                                                            <td>ABS</td>
                                                            <td></td>
                                                            <td>{{$report[0]->electrical_interior_abs_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->electrical_interior_abs_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Rear Defogger</td>
                                                            <td></td>
                                                            <td>{{$report[0]->electrical_interior_rear_deforgger_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->electrical_interior_rear_deforgger_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Reverse Camera</td>
                                                            <td></td>
                                                            <td>{{$report[0]->electrical_interior_reverse_camera_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->electrical_interior_reverse_camera_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Parking Sensor</td>
                                                            <td></td>
                                                            <td>{{$report[0]->electrical_interior_parking_sensor_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->electrical_interior_parking_sensor_condition ?? ''}}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="col-md-12 p-3">
                                                <textarea class="form-control" placeholder="Electricals + Interior Comment if any" name="qc_comment_electrical_interiar"> {{$report[0]->qc_comment_electrical_interiar ?? ''}}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Engine + Transmission -->
                            <div class="col-12 col-lg-12 col-sm-12 col-xm-12">
                                <div class="mt-2">
                                    <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                                        <div class="flex-grow-1">
                                            <h4 class="fs-18 mb-2 " style="color:#151529;"><b>Engine + Transmission</b></h4>
                                            <div class="" style="padding:20px; ">
                                                <table class="table bg-red table-bordered">
                                                    <thead style="width: 100%; background-color:#26477a;margin: 26px 0px; color:white">
                                                        <tr>
                                                            <th>Part</th>
                                                            <th> Subpart Part</th>
                                                            <th>Status</th>
                                                            <th>Work Done / Current Condtion</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>Engine</td>
                                                            <td></td>
                                                            <td>{{$report[0]->electrical_transmission_engine_status ?? '' }}</td>
                                                            <td>{{$report[0]->electrical_transmission_engine_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Catalytic Converter</td>
                                                            <td></td>
                                                            <td>{{$report[0]->catholic_converter_status ?? '' }}</td>
                                                            <td>{{$report[0]->catholic_converter_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Engine Silencer</td>
                                                            <td></td>
                                                            <td>{{$report[0]->engine_silencer_status ?? '' }}</td>
                                                            <td>{{$report[0]->engine_silencer_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Battery</td>
                                                            <td></td>
                                                            <td>{{$report[0]->electrical_transmission_batter_status ?? '' }}</td>
                                                            <td>{{$report[0]->electrical_transmission_batter_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Engine Oil Level Dipstik</td>
                                                            <td></td>
                                                            <td>{{$report[0]->electrical_transmission_engine_oil_level_dipstik_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->electrical_transmission_engine_oil_level_dipstik_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Engine Oil</td>
                                                            <td></td>
                                                            <td>{{$report[0]->electrical_transmission_engine_oil_status == 'Not Ok' ? '❌' : '✔'}}</td>
                                                            <td>{{$report[0]->electrical_transmission_engine_oil_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Coolant</td>
                                                            <td></td>
                                                            <td>{{$report[0]->electrical_transmission_coolant_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->electrical_transmission_coolant_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Engine Mounting</td>
                                                            <td></td>
                                                            <td>{{$report[0]->electrical_transmission_engine_mounting_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->electrical_transmission_engine_mounting_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Engine Sound </td>
                                                            <td></td>
                                                            <td>{{$report[0]->electrical_transmission_engine_sound_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->electrical_transmission_engine_sound_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Exhaust Smoke</td>
                                                            <td></td>
                                                            <td>{{$report[0]->electrical_transmission_exhaust_smoke_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->electrical_transmission_exhaust_smoke_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Engine Permissible Blow by(Back Compression)</td>
                                                            <td></td>
                                                            <td>{{$report[0]->electrical_transmission_engine_permissible_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->electrical_transmission_engine_permissible_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Clutch </td>
                                                            <td></td>
                                                            <td>{{$report[0]->electrical_transmission_clutch_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->electrical_transmission_clutch_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Gear Shifting </td>
                                                            <td></td>
                                                            <td>{{$report[0]->electrical_transmission_gear_shifting_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->electrical_transmission_gear_shifting_condition ?? ''}}</td>
                                                        </tr>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <div class="col-md-12 p-3">
                                                    <textarea class="form-control" placeholder="Engine + Transmission Comment if any" name="qc_comment_engine_transmission">{{$report[0]->qc_comment_engine_transmission ?? ''}}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Steering/Suspension + Brakes -->
                            <div class="col-12 col-lg-12 col-sm-12 col-xm-12">
                                <div class="mt-2">
                                    <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                                        <div class="flex-grow-1">
                                            <h4 class="fs-18 mb-2 " style="color:#151529;"><b>Steering/Suspension + Brakes</b></h4>
                                            <div class="" style="padding:20px; ">
                                                <table class="table bg-red table-bordered">
                                                    <thead style="width: 100%; background-color:#26477a;margin: 26px 0px; color:white">
                                                        <tr>
                                                            <th>Part</th>
                                                            <th> Subpart Part</th>
                                                            <th>Status</th>
                                                            <th>Work Done / Current Condtion</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>Steering</td>
                                                            <td></td>
                                                            <td>{{$report[0]->steering_suspension_brakes_steering_status ?? '' }}</td>
                                                            <td>{{$report[0]->steering_suspension_brakes_steering_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Suspension</td>
                                                            <td></td>
                                                            <td>{{$report[0]->steering_suspension_brakes_suspension_status ?? '' }}</td>
                                                            <td>{{$report[0]->steering_suspension_brakes_suspension_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Brake</td>
                                                            <td></td>
                                                            <td>{{$report[0]->steering_suspension_brakes_braks_status == 'Not Ok' ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->steering_suspension_brakes_braks_condition ?? ''}}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <div class="col-md-12 p-3">
                                                    <textarea class="form-control" placeholder="Steering/Suspension + Brakes Comment if any" name="qc_comment_steering">{{$report[0]->qc_comment_steering ?? ''}}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Air Conditioning -->
                            <div class="col-12 col-lg-12 col-sm-12 col-xm-12">
                                <div class="mt-2">
                                    <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                                        <div class="flex-grow-1">
                                            <h4 class="fs-18 mb-2 " style="color:#151529;"><b> Air Conditioning</b></h4>
                                            <div class="" style="padding:20px; ">
                                                <table class="table bg-red table-bordered">
                                                    <thead style="width: 100%; background-color:#26477a;margin: 26px 0px; color:white">
                                                        <tr>
                                                            <th>Part</th>
                                                            <th> Subpart Part</th>
                                                            <th>Status</th>
                                                            <th>Work Done / Current Condtion</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>AC Cooling</td>
                                                            <td></td>
                                                            <td>{{$report[0]->air_coditioning_ac_cooling_status ?? '' }}</td>
                                                            <td>{{$report[0]->air_coditioning_ac_cooling_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Heater</td>
                                                            <td></td>
                                                            <td>{{$report[0]->air_coditioning_heater_status ?? '' }}</td>
                                                            <td>{{$report[0]->air_coditioning_heater_condition ?? ''}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Climate Control AC</td>
                                                            <td></td>
                                                            <td>{{$report[0]->air_coditioning_climate_control_ac_status == 'Not Ok'  ? '❌' : '✔' }}</td>
                                                            <td>{{$report[0]->air_coditioning_climate_control_ac_condition ?? ''}}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <div class="col-md-12 p-3">
                                                    <textarea class="form-control" placeholder="Air Conditioning Comment if any" name="qc_comment_air_condition"> {{$report[0]->qc_comment_air_condition ?? ''}}</textarea>
                                                </div>

                                                @if($report[0]->rejectreason !='')
                                                @php 
                                                        $css = 'block';
                                                @endphp
                                            @else
                                            @php 
                                            $css = 'none';
                                    @endphp

                                            @endif()
                                            

                                            <div class="col-md-12 p-3">
                                                <textarea class="form-control" placeholder="Enter Reject Reason" id="rejecreasonid" style="display: {{ $css }};"  name="rejectreason">{{$report[0]->rejectreason ?? ''}}</textarea>
                                            </div>
                                                <input type="hidden" name="acceptance" id="showrejectoraccept">
                                                <input type="hidden" name="lead_id" value="{{$report[0]->lead_id}}">
                                                @if(getlogindetail('role')=='Quality Check')
                                                <div class="row">
                                                    <div class="col-md-12 d-flex justify-content-end ">
                                                        <input type="submit" onclick="show('reject')" name="reject" value="❌ Reject" class=" btn btn-primary hstackloader"> &nbsp;
                                                        <input type="submit" onclick="show('aprove')" name="reject" value="✔ Approve" class="btn btn-success btn-sm hstackloader">


                                                    </div>
                                                </div>
                                            </div>
                                            @endif()
                                            @if($report[0]->accept_or_reject == 2 )
                                            <div class="alert alert-danger">
                                                Report Rejected <span class="badge text-bg-light text-dark">{{$report[0]->qc_approve_or_reject_date ?? ''}}</span>
                                            </div>
                                            @endif()
                                            @if($report[0]->accept_or_reject == 0 || $report[0]->accept_or_reject == NULL)
                                            <div class="alert alert-warning">
                                                Not Action taken by QC <span class="badge text-bg-light text-dark"></span>

                                            </div>

                                            @endif()
                                            @if($report[0]->accept_or_reject == 1 )
                                            <div class="alert alert-success">
                                                QC Approved <span class="badge text-bg-light text-dark">{{$report[0]->qc_approve_or_reject_date ?? ''}}</span>

                                            </div>

                                            @endif()
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="row">
                        <div class="col-md-12 p-3">
                            <label> Final Comment</label>
                            <textarea class="form-control" placeholder="Final Comment"> {{$report[0]->final_comment ?? ''}}</textarea>
                        </div>
                    </div>


                    <div class="row mt-2">
                        <div class="col-12 col-lg-12 col-sm-12 col-xm-12">
                            <div class="mt-2">
                                <div class="flex-grow-1">
                                    <div class="row">
                                        @php

                                        $fleft = DB::table('inspected_images')->where('inspect_detail_id',$report[0]->id )->where('title','Front Left')->orderby('id','desc')->limit(1)->get();
                                        @endphp
                                        @if(count($fleft) >0)


                                        @if (strpos($fleft[0]->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) 

                                            @php 

                                            $url =  str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $fleft[0]->image);


                                            @endphp
                                            <div class="col-md-6 col-12">
                                            <img src="{{$url}}" alt="" style="border: 2px solid black;width:100%;object-fit: contain;height:300px;margin-top: 27px;">
                                            <div class="row">
                                                <div class="col-md-12 mt-2 text-center">
                                                    <label class="text-center"><b>Front From Left</b></label>
                                                </div>
                                            </div>
                                        </div>

                                            @else
                                  
                                        

                                        <div class="col-md-6 col-12">
                                            <img src="{{asset('uploads/inpectedImages/'.$fleft[0]->image)}}" alt="" style="border: 2px solid black;width:100%;object-fit: contain;height:300px;margin-top: 27px;">
                                            <div class="row">
                                                <div class="col-md-12 mt-2 text-center">
                                                    <label class="text-center"><b>Front From Left</b></label>
                                                </div>
                                            </div>
                                        </div>

                                        @endif

                                        @endif()
                                        @php

                                        $rr = DB::table('inspected_images')->where('inspect_detail_id',$report[0]->id )->where('title','Rear Right')->orderby('id','desc')->limit(1)->get();
                                        @endphp
                                        @if(count($rr) >0)

                                        
                                        @if (strpos($rr[0]->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) 

                                             @php 

                                            $url =  str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $rr[0]->image);


                                            @endphp
                                            <div class="col-md-6 col-12">
                                            <img src="{{$url}}" alt="" style="border: 2px solid black;width:100%;object-fit: contain;height:300px;margin-top: 27px;">
                                            <div class="row">
                                                <div class="col-md-12 mt-2 text-center">
                                                    <label class="text-center"><b>Rear Right</b></label>
                                                </div>
                                            </div>
                                        </div>

                                        @else 

                                        <div class="col-md-6 col-12">
                                            <img src="{{asset('uploads/inpectedImages/'.$rr[0]->image)}}" alt="" style="border: 2px solid black;width:100%;object-fit: contain;height:300px;margin-top: 27px;">
                                            <div class="row">
                                                <div class="col-md-12 mt-2 text-center">
                                                    <label class="text-center"><b>Rear Right</b></label>
                                                </div>
                                            </div>
                                        </div>
                                        @endif()

                                        

                                        @endif()
                                        @php

                                        $rm = DB::table('inspected_images')->where('inspect_detail_id',$report[0]->id )->where('title','Rear Main')->orderby('id','desc')->limit(1)->get();
                                        @endphp
                                        @if(count($rm) >0)

                                        @if (strpos($rm[0]->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) 
                                            @php 

$url =  str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $rm[0]->image);


@endphp
                                            <div class="col-md-6 col-12">
                                            <img src="{{$url}}" alt="" style="border: 2px solid black;width:100%;object-fit: contain;height:300px;margin-top: 27px;">
                                            <div class="row">
                                                <div class="col-md-12 mt-2 text-center">
                                                    <label class="text-center"><b>Rear Main</b></label>
                                                </div>
                                            </div>
                                        </div>

                                            @else 




                                        <div class="col-md-6 col-12">
                                            <img src="{{asset('uploads/inpectedImages/'.$rm[0]->image)}}" alt="" style="border: 2px solid black;width:100%;object-fit: contain;height:300px;margin-top: 27px;">
                                            <div class="row">
                                                <div class="col-md-12 mt-2 text-center">
                                                    <label class="text-center"><b>Rear Main</b></label>
                                                </div>
                                            </div>
                                        </div>
                                        @endif()
                                        @endif()

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>





                






                    <div class="row mt-2">
                        <div class="col-12 col-lg-12 col-sm-12 col-xm-12">
                            <div class="mt-2">
                                <div class="flex-grow-1">
                                    <h4 class="fs-18 mb-2 " style="color:#151529;"><b>Exterior + Tyres</b></h4>
                                    <div class="row">
                                        @php
                                        $whole = DB::table('inspected_images')->where('inspect_detail_id',$report[0]->id)->distinct('title')->where('title','!=','Engine Video')->where('title','!=','RC Image')->limit(6)->get();
                                        @endphp
                                        @foreach($whole as $imageeee)

                                      


                                        <div class="col-md-6 col-12">
                                        @if (strpos($imageeee->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false)


                                            @php 

$url =  str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $imageeee->image);


@endphp




                                            <img src="{{$url}}" alt="" style="border: 2px solid black;width:100%;object-fit: contain;height:300px;margin-top: 27px;">

                                        @else 

                                            <img src="{{asset('uploads/inpectedImages/'.$imageeee->image )}}" alt="" style="border: 2px solid black;width:100%;object-fit: contain;height:300px;margin-top: 27px;">


                                            @endif

                                            <div class="row">
                                                <div class="col-md-12 mt-2 text-center">
                                                    <label class="text-center"><b>{{$imageeee->title ?? ''}}</b></label>
                                                </div>
                                            </div>
                                        </div>

                                        @endforeach()
                                        <div class="loadmoreimages row">

                                        </div>

                                        <button type="button" id="nextimagevalue0" class="btn btn-primary" onclick=" $(this).hide(); loadMore('{{$imageeee->id ?? 0}}','{{$report[0]->id}}');">View More</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>



                    @if(getlogindetail('role') == 'Quality Check' )
                    <form class="mt-3" id="process" method="post" style="border: 1px dashed black; padding: 20px ">
                        @csrf()
                        @method('post')
                        <div class="row">
                            <div class="col-md-8">
                                <b class="text-success">
                                    <p>Click here to veify the report ➡</p>
                                </b>
                            </div>
                            <input type="hidden" name="lead_id" value="{{ $report[0]->lead_id ?? ''}}">
                            <input type="hidden" name="id" value="{{ $report[0]->id ?? ''}}">
                            <input type="hidden" name="process" value="Inventory">
                            <input type="hidden" name="vehicle_number" value="{{ !empty($report[0]->registration_number) ?    $report[0]->registration_number:   ''}}">
                            <div class="col-md-4">
                                <input type="submit" value="✔ Verify This Report" class="btn btn-success btn-sm hstackloader">
                            </div>


                            <!-- <div class="col-md-12">
                                <b class="text-info">
                                    <p>if the vehicle number error occur's ⬇</p>
                                    <label>  Remark</label>
                                <textarea class="form-control"></textarea>
                                </b>
                            </div> -->



                        </div>
                    </form>
                    @endif



                    @if(getlogindetail('role') == 'Retail Associate' || getlogindetail('role') == 'Manager' || getlogindetail('role')=='admin' )
                    <form class="mt-3" id="process1" method="post" style="border: 1px dashed black; padding: 20px ">
                        @csrf()
                        <div class="row">
                            <div class="col-md-4">
                                <label>Above mentioned details, are verified?</label> <br>
                                <b> <span class="text-success"> {{ ($report[0]->is_verified ==1) ? 'Yes' : 'No'}}</span></b>
                            </div>

                            <div class="col-md-4">
                                <label>Quality check mentioned UCP </label><br>
                                <b> <span class="text-success "> {{ $report[0]->ucp_price ?? ''}}</span></b>
                            </div>
                            <input type="hidden" name="lead_id" value="{{ $report[0]->lead_id ?? ''}}">
                            <input type="hidden" name="id" value="{{ $report[0]->id ?? ''}}">
                            <input type="hidden" name="vehicle_number" value="{{ $cars[0]->registration_in ?? ''}}">
                            <div class="col-md-4">
                                <label>Select Process </label>
                                <select class="form-control" name="process">
                                    <option selected disabled>Select</option>
                                    <option>Auction</option>
                                    <option>Inventory</option>
                                </select>
                            </div>
                            @if(getlogindetail('role') == 'Retail Associate' )
                            <label>&nbsp; </label>
                            <input type="submit" value="submit" class="btn btn-primary hstackloader">
                        </div>
                        @endif()

                </div>

           

            </form>

            @endif
        </div>




        <!--end col-->
    </div>
</div>
<div class="row">
    <div class="col-xxl-6" >
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Default Modal</h4>
                <div class="flex-shrink-0">
                    <div class="form-check form-switch form-switch-right form-switch-md">
                        <label for="default-modal" class="form-label text-muted">Show Code</label>
                        <input class="form-check-input code-switcher" type="checkbox" id="default-modal">
                    </div>
                </div>
            </div>
            <div class="card-body">
                <p class="text-muted text-muted">Use <code>modal-dialog</code> class to show default modal.</p>
                <div class="live-preview">
                    <div>
                        <div id="myModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
                            <div class="modal-dialog">
                                <div class="modal-content">

                                    <div class="">
                                        <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
                                            <div class="showImages">


                                            </div>

                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@else 

<div class="alert alert-info">
    <h4>This inspection is in under process or  leaved while doing inspection so please kindly confirm with cj </h4>

</div>


@endif()

@include('admin.deactivate')
<script>
    function loadMore(loadid, reportid) {
        $.ajax({
            url: "{{url('admin/load-more')}}",
            type: 'post',
            data: {
                loadid: loadid,
                reportid: reportid,
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(result) {
                $('.loadmoreimages').append(result.message);
                // $('#nextimagevalue0').hide();
                // $('#nextimagevalue'+result.id).hide();
                // if (result.code == 200) {
                //     swal(result.message, ' ', 'success');
                //     setTimeout(() => {
                //         window.location.href = window.location.href;
                //     }, 2000)();
                // }
            }

        })

    }
</script>


<script>
    $(document).on('submit', '#ucpupdate', function(ev) {
        $('.error').html('');

        ev.preventDefault(); // Prevent browers default submit.
        var formData = new FormData(this);
        var error = false;
        var _url = "{{ url('admin/inspections/ucpupdate') }}";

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
                        $.each(result.message, function(prefix, val) {
                            $('#' + prefix + '_error').text(val[0]);
                        });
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
    $(document).on('submit', '#rejectOrImporve', function(ev) {
        $('.error').html('');

        ev.preventDefault(); // Prevent browers default submit.
        var formData = new FormData(this);
        var error = false;
        var _url = "{{ url('admin/inspections/rejectorapprove') }}";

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
                        $.each(result.message, function(prefix, val) {
                            $('#' + prefix + '_error').text(val[0]);
                        });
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


    function showImages(reportId, image) {

        $.ajax({
            url: "{{url('admin/showinspectionImages')}}",
            type: 'post',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                reportId: reportId,
                imagename: image
            },

            success: function(result) {
                $('.showImages').html(result);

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


    $(document).on('submit', '#process', function(ev) {
        $('.error').html('');

        ev.preventDefault(); // Prevent browers default submit.
        var formData = new FormData(this);
        var error = false;
        var _url = "{{ url('admin/inspections/updateprocess') }}";

        if (error == false) {
            $.ajax({
                url: _url,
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

                    if (result.code == 200) {
                        swal(result.message, ' ', 'success');
                        setTimeout(() => {
                            if (result.sent_to == 'vahaan') {
                                window.location.href = "{{ url('admin/leads/vahaan_verify/details/') }}" + "/" + result.id;
                            } else {
                                // window.location.href = "{{ url('admin/leads/vahaan_verify/') }}"+segment;
                            }
                        }, 2000)();
                    }
                    if (result.code == 401) {
                        swal(result.message, ' ', 'error');

                    }


                    //  else {
                    //     $.each(result.message, function(prefix, val) {
                    //         $('#' + prefix + '_error').text(val[0]);
                    //     });
                    // }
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

    function show(showva) {
        $('#showrejectoraccept').val(showva);
        if(showva =='reject'){
            $('#rejecreasonid').show();
            $('#rejecreasonid').attr('required',true);
        }else{
            $('#rejecreasonid').hide();
            $('#rejecreasonid').attr('required',false);


        }
    }
</script>

@endsection()
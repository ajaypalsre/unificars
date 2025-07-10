@extends('admin.layout')
@section('content')
@section('leads','active')
<style>
    table {
        width: 100%;
        max-width: 960px;
        margin: 0 auto;

        border-collapse: separate;
        border-spacing: 0;
    }

    tbody tr:nth-child(odd) {
        background-color: #ECE9E9;
    }

    th,
    td {
        /* cell */
        padding: 0.75rem;
        font-size: 0.9375rem;
    }

    th {
        /* header cell */
        font-weight: 700;
        text-align: left;
        color: #272838;
        border-bottom: 2px solid #EB9486;

        position: sticky;
        top: 0;
        background-color: #F9F8F8;
    }

    td {
        /* body cell */
        color: #7E7F9A;
    }
</style>
<script src="http://code.jquery.com/jquery-1.9.1.min.js"></script>
<script>
    $(window).load(function() {
        calculateup("{{$vahaan_details[0]->pd_tcp ?? ''}}");
        getselectiontype("{{$lead->status ?? ''}}");
    });
</script>

<meta name="csrf-token" content="{{ csrf_token() }}" />
<!-- start page title -->
@if(getlogindetail('role')=='admin' || getlogindetail('role')=='Manager' )
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0"> Vahaan Verification</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Update Lead</a></li>
                    <li class="breadcrumb-item active">Update Lead</li>
                </ol>
            </div>
        </div>
    </div>
</div>
<div class="row">

    <div class="col-md-3 card" style="margin-right: 10px;">
        <div class=" card-header">
            @if($vahaan_details[0]->vahaan_verify_by==0)
            <b> Vahan detail Verified By</b> :Not Verified Yet
            @else()
            @php $usename= DB::table('users')->where('id',$vahaan_details[0]->vahaan_verify_by)->first(['id','name']);@endphp

            <b> Vahan detail Verified By</b> <br> {{$usename->name}}

            @endif()

        </div>
    </div>
    <div class="col-md-3 card" style="margin-right: 10px;">
        <div class="card-header ">
            @if($vahaan_details[0]->payment_verify_by==0)
            <b> Payment detail Verified By</b> :Not Verified Yet
            @else()
            @php $usename= DB::table('users')->where('id',$vahaan_details[0]->payment_verify_by)->first(['id','name']);@endphp

            <b> Payment detail Verified By</b> <br> {{$usename->name}}

            @endif()

        </div>
    </div>
    <div class="col-md-3 card" style="margin-right:10px ;">
        <div class="card-header ">
            @if($vahaan_details[0]->kyc_verify_by==0)
            <b> KYC detail Verified By</b> :Not Verified Yet
            @else()
            @php $usename= DB::table('users')->where('id',$vahaan_details[0]->kyc_verify_by)->first(['id','name']);@endphp

            <b> KYC detail Verified By</b> <br> {{$usename->name}}

            @endif()

        </div>
    </div>
    @if($vahaan_details[0]->confirmed_by!=0)


    <div class="col-md-2 card">
        @if($vahaan_details[0]->sentToB2b == 1)
        <div class="mt-4">
            <b class="text-success">Sent to B2B Department</b>

        </div>
        @else()
        <form method="post" action="{{route('senttoDepartment')}}" id="sentodepartment" enctype="multipart/form-data">
            @csrf()
            <div class=" p-2 mt-3">
                <input type="submit" value="sent to B2B Deparment" class="btn btn-primary btn-sm">
                <input type="hidden" value="{{$vahaan_details[0]->id}}" name="report-id">
            </div>
        </form>
        @endif()
    </div>

    @endif()
</div>
@endif()




<!-- end page title -->
<div class="row">
    <div class="col-md-12">
        @php $vahaan = json_decode($vahaan_details[0]->details ?? ''); $detail = $vahaan->result ?? ''; @endphp

        <form method="post" id="matchvahaan" enctype="multipart/form-data">
            @csrf()
            <div class="card">
                <input type="hidden" value="{{ $lead->id }}" name="lead_id">
                <input type="hidden" value="vahaan_verify" name="status">
                <div class="text-muted">
                    <div id="shodetailss">
                        <div class="accordion custom-accordionwithicon" id="address">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="address">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#accor_iconExamplecollapse1" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">
                                        <i class="ri-global-line"></i> Vahaan Verification
                                    </button>
                                </h2>
                                <div id="accor_iconExamplecollapse1" class="accordion-collapse collapse show" aria-labelledby="address1" data-bs-parent="#address">
                                    <div class="accordion-body">
                                        <div class="row">
                                            <div class="col-md-6" style="background-color: ivory; padding-top: 10px ">
                                                <div style="background-color: #000000c2;padding: 10px;color: white;">
                                                    <center><b>Details given by User</b></center>
                                                </div>
                                                <br>
                                                <div class="row">
                                                    <div class="col-md-4 mb-3">
                                                        <label>Brand</label>
                                                        <input {{$disabled}} type="text" class="form-control" value="{{$lead->brand}}" name="brand" placeholder="Enter Brand Name">
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label>Model</label>
                                                        <input type="text" {{$disabled}} class="form-control" value="{{$lead->model}}" name="model" placeholder="Enter Model ">
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label>Colour </label>
                                                        <input type="text" {{$disabled}} class="form-control" value="{{$lead->colour}}" name="colour" placeholder="Enter Colour ">
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label>Kilometer Driven </label>
                                                        <input type="text" {{$disabled}} class="form-control" value="{{$lead->km_driven}}" name="km_driven" placeholder="Enter Kilometer Driven ">
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label>Expected Price </label>
                                                        <input type="text" {{$disabled}} class="form-control" value="{{$lead->expected_price}}" name="expected_price" placeholder="Enter Expected Price  ">
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label>Budget Price </label>
                                                        <input type="text" {{$disabled}} class="form-control" value="{{$lead->budget_price}}" name="budget_price" placeholder="Enter Budget Price  ">
                                                    </div>
                                                    <div class="col-md-4 mb-3">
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
                                                    <div class="col-md-4 mb-3">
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
                                                                CNG/Pentrol</span>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label>Registration In</label>
                                                        <input type="text" {{$disabled}} class="form-control" name="registration_in" value="{{$lead->registration_in}}" placeholder="Enter Registration In">
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label>Transmission</label>
                                                        <select {{$disabled}} class="form-control" name="transmission" placeholder="Assign To Team">
                                                            <option value=""> Select</span>
                                                            <option value="Automatic"> Automatic </span>
                                                            <option value="Manual"> Manual </span>
                                                            <option value="Semi-Automatic"> Semi-Automatic</span>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label>Lead Generated Date </label>
                                                        <input type="date" {{$disabled}} value="{{$lead->lead_date}}" class="form-control" name="lead_date" value="{{date('Y-m-d')}}">
                                                    </div>
                                                    <div class="col-md-4 mb-3">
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
                                                    <div class="col-md-12 mb-3">
                                                        <label>Description</label>
                                                        <textarea {{$disabled}} class="form-control" name="car_description" rows="3" cols="20">{{$lead->car_description}}</textarea>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6" style="background: aliceblue;padding-top: 10px">
                                                <div style="background-color: #000000c2;padding: 10px;color: white;">
                                                    <center><b>Details given by Vahaan API</b></center>
                                                </div>


                                                <br>
                                                <div class="row mb-3">


                                                    <table>
                                                        <thead>
                                                            <tr>
                                                                <th>Brand</th>
                                                                <th>Model</th>
                                                                <th>Chassis</th>
                                                            </tr>
                                                        </thead>

                                                        <tbody>
                                                            <tr>
                                                                <td>{{ $detail->vehicleManufacturerName ?? ''}}</td>
                                                                <td>{{ $detail->model ?? ''}}</td>
                                                                <td>{{ $detail->chassis ?? ''}}</td>
                                                            </tr>



                                                        </tbody>
                                                        <tr class="mt-2">
                                                            <th>Reg No.</th>
                                                            <th>Vehicle Color</th>
                                                            <th>Type</th>
                                                        </tr>
                                                        <tbody>
                                                            <tr>
                                                                <td>{{ $detail->vehicleManufacturerName ?? ''}}</td>
                                                                <td>{{ $detail->vehicleColour ?? ''}}</td>
                                                                <td>{{ $detail->type ?? ''}}</td>
                                                            </tr>



                                                        </tbody>
                                                        <tr class="mt-2">
                                                            <th>Body Type</th>
                                                            <th>Engine</th>
                                                            <th>Manufcaturing Date</th>
                                                        </tr>
                                                        <tr>
                                                            <td>{{ $detail->bodyType ?? ''}}</td>
                                                            <td>{{ $detail->engine ?? ''}}</td>
                                                            <td>{{ $detail->vehicleManufacturingMonthYear ?? ''}}</td>
                                                        </tr>
                                                    </table>

                                                </div>


                                                <div style="background-color: #000000c2;padding: 10px;color: white;">
                                                    <center>Owner Details</center>
                                                </div>
                                                <table>
                                                    <thead>
                                                        <tr>
                                                            <th>Owner Count</th>
                                                            <th>Owner Name</th>
                                                            <th>Registered authority</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody>
                                                        <tr>
                                                            <td>{{ $detail->ownerCount ?? ''}}</td>
                                                            <td>{{ $detail->owner ?? ''}}</td>
                                                            <td>{{ $detail->regAuthority ?? ''}}</td>
                                                        </tr>



                                                    </tbody>


                                                </table>


                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="user_id" value=" {{$lead->user_id}}">
                    @if(!empty($vahaan_details[0]->status ))
                    @if($vahaan_details[0]->status == 0)
                    <div class="col-md-12" style="padding: 10px; display:none;" id="remarkadd">
                        <textarea class="form-control" placeholder="Reject Reason"></textarea>

                    </div>

                    <div class="col-md-12 p-2" style="text-align: right;" id="vahaan_submit_btn">

                        <button type="button" onclick="reject()" class="btn btn-info ">❌ Reject</button>

                        <input type="submit" id="hidesubmit" value="✔ Verify" class="btn btn-primary ">




                    </div>
                    @endif
                    @endif
                </div>
            </div>
        </form>
        <script>
            function reject() {
                var x = document.getElementById("remarkadd");
                if (x.style.display === "none") {
                    x.style.display = "block";
                    $('#hidesubmit').hide();

                } else {
                    x.style.display = "none";
                    $('#hidesubmit').show();

                }


            }
        </script>



        <form method="post" id="payment_submit" enctype="multipart/form-data">
            @csrf()
            <div class="card">

                <input type="hidden" value="{{ $lead->id }}" name="lead_id">
                <input type="hidden" value="payment_added" name="status">

                <div class="text-muted">
                    <div id="shodetailss">
                        <div class="accordion custom-accordionwithicon" id="address">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="address">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#accor_iconExamplecollapse1" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">
                                        <i class="ri-global-line"></i> Your Prefrence
                                    </button>
                                </h2>
                                <div id="accor_iconExamplecollapse1" class="accordion-collapse collapse show" aria-labelledby="address1" data-bs-parent="#address">
                                    <div class="accordion-body">
                                        <div class="row">
                                            <div class="col-md-12" style="background-color: ivory; padding-top: 10px ">
                                                <div class="row">

                                                    <div class="col-md-6 mb-3">
                                                        <label>RFC Amount</label>
                                                        <input type="text" {{$disabled   ?? ''}} class="form-control" value="{{$vahaan_details[0]->repair_amount ?? ''}}" onkeyup="totalamount()" name="repair_amount" placeholder="Repair Amount">
                                                    </div>
                                                    @if(getlogindetail('role') == 'admin'|| getlogindetail('role') == 'Manager'|| getlogindetail('role') == 'Senior Retail Associate'||getlogindetail('role') == 'Quality Check')

                                                    <div class="col-md-6 mb-3">
                                                        <label>Send Report To Your PD</label>

                                                        <select class="form-control" name="pd_id" {{$disabled}}>
                                                            <option value="">Send Report To Your PD</option>
                                                            @foreach($staff as $listing)
                                                            <option value="{{$listing->id}}" @if(!empty($vahaan_details[0]->pd_id)){{$listing->id == $vahaan_details[0]->pd_id  ? 'selected' : ''}} @endif()>{{$listing->name}}</option>

                                                            @endforeach()

                                                        </select>
                                                    </div>
                                                    @endif()


                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="user_id" value=" {{$lead->user_id}}">
                    <div class="col-md-12 p-2" style="text-align: right; ">
                        <input type="submit" value=" Submit" class="btn btn-primary">
                    </div>
                </div>
            </div>
        </form>

        @if(getlogindetail('role') == 'admin'|| getlogindetail('role') == 'Manager'|| getlogindetail('role') == 'Senior Retail Associate'||getlogindetail('role') == 'Quality Check')


        <form method="post" id="confirm_submit" style="display: @if(!empty($vahaan_details[0]->status)) @if($vahaan_details[0]->status == 'payment_added' || $vahaan_details[0]->status == 'confirmed' || $vahaan_details[0]->status == 'final') {{'block'}} @else {{'none'}} @endif @endif ;" enctype="multipart/form-data">
            @csrf()
            <div class="card">
                <input type="hidden" value="{{ $lead->id }}" name="lead_id">
                <input type="hidden" value="confirmed" name="status">

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <input type="checkbox" name="verifycomplete" value="1" @if(!empty($vahaan_details[0]->confirmed_by )) @if($vahaan_details[0]->confirmed_by != '0') {{'checked'}} @endif  @endif;; >
                            <label>I Confirm all details mentioned above is correct </label>
                        </div>
                    </div>

                    <div class="text-muted" style="display: @if(!empty($vahaan_details[0]->status)) @if($vahaan_details[0]->status == 'confirmed') {{'none'}} @endif @endif;">
                        <input type="hidden" name="user_id" value=" {{$lead->user_id}}">
                        <div class="col-md-12 p-2" style="text-align:">
                            <input type="submit" value=" Submit" class="btn btn-primary ">
                        </div>
                    </div>
                </div>
            </div>
        </form>
        @endif()
    </div>

    @if(getlogindetail('role') == 'Price Discovery')

    <form method="post" id="pdupdateTCP" enctype="multipart/form-data">
        @csrf()
        <div class="card">

            <input type="hidden" value="{{ $lead->id }}" name="lead_id">

            <div class="text-muted">
                <div id="shodetailss">
                    <div class="accordion custom-accordionwithicon" id="address">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="address">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#accor_iconExamplecollapse1" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">
                                    <i class="ri-global-line"></i> Your Precription
                                </button>
                            </h2>
                            <div id="accor_iconExamplecollapse1" class="accordion-collapse collapse show" aria-labelledby="address1" data-bs-parent="#address">
                                <div class="accordion-body">
                                    <div class="row">
                                        <div class="col-md-12" style="background-color: ivory; padding-top: 10px ">
                                            <div class="row">

                                                <div class="col-md-2 mb-3">
                                                    <label>RFC Amount</label>
                                                    <input type="number" class="form-control" value="{{$vahaan_details[0]->pd_rfc}}" name="pd_rfc" placeholder="Enter Your RFC Amount">
                                                    <div class="error text-danger" id="pd_rfc_error"></div>
                                                </div>

                                                <div class="col-md-2 mb-3">
                                                    <label>TP Amount</label>
                                                    <input type="number" id="tpamount" class="form-control" onkeyup="calculateup(this.value)" onkeydown="calculateup(this.value)" value="{{$vahaan_details[0]->pd_tcp}}" name="pd_tcp" placeholder="Enter Your TCP Amount">
                                                    <div class="error text-danger" id="pd_tcp_error"></div>


                                                </div>
                                                <div class="col-md-2 mb-3">
                                                    <label>UC Amount</label>
                                                    <input type="number" class="form-control" id="ucamount" placeholder="Enter Your TCP Amount">
                                                    <div class="error text-danger" id="pd_tcp_error"></div>


                                                </div>
                                                <div class="col-md-2 mb-3">
                                                    <label>Send Vechicle to </label>
                                                    <select class="form-control" onchange="getselectiontype(this.value)" name="lead_status" placeholder="Assign To Team">
                                                        <option value=""> Select</option>
                                                        <option value="Inventory" {{($lead->status == 'Inventory' ||$lead->status == 'In Negotitation'||$lead->status == 'Precured' ) ?  'selected' : ''}}>
                                                            Inventory </option>
                                                        <option value="Auction" {{($lead->status == 'Auction') ?  'selected' : ''}}>
                                                            Auction </option>

                                                    </select>
                                                    <div class="error text-danger" id="lead_status_error"></div>

                                                </div>
                                                <div class="col-md-3 mt-3" id="negoorprequiredstatus" style="display:none;">
                                                    <label class="btn btn-secondary active">
                                                        <input type="radio" name="lead_status" {{($lead->status == 'In Negotitation') ?  'checked' : ''}} id="option1" value="In Negotitation"> In Negotitation</label>
                                                    <label class="btn btn-secondary">
                                                        <input type="radio" name="lead_status" {{($lead->status == 'Precured') ?  'checked' : ''}} id="option2" value="Precured">Precured</label>
                                                </div>
                                                <div class="col-md-3 mt-3">

                                                <div id="auctionsubmitsenario" style="display:none;">

                                                <input type="submit" value=" Submit" class="btn btn-primary ">
                                                </div>

                                                @if($vahaan_details[0]->pd_count ==0 )

                                                    <input type="submit" value=" Submit" class="btn btn-primary ">
                                                    @else()

                                                    @php
                                                    $getrefreameapproval = DB::table('reframereason')->where('vahan_verify_id', $vahaan_details[0]->id ?? '')->orderby('id','desc')->first();
                                                    @endphp






                                                    <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#reasonModal"> Request For Reframing the price</button>

                                                    @if(!empty($getrefreameapproval))
                                                    @if($getrefreameapproval->rejectornot == 1)
                                                    @php
                                                    $reframemessage = 'Approved'. $getrefreameapproval->approved_at;
                                                    $color = 'success';
                                                    @endphp
                                                    @elseif($getrefreameapproval->rejectornot == 0)
                                                    @php
                                                    $reframemessage = 'Pending';
                                                    $color = 'info';

                                                    @endphp

                                                    @elseif($getrefreameapproval->rejectornot == 2)
                                                    @php
                                                    $reframemessage = 'Reject '. $getrefreameapproval->approved_at;
                                                    $color = 'danger';

                                                    @endphp


                                                    @endif()


                                                    @endif()

                                                    @if(!empty($reframemessage ))
                                                    <span class="badge badge-label bg-{{$color}}"><i class="mdi mdi-circle-medium"></i> {{$reframemessage ??  ''}}</span>
                                                    @endif
                                                    @endif()







                                                    @if($vahaan_details[0]->pd_tcp !=0 || $vahaan_details[0]->pd_tcp !=0 )
                                                    @if($lead->status == 'Auction')

                                                    <a href="{{url('admin/leads/auction/'.$vahaan_details[0]->lead_id)}}" class="btn btn-success">Set Auction</a>

                                                    @endif()
                                                    @if($lead->status == 'Inventory')

                                                    <a href="{{url('admin/leads/inventory-manage/'.$vahaan_details[0]->lead_id)}}" class="btn btn-success">Manage inventory</a>

                                                    @endif()
                                                    @endif()
                                                </div>

                                                <div class="d-flex flex-row justify-content-end">

                                                    <a class="btn btn-sm btn-primary" href="{{url('admin/inspections/report/'.$vahaan_details[0]->lead_id)}}">View Report</a>
                                                </div>









                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <input type="hidden" name="user_id" value=" {{$lead->user_id}}">
                <div class="col-md-12 p-2" style="text-align: right; display: @if($vahaan_details[0]->status == 'kyc_verify') {{'block'}} @else {{'none'}} @endif " id="payment_submit_btn">
                    <input type="submit" value=" Submit" class="btn btn-primary">
                </div>
            </div>
        </div>
    </form>
    @endif()

</div>
<!-- Modal -->
<div class="modal fade" id="reasonModal" tabindex="-1" aria-labelledby="reasonModalLabel" aria-hidden="true">

    <form id="reframe" method="post">
        @csrf();
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="reasonModalLabel">Request For price change</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="reas" class="form-label">Reason For price change</label>
                        <textarea name="reason" required class="form-control" id="reas" rows="3"></textarea>

                    </div>
                    <span class="text-danger" id="reason_error"></span>

                </div>
                <input type="hidden" name="vahanid" value="{{$vahaan_details[0]->id ?? ''}}">
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Submit Request</button>
                </div>
            </div>
        </div>
    </form>

</div>
<script>
    window.onload = function() {
        viewstatus("{{$managestatus[0]->status ?? ''}}");
    };
</script>
<script src="https://code.jquery.com/jquery-3.6.1.js" integrity="sha256-3zlB5s2uwoUzrXK3BT7AX3FyvojsraNFxCc2vC/7pNI=" crossorigin="anonymous"></script>
<script>
    function calculateup(value) {
        console.log(Number(value) * 0.05);
        var totalprice = Number(value) * 0.05;
        $('#ucamount').val(Math.round(value - totalprice));

    }

    // remark
    $(document).on('submit', '#matchvahaan', function(ev) {
        $('.error').html('');
        ev.preventDefault(); // Prevent browers default submit.
        var formData = new FormData(this);
        var error = false;
        var _url = "{{url('admin/leads/vahaan/updatestatus')}}";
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
                        $('html, body').animate({
                            scrollTop: $("#payment_submit").offset().top
                        }, 1000);
                        $("#payment_submit_btn").css('display', 'block');
                        $("#vahaan_submit_btn").css('display', 'none');
                        swal(result.msg, ' ', 'success');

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


    // reframe
    $(document).on('submit', '#reframe', function(ev) {
        $('.error').html('');
        ev.preventDefault(); // Prevent browers default submit.
        var formData = new FormData(this);
        var error = false;
        var _url = "{{url('admin/leads/vahaan/reframe')}}";
        if (error == false) {
            $.ajax({
                url: _url,
                type: 'post',
                data: formData,
                cache: false,
                contentType: false,
                processData: false,

                success: function(result) {
                    if (result.code == 200) {

                        swal(result.message, ' ', 'success');
                        window.location.href = window.location.href;

                    } else {
                        swal(result.message, ' ', 'error');
                    }
                },
                error: function(show) {
                    alert("sasa");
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




    $(document).on('submit', '#pdupdateTCP', function(ev) {
        $('.error').html('');
        ev.preventDefault(); // Prevent browers default submit.
        var formData = new FormData(this);
        var error = false;
        var _url = "{{url('admin/leads/vahaan/pdupdateTCP')}}";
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
                        swal(result.msg, ' ', 'success');
                        window.location.reload();


                    } else {
                        if (result.code == 400) {
                            swal(result.msg, ' ', 'error');
                        }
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


    $(document).on('submit', '#payment_submit', function(ev) {
        $('.error').html('');
        ev.preventDefault(); // Prevent browers default submit.
        var formData = new FormData(this);
        var error = false;
        var _url = "{{url('admin/leads/vahaan/updatestatus')}}";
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
                        $("#confirm_submit").css('display', 'block');
                        $('html, body').animate({
                            scrollTop: $("#confirm_submit").offset().top
                        }, 1000);
                        $("#payment_submit_btn").css('display', 'none');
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


    $(document).on('submit', '#confirm_submit', function(ev) {
        $('.error').html('');
        ev.preventDefault(); // Prevent browers default submit.
        var formData = new FormData(this);
        var error = false;
        var _url = "{{url('admin/leads/vahaan/updatestatus')}}";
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
                        window.location.reload();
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


    $(document).on('submit', '#qa_amount', function(ev) {
        $('.error').html('');
        ev.preventDefault(); // Prevent browers default submit.
        var formData = new FormData(this);
        var error = false;
        var _url = "{{url('admin/leads/vahaan/updatestatus')}}";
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
                        window.location.reload();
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

    totalamount();

    function totalamount() {
        var purchase_amount = $("input[name='purchase_amount']").val();
        var repair_amount = $("input[name='repair_amount']").val();

        var total = Number(purchase_amount) + Number(repair_amount);
        $("#total_amount").val(total);
    }

    function getselectiontype(type) {
        // alert(type);
        if (type == 'Inventory' || type == 'In Negotitation' || type == 'Precured') {
            $('#negoorprequiredstatus').show();
            $('#auctionsubmitsenario').hide();

            $('#tpamount').attr('disabled',false);

            // $('#option1').prop('checked',true);
        } else {

            if(type == 'Auction'){
                $('#tpamount').attr('disabled',false);
                $('#auctionsubmitsenario').show();
                $('#negoorprequiredstatus').hide();


            }else{
                $('#negoorprequiredstatus').hide();
            $('#option1').prop('checked', false);
            $('#option2').prop('checked', false);
            $('#tpamount').attr('disabled',true);
            $('#auctionsubmitsenario').show();


            }



           
        }

    }
</script>




@endsection()
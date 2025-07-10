@extends('admin.layout')
@section('leads','active')
@section('content')
<style>
    body.stop-scrolling {
        height: 100%;
        overflow: auto !important;
    }
</style>
<script src="https://code.jquery.com/jquery-3.6.1.js" integrity="sha256-3zlB5s2uwoUzrXK3BT7AX3FyvojsraNFxCc2vC/7pNI=" crossorigin="anonymous"></script>
<meta name="csrf-token" content="{{ csrf_token() }}" />
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0 text-center">Vehical Challan</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Vehical Challan</a></li>
                    <li class="breadcrumb-item active">Vehical Challan</li>
                </ol>
            </div>
        </div>
    </div>
</div>
<!-- end page title -->
<div class="row" style="overflow-y:scroll;">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="row g-2">
                    <div class="col-sm-4">
                        <h5 class="card-title mb-0">Vehical Challan</h5>
                    </div>

                </div>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="d-flex">
                        <input type="text" onkeyup="strtotuppert(this.value)" readonly value="{{$getregistrationnumber->registration_number ?? ''}}" class="form-control" id="vehicalno" name="vehicalno" placeholder="Vehical No.">
                        <br>
                    </div>
                    <br>
                    <div id="vehiclenoerror" class="text-danger"></div>

                    <div class="d-flex ms-4">
                        <input type="text" class="form-control" id="chassisno" name="chassisno" placeholder="Last 5 Digit Chassis No.">
                        </br>


                    </div>
                    <span id="chassisnoerror" class="text-danger"></span>
                    <div class="d-flex ms-4">
                        <button type="submit" class="btn rounded-pill btn-success waves-effect waves-light" name="submit" onclick="getchallan()">View Challan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function strtotuppert(value) {
            $('#vehicalno').val(value.toUpperCase());

        }
    </script>
    <div class="col-lg-12">
        <div class="card">

            <div class="card-body" id="recordsTable">
                <div class="row">
                    <div class="align-items-center d-flex">
                        <h4 class="mb-3 flex-grow-1">Challan Details</h4>
                        {{-- <div class="flex-shrink-0">
                            <button type="button" class="btn btn-secondary waves-effect waves-light float-right ms-4">View All Challan</button>
                        </div> --}}
                    </div>

                    <div class="col-xxl-9 mx-auto">
                        <div class="card-body p-4">
                            <div class="tab-content">
                                <div class="tab-pane active" id="personalDetails" role="tabpanel">
                                    {{-- <form action="javascript:void(0);"> --}}
                                    <div class="row">
                                        <div id="getchallandetails">
                                            <div class="table-responsive table-card">
                                                <table class="table table-nowrap mb-0">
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
                                                            <td><span class="badge bg-{{$challan->challanStatus =='Pending' ? 'danger' : 'success'}}">{{ $challan->challanStatus }}</span></td>

                                                        </tr>
                                                        @endforeach
                                                        @else
                                                        <tr>
                                                            <td>
                                                                No Challan Details Found!
                                                            </td>
                                                        </tr>

                                                        @endif()

                                                    </tbody>
                                                </table>

                                                @if(!empty($vehicallist))
                                                <h6 class="title mt-3"><b>Full Information</b></h6>
                                                <table class="table table-nowrap mb-0">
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



                                                        <tr>
                                                            <td>1</td>

                                                            <td>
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
                                                            <td>2</td>
                                                            <td>
                                                                Theft
                                                            </td>
                                                            <td>
                                                                {{ $vehicallist->theft == 1 ? 'theft' :  'No theft' }}
                                                            </td>

                                                        </tr>
                                                        <tr>
                                                            <td>3</td>
                                                            <td>
                                                                Top up loan
                                                            </td>
                                                            <td>
                                                                <b> {{ $vehicallist->top_up_load == 1 ? '  Yes their is  Top up loan on this car  ' :  'No Top up loan' }}
                                                                </b>
                                                                </br>

                                                                @if($vehicallist->top_up_load == 1)

                                                                Top up loan Amount : <b>₹ {{$vehicallist->top_up_load_amount }}</b>
                                                                </br>
                                                                Top up loan Bank name : <b> {{$vehicallist->top_up_load_bank_name }}</b>
                                                                @endif
                                                            </td>

                                                        </tr>

                                                        <tr>
                                                            <td>4</td>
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
                                                            <td>5</td>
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
                                                            <td>6</td>
                                                            <td>
                                                                Other Challan
                                                            </td>
                                                            <td>
                                                                @if($vehicallist->other_challan == '0')
                                                                    No Other Challan
                                                                @else
                                                                    ₹ {{$vehicallist->other_challan }}
                                                                @endif
                                                            </td>

                                                        </tr>


                                                    </tbody>
                                                </table>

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
                </div>

            </div>

            <div class="card-body" id="recordsTable">
                <div class="row">
                    <div class="align-items-center d-flex">
                        <h4 class="mb-3 flex-grow-1">Add Other Details</h4>
                        {{-- <div class="flex-shrink-0">
                            <button type="button" class="btn btn-secondary waves-effect waves-light float-right ms-4">View All Challan</button>
                        </div> --}}
                    </div>
                    <div class="col-xxl-9 mx-auto">
                        <table class="table  table-borderless" style="border: white;">
                            <thead>
                                <tr style="border: none;">
                                    <th scope="col">#</th>
                                    <th scope="col">Detail</th>
                                    <th scope="col">Occurance</th>
                                    <th scope="col">Amount</th>
                                </tr>
                            </thead>
                            <tbody>

                                <form method="post" id="submitchallandetails">
                                    @csrf()
                                    <tr>

                                        <th scope="row">1</th>
                                        <td>Hypothecation</td>
                                        <td>
                                            <select class="form-control" name="hypothecation" id="hypothecation" onchange="hypothecation2(this.value)">
                                                <option value="">Select Hypothecation</option>
                                                <option value="1">Yes</option>
                                                <option value="2">No</option>
                                            </select>
                                            <div id="hypothecation_error" class="text-danger"></div>
                                        </td>
                                        <td>
                                            <input type="text" id="bankname" name="hypothecation_bank_name" style="display: none;" class="form-control" placeholder=" Enter Bank Name">
                                            <div id="hypothecation_bank_name_error" class="text-danger"></div>
                                            </br>

                                            <input type="text" name="hypothecation_amount" id="totalhypotheid" style="display: none;" class="form-control" placeholder=" Enter hypothecation Amount!">
                                </div>
                                <div id="hypothecation_amount_error" class="text-danger"></div>
                                </td>
                                </tr>
                                <tr>

                                    <th scope="row">2</th>
                                    <td>Theft</td>
                                    <td>
                                        <select class="form-control" name="theft" id="theft">
                                            <option selected disabled>Select Theft</option>
                                            <option value="1">Yes</option>
                                            <option value="2">No</option>
                                        </select>
                                        <div id="theft_error" class="text-danger"></div>
                                    </td>
                                    <td>

                                    </td>
                                </tr>
                                <tr>

                                    <th scope="row">3</th>
                                    <td>Top Up loan</td>
                                    <td>
                                        <select class="form-control" onchange="totupload(this.value)" name="top_up_load" id="top_up_load">
                                            <option selected disabled>Select </option>
                                            <option value="1">Yes</option>
                                            <option value="2">No</option>
                                        </select>
                                        <div id="top_up_load_error" class="text-danger"></div>
                                    </td>
                                    <td>

                                        <input type="text" id="banknametopup" name="top_up_load_bank_name" style="display: none;" class="form-control" placeholder=" Enter Bank Name">
                                        <div id="top_up_load_bank_name_error" class="text-danger"></div>

                                        </br>

                                        <input type="text" id="topupamoount" name="top_up_load_amount" style="display: none;" class="form-control" placeholder=" Enter Top Up Amount!">
                                        <div id="top_up_load_amount_error" class="text-danger"></div>

                            </div>

                            </td>
                            </tr>
                            <tr>
                                <th scope="row">4</th>
                                <td>Party Pheshi</td>
                                <td><select class="form-control" onchange="partypeshi(this.value)" name="party_pheshi" id="party_pheshi">
                                        <option selected disabled>Select Party Pheshi</option>
                                        <option value="1">Yes</option>
                                        <option value="2">No</option>
                                    </select>
                                    <div id="party_pheshi_error" class="text-danger"></div>
                                </td>
                                <td>
                                    <input type="hidden" id="partypeshi_amount" name="partypeshi_amount">
                                    Hold Amount : ₹ <span id="partypeshiamount">0</span>
                                    <div id="partypeshi_amount_error" class="text-danger"></div>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">5</th>
                                <td>NOC Availibility</td>
                                <td><select class="form-control" onchange="noc(this.value)" id="noc_availiblity" name="noc_availiblity">
                                        <option selected disabled>Select NOC</option>
                                        <option value="1">Yes</option>
                                        <option value="2">No</option>
                                    </select>
                                    <div id="noc_availiblity_error" class="text-danger"></div>

                                </td>
                                <td> <input type="hidden" id="noc_amount" name="noc_amount">
                                    Hold Amount : ₹ <span id="nocamount">0</span>

                                    <input type="file" name="noc_availiblity_image" id="nocimage" style="display: none;" class="form-control" placeholder=" Service charge">
                                    <div id="noc_availiblity_image_error" class="text-danger"></div>

                                </td>
                            </tr>
                            <tr>
                                <th scope="row">6</th>
                                <td>Other Challan Amount</td>
                                <td>
                                    <input type="number" id="otherchallan" name="otherchallan" class="form-control" placeholder="Enter Challan Amount" value="0">
                                    <div id="otherchallan_error" class="text-danger"></div>
                                </td>
                                <td>
                                </td>
                            </tr>
                            <tr>
                                <!-- <th scope="row">6</th>
                                                <td>Service charge</td>
                                                <td>-</td> -->
                                <td><input type="hidden" name="service_charge" id="servicecharege" class="form-control" placeholder=" Service charge">
                                    <div id="service_charge_error" class="text-danger"></div>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"></th>
                                <td></td>
                                <td></td>
                                <td><button type="submit" class="btn btn-secondary waves-effect waves-light">Submit</button></td>
                            </tr>
                            </form>
                            {{-- <tr>
                                <th scope="row">7</th>
                                <td>Total Amount</td>
                                <td>-</td>
                                <td>₹ <span id="totalamountsettlement">525000</span></td>
                            </tr> --}}

                </tbody>
                </table>
            </div>
        </div>
    </div>


</div>
</div>
<!--end col-->
</div>
<!--end row-->
@include('admin.deactivate')
<div class="modal fade zoomIn" id="change_password" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-soft-info p-3">
                <h5 class="modal-title" id="myModalLabel">Send this to our website</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="btn-close"></button>
            </div>
            <div class="modal-body">
                <form method="post" id="changepassworddata">
                    <span id="changepassworddiv"></span>
                    @csrf()
                    @method('POST')

                    <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                        <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn w-sm btn-success " id="delete-record">Send</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- Default Modals -->
<!-- <button type="button" class="btn btn-primary " data-bs-toggle="modal" data-bs-target="#cjhistory">Standard Modal</button> -->
<div id="cjhistory" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myModalLabel">CJ HISTORY </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> </button>
            </div>
            <div class="modal-body">
                <span id="cjhistoryss"></span>


            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
            </div>

        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->








<script>
    function cjhistory(id, table) {
        $.ajax({
            url: "{{ url('admin/cjhistroy')}}" + "/" + id + '/' + table,
            type: 'get',
            cache: true,
            contentType: false,
            processData: false,
            success: function(result) {
                $("#cjhistoryss").html(result);
            },
        })
    }

    function getchallan() {

        var vehicalno = $('#vehicalno').val();
        var chassisno = $('#chassisno').val();


        var error = false;

        if (vehicalno == '') {
            $('#vehiclenoerror').html('Vehicle Number is required');
            var error = true;

        }
        if (chassisno == '') {
            $('#chassisnoerror').html(' Chassis Number is required');
            var error = true;

        }

        // alert(vehicalno);
        // alert(chassisno);

        if (error === false) {
            $.ajax({
                url: "{{ url('admin/getchallan')}}",
                type: 'post',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    vehicalno: vehicalno,
                    chassisno: chassisno,
                    lead_id: "{{$lead_id}}"
                },

                success: function(result) {

                    if (result.code == 400) {
                        // $('#chassisnoerror').html(result.message);
                        // $("#getchallandetails").html('');
                        // $('#vehiclenoerror').html(' ');
                        swal(result.message, ' ', 'error');

                    } else {
                        $('#chassisnoerror').html(' ');
                        $('#vehiclenoerror').html(' ');
                        $("#getchallandetails").html(result);
                    }
                },

            })
        }

    }
    $(document).on('submit', '#submitchallan', function(ev) {
        $('.error').html('');
        var vehicalno = $('#vehicalno').val();

        ev.preventDefault();
        var formData = new FormData(this);
        formData.append('vehicalno', vehicalno);

        var error = false;

        if (error == false) {
            $.ajax({
                url: "{{ url('admin/submitchallan') }} ",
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

    $(document).on('submit', '#submitchallandetails', function(ev) {
        $('.error').html('');

        ev.preventDefault();
        var formData = new FormData(this);
        formData.append('lead_id', '{{ $lead_id }}');

        var error = false;

        if (error == false) {
            $.ajax({
                url: "{{ url('admin/submitchallandetails') }} ",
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
    function gettofrominspections() {
        var from = $('#from_date').val();
        var to = $('#to_date').val();
        $.ajax({
            url: "{{ url('admin/fromandtoinspectionto') }}",
            type: 'post',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                from: from,
                to: to
            },
            success: function(result) {
                $("#recordsTable").html(result);

            }
        })
    }

    function changestatus(id, value) {
        $.ajax({
            url: "{{ url('admin/assignedFurtherDepartment') }}",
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

    function showresult(id) {
        $.ajax({
            url: "{{url('admin/inspectedsearchbar')}}",
            type: 'post',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                id: id
            },
            success: function(result) {
                $("#recordsTable").html(result);
            },
        })
    }
    $(document).ready(function() {
        $('#inspectedtable').DataTable({
            "paging": false,

        });
    });


    function changestatus(id, value) {
        $(".hstackloader").html('<lord-icon src="https://cdn.lordicon.com/dpinvufc.json" trigger="loop" colors="primary:#4bb543,secondary:#4bb543" style="width:50px;"> </lord-icon>');

        $.ajax({
            url: "{{ url('admin/assignedFurther') }}",
            type: 'post',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                id: id,
                flag: value
            },
            beforeSend: function() {
                $(".hstack").css('display', 'none');
                $(".error").text('');
            },
            success: function(result) {
                $("#status11_" + id).html(result.message);
            }
        })

    }

    function hypothecation2(value) {
        if (value == 1) {
            $('#totalhypotheid').show();
            $('#bankname').show();
        } else {
            $('#totalhypotheid').hide();
            $('#bankname').hide();
        }
    }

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
            $('#partypeshiamount').html(10000);
            $('#partypeshi_amount').val('10000');
            totalamount();

        } else {
            $('#partypeshiamount').html(0);
            $('#partypeshi_amount').val('0');

        }

    }

    function noc(value) {

        if (value == 2) {
            $('#nocamount').html(20000);
            $('#noc_amount').val('20000');
            $('#nocimage').hide();
        } else {
            $('#nocamount').html(0);
            $('#nocimage').show();
            $('#noc_amount').val('0');

        }

    }

    function totalamount() {
        var settlementamount = Number($('#auctionamount').val());
        var challanid = Number($('#challanid').val());
        var partypeshiamount = Number($('#partypeshiamount').text());
        var nocamount = Number($('#nocamount').text());
        var servuceamount = Number($('#servicecharege').val());;
        var totalamount = settlementamount - (challanid + partypeshiamount + servuceamount + nocamount + servuceamount);
        $('#totalamountsettlement').html(totalamount);
        //   alert(totalamount);
    }

    function totupload(value) {
        if (value == 1) {
            $('#banknametopup').show();
            $('#topupamoount').show()

        } else {
            $('#banknametopup').hide();
            $('#topupamoount').hide();

        }
    }
</script>

@endsection()
@extends('admin.layout')



@section('leads','active')

@section('content')


<meta name="csrf-token" content="{{ csrf_token() }}" />

<script src="https://code.jquery.com/jquery-3.6.1.js" integrity="sha256-3zlB5s2uwoUzrXK3BT7AX3FyvojsraNFxCc2vC/7pNI=" crossorigin="anonymous"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.2/bootstrap3-typeahead.min.js"></script>


<!-- start page title -->


<div class="row">

    <div class="col-12">

        <div class="page-title-box d-sm-flex align-items-center justify-content-between">

            <h4 class="mb-sm-0">All Leads</h4>



            <div class="page-title-right">

                <ol class="breadcrumb m-0">

                    <li class="breadcrumb-item"><a href="javascript: void(0);">All Leads</a></li>

                    <li class="breadcrumb-item active">All Leads</li>

                </ol>

            </div>



        </div>

    </div>

</div>

<!-- end page title -->
@php
$color="warning";
$msg = ' Pending Token confirmation';

@endphp
@if($tokensummary->confirm_by == 0 )
@php
$color="warning";
$msg = ' Pending Token confirmation';

@endphp



@elseif($tokensummary->confirm_by == 1 )
@php
$color="success";
$msg = ' Token confirmed';


@endphp
@elseif($tokensummary->confirm_by == 3 )
@php
$color="danger";
$msg = 'Token Confirmation denied';
@endphp


@elseif($tokensummary->confirm_by == 2 )
@php
$color="success";
$msg = 'Notified Drm for remaining balance amount!';

@endphp

@elseif($tokensummary->confirm_by == 4 )
@php
$color="warning";
$msg = 'Pending remaining Amount confirmation from accounts!';

@endphp

@elseif($tokensummary->confirm_by == 5 )
@php
$color="danger";
$msg = 'Remaining Balance Confirmation denied';
@endphp


@elseif($tokensummary->confirm_by == 6)
@php
$color="success";
$msg = 'Remaining Balance Confirmed successfully!';
@endphp


@endif()

<div class="row">

    <div class="col-lg-12">

        <div class="card">

            <div class="card-header">


                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title mb-0"><b class="text-dark">Dealer Payment Process has been initiated! </b><span class="badge bg-dark text-body text-white" style="color:white !important"></b></span></h3>
                    </div><!-- end card header -->
                    <div class="card-body form-steps">
                        <div class="vertical-navs-step">
                            <div class="row gy-5">
                                <div class="col-lg-5">
                                    <div class="nav flex-column custom-nav nav-pills" role="tablist" aria-orientation="vertical">
                                        <button class="nav-link @if($tokensummary->confirm_by == 0 || $tokensummary->confirm_by == 1 || $tokensummary->confirm_by == 2 || $tokensummary->confirm_by == 3 || $tokensummary->confirm_by == 4 || $tokensummary->confirm_by == 5 || $tokensummary->confirm_by == 6) active @endif" id="v-pills-bill-info-tab" data-bs-toggle="pill" data-bs-target="#v-pills-bill-info" type="button" role="tab" aria-controls="v-pills-bill-info" aria-selected="@if(in_array($tokensummary->confirm_by, [0, 1, 2, 3, 5, 6])) true @endif" data-position="0" tabindex="-1">
                                            <span class="step-title me-2">
                                                <i class="ri-close-circle-fill step-icon me-2"></i> Step 1
                                            </span>
                                            <b> Token Confirmation Request
                                                @if(in_array($tokensummary->confirm_by, [0, 1, 3]))
                                                <span class="badge badge-label bg-{{$color}}" style="color:black !important;font-weight:900"><i class="mdi mdi-circle-medium"></i> {{$msg ?? ''}}</span>
                                                @else
                                                <span class="badge badge-label bg-success" style="color:black !important;font-weight:900"><i class="mdi mdi-circle-medium"></i> Token confirmed</span>
                                                @endif
                                            </b>
                                        </button>
                                        <button class="nav-link @if(in_array($tokensummary->confirm_by, ['2', 4, 5, 6])) done @endif" id="v-pills-bill-address-tab" data-bs-toggle="pill" data-bs-target="#v-pills-bill-address" type="button" role="tab" aria-controls="v-pills-bill-address" aria-selected="@if(in_array($tokensummary->confirm_by, ['2', 4])) true @endif" data-position="1">
                                            <span class="step-title me-2">
                                                <i class="ri-close-circle-fill step-icon me-2"></i> Step 2
                                            </span>
                                            <b>Remaining Amount instruction from accounts
                                                @if($tokensummary->confirm_by == 2)
                                                <span class="badge badge-label bg-{{$color}}" style="color:black !important;font-weight:900"><i class="mdi mdi-circle-medium"></i> {{$msg ?? ''}}</span>
                                                <span class="badge badge-label bg-warning" style="color:black !important;font-weight:900"><i class="mdi mdi-circle-medium"></i>Note: Pending from DRM</span>
                                                @endif
                                                @if(in_array($tokensummary->confirm_by, [4, 5, 6]))
                                                <span class="badge badge-label bg-success" style="color:black !important;font-weight:900"><i class="mdi mdi-circle-medium"></i>Remaining Balance receipt uploaded successfully!</span>
                                                @endif
                                            </b>
                                        </button>
                                        <button class="nav-link @if(in_array($tokensummary->confirm_by, ['4', 5, 6])) done @endif" id="v-pills-payment-tab" data-bs-toggle="pill" data-bs-target="#v-pills-payment" type="button" role="tab" aria-controls="v-pills-payment" aria-selected="false" data-position="2" tabindex="-1">
                                            <span class="step-title me-2">
                                                <i class="ri-close-circle-fill step-icon me-2"></i> Step 3
                                            </span>
                                            Remaining Amount confirmation from accounts
                                            @if(in_array($tokensummary->confirm_by, [4, 5, 6]))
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
                                </div>

                                <div class="col-lg-7">
                                    <div class="px-lg-4">
                                        <div class="tab-content">
                                            <div class="tab-pane fade @if(in_array($tokensummary->confirm_by, [0, 1, 3])) active show @endif" id="v-pills-bill-info" role="tabpanel" aria-labelledby="v-pills-bill-info-tab">
                                                <div>
                                                    <h3> Dealer Token Confirmation Request</h3>
                                                    <p class="text-muted"> Status: <span class="badge badge-label bg-{{$color}}" style="color:black !important;font-weight:900"><i class="mdi mdi-circle-medium"></i>{{$msg ?? ''}}</span></p>
                                                </div>
                                                <div>
                                                    <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col">Name on Payment Receipt</th>
                                                                <th scope="col">{{$tokensummary->delearname ?? 'Not added'}}</th>
                                                            </tr>
                                                            <tr>
                                                                <th scope="col">Dealer Highest Bid</th>
                                                                <th scope="col">₹ {{$tokensummary->totalamountfromdealer ?? 0}}</th>
                                                            </tr>
                                                            <tr>
                                                                <th scope="col">After RSD AND SERVICE CHARGE</th>
                                                                <th scope="col">₹ {{$tokensummary->afterlegalhecamount ?? 0}}</th>
                                                            </tr>
                                                            <tr>
                                                                <th scope="col">Token Amount</th>
                                                                <th scope="col">₹ {{$tokensummary->tokenamount ?? 0}}</th>
                                                            </tr>
                                                            <tr>
                                                                <th scope="col">Transaction Receipt</th>
                                                                <th scope="col">
                                                                    <a href="{{ asset('uploads/prdocx/'.$tokensummary->receiptimage) }}" target="_blank"><img src="{{ asset('uploads/prdocx/'.$tokensummary->receiptimage) }}" alt="" width="100"></a>
                                                                </th>
                                                            </tr>
                                                            <tr>
                                                                <th scope="col">Status</th>
                                                                <th scope="col"><span class="badge badge-label bg-{{$color}}" style="color:black !important;font-weight:900"><i class="mdi mdi-circle-medium"></i>{{$msg ?? ''}}</span></th>
                                                            </tr>
                                                            @if($tokensummary->confirm_by > 0)
                                                            <tr>
                                                                <th scope="col">Notified Drm</th>
                                                                <th scope="col"><button class="btn btn-warning btn-sm" id="remaingaccount">Notify Drm</button></th>
                                                            </tr>
                                                            @endif
                                                            @if($color =='danger')
                                                            <tr>
                                                                <th scope="col">Reject Reason</th>
                                                                <th scope="col">
                                                                    <div class="alert alert-danger">
                                                                        <b>{{strtoupper($tokensummary->reason)}}<br>
                                                                            <span class="badge badge-label bg-light" style="color:black !important;font-weight:900"><i class="mdi mdi-circle-medium"></i>Date: {{date('Y -M-d', strtotime($tokensummary->statusupdated_at))}}</span>
                                                                        </b>
                                                                    </div>
                                                                </th>
                                                            </tr>
                                                            @endif
                                                        </thead>
                                                    </table>
                                                </div>
                                                @if(in_array($tokensummary->confirm_by, [0, 3]))
                                                <div class="d-flex align-items-start gap-3 mt-4">
                                                    <button class="btn btn-danger btn-sm" id="rejectBtn">Reject</button>
                                                    <button class="btn btn-success btn-sm" id="approveBtn">Approve</button>
                                                </div>
                                                @endif
                                            </div>
                                            <!-- end tab pane -->
                                            <div class="tab-pane fade @if($tokensummary->confirm_by == 2) active show @endif" id="v-pills-bill-address" role="tabpanel" aria-labelledby="v-pills-bill-address-tab">
                                                @php
                                                $remainingAmount =  $tokensummary->afterlegalhecamount - $tokensummary->tokenamount;
                                                @endphp
                                                @if($tokensummary->confirm_by >= 2 && getlogindetail('role')=='Drm')
                                                <div class="alert alert-warning">
                                                    <b style="font-size: 20px;"> Remaining Balance Amount is: ₹ {{$remainingAmount ?? 0}}</b>
                                                </div>
                                                <form id="remaining-receipt-form" action="{{url('admin/uploadremaingbalance')}}" method="post" enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="row g-3">
                                                        <div class="col-12">
                                                            <label for="address" class="form-label">Upload Remaining Balance Receipt</label>
                                                            <input type="file" name="remaining-receipt-image" accept="image/png, image/gif, image/jpeg" class="form-control" required>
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
                                            <div class="tab-pane fade @if(in_array($tokensummary->confirm_by, [4, 5, 6])) active show @endif" id="v-pills-payment" role="tabpanel" aria-labelledby="v-pills-payment-tab">
                                                <div>
                                                    <h3>Dealer Remaining Balance Confirmation</h3>
                                                    <p class="text-muted"> Status: <span class="badge badge-label bg-{{$color}}" style="color:black !important;font-weight:900"><i class="mdi mdi-circle-medium"></i>{{$msg ?? ''}}</span></p>
                                                </div>
                                                @if($tokensummary->confirm_by >= 2)
                                                <div>
                                                    <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col">Name on Payment Receipt</th>
                                                                <th scope="col">{{$tokensummary->delearname ?? 'Not added'}}</th>
                                                            </tr>
                                                            <tr>
                                                                <th scope="col">Highest Dealer Bid</th>
                                                                <th scope="col">₹ {{$tokensummary->totalamountfromdealer ?? 0}}</th>
                                                            </tr>
                                                            <tr>
                                                                <th scope="col">After RSD + Service Charge</th>
                                                                <th scope="col">₹ {{$tokensummary->afterlegalhecamount ?? 0}}</th>
                                                            </tr>
                                                            <tr>
                                                                <th scope="col">Token Amount</th>
                                                                <th scope="col">₹ {{$tokensummary->tokenamount ?? 0}}</th>
                                                            </tr>
                                                            <tr>
                                                                <th scope="col">Remaining Amount</th>
                                                                <th scope="col">
                                                                    <div class="alert alert-info"> ₹ {{$remainingAmount ?? 0}} </div>
                                                                </th>
                                                            </tr>
                                                            <tr>
                                                                <th scope="col">Transaction Receipt</th>
                                                                <th scope="col">
                                                                    <a href="{{ asset('uploads/noc_image/'.$tokensummary->remainigreceiptimage) }}" target="_blank"><img src="{{ asset('uploads/noc_image/'.$tokensummary->remainigreceiptimage) }}" alt="" width="100"></a>
                                                                </th>
                                                            </tr>
                                                            <tr>
                                                                <th scope="col">Status</th>
                                                                <th scope="col"><span class="badge badge-label bg-{{$color}}" style="color:black !important;font-weight:900"><i class="mdi mdi-circle-medium"></i>{{$msg ?? ''}}</span></th>
                                                            </tr>
                                                            @if($color =='danger')
                                                            <tr>
                                                                <th scope="col">Reject Reason</th>
                                                                <th scope="col">
                                                                    <div class="alert alert-danger">
                                                                        <b>{{strtoupper($tokensummary->reason)}}<br>
                                                                            <span class="badge badge-label bg-light" style="color:black !important;font-weight:900"><i class="mdi mdi-circle-medium"></i>Date: {{date('Y -M-d', strtotime($tokensummary->statusupdated_at))}}</span>
                                                                        </b>
                                                                    </div>
                                                                </th>
                                                            </tr>
                                                            @endif
                                                        </thead>
                                                    </table>
                                                </div>
                                                @endif
                                                @if(in_array($tokensummary->confirm_by, [4, 5, 6]))
                                                <div class="d-flex align-items-start gap-3 mt-4">
                                                    <button class="btn btn-danger btn-sm" id="rejectBtnremining">Reject</button>
                                                    <button class="btn btn-success btn-sm" id="approveBtnremining">Approve</button>
                                                </div>
                                                @endif
                                            </div>
                                            <!-- end tab pane -->
                                            <div class="tab-pane fade" id="v-pills-finish" role="tabpanel" aria-labelledby="v-pills-finish-tab">
                                                <div class="text-center pt-4 pb-2">
                                                    <div class="mb-4">
                                                        <lord-icon src="https://cdn.lordicon.com/lupuorrc.json" trigger="loop" colors="primary:#0ab39c,secondary:#405189" style="width:120px;height:120px"></lord-icon>
                                                    </div>
                                                    <h5>Your Order is Completed!</h5>
                                                    <p class="text-muted">You will receive an order confirmation email with details of your order.</p>
                                                </div>
                                            </div>
                                            <!-- end tab pane -->
                                        </div>
                                        <!-- end tab content -->
                                    </div>
                                </div>
                            </div>
                            <!-- end nav -->
                        </div> <!-- end col-->

                        <!-- end col -->


                    </div>
                    <!-- end row -->
                    </form>
                </div>
            </div>



        </div>
    </div>
</div>
</div>

</div>

<!--end row-->


<script>
    $(document).ready(function() {
        $('select').selectize({
            sortField: 'text'
        });
    });
    $(document).ready(function() {
        $('#examplesss').DataTable({
            "paging": false,

        });
    });

    var route = "{{url('admin/autocomplete-search/unces')}}";
    $('.search').typeahead({
        source: function(query, process) {
            return $.get(route, {
                query: query,
            }, function(data) {
                return process(data);
            });
        },


    });
</script>

<script>
    function reloadpage() {
        setTimeout(function() {
            location.reload(true);
        }, 1000)
    }
    $(document).ready(function() {
        $('#rejectBtn').click(function() {
            var reason = prompt("Please enter the reason for rejection:");
            if (reason != null || reason != '') { // Check if the user entered a reason
                var data = {
                    reason: reason, // Include the reason in the data object
                    lead_id: "{{$tokensummary->lead_id}}",
                    status: 3

                    // Include the reason in the data object
                };

                $.ajax({
                    url: "{{url('admin/deals/update/status')}}", // Change this to your Laravel route
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },

                    data: data,
                    success: function(response) {
                        // Handle success response
                        if (response.code == 200) {
                            swal(response.message, 'success');

                        }
                        if (response.code == 201) {
                            swal(response.message, 'error');
                        }
                        reloadpage()

                    },
                    error: function(xhr, status, error) {
                        // Handle error response
                        console.error(xhr.responseText);
                    }
                });
            }
        });

        $('#approveBtn').click(function() {
            if (confirm("Are you sure you want to approve?")) {
                var data = {
                    lead_id: "{{$tokensummary->lead_id}}", // Include the reason in the data object
                    status: 1

                    // Any data you want to send with the request
                };

                $.ajax({
                    url: "{{url('admin/deals/update/status')}}", // Change this to your Laravel route
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: data,

                    success: function(response) {
                        // Handle success response
                        if (response.code == 200) {
                            swal(response.message, 'success');
                        }
                        if (response.code == 201) {
                            swal(response.message, 'error');
                        }
                        reloadpage()

                    },
                    error: function(xhr, status, error) {
                        // Handle error response
                        console.error(xhr.responseText);
                    }
                });
            }
        });
        $('#remaingaccount').click(function() {
            if (confirm("Are you sure you want to notify drm?")) {
                var data = {
                    lead_id: "{{$tokensummary->lead_id}}", // Include the reason in the data object
                    status: 2

                    // Any data you want to send with the request
                };

                $.ajax({
                    url: "{{url('admin/deals/update/status')}}", // Change this to your Laravel route
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: data,

                    success: function(response) {
                        // Handle success response
                        if (response.code == 200) {
                            swal(response.message, 'success');
                        }
                        if (response.code == 201) {
                            swal(response.message, 'error');
                        }
                        reloadpage()

                    },
                    error: function(xhr, status, error) {
                        // Handle error response
                        console.error(xhr.responseText);
                    }
                });
            }
        });

    });
    $(document).ready(function() {
        $('#rejectBtnremining').click(function() {
            var reason = prompt("Please enter the reason for rejection:");
            if (reason != null || reason != '') { // Check if the user entered a reason
                var data = {
                    reason: reason, // Include the reason in the data object
                    lead_id: "{{$tokensummary->lead_id}}",
                    status: 5

                    // Include the reason in the data object
                };

                $.ajax({
                    url: "{{url('admin/deals/update/status')}}", // Change this to your Laravel route
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },

                    data: data,
                    success: function(response) {
                        // Handle success response
                        if (response.code == 200) {
                            swal(response.message, 'success');

                        }
                        if (response.code == 201) {
                            swal(response.message, 'error');
                        }
                        reloadpage()

                    },
                    error: function(xhr, status, error) {
                        // Handle error response
                        console.error(xhr.responseText);
                    }
                });
            }
        });

        $('#approveBtnremining').click(function() {
            if (confirm("Are you sure you want to approve?")) {
                var data = {
                    lead_id: "{{$tokensummary->lead_id}}", // Include the reason in the data object
                    status: 6

                    // Any data you want to send with the request
                };

                $.ajax({
                    url: "{{url('admin/deals/update/status')}}", // Change this to your Laravel route
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: data,

                    success: function(response) {
                        // Handle success response
                        if (response.code == 200) {
                            swal(response.message, 'success');
                        }
                        if (response.code == 201) {
                            swal(response.message, 'error');
                        }
                        reloadpage()

                    },
                    error: function(xhr, status, error) {
                        // Handle error response
                        console.error(xhr.responseText);
                    }
                });
            }
        });


    });
</script>


@include('admin.deactivate')

@endsection()
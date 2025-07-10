@extends('admin.layout')

@section('content')

<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">

<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
    .bg-danger-subtle {
        background-color: #fde8e4 !important;
    }

    .bg-success-subtle {
        background-color: #daf4f0 !important;
    }

    .bg-warning-subtle {
        background-color: #fef4e4 !important;
    }

    .bg-secondary-subtle {
        background-color: #e2ecfe !important;
        ;
    }
</style>


<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Request for client Token</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Request for client Token</a></li>
                    <li class="breadcrumb-item active">Request for client Token</li>
                </ol>
            </div>

        </div>
    </div>
</div>
<!-- end page title -->

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            @if($clientinfo->totalfinalamount != 0 && $clientinfo->totalfinalamount != null)

            <div class="card-header">
                <div class="row g-2">
                    <div class="col-sm-4">
                        <h5 class="card-title mb-0">Request for client Token release process</h5>
                    </div>

                    <!-- <div class="col-sm-auto ms-auto">
                            <div class="list-grid-nav gap-1">
                                <a href="{{ url('admin/dealers/create') }}" class="btn btn-success btn-sm"><i class="ri-add-fill me-1 align-bottom"></i>Add Dealer</a>
                            </div>
                        </div> -->
                </div>
            </div>


            <div class="card-body">
                @php
                $notification= DB::table('documentnotified')->where('lead_id',$lead_info->id)->orderby('id','desc')->get();

                $color = count($notification) > 0 ? 'success' : 'danger';
                $msg = count($notification) > 0 ? 'Notified' : 'Pending';


                @endphp

                <div class="row ">
                    <div class="col-md-4">
                        <div class="card">
                            <a class="card-body bg-danger-subtle collapsed" data-bs-toggle="collapse" href="#leadDiscovered" role="button" aria-expanded="false" aria-controls="leadDiscovered">
                                <h5 class="card-title text-uppercase fw-semibold mb-1 fs-15">{{$lead_info->unique_id ?? ''  }}</h5>
                                <p class="text-muted mb-0"><span class="fw-medium">{{$lead_info->cli_name ?? ''  }}</span>&nbsp; <button class="btn btn-{{$color}} btn-sm" id="notifiedcolor">Client Documents :<span id="notifiedstatus"> {{$msg}}</span></button></p>

                            </a>
                        </div>
                        <!--end card-->
                        <div class="collapse" id="leadDiscovered" style="">
                            <div class="card mb-1">
                                <div class="card-body">
                                    <a class="d-flex align-items-center" data-bs-toggle="collapse" href="#leadDiscovered1" role="button" aria-expanded="true" aria-controls="leadDiscovered1">
                                        <div class="flex-shrink-0">
                                            <img src="https://unificars.com/logo.png" style="width: 3rem; height:2rem;" alt="" class="avatar-xs rounded-circle material-shadow">
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="fs-14 mb-1">This section contain the customer Documents</h6>
                                        </div>
                                    </a>
                                </div>
                                <div class="border-top border-top-dashed collapse show" id="leadDiscovered1" style="">
                                    <div class="card-body">
                                        <h6 class="fs-14 mb-1">Notified History for {{$lead_info->unique_id ?? ''}} </h6>
                                        <ul class="list-unstyled vstack gap-2 mb-0" id="notified">


                                            @if(count($notification) > 0)
                                            @foreach($notification as $info)
                                            <li>
                                                <div class="d-flex">
                                                    <div class="flex-shrink-0 avatar-xxs text-muted">
                                                        <i class="ri-question-answer-line"></i>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <h6 class="mb-0">Notified for Document</h6>
                                                        <small class="text-muted">{{date(' d M Y ',strtotime($info->created_at))}}</small>
                                                    </div>
                                                </div>
                                            </li>
                                            @endforeach()
                                            @else
                                            <li>
                                                <div class="d-flex">
                                                    <div class="flex-shrink-0 avatar-xxs text-muted">
                                                        <i class="ri-question-answer-line"></i>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <h6 class="mb-0">Not Notified Yet</h6>
                                                    </div>
                                                </div>
                                            </li>
                                            @endif()

                                        </ul>
                                    </div>
                                    <div class="card-footer hstack gap-2">
                                        <button onclick="callnow('{{$lead_info->mobile ?? 0}}' ,'{{$lead_info->id }}')" class="btn btn-warning btn-sm w-100 hstackloader{{$lead_info->id }}"><i class="ri-phone-line align-bottom me-1"></i> Call</button>
                                        <button class="btn btn-info btn-sm w-100" onclick="shootnotification('{{$lead_info->id}}')"><i class="ri-question-answer-line align-bottom me-1"></i> Shoot Notification</button>
                                    </div>
                                </div>
                            </div>
                            <!--end card-->

                            <!--end card-->

                            <!--end card-->
                        </div>
                    </div>
                    <!--end col-->

                    <div class="col-md-4">
                        <div class="card">
                            <a class="card-body bg-success-subtle collapsed" data-bs-toggle="collapse" href="#contactInitiated" role="button" aria-expanded="false" aria-controls="contactInitiated">
                                <h5 class="card-title text-uppercase fw-semibold mb-1 fs-15">Client Document </h5>
                                {{-- <p class="text-muted mb-0">$108,700 <span class="fw-medium">5 Deals</span></p> --}}
                                @if(!empty($clientinfo->adharcard))
                                <p class="text-muted mb-0"><span class="fw-medium">Status</span>&nbsp; <button class="btn btn-success btn-sm" id="notifiedcolor" style="    float: inline-end;
                                    ">Submited <span id="notifiedstatus"></span></button></p>
                                @else
                                <p class="text-muted mb-0"><span class="fw-medium">Status</span>&nbsp; <button class="btn btn-danger btn-sm" id="notifiedcolor" style="    float: inline-end;
                                    ">Not Submited <span id="notifiedstatus"></span></button></p>
                                @endif
                            </a>
                        </div>
                        <!--end card-->
                        <div class="collapse" id="contactInitiated" style="">
                            {{-- <div class="card mb-1 ribbon-box ribbon-fill ribbon-sm">
                                <div class="ribbon ribbon-info"><i class="ri-flashlight-fill"></i></div>
                                <div class="card-body">
                                    <a class="d-flex align-items-center" data-bs-toggle="collapse" href="#contactInitiated1" role="button" aria-expanded="false" aria-controls="contactInitiated1">
                                        <div class="flex-shrink-0">
                                            <img src="assets/images/users/avatar-5.jpg" alt="" class="avatar-xs rounded-circle material-shadow">
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="fs-14 mb-1">Custom Mobile Apps</h6>
                                            <p class="text-muted mb-0">$28.7k - 13 Dec, 2021</p>
                                        </div>
                                    </a>
                                </div>
                               
                            </div> --}}
                            <!--end card-->
                            @if(!empty($clientinfo->adharcard))
                            <div class="card mb-1">
                                <div class="card-body">
                                    <a class="d-flex align-items-center" data-bs-toggle="collapse" href="#contactInitiated2" role="button" aria-expanded="false" aria-controls="contactInitiated2">
                                        {{-- <div class="flex-shrink-0">
                                            <img src="assets/images/brands/github.png" alt="" class="avatar-xs rounded-circle material-shadow">
                                        </div> --}}
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="fs-14 mb-1"><b>Client has successfuly uploaded his document</b></h6>
                                        </div>
                                    </a>
                                </div>
                                <div class="collapse border-top border-top-dashed show" id="contactInitiated2">
                                    <div class="card-body">
                                        <ul class="list-unstyled vstack gap-2 mb-0">
                                            <li>
                                                <div class="d-flex">
                                                    <div class="flex-shrink-0 text-muted">
                                                        <a href="{{$clientinfo->adharcard}}" target="_blank"><img src="{{$clientinfo->adharcard}}" alt="" class="rounded avatar-sm material-shadow"></a>
                                                    </div>
                                                    <div class="flex-grow-1 ms-2">
                                                        <h6 class="mb-0">AdharCard</h6>
                                                        <small class="text-muted"><a href="{{$clientinfo->adharcard}}" target="_blank">View</a></small>
                                                    </div>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="d-flex">
                                                    <div class="flex-shrink-0 text-muted">
                                                        <a href="{{$clientinfo->pancard}}" target="_blank"><img src="{{$clientinfo->pancard}}" alt="" class="rounded avatar-sm material-shadow"></a>
                                                    </div>
                                                    <div class="flex-grow-1 ms-2">
                                                        <h6 class="mb-0">PanCard</h6>
                                                        <small class="text-muted"><a href="{{$clientinfo->pancard}}" target="_blank">View</a></small>
                                                    </div>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="d-flex">
                                                    <div class="flex-shrink-0 text-muted">
                                                        <a href="{{$clientinfo->cancel_checque}}" target="_blank"><img src="{{$clientinfo->cancel_checque}}" alt="" class="rounded avatar-sm material-shadow"></a>
                                                    </div>
                                                    <div class="flex-grow-1 ms-2">
                                                        <h6 class="mb-0">Cancel Cheque</h6>
                                                        <small class="text-muted"><a href="{{$clientinfo->cancel_checque}}" target="_blank">View</a></small>
                                                    </div>
                                                </div>
                                            </li>

                                        </ul>
                                    </div>
                                    {{-- <div class="card-footer hstack gap-2">
                                        <button class="btn btn-warning btn-sm w-100"><i class="ri-phone-line align-bottom me-1"></i> Call</button>
                                        <button class="btn btn-info btn-sm w-100"><i class="ri-question-answer-line align-bottom me-1"></i> Message</button>
                                    </div> --}}
                                </div>
                            </div>
                            @else

                            <div class="card mb-1">
                                <div class="card-body">
                                    <a class="d-flex align-items-center" data-bs-toggle="collapse" href="#contactInitiated2" role="button" aria-expanded="false" aria-controls="contactInitiated2">
                                        {{-- <div class="flex-shrink-0">
                                            <img src="assets/images/brands/github.png" alt="" class="avatar-xs rounded-circle material-shadow">
                                        </div> --}}
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="fs-14 mb-1">Client has not uploaded his document yet</h6>
                                        </div>
                                    </a>
                                </div>
                            </div>

                            @endif

                        </div>
                    </div>

                    <!--end col-->
                    @if(!empty($clientinfo->adharcard))


                    <div class="col-md-4">
                        <div class="card">
                            <a class="card-body bg-warning-subtle collapsed" data-bs-toggle="collapse" href="#needsIdentified" role="button" aria-expanded="false" aria-controls="needsIdentified">
                                <h5 class="card-title text-uppercase fw-semibold mb-1 fs-15">Final Settlement</h5>
                                <p class="text-muted mb-0">Total Settlement : <span class="fw-medium">{{$clientinfo->totalfinalamount}}</span></p>
                                @if(!empty($clientinfo->notify == 0))
                                <p class="text-muted mb-0"><span class="fw-medium">Request for client token release </span>&nbsp; <button class="btn btn-danger btn-sm" id="notifiedcolor" style="    float: inline-end;
                                    ">Pending <span id="notifiedstatus"></span></button></p>
                                @else
                                <p class="text-muted mb-0"><span class="fw-medium">Status</span>&nbsp; <button class="btn btn-success btn-sm" id="notifiedcolor" style="    float: inline-end;
                                    ">Submited<span id="notifiedstatus"></span></button></p>
                                @endif
                            </a>
                        </div>
                        <!--end card-->
                        <div class="collapse" id="needsIdentified" style="">
                            <div class="card mb-1">

                                <div class="border-top border-top-dashed collapse show" id="leadDiscovered1" style="">
                                    <div class="card-body">
                                        <h6 class="fs-14 mb-1">Request for Client Token release to accounts {{$lead_info->unique_id ?? ''}} </h6>
                                        <ul class="list-unstyled vstack gap-2 mb-0" id="notified">
                                        </ul>
                                    </div>
                                    <div class="card-footer hstack gap-2">
                                        @if(!empty($clientinfo->notify == 0))
                                        <button class="btn btn-primary btn-sm w-100" onclick="notify('{{$lead_info->id}}')"><i class="ri-question-answer-line align-bottom me-1"></i> Send Request</button>
                                        @else
                                        <div class="alert alert-info"><i class="ri-question-answer-line align-bottom me-1"></i> You have already sent the request </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    @endif()
                    <!--end col-->


                    <!--end col-->
                </div>
            </div>



        </div>
    </div>
    <!--end col-->
</div>
<!--end row-->

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <div class="row g-2">
                    <div class="col-sm-4">
                        <h5 class="card-title mb-0">Accounts Response</h5>
                    </div>

                </div>
            </div>
            <div class="card-body">
                <div class="vertical-navs-step">
                    <div class="col-lg-3">
                        <div class="nav flex-column custom-nav nav-pills" role="tablist" aria-orientation="vertical">
                            @if($clientinfo->notify  == 1 )
                            <button class="nav-link done" id="v-pills-bill-info-tab" data-bs-toggle="pill" data-bs-target="#v-pills-bill-info" type="button" role="tab" aria-controls="v-pills-bill-info" aria-selected="false" data-position="0" tabindex="-1">
                                <div class="d-flex mb-2">
                                    <span class="step-title me-2 flex-grow-1">
                                        <i class="ri-close-circle-fill step-icon me-2"></i> Step 1
                                    </span>
                                    <div class="flex-shrink-0"><small class="badge bg-primary-subtle text-primary ms-auto">{{date('Y-m-d h:i:s a' ,strtotime($clientinfo->created_at))}}</small></div>
                                </div>
                                <b> Request for client token has been sent!</b>
                            </button>
                           
                            @endif




                            @if($clientinfo->notify  >= 2 )
                            <button class="nav-link done" id="v-pills-bill-info-tab" data-bs-toggle="pill" data-bs-target="#v-pills-bill-info" type="button" role="tab" aria-controls="v-pills-bill-info" aria-selected="false" data-position="0" tabindex="-1">
                                <div class="d-flex mb-2">
                                    <span class="step-title me-2 flex-grow-1">
                                        <i class="ri-close-circle-fill step-icon me-2"></i> Step 1
                                    </span>
                                    <div class="flex-shrink-0"><small class="badge bg-primary-subtle text-primary ms-auto">{{date('Y-m-d h:i:s a' ,strtotime($clientinfo->created_at))}}</small></div>
                                </div>
                                <b> Request for client token has been sent!</b>
                            </button>
                            @endif

                            @if($clientinfo->notify   >= 2)

                            <button class="nav-link done" id="v-pills-bill-info-tab" data-bs-toggle="pill" data-bs-target="#v-pills-bill-info" type="button" role="tab" aria-controls="v-pills-bill-info" aria-selected="false" data-position="0" tabindex="-1">
                                <div class="d-flex mb-2">
                                    <span class="step-title me-2 flex-grow-1">
                                        <i class="ri-close-circle-fill step-icon me-2"></i> Step 2
                                    </span>
                                    <div class="flex-shrink-0"><small class="badge bg-primary-subtle text-primary ms-auto">{{date('Y-m-d h:i:s a' ,strtotime($clientinfo->tokenrelease_date))}}</small></div>
                                </div>
                                <b> Token has been release successfully by accounts! </br>
                                Token Amount  :  {{$clientinfo->token_release_amount}}

                                </b>
                            </button>

                            @endif
                            @if($clientinfo->notify >=2)
                            <button class="nav-link @if($clientinfo->notify == '3' || $clientinfo->notify  == 4) done @else danger @endif" id="v-pills-payment-tab" data-bs-toggle="pill" data-bs-target="#v-pills-payment" type="button" role="tab" aria-controls="v-pills-payment" aria-selected="false" data-position="2" tabindex="-1">
                                <div class="d-flex mb-2">
                                    <span class="step-title me-2 flex-grow-1">
                                        <i class="ri-close-circle-fill step-icon me-2"></i> Step 3
                                    </span>
                                    <div class="flex-shrink-0"><small class="badge bg-primary-subtle text-primary ms-auto">{{date('Y-m-d h:i:s a' ,strtotime($clientinfo->notify_time))}}</small></div>
                                </div>
                                <b> Request for remaining amounts pay! </br>
                                    {{-- {{$clientinfo->token_release_amount}} --}}
                                    @if(!empty($clientinfo->notify == 3))
                                        <div class="alert alert-warning"><i class="ri-question-answer-line align-bottom me-1"></i> Pending from accounts end </div>
                                        {{-- <a class="btn btn-warning btn-sm" type="button" id="notifiedcolor" onclick="notify2('{{$lead_info->id}}','3')">notify<span id="notifiedstatus"></span></a> --}}
                                    @elseif(!empty($clientinfo->notify == 2))
                                        {{-- <button class="btn btn-primary btn-sm w-100" onclick="notify('{{$lead_info->id}}')"><i class="ri-question-answer-line align-bottom me-1"></i> Send Request</button> --}}
                                        <a class="btn btn-warning btn-sm" type="button" id="notifiedcolor" onclick="notify2('{{$lead_info->id}}','3')">notify<span id="notifiedstatus"></span></a>
                                    @endif
                                </b>
                            </button>
                           
                            @endif

                        </div>
                        <!-- end nav -->
                    </div>
                </div>
            </div>

            {{-- <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card-body bg-success-subtle p-3">
                            <div class="d-flex mb-1">                                
                                <div class="flex-grow-1">
                                    <i class="mdi mdi-checkbox-blank-circle me-2 text-info"></i>
                                    <span class="fw-medium">Status</span>
                                </div>                                
                                <div class="flex-shrink-0">
                                    <small class="badge bg-primary-subtle text-primary ms-auto">4 Jan 2022 5:30 AM to 12:00 AM</small>
                                </div>                            
                            </div>                            
                                <h6 class="card-title fs-16"> World Braille Day</h6>                            
                                <p class="text-muted text-truncate-two-lines mb-0"> </p>                        
                        </div>
                    </div>
                    
                </div>
            </div> --}}
        </div>
    </div>
    <!--end col-->
</div>

@else
<div class="alert alert-info"><b>Kindly set the settlement amount of the customer first</b></div>

@endif()

<div class="modal fade zoomIn" id="deletepopup" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-soft-info p-3">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="btn-close"></button>
            </div>
            <div class="modal-body">
                <form method="post" id="deletedata">
                    @csrf()
                    <input type="hidden" name="id" id="delete_id">
                    <input type="hidden" name="table" id="delete_table">
                    <input type="hidden" name="type" id="delete_type">

                    <div class="mt-2 text-center">
                        <span class="delete_icon"></span>
                        <div class="mt-4 pt-2 fs-15 mx-4 mx-sm-5">
                            <h4>Are you Sure ?</h4>
                            <p class="text-muted mx-4 mb-0">Are you Sure You want to <span class="delete_text">Remove</span> this Record ?</p>
                        </div>
                    </div>
                    <textarea class="form-control" id="deactivatereason" name="deactivatereason" placeholder="Enter deactivate Reason"></textarea>
            </div>
            <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn w-sm btn-danger " id="delete-record">Yes, <span class="delete_text">Remove It!</span> </button>
            </div>
            </form>
        </div>
    </div>
</div>
</div>


<div class="modal fade zoomIn" id="change_password" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-soft-info p-3">
                <h5 class="modal-title" id="myModalLabel">Update Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="btn-close"></button>
            </div>
            <div class="modal-body">
                <form method="post" id="changepassworddata">
                    <span id="changepassworddiv"></span>
                    @csrf()
                    @method('post')

                    <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                        <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn w-sm btn-success " id="delete-record">Update
                            Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    function deletepopup2(id, table, type) {
        if (type == 'blocked') {
            $('#deactivatereason').show();

            $('#deactivatereason').attr('required', true);
        } else {
            $('#deactivatereason').attr('required', false);
            $('#deactivatereason').hide();

        }
        $("#delete_id").val(id);
        $("#delete_table").val(table);
        $("#delete_type").val(type);
        $(".delete_text").html(type);

        if (type == 'delete' || type == 'remove it from website') {
            $(".delete_icon").html('<lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop" colors="primary:#f7b84b,secondary:#f06548" style="width:100px;height:100px"></lord-icon>');
        } else if (type == 'activate' || type == 'dispatch' || type == 'Check and Received' || type == 'active' || type == 'approve') {
            $(".delete_icon").html('<lord-icon src = "https://cdn.lordicon.com/hjeefwhm.json" trigger = "loop" colors = "primary:#109121" style = "width:100px;height:100px"></lord-icon>');
        } else if (type == 'deactivate' || type == 'blocked' || type == "delete" || type == 'reject') {
            $(".delete_icon").html('<lord-icon src = "https://cdn.lordicon.com/rslnizbt.json" trigger = "loop" colors = "primary:#c71f16" style = "width:100px;height:100px"></lord-icon>');
        }
    }

    function showchangepasswordpopup(id, table) {
        $.ajax({
            url: "{{ url('admin/users/changepassworddiv') }}" + "/" + id + '/' + table,
            type: 'get',
            cache: true,
            contentType: false,
            processData: false,
            success: function(result) {
                $("#changepassworddiv").html(result);
            },
        })
    }
    $(document).on('submit', '#changepassworddata', function(ev) {
        $('.error').html('');

        ev.preventDefault(); // Prevent browers default submit.
        var formData = new FormData(this);
        var error = false;

        if (error == false) {
            $.ajax({
                url: "{{ url('admin/users/updatepassword') }} ",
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
                        reloadpage();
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
    });


    $(document).on('submit', '#deletedata', function(ev) {
        ev.preventDefault(); // Prevent browers default submit.
        var formData = new FormData(this);
        $.ajax({
            url: "{{ url('admin/staff/deletes')}}",
            type: 'post',
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            success: function(result) {
                if (result.code == 200) {
                    swal(result.message, ' ', 'success');
                    reloadpage();
                } else {
                    swal(result.message, ' ', 'error');
                }
            },
        })
    })

    function gettheselectedcheckbox() {

        var itemsToDelete = [];

        $('.itemCheckbox').each(function() {
            if ($(this).is(":checked")) {
                itemsToDelete.push($(this).val());
            }
        });


        $.ajax({
            type: "POST",
            url: "{{ url('admin/deleteitem') }}",
            data: {
                _token: "{{ csrf_token() }}",
                items_to_delete: itemsToDelete
            },
            success: function(data) {
                // Handle success response here

                swal(data.message, ' ', 'success');

                setTimeout(() => {
                    window.location.href = window.location.href;

                }, 1000);


            },
            error: function(error) {
                // Handle error here
                console.log(error);
            }
        });

    }

    function shootnotification(leadid) {



        $.ajax({
            type: "POST",
            url: "{{ url('admin/notifiedcustomer') }}",
            data: {
                _token: "{{ csrf_token() }}",
                leadid: leadid
            },
            success: function(data) {
                // Handle success response here
                $('#notifiedstatus').html('Notified');
                $('#notifiedcolor').css('background-color', 'green');
                getnotified(leadid);

                swal(data.message, ' ', 'success');

                // setTimeout(() => {
                //     window.location.href = window.location.href;

                // }, 1000);


            },
            error: function(error) {
                // Handle error here
                console.log(error);
            }
        });

    }


    function getnotified(leadid) {



        $.ajax({
            type: "POST",
            url: "{{ url('admin/latestnotifiedcustomer') }}",
            data: {
                _token: "{{ csrf_token() }}",
                leadid: leadid
            },
            success: function(data) {
                // Handle success response here
                $('#notified').html(data);
                // setTimeout(() => {
                //     window.location.href = window.location.href;

                // }, 1000);


            },
            error: function(error) {
                // Handle error here
                console.log(error);
            }
        });

    }
</script>

<script>
    function notify(leadid) {
        $.ajax({
            type: "POST",
            url: "{{ url('admin/notifyaccounts') }}",
            data: {
                _token: "{{ csrf_token() }}",
                leadid: leadid
            },
            success: function(data) {
                if (data.code == 200) {
                    swal(data.message, ' ', 'success');
                    setTimeout(function() {
                        window.location.reload();
                    }, 2000)

                } else if (data.code == 401) {
                    $('#showsuccesmessage').html(result.message);
                    $.each(result.message, function(prefix, val) {
                        $("#" + prefix + "_error").html(val[0]);
                        showwarning(val[0]);
                    });
                } else {
                    swal(data.message, ' ', 'error');
                }

            },
            error: function(error) {
                // Handle error here
                console.log(error);
            }
        });
    }

    function notify2(leadid,notify) {
        $.ajax({
            type: "POST",
            url: "{{ url('admin/notifyaccounts') }}",
            data: {
                _token: "{{ csrf_token() }}",
                leadid: leadid,
                notify: notify,
            },
            success: function(data) {
                if (data.code == 200) {
                    swal(data.message, ' ', 'success');
                    setTimeout(function() {
                        window.location.reload();
                    }, 2000)

                } else if (data.code == 401) {
                    $('#showsuccesmessage').html(result.message);
                    $.each(result.message, function(prefix, val) {
                        $("#" + prefix + "_error").html(val[0]);
                        showwarning(val[0]);
                    });
                } else {
                    swal(data.message, ' ', 'error');
                }

            },
            error: function(error) {
                // Handle error here
                console.log(error);
            }
        });
    }
</script>


<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>

<script src="{{ asset('admin/js/pages/datatables.init.js') }}"></script>

@endsection()
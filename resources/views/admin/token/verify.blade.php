@extends('admin.layout')

@section('leads', 'active')

@section('content')

    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <script src="https://code.jquery.com/jquery-3.6.1.js" integrity="sha256-3zlB5s2uwoUzrXK3BT7AX3FyvojsraNFxCc2vC/7pNI="
        crossorigin="anonymous"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js"
        integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css"
        integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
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
    @if (session('successmessage'))
        <div class="alert alert-success">
            {{ session('successmessage') }}
        </div>
    @endif

    @if (session('errormessage'))
        <div class="alert alert-danger">
            {{ session('errormessage') }}
        </div>
    @endif

    <!-- end page title -->
    @php
        $color = 'warning';
        $msg = ' Kindly Pay Client Token ' .$tokensummary->name ?? "RA" ;

    @endphp
    @if ($tokensummary->notify == 1)
        @php
            $color = 'warning';
            $msg = ' Kindly Pay Client Token ' .$tokensummary->name ?? "RA" ;

        @endphp
    @elseif($tokensummary->notify == 2)
        @php
            $color = 'success';
            $msg = 'Token Realease successfully!';
        @endphp
    @elseif($tokensummary->notify == 3)
        @php
            $color = 'warning';
            $msg = 'Request for remaining payment release from  '  .$tokensummary->name ?? "RA" ;

        @endphp
    @elseif($tokensummary->notify == 4)
        @php
            $color = 'success';
            $msg = 'Remaining Amount paid from accounts!';

        @endphp
    
    @endif()

    <div class="row">

        <div class="col-lg-12">

            <div class="card">

                <div class="card-header">

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title mb-0"><b class="text-dark">Client Payment Process has been initiated!
                                </b><span class="badge bg-dark text-body text-white"
                                    style="color:white !important"></b></span></h3>
                        </div><!-- end card header -->
                        <div class="card-body form-steps">
                            <div class="vertical-navs-step">
                                
                                <div class="row gy-5">
                                    <div class="col-lg-5">
                                        <div class="nav flex-column custom-nav nav-pills" id="v-pills-tab" role="tablist"aria-orientation="vertical">
                                            <a class="nav-link @if (
                                                    $tokensummary->notify == 0 ||
                                                    $tokensummary->notify == 1 ||
                                                    $tokensummary->notify == 2 ||
                                                    $tokensummary->notify == 3 ||
                                                    $tokensummary->notify == 4 ||
                                                    $tokensummary->notify == 5 ||
                                                    $tokensummary->notify == 6) active done @endif"
                                                id="v-pills-bill-info-tab" data-bs-toggle="pill"
                                                data-bs-target="#v-pills-bill-info" type="button" role="tab"
                                                aria-controls="v-pills-bill-info"
                                                aria-selected="@if (in_array($tokensummary->notify, [0, 1, 2, 3, 5, 6])) true @endif"
                                                data-position="0" tabindex="-1">
                                                <span class="step-title me-2">
                                                    <i class="ri-close-circle-fill step-icon me-2"></i> Step 1
                                                </span>
                                                <b> Token Confirmation Request to accounts
                                                    @if (in_array($tokensummary->notify, [0, 1,2]))
                                                        <span class="badge badge-label bg-{{ $color }}"
                                                            style="color:black !important;font-weight:900"><i
                                                                class="mdi mdi-circle-medium"></i>
                                                            {{ $msg ?? '' }}</span>
                                                    @else
                                                        <span class="badge badge-label bg-success"
                                                            style="color:black !important;font-weight:900"><i
                                                                class="mdi mdi-circle-medium"></i> Token Released
                                                            Successfully!</span>
                                                    @endif
                                                </b>
                                            </a>

                                            <a class="nav-link @if (
                                                    $tokensummary->notify == 0 ||
                                                    $tokensummary->notify == 1 ||
                                                    $tokensummary->notify == 2 ||
                                                    $tokensummary->notify == 3 ||
                                                    $tokensummary->notify == 4 ||
                                                    $tokensummary->notify == 5 ||
                                                    $tokensummary->notify == 6) done @endif"
                                                id="v-pills-bill-address-tab" data-bs-toggle="pill"
                                                data-bs-target="#v-pills-bill-address" type="button" role="tab"
                                                aria-controls="v-pills-bill-address"
                                                aria-selected="@if (in_array($tokensummary->notify, ['2', 4])) true @endif"
                                                data-position="1">
                                                <span class="step-title me-2">
                                                    <i class="ri-close-circle-fill step-icon me-2"></i> Step 2
                                                </span>
                                                <b>Request for the remainig payment from {{ $tokensummary->name ?? 'RA' }}.
                                                    @if ($tokensummary->notify == 3)
                                                        <span class="badge badge-label bg-{{ $color }}"
                                                            style="color:black !important;font-weight:900"><i
                                                                class="mdi mdi-circle-medium"></i>
                                                            {{ $msg ?? '' }}</span>
                                                        {{-- <span class="badge badge-label bg-warning"
                                                            style="color:black !important;font-weight:900"><i
                                                                class="mdi mdi-circle-medium"></i>Note: Pending from
                                                            DRM</span> --}}
                                                    @endif
                                                    @if (in_array($tokensummary->notify, [4, 5, 6]))
                                                        <span class="badge badge-label bg-success"
                                                            style="color:black !important;font-weight:900"><i
                                                                class="mdi mdi-circle-medium"></i>Remaining Balance receipt
                                                            uploaded successfully!</span>
                                                    @endif
                                                </b>
                                            </a>

                                           
                                        </div>
                                    </div>

                                    <div class="col-lg-7">
                                        <div class="px-lg-4">
                                            <div class="tab-content" id="v-pills-tabContent">
                                                <div class="tab-pane fade active show" id="v-pills-bill-info" role="tabpanel" aria-labelledby="v-pills-bill-info-tab">
                                                    <div>
                                                        <h3> Client Token Release </h3>
                                                        <p class="text-muted"> Status: <span
                                                                class="badge badge-label bg-{{ $color }}"
                                                                style="color:black !important;font-weight:900"><i
                                                                    class="mdi mdi-circle-medium"></i>{{ $msg ?? '' }}</span>
                                                        </p>
                                                    </div>

                                                    @if (empty($tokensummary->tokenrelease))
                                                        <form id="release-token-receipt"
                                                            action="{{ url('admin/clienttoken/upload/token') }}"
                                                            method="post" enctype="multipart/form-data">
                                                            @csrf
                                                            <div class="row g-3">
                                                                <div class="col-6">
                                                                    <label for="address" class="form-label">Realese Token
                                                                        Receipt</label>
                                                                    <input type="file" name="tokenrelease"
                                                                        accept="image/png, image/gif, image/jpeg"
                                                                        class="form-control" required>
                                                                    <input type="hidden" name="lead_id"
                                                                        value="{{ $tokensummary->lead_id }}"
                                                                        class="form-control" required>
                                                                </div>
                                                                <div class="col-6">
                                                                    <label for="address" class="form-label">Amount of
                                                                        token Release</label>
                                                                    <input type="number"
                                                                        placeholder="Enter Token Release  amount "
                                                                        name="token_release" class="form-control"
                                                                        required>
                                                                </div>
                                                            </div>
                                                            <hr class="my-4 text-muted">
                                                            <div class="d-flex align-items-start gap-3 mt-4">
                                                                <button type="submit"
                                                                    class="btn btn-success btn-label right ms-auto btn-sm">Upload
                                                                    Receipt</button>
                                                            </div>
                                                        </form>
                                                    @else
                                                        <div class="alert alert-success"><b>Token Release Successfully!
                                                                Date :
                                                                {{ date('d M Y h:i:s a ', strtotime($tokensummary->tokenrelease_date)) }}</b>
                                                            <a href="{{ $tokensummary->tokenrelease }}"
                                                                target="__blank">View</a>

                                                            <b>Token Amount : ₹
                                                                {{ $tokensummary->token_release_amount ?? 0 }}
                                                            </b>

                                                        </div>
                                                    @endif
                                                    <div>
                                                        <table class="table">
                                                            <thead>
                                                                <tr>
                                                                    <th scope="col">Client Name</th>
                                                                    <th scope="col">
                                                                        {{ $tokensummary->cli_name ?? 'Not added' }}</th>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="col">Final amount transfer to the customer</th>
                                                                    <th scope="col">₹
                                                                        {{ $tokensummary->totalfinalamount ?? 0 }}</th>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="col">Want to view detail </th>
                                                                    <th scope="col"><a
                                                                            href="{{ url('admin/leads/details/' . $tokensummary->lead_id) }}">View</a>
                                                                    </th>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="col">CLIENT DOCUMENTS -></th>
                                                                    <th scope="col">

                                                                        <ul class="list-unstyled vstack gap-2 mb-0">
                                                                            <li>
                                                                                <div class="d-flex">
                                                                                    <div class="flex-shrink-0 text-muted">
                                                                                        <a href="{{ $tokensummary->adharcard }}"
                                                                                            target="_blank"><img
                                                                                                src="{{ $tokensummary->adharcard }}"
                                                                                                alt=""
                                                                                                class="rounded avatar-sm material-shadow"></a>
                                                                                    </div>
                                                                                    <div class="flex-grow-1 ms-2">
                                                                                        <h6 class="mb-0">AdharCard</h6>
                                                                                        <small class="text-muted"><a
                                                                                                href="{{ $tokensummary->adharcard }}"
                                                                                                target="_blank">View</a></small>
                                                                                    </div>
                                                                                </div>
                                                                            </li>
                                                                            <li>
                                                                                <div class="d-flex">
                                                                                    <div class="flex-shrink-0 text-muted">
                                                                                        <a href="{{ $tokensummary->pancard }}"
                                                                                            target="_blank"><img
                                                                                                src="{{ $tokensummary->pancard }}"
                                                                                                alt=""
                                                                                                class="rounded avatar-sm material-shadow"></a>
                                                                                    </div>
                                                                                    <div class="flex-grow-1 ms-2">
                                                                                        <h6 class="mb-0">PanCard</h6>
                                                                                        <small class="text-muted"><a
                                                                                                href="{{ $tokensummary->pancard }}"
                                                                                                target="_blank">View</a></small>
                                                                                    </div>
                                                                                </div>
                                                                            </li>
                                                                            <li>
                                                                                <div class="d-flex">
                                                                                    <div class="flex-shrink-0 text-muted">
                                                                                        <a href="{{ $tokensummary->cancel_checque }}"
                                                                                            target="_blank"><img
                                                                                                src="{{ $tokensummary->cancel_checque }}"
                                                                                                alt=""
                                                                                                class="rounded avatar-sm material-shadow"></a>
                                                                                    </div>
                                                                                    <div class="flex-grow-1 ms-2">
                                                                                        <h6 class="mb-0">Cancel Cheque
                                                                                        </h6>
                                                                                        <small class="text-muted"><a
                                                                                                href="{{ $tokensummary->cancel_checque }}"
                                                                                                target="_blank">View</a></small>
                                                                                    </div>
                                                                                </div>
                                                                            </li>
                                                                        </ul>
                                                                        <img src="">
                                                                    </th>
                                                                </tr>

                                                                <!-- yha se kr -->

                                                                @if(!empty($vehicallist))
                                                                    @php
                                                                    $challanindfo = !empty($vehicallist->challan_details) ? json_decode($vehicallist->challan_details) : [];
                                                                    @endphp
                                                                <tr>
                                                                    <th scope="col">
                                                                        Final Settlement
                                                                    </th>
                                                                    <th scope="col">
                                                                        ₹ {{$customer_price ?? '0' }}
                                                                    </th>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="col">
                                                                        Party Pheshi
                                                                    </th>
                                                                    <th scope="col">
                                                                        {{ $vehicallist->party_pheshi == 1 ? 'Party Pheshi' :  'No Party Pheshi' }}
                                                                        </br>
                                                                        @if($vehicallist->party_pheshi == 1)
                                                                        <b> Party Pheshi Amount : ₹ {{$vehicallist->party_pheshi_amount }}</b>
                                                                        @endif
                                                                    </th>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="col">
                                                                        NOC Availibility
                                                                    </th>
                                                                    <th scope="col">
                                                                        {{ $vehicallist->noc_availiblity == 1 ? 'Yes NOC Availibility' :  'No NOC Availibility' }}

                                                                        </br>

                                                                        @if($vehicallist->noc_availiblity == 1)

                                                                        NOC Availibility Image :
                                                                        <a href="{{ asset('uploads/noc_image/'.$vehicallist->noc_availiblity_image) }}" target="_blank"><img src="{{ asset('uploads/noc_image/'.$vehicallist->noc_availiblity_image) }}" alt="" width="100"></a>
                                                                        @else
                                                                        <br>
                                                                        <b> Amount Hold : ₹ {{$vehicallist->noc_availiblity_amount }}</b>
                                                                        @endif
                                                                    </th>
                                                                </tr>

                                                                <tr>
                                                                    <th scope="col">
                                                                        Service Charge taken from the customer ?
                                                                    </th>
                                                                    <th scope="col">
                                                                        ₹ {{ $vehicallist->service_charge ?? '0'}}
                                                                    </th>
                                                                </tr>

                                                                <tr>
                                                                    <th scope="col">
                                                                        RC Lost
                                                                    </th>
                                                                    <th scope="col">
                                                                        ₹ {{ $vehicallist->rc_lost_amount ?? '0'}}
                                                                    </th>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="col">
                                                                        Challan Amount
                                                                    </th>
                                                                    <th scope="col">
                                                                        ₹ {{ $vehicallist->challan_amount ?? '0'}}
                                                                    </th>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="col">
                                                                        Insaurance if Expire
                                                                    </th>
                                                                    <th scope="col">
                                                                        ₹ {{ $vehicallist->insurance_expire_amount ?? '0'}}
                                                                    </th>
                                                                    
                                                                </tr>
                                                                <tr>
                                                                    <th scope="col">
                                                                        Second Key Lost
                                                                    </th>
                                                                    <th scope="col">
                                                                        ₹ {{ $vehicallist->second_key_lost_amount ?? '0'}}
                                                                    </th>
                                                                </tr>
                                                            
                                                                @endif()

                                                                <tr>
                                                                    <th scope="col">Status</th>
                                                                    <th scope="col"><span
                                                                            class="badge badge-label bg-{{ $color }}"
                                                                            style="color:black !important;font-weight:900"><i
                                                                                class="mdi mdi-circle-medium"></i>{{ $msg ?? '' }}</span>
                                                                    </th>
                                                                </tr>


                                                            </thead>
                                                        </table>
                                                        
                                                    </div>
                                                    @if (in_array($tokensummary->notify, [0, 3]))
                                                        
                                                    @endif
                                                </div>

                                                <div class="tab-pane fade" id="v-pills-bill-address" role="tabpanel" aria-labelledby="v-pills-bill-address-tab">
                                                    <div>
                                                        <h3> Request for remaining payment</h3>
                                                        <p class="text-muted"> Status: 
                                                            <span class="badge badge-label bg-{{ $color }}" style="color:black !important;font-weight:900">
                                                                <i class="mdi mdi-circle-medium"></i>{{ $msg ?? '' }}
                                                            </span>
                                                        </p>
                                                    </div>

                                                    @if (empty($tokensummary->remaining_receipt))
                                                        <form id="remaining_receipt"
                                                            action="{{ url('admin/clienttoken/upload/receipts') }}"
                                                            method="post" enctype="multipart/form-data">
                                                            @csrf
                                                            <div class="row g-3">
                                                                <div class="col-6">
                                                                    <label for="address" class="form-label">Remaining
                                                                        Receipt</label>
                                                                    <input type="file" name="remaining_receipts"
                                                                        accept="image/png, image/gif, image/jpeg"
                                                                        class="form-control" required>
                                                                    <input type="hidden" name="lead_id"
                                                                        value="{{ $tokensummary->lead_id }}"
                                                                        class="form-control" required>
                                                                </div>
                                                                <div class="col-6">
                                                                    <label for="address" class="form-label">Remaining Amount </label>
                                                                    <input type="number"
                                                                        placeholder="Enter Remaining Amount"
                                                                        name="remaining_amount" class="form-control"
                                                                        required>
                                                                </div>
                                                            </div>
                                                            <hr class="my-4 text-muted">
                                                            <div class="d-flex align-items-start gap-3 mt-4">
                                                                <button type="submit"
                                                                    class="btn btn-success btn-label right ms-auto btn-sm">Upload
                                                                    Receipt</button>
                                                            </div>
                                                        </form>
                                                    @else
                                                        <div class="alert alert-success"><b>Remaining Payment Successfully!
                                                                Date :
                                                                {{ date('d M Y h:i:s a', strtotime($tokensummary->tokenrelease_date)) }}</b>
                                                            <a href="{{ $tokensummary->tokenrelease }}"
                                                                target="__blank">View</a>

                                                            <b> Amount Paid : ₹
                                                                {{ $tokensummary->remaining_amount ?? 0 }}
                                                            </b>

                                                        </div>
                                                    @endif
                                                    <div>
                                                        <table class="table">
                                                            <thead>
                                                                <tr>
                                                                    <th scope="col">Client Name</th>
                                                                    <th scope="col">
                                                                        {{ $tokensummary->cli_name ?? 'Not added' }}</th>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="col">Total Settlement Amount</th>
                                                                    <th scope="col">
                                                                        <span style="color: gray;">Settlement Amount - Token amount <span> <br>
                                                                        ₹ {{ $tokensummary->totalfinalamount ?? 0 }} - ₹ {{ $tokensummary->token_release_amount ?? 0 }}  = ₹ {{ ($tokensummary->totalfinalamount)-($tokensummary->token_release_amount) ?? 0 }}</th>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="col">Want to view detail </th>
                                                                    <th scope="col"><a
                                                                            href="{{ url('admin/leads/details/' . $tokensummary->lead_id) }}">View</a>
                                                                    </th>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="col">CLIENT DOCUMENTS -></th>
                                                                    <th scope="col">

                                                                        <ul class="list-unstyled vstack gap-2 mb-0">
                                                                            <li>
                                                                                <div class="d-flex">
                                                                                    <div class="flex-shrink-0 text-muted">
                                                                                        <a href="{{ $tokensummary->adharcard }}"
                                                                                            target="_blank"><img
                                                                                                src="{{ $tokensummary->adharcard }}"
                                                                                                alt=""
                                                                                                class="rounded avatar-sm material-shadow"></a>
                                                                                    </div>
                                                                                    <div class="flex-grow-1 ms-2">
                                                                                        <h6 class="mb-0">AdharCard</h6>
                                                                                        <small class="text-muted"><a
                                                                                                href="{{ $tokensummary->adharcard }}"
                                                                                                target="_blank">View</a></small>
                                                                                    </div>
                                                                                </div>
                                                                            </li>
                                                                            <li>
                                                                                <div class="d-flex">
                                                                                    <div class="flex-shrink-0 text-muted">
                                                                                        <a href="{{ $tokensummary->pancard }}"
                                                                                            target="_blank"><img
                                                                                                src="{{ $tokensummary->pancard }}"
                                                                                                alt=""
                                                                                                class="rounded avatar-sm material-shadow"></a>
                                                                                    </div>
                                                                                    <div class="flex-grow-1 ms-2">
                                                                                        <h6 class="mb-0">PanCard</h6>
                                                                                        <small class="text-muted"><a
                                                                                                href="{{ $tokensummary->pancard }}"
                                                                                                target="_blank">View</a></small>
                                                                                    </div>
                                                                                </div>
                                                                            </li>
                                                                            <li>
                                                                                <div class="d-flex">
                                                                                    <div class="flex-shrink-0 text-muted">
                                                                                        <a href="{{ $tokensummary->cancel_checque }}"
                                                                                            target="_blank"><img
                                                                                                src="{{ $tokensummary->cancel_checque }}"
                                                                                                alt=""
                                                                                                class="rounded avatar-sm material-shadow"></a>
                                                                                    </div>
                                                                                    <div class="flex-grow-1 ms-2">
                                                                                        <h6 class="mb-0">Cancel Cheque
                                                                                        </h6>
                                                                                        <small class="text-muted"><a
                                                                                                href="{{ $tokensummary->cancel_checque }}"
                                                                                                target="_blank">View</a></small>
                                                                                    </div>
                                                                                </div>
                                                                            </li>

                                                                        </ul>

                                                                        <img src="">




                                                                    </th>
                                                                </tr>

                                                                <!-- yha se kr -->



                                                                <tr>
                                                                    <th scope="col">Status</th>
                                                                    <th scope="col"><span
                                                                            class="badge badge-label bg-{{ $color }}"
                                                                            style="color:black !important;font-weight:900"><i
                                                                                class="mdi mdi-circle-medium"></i>{{ $msg ?? '' }}</span>
                                                                    </th>
                                                                </tr>


                                                            </thead>
                                                        </table>
                                                    </div>
                                                    @if (in_array($tokensummary->notify, [0, 3]))
                                                        <!-- <div class="d-flex align-items-start gap-3 mt-4">
                                                            <button class="btn btn-danger btn-sm"
                                                                id="rejectBtn">Reject</button>
                                                            <button class="btn btn-success btn-sm"
                                                                id="approveBtn">Approve</button>
                                                        </div> -->
                                                    @endif
                                                </div>

                                                <!-- end tab pane -->
                                                <div class="tab-pane fade" id="v-pills-finish" role="tabpanel"
                                                    aria-labelledby="v-pills-finish-tab">
                                                    <div class="text-center pt-4 pb-2">
                                                        <div class="mb-4">
                                                            <lord-icon src="https://cdn.lordicon.com/lupuorrc.json"
                                                                trigger="loop" colors="primary:#0ab39c,secondary:#405189"
                                                                style="width:120px;height:120px"></lord-icon>
                                                        </div>
                                                        <h5>Your Order is Completed!</h5>
                                                        <p class="text-muted">You will receive an order confirmation email
                                                            with details of your order.</p>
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

        var route = "{{ url('admin/autocomplete-search/unces') }}";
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
                        lead_id: "{{ $tokensummary->lead_id }}",
                        status: 3

                        // Include the reason in the data object
                    };

                    $.ajax({
                        url: "{{ url('admin/clienttoken/deals/update/status') }}", // Change this to your Laravel route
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
                        lead_id: "{{ $tokensummary->lead_id }}", // Include the reason in the data object
                        status: 1

                        // Any data you want to send with the request
                    };

                    $.ajax({
                        url: "{{ url('admin/clienttoken/update/status') }}", // Change this to your Laravel route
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
                        lead_id: "{{ $tokensummary->lead_id }}", // Include the reason in the data object
                        status: 2

                        // Any data you want to send with the request
                    };

                    $.ajax({
                        url: "{{ url('admin/deals/update/status') }}", // Change this to your Laravel route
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
                        lead_id: "{{ $tokensummary->lead_id }}",
                        status: 5

                        // Include the reason in the data object
                    };

                    $.ajax({
                        url: "{{ url('admin/deals/update/status') }}", // Change this to your Laravel route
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
                        lead_id: "{{ $tokensummary->lead_id }}", // Include the reason in the data object
                        status: 6

                        // Any data you want to send with the request
                    };

                    $.ajax({
                        url: "{{ url('admin/deals/update/status') }}", // Change this to your Laravel route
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

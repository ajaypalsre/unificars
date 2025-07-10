@extends('admin.layout')

@section('web', 'active')
@section('content')

    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">

    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <style>
        .cross-shadow-ribbon {
            position: relative;
            background: #EA4335;
            top: 0px;
            padding: 0px;
            margin-left: 15px;
            color: #FFF;
            border-radius: 0 0 2px 2px;
            width: max-content;
        }

        .cross-shadow-ribbon:before {
            content: "";
            position: absolute;
            left: -15px;
            right: 0;
            top: 0;
            bottom: 0;
            width: 0;
            height: 0;
            border-bottom: 15px solid #A42F25;
            border-left: 15px solid transparent;
        }

        .table tr td {
            position: relative;
            overflow: hidden;
            /* width: 200px;
            height: 100px;
            font-size: 8px; */
        }

        .table tr td .ribbon-button {
            content: attr(data-ribbon);
            position: absolute;
            width: 45px;
            height: 25px;
            background: #428bca;
            color: white;
            top: -5px;
            text-align: center;
            line-height: 25px;
            right: -15px;
            transform: rotate(45deg);
            box-shadow: 0 2px 4px 0 rgba(0, 0, 0, 0.2), 0 3px 10px 0 rgba(0, 0, 0, 0.19);
        }
    </style>
    <style>
        .dropbtn {
            /* background-color: #04AA6D; */
            color: white;
            padding: 4px;
            font-size: 12px;
            border: none;
        }

        .dropdown {
            position: fixed;
            display: contents;
        }

        .dropdown-content {
            display: none;
            position: relative;
            background-color: #f1f1f1;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
            z-index: 1;
            border-radius: 8px;
        }

        .dropdown-content p {
            color: black;
            padding: 8px 16px;
            text-decoration: none;
            display: block;
        }

        .dropdown-content p:hover {
            background-color: #ddd;
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        /* .dropdown:hover .dropbtn {background-color: #3e8e41;} */
    </style>

    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">All Enquiries</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">All Enquiries</a></li>
                        <li class="breadcrumb-item active">All Enquiries</li>
                    </ol>
                </div>

            </div>
        </div>
    </div>

    @if (getlogindetail('name') == 'Khushboo' || getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin' || getlogindetail('role') == 'Manager' || getlogindetail('role') == 'Customer Executive')

        <!-- end page title -->

        <div class="row">

            <div class="col-xl-3 col-md-6">
                <!-- card -->
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1 overflow-hidden">
                                <p class="text-uppercase fw-medium text-muted text-truncate mb-0"> Today Enquiries</p>
                            </div>


                        </div>
                        <div class="d-flex align-items-end justify-content-between mt-4">
                            <div>
                                <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value"
                                        data-target="{{ $todayenquiries ?? 0 }}">{{ $todayenquiries ?? 0 }}</span> </h4>
                                <a href="{{ url('admin/webenquiries/today') }}" class="text-decoration-underline">View </a>
                            </div>

                        </div>
                    </div><!-- end card body -->
                </div><!-- end card -->
            </div>

            <div class="col-xl-3 col-md-6">
                <!-- card -->
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1 overflow-hidden">
                                <p class="text-uppercase fw-medium text-muted text-truncate mb-0"> Total Enquiries</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-end justify-content-between mt-4">
                            <div>
                                <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value"
                                        data-target="{{ $totalenquires ?? 0 }}">{{ $totalenquires ?? 0 }}</span> </h4>
                                <a href="{{ url('admin/webenquiries/all') }}" class="text-decoration-underline">View </a>
                            </div>

                        </div>
                    </div><!-- end card body -->
                </div><!-- end card -->
            </div>

            <div class="col-xl-6 col-md-6 ">

                <div class="card p-4">
                    <form action="{{ route('webenquiriesFromTo') }}" method="post">
                        @csrf()
                        <div class="row">
                            <div class="col-md-4">
                                <label>From</label>
                                <input type="date" class="form-control" name="from">

                            </div>
                            <div class="col-md-4">
                                <label>to</label>
                                <input type="date" class="form-control" name="to">

                            </div>
                            <div class="col-md-4 mt-4">
                                <label>&nbsp;</label>
                                <button type="submit" class="btn btn-sm btn-primary">Apply filter</button>

                            </div>
                        </div>
                    </form>
                    @if (session()->has('message2'))
                        <div class="card p-3">
                            <b>
                                {{-- @php return $totalenquires; @endphp --}}
                                <p>Total: {{ $totalenquires ?? 0 }} enquires || Date : {{ session('message2') }}</p>
                            </b>
                        </div>
                    @endif
                </div>

            </div>
        </div>


        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row g-2">
                            <div class="col-sm-4">
                                <h5 class="card-title mb-0">Enquiries</h5>
                            </div>
                            <div class="col-md-8">
                                <div class="row" style="justify-content: right;">
                                    {{-- <div class="col-md-2 mb-2" style="align-self: center">
                                        <div class="dropdown">
                                            <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                                Assigned to
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                @if(!empty($customerexc ))
                                                @foreach ($customerexc as $ce)
                                                    <a class="dropdown-item" id="assign_btn">{{ $ce->name }}</a>
                                                @endforeach
                                                @endif()
                                                </div>
                                            </div>
                                        </div> --}}
                                        
                                    @if(getlogindetail('role') == 'Manager' || getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin')
                                    <div class="col-sm-3">
                                        <div class="d-flex justify-content-sm-end">
                                            <div class="mb-3">
                                                <label class="">Assign to</label>
                                                <select class="form-select mb-3" aria-label="Default select example" onclick=getassigntostatus(this.value)>
                                                    <option selected>Select Status</option>
                                                    @if(!empty($customerexc ))
                                                    @foreach ($customerexc as $ce)
                                                    {{-- <p onclick="assigntoce({{ $ce->id }},{{ $list->id }})">{{ $ce->name }}</p> --}}
                                                    <option value="{{ $ce->id }}">{{ $ce->name }}</option>
                                                    @endforeach
                                                    @endif()
                                                    
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                    
                                    <div class="col-sm-3">
                                        <div class="d-flex justify-content-sm-end">
                                            <div class="mb-3">
                                                <label class="">Status Filter</label>
                                                <select class="form-select mb-3" aria-label="Default select example" onclick=getstatus(this.value)>
                                                    <option selected>Select Status</option>
                                                    <option value="0">No Status</option>
                                                    <option value="1">Inspection</option>
                                                    <option value="2">Pending / Not connected</option>
                                                    <option value="3">Buy</option>
                                                    <option value="4">Not interested</option>
                                                    <option value="5">Out of location</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    

                                    <div class="col-sm-4">
                                        <div class="d-flex justify-content-sm-end">
                                            <div class="search-box ms-2">
                                                <label class="">Search</label>
                                                <input type="text" class="form-control search" placeholder="Search..."
                                                    onkeyup="search(this.value)" onkeydown="search(this.value)">
                                                <i class="ri-search-line search-icon" style="top: 10px;"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-auto ms-auto">
                                <!-- <div class="list-grid-nav gap-1">
                                <a href="{{ url('admin/users/create') }}" class="btn btn-success btn-sm"><i class="ri-add-fill me-1 align-bottom"></i>Add User</a>
                            </div> -->
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="searchenquiry">
                            
                            <table id="examplesss" class="table table-bordered dt-responsive nowrap table-striped align-middle">
                                <thead>
                                    <tr>
                                        
                                        <th data-ordering="false">S.no.</th>
                                        <th data-ordering="false">
                                            {{-- <div class="form-check"> --}}
                                                {{-- <input class="form-check-input" type="checkbox" value="" id="cardtableCheck">
                                                <label class="form-check-label" for="cardtableCheck"></label> --}}
                                            {{-- </div> --}}
                                        </th>
                                        <th data-ordering="false">Enquiry </th>
                                        <th data-ordering="false">Year</th>
                                        <th data-ordering="false">km driven </th>
                                        <th data-ordering="false">Ownwership </th>
                                        <th data-ordering="false">Fuel Type </th>
                                        <th data-ordering="false">Add Remark</th>
                                        <th data-ordering="false">Customer Mobile</th>
                                        <th data-ordering="false">OTP / OTP STATUS</th>
                                        <th data-ordering="false">Inspection Type</th>
                                        <th data-ordering="false">Customer Name</th>
                                        <th data-ordering="false">Address</th>
                                        <th data-ordering="false">Date and time</th>
                                        <th data-ordering="false">Created at</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    
                                        @foreach ($enquires as $key => $list)
                                        
                                            <tr>
                                                
                                                <td>{{ ($enquires->currentPage() - 1) * $enquires->perPage() + $key + 1 }}</td>
                                                <td>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="uid1_{{$key}}" onclick="collectSelectedIds($key,'')">
                                                        <label class="form-check-label" id="uid1_{{$key}}"></label>
                                                    </div>
                                                </td>

                                                <td class="prova">
                                                    <div class="box" style="display:ruby-text;">
                                                        <div class="cross-shadow-ribbon"
                                                            onclick="getcallhistory('{{ $list->mobile_number ?? 0 }}')"
                                                            type="button" data-bs-toggle="offcanvas"
                                                            data-bs-target="#offcanvasRight2" aria-controls="offcanvasRight2"
                                                            class="btn btn-sm btn-info">Call Recording !</div>
                                                            @if(getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin' || getlogindetail('role') == 'Manager')
                                                                <div class="alert border-0 alert-{{ $list->assign_to == null ? 'danger' : 'success' }} p-1"
                                                                    role="alert">
                                                                    @php
                                                                        $userData = DB::table("users")->where('id', $list->assign_to)->first();
                                                                    @endphp
                                                                    <strong>
                                                                            @if(!empty($userData->name))
                                                                            Assign to : {{ $userData->name ??'' }}
                                                                            @else
                                                                                Not assign
                                                                            @endif
                                                                        
                                                                    </strong>
                                                                </div>
                                                                @else
                                                            @endif
                                                            @if(getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin' || getlogindetail('role') == 'Customer Executive')
                                                                <div class="alert border-0 alert-{{ $list->assign_by == null ? 'danger' : 'success' }} p-1"
                                                                    role="alert">
                                                                    @php
                                                                        $userData = DB::table("users")->where('id', $list->assign_by)->first();
                                                                    @endphp
                                                                    <strong>
                                                                            @if(!empty($userData->name))
                                                                                Assign By : {{ $userData->name ??'' }}
                                                                            @else
                                                                                Not assign
                                                                            @endif
                                                                        
                                                                    </strong>
                                                                </div>
                                                                @else
                                                            @endif

                                                            <div class="alert border-0 alert-{{ $list->status == 0 ? 'danger' : 'success' }} p-1"
                                                                role="alert">
                                                                <strong>
                                                                    <div class="showwebstatus{{ $list->id }}">
                                                                        @if ($list->status == 0)
                                                                            No Status
                                                                        @elseif($list->status == 1)
                                                                            Current Status : Inspection
                                                                        @elseif($list->status == 2)
                                                                            Current Status : Pending / Not connected
                                                                        @elseif($list->status == 3)
                                                                            Current Status : Buy
                                                                        @elseif($list->status == 4)
                                                                            Current Status : Not interested
                                                                        @elseif($list->status == 5)
                                                                            Current Status : Out of location
                                                                        @endif
                                                                    </div>
                                                                    <div class="showwebstatus2{{ $list->id }}" style="display:none;">

                                                                    </div>
                                                                </strong>
                                                            </div>
                                                    </div>

                                                    <button class="ribbon-button" data-bs-toggle="offcanvas"
                                                        data-bs-target="#offcanvasRight" aria-controls="offcanvasRight"
                                                        onclick="checkremarks({{ $list->id }})">★</button>
                                                    {{ $list->model ?? '' }} {{ $list->variant ?? '' }}
                                                    {{ $list->location ?? '' }}
                                                </td>
                                                <td>{{ $list->year ?? '' }}</td>
                                                <td>{{ $list->km_driven }}</td>
                                                <td>{{ $list->ownership }}</td>
                                                <td>{{ $list->fueltype }}</td>
                                                <td>
                                                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                                        data-bs-target="#RemarkModel"
                                                        onclick="Remarkit({{ $list->id }})">Add</button>
                                                    <!-- Dropdown Options -->

                                                    <div class="dropdown">
                                                        <button class="dropbtn btn btn-sm btn-secondary">Update status</button>
                                                        <div class="dropdown-content">
                                                            <p
                                                                onclick="statusupdate({{ $list->id }},'1')">Inspection</p>
                                                            <p 
                                                                onclick="statusupdate({{ $list->id }},'2')">Pending / Not
                                                                connected</p>
                                                            <p
                                                                onclick="statusupdate({{ $list->id }},'3')">Buy</p>
                                                            <p onclick="statusupdate({{ $list->id }},'4')">Not
                                                                interested</p>
                                                            <p onclick="statusupdate({{ $list->id }},'5')">Out
                                                                of location</p>
                                                        </div>
                                                    </div>

                                                    @if(getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin' || getlogindetail('role') == 'Manager')
                                                    <div class="dropdown">
                                                        <button class="dropbtn btn btn-sm btn-secondary">Assign to</button>
                                                        <div class="dropdown-content">
                                                            @if(!empty($customerexc ))
                                                            @foreach ($customerexc as $ce)
                                                            <p onclick="assigntoce({{ $ce->id }},{{ $list->id }})">{{ $ce->name }}</p>
                                                            @endforeach
                                                            @endif()
                                                        </div>
                                                    </div>
                                                    @else
                                                    @endif
                                                    
                                                </td>
                                                <td>
                                                    @if (getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin')
                                                        {{ $list->mobile_number }}
                                                    @else
                                                        <button
                                                            onclick="callnow('{{ $list->mobile_number ?? 0 }}' ,'{{ $list->id }}')"
                                                            class="btn btn-primary btn-sm hstackloader{{ $list->id }}">Call
                                                            Now</button><span id="error{{ $list->id }}"></span>
                                                        <br>{{ maskingNumber($list->mobile_number) }}
                                                    @endif
                                                </td>

                                                <td>{{ $list->otp }}
                                                    @if ($list->is_verified == '1')
                                                        <span class="text-success"> verified</span>
                                                    @else
                                                        <span class="text-info">Not Verified</span>
                                                    @endif()
                                                </td>

                                                <td>
                                                    {{ $list->inspection_type ?? '' }}
                                                </td>
                                                <td>
                                                    {{ $list->name ?? '' }}
                                                </td>

                                                <td>
                                                    {{ $list->address ?? '' }}
                                                </td>
                                                <td>
                                                    {{ $list->date ?? '' }} || {{ $list->time ?? '' }}
                                                </td>

                                                <td>{{ date('d-m-Y h:i:s a', strtotime($list->created_at)) }}</td>

                                                <!-- <td>
                                                <button class="btn btn-sm btn-success" data-bs-target="#change_password" data-bs-toggle="modal" onclick="showchangepasswordpopup('{{ $list->id }}', 'users')"><i class="ri-key-fill"></i></button>

                                                    <div class="dropdown d-inline-block">
                                                        <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                            <i class="ri-more-fill align-middle"></i>
                                                        </button>
                                                        <ul class="dropdown-menu dropdown-menu-end">
                                                            <li><a href="{{ route('users.edit', $list->id) }}" class="dropdown-item edit-item-btn"><i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit</a></li>
                                                            <li>
                                                                <a class="dropdown-item" data-bs-target="#deletepopup" data-bs-toggle="modal" onclick="deletepopup({{ $list->id }},'users','delete')" href="javascript:void(0);">
                                                                    <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Delete
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td> -->
                                            </tr>
                                        @endforeach()

                                    

                                </tbody>
                            </table>
                            <div class=" d-flex justify-content-end">
                                {{ $enquires->links(("pagination::bootstrap-4")) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end col-->
        </div>

    @endif()    


    <!--end row-->

    @include('admin.deactivate')

    {{-- offcanvas Remarks --}}


    <div class="offcanvas offcanvas-end" data-bs-scroll="true" data-bs-backdrop="true" tabindex="-1"
        id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasScrollingLabel">All Remarks</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div id="showremarks">

            </div>
        </div>
    </div>


    {{-- remark model --}}
    <div class="modal fade" id="RemarkModel" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel">Add Remark</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="post" id="submitremarks">
                        @csrf()
                        @method('post')
                        <input type="hidden" id="r_id" name="r_id">
                        <div class="mb-3">
                            <label for="remarks" class="form-label">Enter Remarks</label>
                            <textarea class="form-control" id="remarks" name="remarks" rows="2" required></textarea>
                            <span id="remarks_error" class="text-danger"></span>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Submit</button>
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
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        id="btn-close"></button>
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
    <div class="offcanvas offcanvas-end" data-bs-scroll="true" data-bs-backdrop="true" tabindex="-1"
        id="offcanvasRight2" aria-labelledby="offcanvasRight2Label">

    </div>
    <script>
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
        })
    </script>


    <script>
        function Remarkit(id) {
            var r_id = document.getElementById('r_id');
            r_id.value = id;
        }

        $(document).on('submit', '#submitremarks', function(ev) {
            $('.error').html('');

            ev.preventDefault(); // Prevent browers default submit.
            var formData = new FormData(this);
            var error = false;

            if (error == false) {
                $.ajax({
                    url: "{{ url('admin/submitremarks') }} ",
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
                                $("#RemarkModel").modal('hide');
                                $("#submitremarks").reset[0];
                            }, 1000);

                            
                            
                            // reloadpage();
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


        function checkremarks(id) {
            var csrfToken = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ url('admin/checkremarks') }}",
                type: 'post',
                headers: {
                    'X-CSRF-TOKEN': csrfToken // Include the CSRF token in the request headers
                },
                data: {
                    id: id
                },

                success: function(result) {
                    $("#showremarks").html(result);

                },
            })
        }

        function statusupdate(id, status) {

            var csrfToken = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ url('admin/statusupdate') }}",
                type: 'post',
                headers: {
                    'X-CSRF-TOKEN': csrfToken // Include the CSRF token in the request headers
                },
                data: {
                    id: id,
                    status: status
                },

                success: function(result) {
                    if (result.code == 200) {
                        swal(result.message, ' ', 'success');
                            var rowid = id;
                            $(".showwebstatus"+rowid).hide();
                            $(".showwebstatus2"+rowid).show();
                        if (result.webstatus == 0){
                            $(".showwebstatus2"+rowid).html('No Status');
                        }
                        else if(result.webstatus == 1){
                            $(".showwebstatus2"+rowid).html('Current Status : Inspection');
                        }
                        else if(result.webstatus == 2){
                            $(".showwebstatus2"+rowid).html('Current Status : Pending / Not connected');
                        }
                        else if(result.webstatus == 3){
                            $(".showwebstatus2"+rowid).html('Current Status : Buy');
                        }
                        else if(result.webstatus == 4){
                            $(".showwebstatus2"+rowid).html('Current Status : Not interested');
                        }
                        else if(result.webstatus == 5){
                            $(".showwebstatus2"+rowid).html('Current Status : Out of location');
                        }
                    } else if (result.code == 401) {
                        $.each(result.message, function(prefix, val) {
                            $('#' + prefix + '_error').text(val[0]);
                        });
                        swal(result.message, ' ', 'error');
                    } else {
                        swal(result.message, ' ', 'error');
                    }
                },
            })
        }

        function assigntoce(assignid, listid) {
            var csrfToken = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "{{ url('admin/assigntoce') }}",
                    type: 'post',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken // Include the CSRF token in the request headers
                    },
                    data: {
                        assignid: assignid,
                        listid: listid
                    },
                    success: function(result) {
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
            })
        }
    </script>

    <script>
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
                    $("#offcanvasRight2").html(result);
                }
            })
        }


        function search(search){

            setTimeout(()=>{
                $.ajax({
                url: "{{ url('admin/searchwebenquiry') }}",
                data: {
                    search: search
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: 'POST',
                success: function(result) {
                    $(".searchenquiry").html(result);
                },
            })
            },800)
          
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


        function getstatus(value) {
            setTimeout(() => {
                $.ajax({
                    url: "{{ url('admin/getstatusdata') }}",
                    data: {
                        value: value
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    type: 'POST',
                    success: function(result) {
                        $(".searchenquiry").html(result);
                    },
                })
            }, 800)
        }
        function getassigntostatus(value) {
            $.ajax({
                url: "{{ url('admin/getassigntostatus') }}",
                data: {
                    value: value
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: 'POST',
                success: function(result) {
                    $(".searchenquiry").html(result);
                },
            })
        }
    </script>
    <script>
        // $(document).ready(function() {
        //     // $('#assign_btn').click(function() {

        //         document.getElementById("assign_btn").addEventListener("click", function() {
        //             var assignBtnValue = this.textContent;
        //         });

        //         var selectedIds = [];

        //         $('input[name="enquiry_ids[]"]:checked').each(function() {
        //             selectedIds.push($(this).val());
        //         });
        //         $('input[name="enquiry_ids[]"]:checked').each(function() {
        //             selectedIds.push($(this).val());
        //         });

        //         if (selectedIds.length > 0) {
        //             $.ajax({
        //                 url: "{{ url('admin/enquiriesassign') }}",
        //                 method: 'POST',
        //                 data: {
        //                     enquiry_ids: selectedIds,
        //                     assignvalue: assignBtnValue,
        //                     _token: '{{ csrf_token() }}',
        //                     _method: 'Assign'
        //                 },
        //                 success: function(response) {
        //                     // Handle success response (e.g., update UI)
        //                     console.log(response);
        //                 },
        //                 error: function(xhr, status, error) {
        //                     // Handle error response (e.g., show error message)
        //                     console.error(xhr.responseText);
        //                 }
        //             });
        //         } else {
        //             // alert('Please select at least one record to delete.');
        //         }
        //     // });
        // });
       
    </script>

    

@endsection()

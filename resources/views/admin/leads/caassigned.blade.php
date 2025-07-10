@extends('admin.layout')

@section('web','active')
@section('content')

<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">

<meta name="csrf-token" content="{{ csrf_token() }}" />

{{-- <style>
    .dropbtn {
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

</style> --}}


<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">All {{ $title }}</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">All {{ $title }}</a></li>
                    <li class="breadcrumb-item active">All {{ $title }}</li>
                </ol>
            </div>

        </div>
    </div>
</div>
<!-- end page title -->

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <div class="row g-2">
                    <div class="col-sm-4">
                        <h5 class="card-title mb-0">{{ $title }}</h5>
                    </div>

                    @if (getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin')
                    <div class="col-sm-auto ms-auto">
                        <div class="list-grid-nav gap-1">
                            <a href="{{ url('admin/advertisement/buy/exportexcel')}}" class="btn btn-success btn-sm">Export</a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th data-ordering="false">S.no.</th>
                            <th data-ordering="false">Lead unc</th>
                            <th data-ordering="false">Name </th>
                            <th data-ordering="false">Phone</th>
                            <th data-ordering="false">Email </th>
                            <th data-ordering="false">Brand </th>
                            <th data-ordering="false">Model </th>
                            <th data-ordering="false">Created At</th>
                            <th data-ordering="false">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leads as $list)

                        @php 
                            $leadinfo =  DB::table('leads')->where('id',$list->lead_id)->first();


                        @endphp 
                        <tr>
                            <td>{{$loop->index+1}}</td>
                            <td>
                                
                            
                            <a href="{{url('admin/leads/info/'.$leadinfo->id .'/'.$list->ID)}}"> {{$leadinfo->unique_id ?? ''}} </a>
                                <br>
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
                                @if(getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin' || getlogindetail('role') == 'Drm')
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
                            @endif</td>
                            <td>{{$list->name ?? ''}}  </td>
                            <td>
                                @if (getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin' || getlogindetail('role') == 'Customer Associate'  || getlogindetail('role') == 'Retail Associate')
                                    <button
                                        onclick="callnow('{{ $list->phone ?? 0 }}' ,'{{ $list->id }}')"
                                        class="btn btn-primary btn-sm hstackloader{{ $list->id }}">Call
                                        Now</button><span id="error{{ $list->id }}"></span>
                                    <br>{{ maskingNumber($list->phone) }}
                                @else
                                    {{ $list->phone }}
                                @endif
                            </td>
                            <td>{{$list->email}}</td>
                            <td>{{$leadinfo->brand ?? ''}}</td>
                            <td>{{$leadinfo->model ?? ''}}</td>
                            <td>{{$list->assigndate ?? ''}}</td>
                            <td>
                                
                                
                                @if(getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin' || getlogindetail('role') == 'Customer Associate' || getlogindetail('role') == 'Retail Associate')
                             
                                    {{$list->status ?? ''}}
                             
                                <!-- <div class="dropdown d-inline-block">
                                    <button class="btn btn-soft-secondary btn-sm dropdown" type="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        update status (
                                            @if($list->ra_status == 0)
                                                No Status
                                            @elseif($list->ra_status == 1)
                                                Pending
                                            @elseif($list->ra_status == 2)
                                                Declined
                                            @elseif($list->ra_status == 2)
                                                Materialized
                                            @elseif($list->ra_status == 2)
                                                All
                                            @endif
                                            )
                                    </button>
                                    @php
                                        $custAs = DB::table("users")->where('role', 'Retail Associate')->first();
                                    @endphp
                                    <ul class="dropdown-menu dropdown-menu-start">
                                        <li>
                                            <a class="dropdown-item edit-item-btn" onclick="updaterastatus({{ $list->id }} , '0')">
                                                Today
                                            </a>
                                            <a class="dropdown-item edit-item-btn" onclick="updaterastatus({{ $list->id }} , '1')">
                                                Pending
                                            </a>
                                            <a class="dropdown-item edit-item-btn" onclick="updaterastatus({{ $list->id }} , '2')">
                                                Declined
                                            </a>
                                            <a class="dropdown-item edit-item-btn" onclick="updaterastatus({{ $list->id }} , '3')">
                                                Materaialised
                                            </a>
                                            {{-- <a class="dropdown-item edit-item-btn" onclick="updaterastatus({{ $list->id }} , '4')">
                                                All
                                            </a> --}}
                                        </li>
                                    </ul>
                                </div> -->
                                @else
                                @endif
                                @if(getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin' || getlogindetail('role') == 'Customer Associate')
                                <div class="dropdown d-inline-block">
                                    @php
                                        $test = DB::table("customerrequestshistory")->where('assign_by', $list->ca_id)->first();
                                        $userData = DB::table("users")->where('id', $test->assign_to)->first();
                                    @endphp
                                    <button class="btn btn-soft-secondary btn-sm dropdown" type="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        Assign to (
                                            @if(!empty($userData->name))
                                            {{ $userData->name ??'' }}
                                            @else
                                                Not assign
                                            @endif
                                            )
                                    </button>
                                    @php
                                        $custDrm = DB::table("users")->where('role', 'Drm')->get();
                                    @endphp
                                    <ul class="dropdown-menu dropdown-menu-start">
                                        <li>
                                            @if(!empty($custDrm ))
                                            @foreach ($custDrm as $ce)
                                                <li>
                                                    <a class="dropdown-item edit-item-btn" onclick="assigntodrm({{ $ce->id }},{{ $list->ca_id }})">
                                                        {{ $ce->name }}
                                                    </a>
                                                </li>
                                            @endforeach
                                            @endif()
                                        </li>
                                    </ul>
                                </div>
                                @else
                                @endif
                            {{-- <div class="dropdown">
                                <button class="dropbtn btn btn-sm btn-secondary">Assign to</button>
                                <div class="dropdown-content">
                                    @if(!empty($customerexc ))
                                    @foreach ($customerexc as $ce)
                                    <p onclick="assigntodrm({{ $ce->id }},{{ $list->id }})">{{ $ce->name }}</p>
                                    @endforeach
                                    @endif()
                                </div>
                            </div> --}}

                            {{-- <div class="dropdown d-inline-block">
                                <button class="btn btn-soft-secondary btn-sm dropdown" type="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="ri-more-fill align-middle"></i>
                                </button>
                                
                                <ul class="dropdown-menu dropdown-menu-start">
                                    <li>
                                        <a href="{{ url('admin/advertisement/buy/edit', $list->id) }}" class="dropdown-item edit-item-btn">
                                            <i class="ri-pencil-fill align-bottom me-2 text-muted"></i>
                                            Edit
                                        </a>
                                    </li>
                                    
                                </ul>
                            </div> --}}
                            </td>        
                         
                        </tr>
                        @endforeach()

                    </tbody>
                </table>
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
                        <button type="submit" class="btn w-sm btn-success " id="delete-record">Update Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    function showchangepasswordpopup(id, table) {
        $.ajax({
            url: "{{ url('admin/users/changepassworddiv')}}" + "/" + id + '/' + table,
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
                    $(".hstackloader").html('<lord-icon src="https://cdn.lordicon.com/dpinvufc.json" trigger="loop" colors="primary:#4bb543,secondary:#4bb543" style="width:50px;"> </lord-icon>');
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
function assigntodrm(assignid, listid) {
    var csrfToken = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        url: "{{ url('admin/assigntodrm') }}",
        type: 'post',
        headers: {
            'X-CSRF-TOKEN': csrfToken 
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

function assigntoca(assignid, listid) {
    var csrfToken = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        url: "{{ url('admin/assigntoca') }}",
        type: 'post',
        headers: {
            'X-CSRF-TOKEN': csrfToken 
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


function updaterastatus(listid, assignid) {
    var csrfToken = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        url: "{{ url('admin/updaterastatus') }}",
        type: 'post',
        headers: {
            'X-CSRF-TOKEN': csrfToken 
        },
        data: {
            listid: listid,
            assignid: assignid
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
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
<!-- end page title -->

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <div class="row g-2">
                    <div class="col-sm-4">
                        <h5 class="card-title mb-0">Enquiries</h5>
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
                        @foreach($buyadd as $list)
                        <tr>
                            <td>{{$loop->index+1}}</td>
                            <td>

                            
                                
                          <a  href="{{url('admin/leads/details/'.$list->id)}}">  {{$list->unique_id}} </a>
                                <br>
                                @if(getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin' || getlogindetail('role') == 'Manager' || getlogindetail('role') == 'Customer Associate' )
                                    @php
                                        $custAs = DB::table("assign_lead_to_ra")->where('lead_id', $list->id)->first();
                                        $userData = DB::table("users")->where('id', $custAs->ra_id ?? '')->first();
                                       
                                    @endphp
                                    <div class="alert border-0 alert-{{empty($userData) ? 'danger' : 'success' }} p-1"
                                        role="alert">
                                        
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
                                @if(getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin' || getlogindetail('role') == 'Drm' )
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
                           

                            @if(getlogindetail('role')=='admin' || getlogindetail('role')=='subadmin' )
                                <td>{{$list->phone}}</td>
                                @else()
                                <td>

                                <button
                                        onclick="callnow('{{ $list->phone ?? 0 }}' ,'{{ $list->id }}')"
                                        class="btn btn-primary btn-sm hstackloader{{ $list->id }}">Call
                                        Now</button><span id="error{{ $list->id }}"></span>
                                    <br>{{ maskingNumber($list->phone) }}
                                    
                            
                            
                            </td>
                                @endif()
                                
                            
                            
                          
                            <td>{{$list->email}}</td>
                            <td>{{$list->brand}}</td>
                            <td>{{$list->model}}</td>
                            <td>{{$list->created_at}}</td>
                            <td>
                                
                                @if (getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin' || getlogindetail('role') == 'Drm' || getlogindetail('role') == 'Customer Associate' )
                                    <button
                                        onclick="callnow('{{ $list->phone ?? 0 }}' ,'{{ $list->id }}')"
                                        class="btn btn-primary btn-sm hstackloader{{ $list->id }}">Call
                                        Now</button><span id="error{{ $list->id }}"></span>
                                    <br>{{ maskingNumber($list->phone) }}
                                @else
                                    
                                @endif
                                @if(getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin' || getlogindetail('role') == 'Manager' || getlogindetail('role') == 'Customer Associate' )
                            <div class="dropdown d-inline-block">
                                <button class="btn btn-soft-secondary btn-sm dropdown" type="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    Assign to
                                </button>
                                @php
                                    $custAs = DB::table("users")->where('role', 'Retail Associate')->where('is_active','1')->get();
                                @endphp
                                <ul class="dropdown-menu dropdown-menu-start">
                                        {{-- @if(!empty($customerexc ))
                                        @foreach ($customerexc as $ce)
                                            <li>
                                                <a class="dropdown-item edit-item-btn" onclick="assigntodrm({{ $ce->id }},{{ $list->id }})">
                                                    {{ $ce->name }}
                                                </a>
                                            </li>
                                        @endforeach
                                        @endif() --}}
                                        @if(!empty($custAs ))
                                        @foreach ($custAs as $ce)
                                        <li>
                                            <a class="dropdown-item edit-item-btn" onclick="assigntora2({{ $ce->id }},{{ $list->id }})">
                                                {{ $ce->name }}
                                            </a>
                                        </li>
                                        @endforeach
                                        @endif()
                                    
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

                            <!-- <div class="dropdown d-inline-block">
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
                            </div> -->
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

function assigntora2(assignid, listid) {
    var csrfToken = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        url: "{{ url('admin/assigntora2') }}",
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
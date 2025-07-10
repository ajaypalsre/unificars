@extends('admin.layout')

@section('content')

<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">

<meta name="csrf-token" content="{{ csrf_token() }}">


<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">All Dealers</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">All Dealers</a></li>
                    <li class="breadcrumb-item active">All Dealers</li>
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
                        <h5 class="card-title mb-0">All Dealers</h5>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th data-ordering="false">S.no.</th>
                            @if(getlogindetail('role') == 'admin' || getlogindetail('role') == 'Admin Support')
                            <th data-ordering="false">Track</th>
                            
                            <th data-ordering="false">Add By</th>
                            @endif
                            <th data-ordering="false">Call Now</th>
                            <th data-ordering="false">Status</th>
                            <th data-ordering="false">Unique Id</th>
                            <th data-ordering="false">Name Of Dealership</th>
                            <th data-ordering="false">Deactivate Reason</th>
                            <th data-ordering="false">Email</th>
                            <th data-ordering="false">Permanent Address</th>
                            <th data-ordering="false">Onboarding Date</th>
                            <th data-ordering="false">Expiry Date</th>
                            <th data-ordering="false">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (getlogindetail('role') == 'admin' || getlogindetail('role') == 'Admin Support')
                        <button type="button" onclick="gettheselectedcheckbox()" class="btn btn-danger btn-sm mb-2 mt-2">Delete Selected Items</button>
                        @endif
                        @if (!empty($dealers))
                        @foreach ($dealers as $list)
                        <tr>
                            <td>{{ $loop->index + 1 }}</td>
                            @if(getlogindetail('role') == 'admin' || getlogindetail('role') == 'Admin Support')
                            <td><button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#cjhistory" onclick="trackdealer('{{ $list->id }}', 'delears')">Track</button></td>
                           
                            <td>
                              
                                <br>
                                @php
                                $userinfo = DB::table('users')->where('id', $list->add_by)->first();
                                @endphp
                                @if(!empty($userinfo))
                                    {{ $userinfo->name ?? '' }}
                            
                                @endif
                            </td>
                            @endif
                            <td>
                                <button onclick="callnow('{{ $list->contact ?? 0 }}', '{{ $list->id }}')" class="btn btn-primary btn-sm hstackloader{{ $list->id }}">Call Now</button><span id="error{{ $list->id }}"></span>
                            </td>
                            <td>
                                <span class="badge @if ($list->status == 0) badge-gradient-warning @elseif ($list->status == 1) badge-gradient-success @else badge-gradient-dark @endif">
                                    @if ($list->status == 0)
                                    Unpaid
                                    @elseif ($list->status == 1)
                                    Paid
                                    @else
                                    Refund
                                    @endif
                                </span>
                            </td>
                            <td>
                                @if (getlogindetail('role') == 'admin' || getlogindetail('role') == 'Admin Support')
                                <input type="checkbox" name="items_to_delete[]" class="itemCheckbox" value="{{ $list->id }}">
                                @endif
                                {{ $list->dealer_code }}
                            </td>
                            <td>{{ $list->name_of_dealership ?? '' }}</td>
                            <td>{{ $list->deactivatereason ?? '' }}
                                <br>
                                @php
                                $userinfo = DB::table('users')->where('id', $list->done_by)->first();
                                @endphp
                                @if(!empty($userinfo))
                                @if($list->deactivatereason !='')
                                Deactivate By: {{ $userinfo->name ?? '' }}
                                @else
                                Activate By: {{ $userinfo->name ?? '' }}
                                @endif
                                @endif
                            </td>
                            <td>{{ $list->email }}</td>
                           
                            <td>{{ $list->permanent_address }}</td>
                            <td>@if(!empty($list->created_at)){{$list->created_at ?? ''}} @else  {{$list->updated_at ?? ''}} @endif() </td>

                            <td>@if(!empty($list->expiry_date)){{$list->expiry_date ?? ''}}  @endif() </td>


                            <td>
                                @if(getlogindetail('role')=='admin' || getlogindetail('role')=='subadmin' )
                                @if ($list->device_id == '')
                                <button class="btn btn-sm btn-info">Logged Out</button>
                                @else
                                <button class="btn btn-sm btn-success" data-bs-target="#deletepopup" data-bs-toggle="modal" onclick="deletepopup2('{{ $list->id }}', 'delears', 'logout')">Force Logout</button>
                                @endif
                                <div class="dropdown d-inline-block">
                                    <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="ri-more-fill align-middle"></i>
                                    </button>
                                    @if ($list->is_active == 1)
                                    <button class="btn btn-sm btn-success" data-bs-target="#deletepopup" data-bs-toggle="modal" onclick="deletepopup2({{ $list->id }}, 'delears', 'blocked')"><i class="ri-checkbox-circle-line"></i></button>
                                    @else
                                    <button class="btn btn-sm btn-danger" data-bs-target="#deletepopup" data-bs-toggle="modal" onclick="deletepopup2({{ $list->id }}, 'delears', 'active')"><i class="ri-alert-line"></i></button>
                                    @endif
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a href="{{ route('dealers.edit', $list->id) }}" class="dropdown-item edit-item-btn"><i class="ri-pencil-fill align-bottom me-2 text-muted"></i>Edit</a></li>
                                        @if (getlogindetail('role') == 'admin' || getlogindetail('role') == 'Admin Support')
                                        <li>
                                            <a class="dropdown-item" data-bs-target="#deletepopup" data-bs-toggle="modal" onclick="deletepopup2('{{ $list->id }}', 'delears', 'delete')" href="javascript:void(0);">
                                                <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i>Delete
                                            </a>
                                        </li>
                                        @endif
                                    </ul>
                                </div>
                                @else
                                @if ($list->is_active == 1)
                                <span class="badge badge-gradient-success">Activated</span>
                                @else
                                <span class="badge badge-gradient-warning">Deactivated</span>
                                @endif
                                @endif

                                <a href="{{url('admin/delear-wallet/'.$list->id)}}" class="btn btn-primary btn-sm">Wallet</a>
                            </td>



                        </tr>
                        @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!--end col-->
    <div id="cjhistory" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myModalLabel">Track Dealer Login</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <span id="cjhistoryss"></span>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!--end row-->

<div class="modal fade zoomIn" id="deletepopup" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-soft-info p-3">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="btn-close"></button>
            </div>
            <div class="modal-body">
                <form method="post" id="deletedata">
                    @csrf
                    <input type="hidden" name="id" id="delete_id">
                    <input type="hidden" name="table" id="delete_table">
                    <input type="hidden" name="type" id="delete_type">
                    <div class="mt-2 text-center">
                        <span class="delete_icon"></span>
                        <div class="mt-4 pt-2 fs-15 mx-4 mx-sm-5">
                            <h4>Are you Sure ?</h4>
                            <p class="text-muted mx-4 mb-0">Are you Sure You want to <span class="delete_text">Remove</span> this Record?</p>
                        </div>
                    </div>
                    <textarea class="form-control" id="deactivatereason" name="deactivatereason" placeholder="Enter deactivate Reason"></textarea>
            </div>
            <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn w-sm btn-danger" id="delete-record">Yes, <span class="delete_text">Remove It!</span></button>
            </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade zoomIn" id="change_password" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-soft-info p-3">
                <h5 class="modal-title" id="myModalLabel">Update Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="post" id="changepassworddata">
                    <span id="changepassworddiv"></span>
                    @csrf
                    @method('post')
                    <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                        <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn w-sm btn-success" id="delete-record">Update Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function trackdealer(id, table) {
        $.ajax({
            url: "{{ url('admin/trackdealer')}}" + "/" + id + '/' + table,
            type: 'get',
            cache: true,
            contentType: false,
            processData: false,
            success: function(result) {
                $("#cjhistoryss").html(result);
            },
        })
    }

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
            $(".delete_icon").html('<lord-icon src="https://cdn.lordicon.com/hjeefwhm.json" trigger="loop" colors="primary:#109121" style="width:100px;height:100px"></lord-icon>');
        } else if (type == 'deactivate' || type == 'blocked' || type == "delete" || type == 'reject' || type == 'logout') {
            $(".delete_icon").html('<lord-icon src="https://cdn.lordicon.com/rslnizbt.json" trigger="loop" colors="primary:#c71f16" style="width:100px;height:100px"></lord-icon>');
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
        ev.preventDefault(); // Prevent browser's default submit.
        var formData = new FormData(this);
        var error = false;

        if (error == false) {
            $.ajax({
                url: "{{ url('admin/users/updatepassword') }}",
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
        ev.preventDefault(); // Prevent browser's default submit.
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

@endsection

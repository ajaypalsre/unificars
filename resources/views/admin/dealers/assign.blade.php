@extends('admin.layout')

@section('content')

    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">

    <meta name="csrf-token" content="{{ csrf_token() }}" />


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

                        <!-- <div class="col-sm-auto ms-auto">
                            <div class="list-grid-nav gap-1">
                                <a href="{{ url('admin/dealers/create') }}" class="btn btn-success btn-sm"><i class="ri-add-fill me-1 align-bottom"></i>Add Dealer</a>
                            </div>
                        </div> -->
                    </div>
                </div>
                <div class="card-body">
                    <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle"
                        style="width:100%">
                        <thead>
                            <tr>
                                <th data-ordering="false">S.no.</th>
                                <th data-ordering="false">Call Now</th>
                                <th data-ordering="false">Unique Id</th>
                                <th data-ordering="false">Name</th>
                                <th data-ordering="false">Email</th>
                                <th data-ordering="false">Status</th>
                                <th data-ordering="false">Mobile </th>
                                <th data-ordering="false">Pancard </th>
                                <th data-ordering="false">Name of Delearship </th>
                                <th data-ordering="false">Assign Dealer </th>

                                <th data-ordering="false">Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @if (getlogindetail('role') == 'admin')

                            <button type="button" onclick="gettheselectedcheckbox()"
                                class="btn btn-danger  btn-sm mb-2 mt-2 ">Delete Selected Items</button>

                                @endif()
                            @if (!empty($dealers))
                                @foreach ($dealers as $list)
                                    <tr>
                                        <td>{{ $loop->index + 1 }}</td>
                                        <td>
                                <button onclick="callnow('{{ $list->contact ?? 0 }}', '{{ $list->id }}')" class="btn btn-primary btn-sm hstackloader{{ $list->id }}">Call Now</button><span id="error{{ $list->id }}"></span>
                            </td>
                                        <td>
                                            @if (getlogindetail('role') == 'admin')
                                                <input type="checkbox" name="items_to_delete[]" class="itemCheckbox"
                                                    value="{{ $list->id }}">
                                            @endif()
                                            {{ $list->dealer_code }}






                                        </td>
                                        <td>{{ $list->name }}</td>
                                        <td>{{ $list->email }}</td>
                                        <td>
                                            <span
                                                class="badge @if ($list->status == 0) {{ 'badge-gradient-warning' }} @elseif ($list->status == '1'){{ 'badge-gradient-success' }} @else {{ 'badge-gradient-dark' }} @endif()">
                                                @if ($list->status == 0)
                                                    Pending
                                                @elseif ($list->status == 1)
                                                    Paid
                                                @else
                                                    Refund
                                                @endif()
                                            </span>

                                        </td>
                                        <td>{{ $list->contact ?? '' }}</td>
                                        <td>{{ $list->pancard ?? '' }}</td>
                                        <td>{{ $list->name_of_dealership ?? '' }}</td>


                                        <td>
                                            @php
                                                $assignedd = DB::table('assigndelear')
                                                    ->where('delear_id', $list->id ?? 0)
                                                    ->get();
                                            @endphp

                                            @if (count($assignedd) > 0)
                                                @php $lead_id =$assignedd[0]->assigned_id; @endphp
                                            @else
                                                @php $lead_id =0; @endphp
                                            @endif()
                                            <select class="form-control"
                                                onchange="changestatus('{{ $list->id }}', this.value)">
                                                <option value="">Assign Dealer</option>
                                                @foreach ($staff as $staffs)
                                                    <option value="{{ $staffs->id }}"
                                                        {{ $lead_id == $staffs->id ? 'selected' : '' }}>{{ $staffs->name }}
                                                        - {{ $staffs->role }}</option>
                                                @endforeach()
                                            </select>
                                            <span id="status_{{ $list->id }}"></span>
                                        </td>





                                        <td>
                                        @if(getlogindetail('role')=='admin' || getlogindetail('role')=='subadmin' )

                                            <button class="btn btn-sm btn-success" data-bs-target="#change_password"
                                                data-bs-toggle="modal"
                                                onclick="showchangepasswordpopup(' {{ $list->id }} ', 'delears')"><i
                                                    class="ri-key-fill"></i></button>

                                            <div class="dropdown d-inline-block">
                                                <button class="btn btn-soft-secondary btn-sm dropdown" type="button"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ri-more-fill align-middle"></i>
                                                </button>
                                                @if ($list->is_active == 1)
                                                    <button class="btn btn-sm btn-success" data-bs-target="#deletepopup"
                                                        data-bs-toggle="modal"
                                                        onclick="deletepopup({{ $list->id }},'delears','blocked')"><i
                                                            class="ri-checkbox-circle-line"></i></button>
                                                @else
                                                    <button class="btn btn-sm btn-danger" data-bs-target="#deletepopup"
                                                        data-bs-toggle="modal"
                                                        onclick="deletepopup({{ $list->id }},'delears','active')"><i
                                                            class="ri-alert-line"></i></button>
                                                @endif
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li><a href="{{ route('dealers.edit', $list->id) }}"
                                                            class="dropdown-item edit-item-btn"><i
                                                                class="ri-pencil-fill align-bottom me-2 text-muted"></i>
                                                            Edit</a></li>
                                                            @if (getlogindetail('role') == 'admin')


                                                    <li>
                                                        <a class="dropdown-item" data-bs-target="#deletepopup"
                                                            data-bs-toggle="modal"
                                                            onclick="deletepopup( '{{ $list->id }} ' ,'delears','delete')"
                                                            href="javascript:void(0);">
                                                            <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i>
                                                            Delete
                                                        </a>
                                                    </li>

                                                    @endif()
                                                </ul>
                                            </div>
                                            @endif()
                                        </td>
                                    </tr>
                                @endforeach()
                            @endif()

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
                $("#offcanvasRight").html(result);
            }
        })
    }

        function changestatus(id, value) {
            $.ajax({
                url: "{{ url('admin/assigndealer') }}",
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
            });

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

        function gettheselectedcheckbox() {

            var itemsToDelete = [];

            $('.itemCheckbox').each(function() {
                if ($(this).is(":checked")) {
                    itemsToDelete.push($(this).val());
                }
            });

            console.log(itemsToDelete);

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

@endsection()

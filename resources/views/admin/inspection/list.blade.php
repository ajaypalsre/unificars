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
            <h4 class="mb-sm-0">Inspection</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Inspections</a></li>
                    <li class="breadcrumb-item active">Inspection</li>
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
                        <h5 class="card-title mb-0">Inspection</h5>
                    </div>

                    <!-- <div class="col-sm-auto ms-auto">
                        <div class="list-grid-nav gap-1">
                            <a href="{{ url('admin/inspectors/create')}}" class="btn btn-success btn-sm"><i class="ri-add-fill me-1 align-bottom"></i> Add Technician</a>
                        </div>
                    </div> -->
                </div>
            </div>
            <div class="card-body">
                <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th data-ordering="false">S.no.</th>
                            <th data-ordering="false">Checkin Id</th>
                            <th data-ordering="false">Customer Name</th>
                            <th data-ordering="false">Address</th>
                            <th data-ordering="false">Car</th>
                            <th data-ordering="false">Status</th>
                            <th data-ordering="false">Call Now</th>

                            <th data-ordering="false">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($appointments  as $list)
                        @if(!empty($list->lead))
                        <tr>
                            <td>{{$loop->index+1}}</td>
                            <td><a href="{{url('admin/leads/details/'.$list->lead_id ?? '')}}">{{$list->lead->unique_id ?? ''}}</a></td>
                            <td> {{$list->lead->cli_name ?? ''}}</td>
                            <td>{{$list->lead->address ?? '' }}</td>
                            <td>{{$list->lead->brand ?? ''}}- {{$list->lead->model ?? ''}}</td>
                            <td>
                                <span class="badge badge-soft-{{$list->status=='pending' ? 'info' : 'success' }} p-2">{{$list->status}}</span></td>



                            <td>
                                @php
                                 $inspected  =    DB::table('inspect_details')->where('lead_id',$list->lead_id)->first()

                                @endphp
                                @if(!empty($inspected) )
                                    <span class="badge badge-soft-dark p-2">Inspected <br><br>     {{date('Y-m-d',strtotime($inspected->created_at))}}</span>&nbsp;&nbsp;
                                    <a href="{{url('admin/inspections/report/'.$list->lead_id)}}" class=" btn btn-info btn-sm">View Report</a>
                                    <!--<a href="{{url('admin/inspections/edit/'.$list->lead_id)}}" class="btn btn-sm btn-primary btn-sm">Edit</a>-->
                                    <a href="{{url('admin/inspections/create2/'.$list->lead_id)}}" class="btn btn-sm btn-primary btn-sm">Edit</a>

                                @else
                                <a href="{{url('admin/inspections/create2/'.$list->lead_id)}}" class="btn btn-sm btn-primary btn-sm">Edit</a>

                                @endif()

                            </td>
                            <td><button onclick="callnow('{{$list->lead->mobile?? 0}}' ,'{{$list->id }}')"  class="btn btn-primary hstackloader{{$list->id }}  btn-sm">Call Now</button><span id="error{{$list->id}}"></span></td>

                        </tr>
                        @endif()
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
            url: "{{ url('admin/inspectors/changepassworddiv')}}" + "/" + id + '/' + table,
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
                url: "{{ url('admin/inspector/updatepassword') }} ",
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
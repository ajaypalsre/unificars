@extends('admin.layout')

@section('content')

<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">



<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Lead Detail</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Lead Detail</a></li>
                    <li class="breadcrumb-item active">{{$detail->unique_id}}</li>
                </ol>
            </div>

        </div>
    </div>
</div>
<!-- end page title -->

<!-- lead info -->
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Client Name - {{ $detail->cli_name ?? ''}}</h4>
            </div><!-- end card header -->

            <div class="card-body">
                <div class="row">

                    <div class="col-12">
                        <table class="table table-bordered mt-3" style="border: 1px solid #80808038;">
                            <tr>
                                <th>Client Name </th>
                                <td>{{$detail->cli_name ?? ''}}</td>
                            </tr>
                            <tr>
                                <th>Phone</th>
                                <td>{{ $detail->mobile  ?? ''}}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $detail->email ?? ''}}</td>
                            </tr>

                            <tr>
                                <th>Request for </th>
                                <td>{{ $detail->request_for ?? ''}}</td>
                            </tr>

                            <tr>
                                <th>Address</th>
                                <td>{{ $detail->address ?? ''}}</td>
                            </tr>
                            <tr>
                                <th>Brand</th>
                                <td>{{ $detail->brand ?? ''}}</td>
                            </tr>
                            <tr>
                                <th>Model</th>
                                <td>{{ $detail->brand ?? ''}}</td>
                            </tr>
                            <tr>
                                <th>Colour</th>
                                <td>{{ $detail->brand ?? ''}}</td>
                            </tr>
                            <tr>
                                <th>Km Driven</th>
                                <td>{{ $detail->km_driven ?? ''}}</td>
                            </tr>
                            <tr>
                                <th>Ownership</th>
                                <td>{{ $detail->ownership ?? ''}}</td>
                            </tr>
                            <tr>
                                <th>Engine Type</th>
                                <td>{{ $detail->engine_type ?? ''}}</td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td>{{ $detail->car_description ?? ''}}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div><!-- end card -->
        </div>
        <!-- end col -->
    </div>
    <!-- end col -->
</div>

<!-- lead Remarks -->
@if(!empty($remarks))
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">All Remark</h4>
            </div><!-- end card header -->

            <div class="card-body">
                <div class="row">

                    <div class="col-12">
                        <table class="table table-bordered mt-3" style="border: 1px solid #80808038;">
                            <tr>
                                <th>S.No</th>
                                <th>Remark</th>
                                <th>Lead Status</th>
                                <th>Add By</th>
                                <th>Date</th>
                            </tr>
                            @foreach($remarks as $key=>$listings)
                                <tr>
                                    <td>{{++$key}}</td>
                                    <td>{{ $listings->remark}}</td>
                                    <td>{{ $listings->status}}</td>
                                    <td>
                                    <span class="badge badge-label bg-primary"><i class="mdi mdi-circle-medium"></i>  {{ $listings->user['name']}}   - {{$listings->user['role']}}</span>


                                   </td>
                                    <td>

                                    <span class="badge badge-soft-dark">{{ $listings->created_at}}</span></td>

                                </tr>
                            @endforeach()

                        </table>
                    </div>
                </div>
            </div><!-- end card -->
        </div>
        <!-- end col -->
    </div>
    <!-- end col -->
</div>
@endif()
<!-- add remarks -->
<form method="post" action="{{route('lead-remarks.store')}}" id="inspectdetailsImages" >
    @csrf()
    <input type="hidden" name="lead_id" value="{{$detail->id}}">
    <div class="col-md-12 mt-3">
        <div class="card">
            <table class="table table-bordered table-prescription">
                <thead>
                    <tr>
                        <th> Add Remark</th>
                        <th> Status</th>

                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="prescription-row">


                        <td>
                            <textarea type="text" class='form-control' placeholder="Enter Remark" name="remark[]" required ></textarea>
                        </td>
                        <td>
                            <select class="form-control" required name="status[]">
                                <option value="">select status</option>
                                @foreach($status as $statuslist)
                                    <option  value="{{$statuslist->name}}">{{$statuslist->name}}</option>
                                @endforeach()
                            </select>
                        </td>


                        <td><a class="delete-row btn btn-danger  btn-sm" style="cursor: pointer; margin:20px 0px 0px 10px;">Delete </a></td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td><a class="add-new btn btn-success btn-sm" style="cursor: pointer;">Add</a></td>
                    </tr>
                </tfoot>
            </table>
            <div class="row p-3">
                <div class="col-md-10"></div>
                <div class=" col-md-2 ">
                    <div class="hstackloader"></div>
                    <div class="hstack gap-2 justify-content-end">
                        <button type="submit" class="btn btn-success">Submit</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</form>

<!-- end row -->

</div>

<!-- container-fluid -->
</div>
<!-- End Page-content -->
<script>

$('.add-new').click(function() {
    var formTemplate = $('.prescription-row').first().html();
    var newForm = "<tr class='prescription-row'>" + formTemplate + "</tr>";
    $('table.table-prescription > tbody').append(newForm);
});

$('body').on('click', '.delete-row', function() {
    if ($('table').find('.prescription-row').length > 1) {
        $(this).parents('.prescription-row').remove();
    } else {
        var formTemplate = $('.prescription-row').first().html();
        var newForm = "<tr class='prescription-row'>" + formTemplate + "</tr>";
        $(this).parents('.prescription-row').remove();
        $('table.table-prescription > tbody').append(newForm);
    }
});



$('.add-new-labTest').click(function() {
    var formTemplate = $('.labTest-row').first().html();
    var newForm = "<tr class='labTest-row'>" + formTemplate + "</tr>";
    $('table.table-labTest > tbody').append(newForm);
});

$('body').on('click', '.delete-labTest-row', function() {
    if ($('table').find('.labTest-row').length > 1) {
        $(this).parents('.labTest-row').remove();
    } else {
        var formTemplate = $('.labTest-row').first().html();
        var newForm = "<tr class='labTest-row'>" + formTemplate + "</tr>";
        $(this).parents('.labTest-row').remove();
        $('table.table-labTest > tbody').append(newForm);
    }
});



$(document).on('submit', '#inspectdetailsImages', function(ev) {
    $('.error').html('');

    ev.preventDefault(); // Prevent browers default submit.
    var formData = new FormData(this);
    var error = false;
    var _url = $(this).attr('action');

    if (error == false) {
        $.ajax({
            url: _url,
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
                        window.location.href =  window.location.href;
                    }, 2000)();
                } else {
                    $.each(result.message, function(prefix, val) {
                        $('#' + prefix + '_error').text(val[0]);
                    });
                }
            },
            error: function(show) {
                $.each(show.responseJSON.errors, function(prefix, val) {
                    $('#' + prefix + '_error').text(val[0]);
                });
            },
            complete: function() {
                $(".hstack").css('display', 'flex');
                $(".hstackloader").text('');
            },
        })
    }
})


    </script>
@endsection()
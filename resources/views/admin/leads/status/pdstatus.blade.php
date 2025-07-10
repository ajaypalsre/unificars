@extends('admin.layout')

@section('leads','active')
@section('content')

<script src="https://code.jquery.com/jquery-3.6.1.js" integrity="sha256-3zlB5s2uwoUzrXK3BT7AX3FyvojsraNFxCc2vC/7pNI=" crossorigin="anonymous"></script>
<meta name="csrf-token" content="{{ csrf_token() }}" />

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

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <div class="row g-2">
                    <div class="col-sm-4">
                        <h5 class="card-title mb-0">Leads</h5>
                    </div>

                    <!-- <div class="col-sm-auto ms-auto">
                        <div class="list-grid-nav gap-1">
                            <a href="{{ url('admin/leads/create')}}" class="btn btn-success btn-sm"><i class="ri-add-fill me-1 align-bottom"></i>Add Lead</a>
                        </div>
                    </div> -->
                </div>
            </div>
            <div class="card-body">
                <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th data-ordering="false">S.no.</th>
                            <th data-ordering="false">Lead Code</th>
                            <th data-ordering="false">Amount Given By  Your QC</th>
                            <th data-ordering="false">Status</th>
                            <th data-ordering="false">Make</th>
                            <th data-ordering="false">Assigned At</th>
                            <th data-ordering="false">Give Your TP</th>

                        </tr>
                    </thead>
                    <tbody>
                        @if(!empty($leads))
                        @foreach($leads as $key=>$list)
                        <tr>
                        <td> {{++$key}}  </td>
                        <td>{{$list->unique_id}}</td>
                        <td>{{$list->repair_amount}}</td>
                        <td><span class="badge @if($list->status == 'In Negotitation') {{'badge-gradient-warning'}} @else {{'badge-gradient-dark'}} @endif">{{$list->status}}</span>
                        </td>
                        <td>{{$list->brand ??''}}</td>
                        <td>{{$list->pd_assign_date}}</td>
                        <td><a href="{{url('admin/leads/vahaan_verify/'.$list->lead_id)}}" class="btn btn-primary btn-sm">View and Give Your TP</a></td>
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
<script>
    function changestatus(id, value) {

        $.ajax({
            url: "{{ url('admin/assignedFurther') }}",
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
        })

    }
</script>
@endsection()
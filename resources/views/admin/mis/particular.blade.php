@extends('admin.layout')
@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- start page title -->
<div class="row mt-3 mx-3">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <div class="row col-12 ">

                <div class="col-md-8">
                    <h2 class="text-primary">Filter</h2>
                </div>
                <div class="col-md-2">
                    <input type="date" onchange="fetchrecord(this.value,'','{{$role}}')" class="form-control">
                </div>
                <div class="col-md-2">
                    <input type="month" onchange="fetchrecord('',this.value,'{{$role}}')" class="form-control">
                </div>

            </div>
        </div>
    </div>
</div>

<!-- end page title -->

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">{{$role}} </h5>
            </div>
            <div class="card-body" id="showresult">
                <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                    <thead>
                        <tr>

                            <th data-ordering="false">SR No.</th>
                            <th data-ordering="false">User Name</th>
                            <th data-ordering="false">Total Leads</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(!empty($leads))
                        @foreach($leads as $key=>$listing)
                        <tr>

                            <td>{{ ++ $key}}</td>
                            <td>{{ $listing->name}}</td>
                            <td><a href="{{url('admin/mis/leads/'.$listing->id)}}">{{ $listing->totalleads}}</a></td>

                        </tr>

                        @endforeach()

                        @endif()





                    </tbody>
                </table>
            </div>
        </div>
    </div><!--end col-->
</div><!--end row-->




<script>
    function fetchrecord(value,month,role) {
        $.ajax({
            url: "{{ url('admin/mis/fectchedleadsrecords')}}",
            type: 'post',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                datevalue: value,
                month : month,
                role : role,
                
            },
            success: function(result) {
                $('#showresult').html(result);


            },
        })

    }
</script>


@endsection()
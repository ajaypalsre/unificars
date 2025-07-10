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
                            <th data-ordering="false">Client Name</th>
                            <!-- <th data-ordering="false">Mobile Number</th> -->
                            @if(getlogindetail('role')=='Manager' || getlogindetail('role')=='admin' )
                            <th data-ordering="false">Source</th>
                            @endif()
                            <th data-ordering="false">Request For </th>

                            <th data-ordering="false">Status</th>
                            <th data-ordering="false">Inspected BY </th>
                            <th data-ordering="false">Send to Sales Department </th>
                            <th data-ordering="false">Created at</th>
                            <th data-ordering="false">Mobile</th>
                            <th data-ordering="false">Call Now</th>

                            @if(getlogindetail('role')=='Retail Associate' || getlogindetail('role')=='Quality Check' || getlogindetail('role')=='admin' || getlogindetail('role')=='Manager')
                            <th data-ordering="false">Verify Vahaan</th>
                            @endif()
                        </tr>
                    </thead>
                    <tbody>
                        @if(!empty($leads))
                        @foreach($leads as $list)

                        <tr>
                            <td>{{$loop->index+1}}</td>
                            <td><a href="{{url('admin/leads/details/'.$list->id)}}">{{$list->unique_id}}</a></td>
                            <td><a href="{{url('admin/leads/details/'.$list->id)}}">{{$list->cli_name}}</a></td>
                            <!-- <td>{{$list->mobile}}</td> -->
                            @if(getlogindetail('role')=='Manager' || getlogindetail('role')=='admin' )

                            <td>{{$list->source}}</td>
                            @endif()
                            <td>{{$list->request_for}}</td>
                            <td> <span class="badge badge-gradient-dark">{{$list->status}}</span></td>
                            <td>
                                {{ $list->name ?? ''}} <br>

                                @php
                                $inspected = DB::table('inspect_details')->where('lead_id',$list->id)->first()
                                @endphp
                                @if(!empty($inspected))
                                <span class="badge badge-soft-dark p-2">Inspected <br><br> {{date('Y-m-d',strtotime($inspected->created_at))}}</span>&nbsp;&nbsp;
                                <a href="{{url('admin/inspections/report/'.$list->id)}}" class=" btn btn-info btn-sm">View Report</a>
                                <a href="{{url('admin/downloadPDF/inspection-report/'.$list->id)}}" class="ri-arrow-down-circle-line text-sucess fs-18 float-end align-middle"></a>
                                @endif()
                            </td>
                            <td>
                                @php $assignedd =DB::table('assign_to_b2_b_s')->where('lead_id',$list->id ?? 0)->get(); @endphp

                                @if( count($assignedd) > 0 )
                                @php $lead_id =$assignedd[0]->user_id; @endphp
                                @else
                                @php $lead_id =0; @endphp
                                @endif()
                                <select class="form-control" onchange="changestatus('{{$list->id}}', this.value)">
                                    <option value="">Assign Lead</option>
                                    @foreach($staff as $staffs)
                                    <option value="{{$staffs->id}}" {{($lead_id ==$staffs->id) ? 'selected':'' }} >{{$staffs->name}} - {{$staffs->role}}</option>
                                    @endforeach()
                                </select>
                                <span id="status_{{$list->id}}"></span>
                            </td>

                            <td>{{$list->created_at}}</td>
                            <td>{{ maskingNumber($list->lead[0]->mobile ?? 0)}}</td>

                            <td>
                                <button onclick="callnow('{{$list->mobile ?? 0}}' ,'{{$list->id }}')" class="btn btn-primary hstackloader{{$list->id }}  btn-sm">Call Now</button><span id="error{{$list->id}}"></span>

                            </td>
                            @if(getlogindetail('role')=='Retail Associate' || getlogindetail('role')=='Quality Check' || getlogindetail('role')=='admin' || getlogindetail('role')=='Manager')
                            <td data-ordering="false">
                                @if(!empty($inspected))
                                @if($inspected->process == 'Inventory')
                                <a href="{{url('admin/leads/vahaan_verify/'.$list->id)}}" class=" btn btn-info btn-sm">Verify Vahaan</a>
                                @endif
                                @endif()
                            </td>
                            @endif
                        </tr>
                        @endforeach()
                        @else
                        <tr>
                            <td colspan="100" class="text-center">No Leads assigned yet</td>
                        </tr>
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
            url: "{{ url('admin/assignedFurtherDepartment') }}",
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
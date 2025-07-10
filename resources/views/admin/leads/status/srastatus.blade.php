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
                            <th data-ordering="false">Mobile Number</th>
                            @if(getlogindetail('role')=='Manager' || getlogindetail('role')=='admin' )

                            <th data-ordering="false">Source</th>
                            @endif()
                            <th data-ordering="false">Request For </th>
                            <th data-ordering="false">Assign</th>
                            <th data-ordering="false">Status</th>
                            <th data-ordering="false">Call Now</th>
                            <th data-ordering="false">Assigned At</th>

                        </tr>
                    </thead>
                    <tbody>
                        @if(!empty($leads))

                        @foreach($leads as $list)
                        @if(!empty($list->lead->unique_id))

                        <tr>
                            <td>{{$loop->index+1}}</td>
                            <td><a href="{{url('admin/leads/details/'.$list->lead_id)}}">{{$list->lead->unique_id ?? ''}}</a></td>
                            <td><a href="{{url('admin/leads/details/'.$list->lead_id)}}">{{$list->lead->cli_name ?? ''}}</a></td>

                            @if(getlogindetail('role')=='admin')

                            <td> {{$list->lead->mobile ?? ''}} </td>
                            @else()
                            <td>{{maskingNumber($list->lead->mobile ?? '')}} </td>

                            @endif()
                            @if(getlogindetail('role')=='Manager' || getlogindetail('role')=='admin' )

                            <td>{{$list->lead->source ?? ''}}</td>
                            @endif()
                            <td>{{$list->lead->request_for ?? ''}}</td>
                            <td>
                                @if( !empty($list->lead) )

                                @php
                                $assignedd =DB::table('further_assigneds')->where('lead_id',$list->lead->id ?? 0)->get();
                                $assigneddManager =DB::table('lead_assign_to_qcs')->where('lead_id',$list->lead->id ?? 0)->get();

                                @endphp

                                @if( count($assignedd) > 0 )
                                @php $lead_id =$assignedd[0]->assigned_user; @endphp
                                @elseif( count($assigneddManager) > 0 )
                                @php $lead_id =$assigneddManager[0]->qc_id; @endphp
                                @else
                                @php $lead_id=0; @endphp
                                @endif()








                                <select class="form-control" onchange="changestatus('{{ $list->lead->id }}', this.value)">
                                    <option value="">Assign Lead</option>
                                    @foreach($staff as $staffs)
                                    <option value="{{$staffs['id']}}" {{ ($lead_id ==$staffs['id']) ? 'selected' : '';}}>{{$staffs['name']}} - {{$staffs['role']}}</option>
                                    @endforeach()
                                </select>
                                <span id="status_{{$list->lead->id}}"></span>

                                @php $inspected = DB::table('inspect_details')->where('lead_id',$list->lead->id)->first(); @endphp

                                @endif

                                @if(!empty($inspected))
                                <span class="badge badge-soft-dark p-2">Inspected <br><br> {{date('Y-m-d',strtotime($inspected->created_at))}}</span>&nbsp;&nbsp;
                                <a href="{{url('admin/inspections/report/'.$list->id)}}" class=" btn btn-info btn-sm">View Report</a>
                                @endif()
                            </td>

                            <td>
                                <span class="badge @if($list->status == 'pending') {{'badge-gradient-warning'}} @else {{'badge-gradient-dark'}} @endif">{{$list->status}}</span>
                            <td><button onclick="callnow('{{$list->lead->mobile ?? 0}}' ,'{{$list->id }}')" class="btn btn-primary btn-sm hstackloader{{$list->id}}">Call Now</button>
                                <span id="error{{$list->id}}"></span>
                            </td>
                            <td>{{date('d M Y ', strtotime($list->created_at))}}</td>
                        </tr>
                        @endif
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
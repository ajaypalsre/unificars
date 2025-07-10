@extends('admin.layout')

@section('leads','active')
@section('content')

<script src="https://code.jquery.com/jquery-3.6.1.js" integrity="sha256-3zlB5s2uwoUzrXK3BT7AX3FyvojsraNFxCc2vC/7pNI=" crossorigin="anonymous"></script>
<meta name="csrf-token" content="{{ csrf_token() }}" />
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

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
                    <div class="col-sm-1 ">
                        <h5 class="card-title mb-0">Leads</h5>
                    </div>
                    <!-- <div class="col-sm-2">
                        <form action="{{url('admin/show/assigned-leads')}}" method="post" style="display:flex;">
                            @csrf()

                            <input type="date" onchange="this.form.submit()" value="{{$date??''}}" name="lead_date" class="form-control">
                        </form>
                    </div>




                    <div class="col-md-2">
                        <a href="{{url('admin/show/assigned-leads')}}" class="btn btn-sm  btn-primary p-2">All leads</a>
                    </div> -->



                    <div class="col-sm-5 ">




                        <form action="{{url('admin/show/assigned-leads')}}" method="post" style="display:flex;">
                            @csrf()

                            <select name="lead_id" class="form-control" id="searchsection" placeholder="Select order " onchange="getOrderinfo(this.value)" required>
                                <option value="">Search Appointment Code</option>
                                @if(!empty($uncode))
                                @foreach ($uncode as $uncodelist)
                                <option value="{{$uncodelist->id}}">{{$uncodelist->unique_id ?? ''}} @if(getlogindetail('role') == 'admin')<b> {{$uncodelist->mobile ?? ''}}</b> @endif()</option>

                                @endforeach
                                @endif()


                            </select>






                            <input type="submit" class="btn btn-sm btn-primary" style=" height: 33px;" value="Search">

                        </form>
                    </div>
                    <div class="col-sm-2 ">

                        <a href="{{ url('admin/leads/create')}}" class="btn btn-success btn-sm"><i class="ri-add-fill me-1 align-bottom"></i>Add Lead</a>

                    </div>



                </div>
            </div>
            <div class="card-body">
                <table id="examplessssss" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th data-ordering="false">S.no.</th>
                            <th data-ordering="false">Lead Code</th>
                            <th data-ordering="false">Assign By</th>
                            <!-- <th data-ordering="false">Assign To</th> -->
                            <th data-ordering="false">Client Name</th>
                            <th data-ordering="false">Mobile Number</th>
                            <th data-ordering="false">Source</th>
                            <th data-ordering="false">Request For </th>
                            <th data-ordering="false">Status</th>
                            <th data-ordering="false">Lead Assigned Date</th>
                            <th data-ordering="false">Call Now</th>

                            <th data-ordering="false">Assigned to SRA Or QC or B2b Department</th>



                        </tr>
                    </thead>
                    <tbody>
                        @if(!empty($leads))
                        @foreach($leads as $list)
                        @if(count($list->lead) > 0)
                        @if($list->lead[0]->add_by == 0)
                        @php
                        $assignedusername = 'admin';
                        @endphp
                        @else
                        @php
                        $assigned = DB::table('users')->where('id',$list->lead[0]->add_by ?? 0)->get(['id','name']);

                        $assignedusername = $assigned[0]->name;
                        @endphp

                        @endif()
                        @endif()


                        @if(count($list->lead) > 0)
                        <tr>
                            <td>{{$loop->index+1}}</td>
                            <td>@if(count($list->lead) > 0) <a href="{{url('admin/leads/details/'.$list->lead[0]->id)}}"> {{$list->lead[0]->unique_id}}</a> @endif</td>
                           
                            <td><a href="#!">{{$assignedusername ?? ''}}</a></td>
                            <!-- <td>
                                <div class="col-sm-auto">
                                    <div class="avatar-group">
                                        <div class="avatar-group-item px-1">
                                            <a href="javascript: void(0);" class="d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top" title="Hello" data-bs-original-title="Stine Nielsen">
                                            <div class="avatar-xxs">
                                                    <span class="avatar-title rounded-circle bg-info text-white">
                                                        5
                                                    </span>
                                                </div>
                                            </a>
                                        </div>
                                        
                                    </div>
                                </div>
                            </td> -->
                            <td>@if(count($list->lead) > 0)<a href="{{url('admin/leads/details/'.$list->lead[0]->id)}}">@if(count($list->lead) > 0) {{$list->lead[0]->cli_name}}</a> @endif</td>
                            <td>
                               
                            {{ maskingNumber($list->lead[0]->mobile)}}


                        
                        </td>
                            <td>@if(count($list->lead) > 0) {{$list->lead[0]->source}} @endif()</td>
                            <td>@if(count($list->lead) > 0) {{$list->lead[0]->request_for}} @endif()</td>
                            <td>
                                <span class="badge @if($list->lead[0]->status == 'pending') {{'badge-gradient-warning'}} @else {{'badge-gradient-dark'}} @endif">{{$list->lead[0]->status}}</span>
                            </td>
                            <td>@if(count($list->lead) > 0) {{date('d M Y H:i:s a',strtotime($list->created_at))}} @endif()</td>

                            <td>
                                @if(count($list->lead) > 0)
                                <button onclick="callnow('{{$list->lead[0]->mobile ?? 0}}' ,'{{$list->lead[0]->id }}')" class="btn btn-primary hstackloader{{$list->id }}  btn-sm">Call Now</button><span id="error{{$list->id}}"></span>
                                @endif
                            </td>
                            <td>
                                @if( count($list->lead) > 0 )
                                @php
                                $assignedd =DB::table('assign_to_precurements')->where('lead_id',$list->lead[0]->id ?? 0)->get();
                               
                                @endphp

                                @if( count($assignedd) > 0 )
                                @php $lead_id =$assignedd[0]->user_id; @endphp
                                
                                @else


                                @php $lead_id = 0;@endphp
                                @endif()





                                @if($lead_id=='4')
                                <span>Assign to Preeti Sukla</span>
                                @else()
                                <select class="form-control" onchange="changestatus('{{ $list->lead[0]->id }}', this.value)">
                                    <option value="">Assign Lead</option>
                                    @foreach($staff as $staffs)
                                    <option value="{{$staffs['id']}}" {{ ($lead_id ==$staffs['id']) ? 'selected' : '';}}>{{$staffs['name']}} - {{$staffs['role']}}</option>
                                    @endforeach()
                                </select>

                                <span id="status_{{$list->lead[0]->id}}"></span>
                                @endif()

                                @php $inspected = DB::table('inspect_details')->where('lead_id',$list->lead[0]->id)->first(); @endphp

                                @endif

                                @if(!empty($inspected))
                                <span class="badge badge-soft-dark p-2">Inspected <br><br> {{date('Y-m-d H:i:s a',strtotime($inspected->created_at))}}</span>&nbsp;&nbsp;
                                @if(count($list->lead) > 0) <a href="{{url('admin/inspections/report/'.$list->lead[0]->id)}}" class=" btn btn-info btn-sm">View Report</a>@endif()
                                @endif()
                                @endif


                            </td>
                          

                        </tr>
                        @endif()

                        @endforeach()
                        @else
                        <tr>
                            <td colspan="100" class="text-center">No Leads assigned yet</td>
                        </tr>
                        @endif()
                    </tbody>
                </table>
                <div class=" d-flex justify-content-end">
                    {{ $leads->links() }}

                </div>
            </div>
        </div>
    </div>
    <!--end col-->
</div>
<!--end row-->


@include('admin.deactivate')
<script>
    $(document).ready(function() {
        $($('#searchsection')).selectize({
            sortField: 'text'
        });
    });
    $(document).ready(function() {
        $('#examplessssss').DataTable({
            "paging": false,

        });
    });

    function changestatus(id, value) {
        $(".hstackloader").html('<lord-icon src="https://cdn.lordicon.com/dpinvufc.json" trigger="loop" colors="primary:#4bb543,secondary:#4bb543" style="width:50px;"> </lord-icon>');

        $.ajax({
            url: "{{ url('admin/assignedsra') }}",
            type: 'post',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                id: id,
                flag: value
            },
            beforeSend: function() {
                $(".hstack").css('display', 'none');
                $(".error").text('');
            },
            success: function(result) {
                $("#status_" + id).html(result.message);
                $("#status11_" + id).html(result.message);
            }
        })

    }
</script>
@endsection()
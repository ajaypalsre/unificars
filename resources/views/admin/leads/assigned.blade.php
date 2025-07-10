@extends('admin.layout')

@section('leads','active')
@section('content')

<script src="https://code.jquery.com/jquery-3.6.1.js" integrity="sha256-3zlB5s2uwoUzrXK3BT7AX3FyvojsraNFxCc2vC/7pNI=" crossorigin="anonymous"></script>
<meta name="csrf-token" content="{{ csrf_token() }}" />
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.2/bootstrap3-typeahead.min.js"></script>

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
                    <div class="col-sm-2">
                        <form action="{{url('admin/show/assigned-leads')}}" method="post" style="display:flex;">
                            @csrf()

                            <input type="date" onchange="this.form.submit()" value="{{$date??''}}" name="lead_date" class="form-control">
                        </form>
                    </div>




                    <div class="col-md-2">
                        <a href="{{url('admin/show/assigned-leads')}}" class="btn btn-sm  btn-primary p-2">All leads</a>
                    </div>



                    <div class="col-sm-5 ">




                        <form action="{{url('admin/show/assigned-leads')}}" method="post" style="display:flex;">
                            @csrf()
                            <input class='form-control search' placeholder="Search UNC" name="searchlead_id">
                            <input type="submit" class="btn btn-sm btn-primary" style="height: 33px;" value="Search">
                        </form>
                    </div>
                    <div class="col-sm-2 ">

                        <a href="{{ url('admin/leads/create')}}" class="btn btn-success btn-sm"><i class="ri-add-fill me-1 align-bottom"></i>Add Lead</a>

                    </div>



                </div>
                <div class="col-md-12 mt-4">
                    <form id="filterform">
                    <div class="row">
                        <div class="col-md-2">
                            <label>Select Employee</label>
                            <select class="form-control" name="employee_id">
                                <option value="">Select Employee</option>
                                @if(!empty($employees))
                                @foreach($employees as $listing)
                                    <option value="{{$listing->id}}">{{$listing->name ?? ''}} - {{$listing->role ?? ''}}</option>
                                @endforeach()

                                @endif()
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label>Select Status</label>

                            <select class="form-control" name="selectstatus">
                                <option value="">Select Status </option>
                                @if(!empty($statusname))
                                @foreach($statusname as $listing)
                                @if($listing->status  =='Auction' || $listing->status  =='inspected' )
                                @php 
                                $msgno = 'Completed Inspection';

                                @endphp

                                @else 
                                @php 

                                $msgno =   $listing->status;
                                @endphp
                                @endif()
                                    
                                    <option value="{{$listing->status}}">{{$msgno}}</option>
                                @endforeach()

                                @endif()


                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>From</label>
                            <input type="date" class="form-control" name="selectfrom" >


                        </div>
                        <div class="col-md-2">
                            <label>To</label>
                            <input type="date" class="form-control" name="selectto"  >


                        </div>
                        <div class="col-md-2 mt-3">

                        <button  type="submit" class="btn  btn-primary filterbutton" >Apply Filter</button>

                        </div>
                    </div>
                    </form>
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
                            <th data-ordering="false">Assigned to CE</th>
                            <th data-ordering="false">Assigned to DRM</th>
                            <th data-ordering="false">Assigned to CA</th>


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
                            <td>@if(count($list->lead) > 0)<a href="{{url('admin/leads/details/'.$list->lead[0]->id)}}">@if(count($list->lead) > 0) {{$list->lead[0]->cli_name}}</a>

                                <a href="{{url('admin/chats/'.$list->lead[0]->id)}}"><img src="{{asset('WhatsApp_icon.png.webp')}}" style="width: 45px;"></a>

                                @endif
                            </td>
                            <td>{{ maskingNumber($list->lead[0]->mobile)}}</td>
                            <td>@if(count($list->lead) > 0) {{$list->lead[0]->source}} @endif()</td>
                            <td>@if(count($list->lead) > 0) {{$list->lead[0]->request_for}} @endif()</td>
                            <td>
                                <span class="badge @if($list->lead[0]->status == 'pending') {{'badge-gradient-warning'}} @else {{'badge-gradient-dark'}} @endif">{{$list->lead[0]->status}}</span>
                            </td>
                            <td>@if(count($list->lead) > 0) {{date('d M Y',strtotime($list->created_at))}} @endif()</td>

                            <td>
                                @if(count($list->lead) > 0)
                                <button onclick="callnow('{{$list->lead[0]->mobile ?? 0}}' ,'{{$list->lead[0]->id }}')" class="btn btn-primary hstackloader{{$list->id }}  btn-sm">Call Now</button><span id="error{{$list->id}}"></span>
                                @endif
                            </td>
                            <td>
                                @if( count($list->lead) > 0 )
                                @php
                                $assignedd =DB::table('sra_assigns')->where('lead_id',$list->lead[0]->id ?? 0)->get();
                                $assigneddCJJJ =DB::table('assign_lead_to_c_j_s')->where('lead_id',$list->lead[0]->id ?? 0)->get();
                                $assigneddB2B =DB::table('assign_to_b2_b_s')->where('lead_id',$list->lead[0]->id ?? 0)->get();

                                @endphp

                                @if( count($assignedd) > 0 )
                                @php $lead_id =$assignedd[0]->assigned_user; @endphp
                                @elseif(count($assigneddCJJJ) > 0 )
                                @php $lead_id =$assigneddCJJJ[0]->cj_id; @endphp

                                @elseif(count($assigneddB2B) > 0 )
                                @php $lead_id =$assigneddB2B[0]->user_id; @endphp
                                @else


                                @php $lead_id = 0;@endphp
                                @endif()





                                @if($lead_id=='4')
                                <span>Assign to Preeti Sukla</span>
                                @else()
                                @php $manager = DB::table('users')->where('id','66')->first(); @endphp
                                <select class="form-control" onchange="changestatus('{{ $list->lead[0]->id }}', this.value)">
                                    <option value="">Assign Lead</option>
                                    @foreach($staff as $staffs)
                                    <option value="{{$staffs['id']}}" {{ ($lead_id ==$staffs['id']) ? 'selected' : '';}}>{{$staffs['name']}} - {{$staffs['role']}}</option>
                                    @endforeach()
                                    <option value="{{$manager->id}}" {{ ($manager->id ==$staffs['id']) ? 'selected' : '';}}>{{$manager->name}} - {{$manager->role}}</option>
                                </select>

                                <span id="status_{{$list->lead[0]->id}}"></span>
                                @endif()

                                @php $inspected = DB::table('inspect_details')->where('lead_id',$list->lead[0]->id)->first(); @endphp

                                @endif

                                @if(!empty($inspected))
                                <span class="badge badge-soft-dark p-2">Inspected <br><br> {{date('Y-m-d',strtotime($inspected->created_at))}}</span>&nbsp;&nbsp;
                                @if(count($list->lead) > 0) <a href="{{url('admin/inspections/report/'.$list->lead[0]->id)}}" class=" btn btn-info btn-sm">View Report</a>@endif()
                                @endif()
                                @endif


                            </td>
                            <td>

                                @if( count($list->lead) > 0 )
                                @php $assignedce =DB::table('c_e_s')->where('lead_id',$list->lead[0]->id ?? 0)->get(); @endphp

                                @if( count($assignedce) > 0 )
                                @php $lead_id =$assignedce[0]->assigned_user; @endphp
                                @else
                                @php $lead_id =0; @endphp
                                @endif()


                                <select class="form-control" onchange="changestatus('{{ $list->lead[0]->id }}', this.value)">
                                    <option value="">Assign Lead</option>
                                    @foreach($staff1 as $cestaff)
                                    <option value="{{$cestaff->id}}" {{ ($lead_id ==$cestaff->id) ? 'selected' : '';}}>{{$cestaff->name}} - {{$cestaff->role}}</option>
                                    @endforeach()
                                </select>

                                <span id="status11_{{$list->lead[0]->id}}"></span>
                                @endif()



                            </td>
                            <td>
                                @if( count($list->lead) > 0 )
                                @php $assignedrm = DB::table('users')->where('role','Drm')->where('is_active',1)->get(); @endphp

                                @php
                                $checkdrm = DB::table('assign_lead_to_drm')->where('lead_id',$list->lead[0]->id)->first();
                                @endphp

                                <select class="form-control" onchange="changedrmstatus('{{ $list->lead[0]->id }}', this.value)">
                                    <option value="">Assign Lead</option>
                                    @foreach($assignedrm as $drm)
                                    <option value="{{$drm->id}}" @if(!empty($checkdrm)) {{ ($checkdrm->drm_id == $drm->id) ? 'selected' : ''}} @endif()>{{$drm->name}} - {{$drm->role}}</option>
                                    @endforeach()
                                </select>
                                {{-- <span id="status11_{{$list->lead[0]->id}}"></span> --}}
                                @endif()

                            </td>
                            <td>
                                @if( count($list->lead) > 0 )
                                @php $assignedrm = DB::table('users')->where('role','Customer Associate')->where('is_active',1)->get(); @endphp
                                @php
                                $checkdrm = DB::table('assign_lead_to_fbca')->where('lead_id',$list->lead[0]->id)->first();
                                @endphp
                                <select class="form-control" onchange="assignto_fbca(this.value,'{{ $list->lead[0]->id }}')">
                                    <option value="">Assign Lead</option>
                                    @foreach($assignedrm as $drm)
                                    <option value="{{$drm->id}}" @if(!empty($checkdrm)) {{ ($checkdrm->ca_id == $drm->id) ? 'selected' : ''}} @endif()>{{$drm->name}} - {{$drm->role}}</option>
                                    @endforeach()
                                </select>
                                {{-- <span id="status11_{{$list->lead[0]->id}}"></span> --}}
                                @endif()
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
                <div class=" d-flex justify-content-end" id="hidepaging">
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

    function changedrmstatus(id, value) {
        $(".hstackloader").html('<lord-icon src="https://cdn.lordicon.com/dpinvufc.json" trigger="loop" colors="primary:#4bb543,secondary:#4bb543" style="width:50px;"> </lord-icon>');

        $.ajax({
            url: "{{ url('admin/assignetodrm') }}",
            type: 'post',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                id: id,
                drm_id: value
            },
            beforeSend: function() {
                $(".hstack").css('display', 'none');
                $(".error").text('');
            },
            success: function(result) {
                if (result.code == 200) {
                    swal(result.message, ' ', 'success');
                } else if (result.code == 400) {
                    swal(result.message, ' ', 'error');
                } else {
                    swal(result.message, ' ', 'error');
                }
            }
        })

    }

    var route = "{{url('admin/autocomplete-search/unces')}}";
    $('.search').typeahead({
        source: function(query, process) {
            return $.get(route, {
                query: query,
            }, function(data) {
                return process(data);
            });
        },


    });


    function assigntoca(assignid, listid) {
        var csrfToken = $('meta[name="csrf-token"]').attr('content');
        $.ajax({
            url: "{{ url('admin/assigntoca') }}",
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

    function assignto_fbca(assignid, listid) {
        var csrfToken = $('meta[name="csrf-token"]').attr('content');
        $.ajax({
            url: "{{ url('admin/assignto_fbca') }}",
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
    document.addEventListener('DOMContentLoaded', function() {
            var csrfToken = $('meta[name="csrf-token"]').attr('content');

            document.querySelector('#filterform').addEventListener('submit', function(e) {
                e.preventDefault();
                document.querySelector('.filterbutton').innerHTML = 'Please Wait...';

                let employeeid = document.querySelector('select[name="employee_id"]').value;
                let status = document.querySelector('select[name="selectstatus"]').value;
                let from = document.querySelector('input[name="selectfrom"]').value;
                let to = document.querySelector('input[name="selectto"]').value;

                $.ajax({
                    url: "{{ url('admin/filterleads') }}",
                    type: 'post',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    data: {
                        employeeid: employeeid,
                        from: from,
                        to: to,
                        status: status
                    },
                    success: function(result) {
                       $('#examplessssss').html(result);
                       $('#hidepaging').attr('style', 'display: none !important;');
                       document.querySelector('.filterbutton').innerHTML = 'Apply Filter';
                    },
                    error: function() {
                        swal('An error occurred.', '', 'error');
                        document.querySelector('.filterbutton').innerHTML = 'Apply Filter';
                    }
                });
            });
        });
</script>
@endsection()
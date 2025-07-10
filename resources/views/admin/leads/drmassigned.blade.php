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
                    




                    {{-- <div class="col-md-2">
                        <a href="{{url('admin/show/assigned-leads')}}" class="btn btn-sm  btn-primary p-2">All leads</a>
                    </div> --}}



                    <div class="col-sm-5 ">




                        <form action="{{url('admin/show/assigned-leads')}}" method="post" style="display:flex;">
                            @csrf()


                            <input class='form-control search' placeholder="Search UNC" name="searchlead_id">








                            <input type="submit" class="btn btn-sm btn-primary" style="
height: 33px;
" value="Search">







                        </form>
                    </div>
                    {{-- <div class="col-sm-2 ">

                        <a href="{{ url('admin/leads/create')}}" class="btn btn-success btn-sm"><i class="ri-add-fill me-1 align-bottom"></i>Add Lead</a>

                    </div> --}}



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

                        



                        </tr>
                    </thead>
                    <tbody>
                        @if(!empty($leads))
                        @foreach($leads as $list)
                            @if($list->add_by == 0)
                            @php
                            $assignedusername = 'admin';
                            @endphp
                            @else
                            @php
                            $assigned = DB::table('users')->where('id',$list->add_by ?? 0)->get(['id','name']);

                            $assignedusername = $assigned[0]->name;
                            @endphp

                        @endif()


                        <tr>
                            <td>{{$loop->index+1}}</td>
                            <td> <a href="{{url('admin/leads/details/'.$list->id)}}"> {{$list->unique_id}}</a> </td>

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
                            <td><a href="{{url('admin/leads/details/'.$list->id)}}">{{$list->cli_name}}</a></td>
                            <td>{{ maskingNumber($list->mobile)}}</td>
                            <td> {{$list->source}}</td>
                            <td> {{$list->request_for}}</td>
                            <td>
                                <span class="badge @if($list->mstatus == 'pending') {{'badge-gradient-warning'}} @else {{'badge-gradient-dark'}} @endif">{{$list->mstatus}}</span>
                            </td>
                            <td> {{date('d M Y',strtotime($list->drmcreated_at))}} </td>

                            <td>
                                
                                <button onclick="callnow('{{$list->mobile ?? 0}}' ,'{{$list->id }}')" class="btn btn-primary hstackloader{{$list->id }}  btn-sm">Call Now</button><span id="error{{$list->id}}"></span>
                            </td>
                            

                        </tr>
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
</script>
@endsection()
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
                    <div class="col-sm-1">
                        <h5 class="card-title mb-0">Leads</h5>
                    </div>

                    <div class="col-sm-3">
                    <form action="{{url('admin/show/assigned-leads')}}" method="post" style="display:flex;">
                    @csrf()

                    <input type="date" onchange="this.form.submit()" value ="{{$date??''}}"  name="lead_date" class="form-control">
                </form>

                    </div>
                    @if(getlogindetail('role') !='Customer Executive')
                    <div class="col-2">
                    <a href="{{url('admin/show/assigned-leads')}}" class="btn btn-sm  btn-primary p-2">All leads</a>

                    </div>
                    <div class="col-4">

                        <form action="{{url('admin/lead-srasort')}}" method="post" style="display:flex;">
                            @csrf()

                            <select name="lead_id" class="form-control" id="srrassign" placeholder="search lead code  or number " onchange="getOrderinfo(this.value)" required>
                                <option value="">Search Appointment Code</option>
                                @if(!empty($uncode))
                                @foreach ($uncode as $uncodelist)
                                <option value="{{$uncodelist->id}}">{{$uncodelist->unique_id ?? ''}}</option>

                                @endforeach
                                @endif()


                            </select>






                            <input type="submit" class="btn btn-sm btn-primary" style="height: 33px;" value="Search">

                        </form>
                    </div>
                    <div class="col-sm-auto ms-auto">
                        <div class="list-grid-nav gap-1">
                            <select class="form-control" onchange="exports(this.value)">
                                <option value="">Export</option>
                                <option value="all">All Leads</option>
                                <option value="today">Today Lead</option>
                                <option value="month">This month</option>

                            </select>
                            <!-- <a href="{{ url('admin/lead/export/all')}}" class="btn btn-success btn-sm"><i class="ri-add-fill me-1 align-bottom"></i>Export</a> -->
                        </div>
                    </div>
                    @endif()
                </div>
            </div>
            <div class="card-body">
                <table id="examplesss11" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th data-ordering="false">S.no.</th>
                            <th data-ordering="false">Lead Code</th>
                            <th data-ordering="false">Client Name</th>
                            <th data-ordering="false">Mobile Number</th>

                            <th data-ordering="false">Request For </th>
                            <th data-ordering="false">Lead Assigned Date</th>
                            <th data-ordering="false">Call Now</th>
                            <th data-ordering="false">Status</th>
                          



                        </tr>
                    </thead>
                    <tbody>
                        @if(!empty($leads))

                        @foreach($leads as $list)
                        @php
                        $assigned = DB::table('users')->where('id',$list->user_id ?? 0)->get(['id','name']);

                        @endphp
                        <tr>
                            <td>{{$loop->index+1}} </td>
                            <td>@if(!empty($list->lead) )<a href="{{url('admin/leads/details/'.$list->lead[0]->id)}}"> {{$list->lead[0]->unique_id}}</a> @endif</td>
                            <td>@if(!empty($list->lead))<a href="{{url('admin/leads/details/'.$list->lead[0]->id)}}"> {{$list->lead[0]->cli_name}} </a>@endif</td>
                            @if(getlogindetail('role')=='admin')

                            <td> {{$list->lead[0]->mobile ?? ''}} </td>
                            @else()
                            <td>{{maskingNumber($list->lead[0]->mobile ?? '')}} </td>

                            @endif()
                            <td>@if(!empty($list->lead)) {{$list->lead[0]->request_for}} @endif</td>
                            <td>@if(!empty($list->lead)) {{date('d M Y H:i:s a',strtotime($list->created_at))}} @endif</td>

                            <td>
                                @if(!empty($list->lead))
                                <button onclick="callnow('{{$list->lead[0]->mobile ?? 0}}' ,'{{$list->id }}')" class="btn btn-primary hstackloader{{$list->id }}  btn-sm">Call Now</button><span id="error{{$list->id}}"></span>
                                @endif
                            </td>
                            <td>
                                <span class="badge @if($list->status == 'pending') {{'badge-gradient-warning'}} @else {{'badge-gradient-dark'}} @endif">{{$list->status}}</span>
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

            </div>
            <div class=" d-flex justify-content-end">
                {{ $leads->links() }}

            </div>
        </div>
    </div>
    <!--end col-->
</div>
<!--end row-->


@include('admin.deactivate')
<script>


    function changestatus(id, value) {
        $(".hstackloader").html('<lord-icon src="https://cdn.lordicon.com/dpinvufc.json" trigger="loop" colors="primary:#4bb543,secondary:#4bb543" style="width:50px;"> </lord-icon>');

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
            beforeSend: function() {
                $(".hstack").css('display', 'none');
                $(".error").text('');
            },
            success: function(result) {
                $("#status_" + id).html(result.message);
            }
        })

    }

    function exports(VAL) {
        if (VAL == 'all') {
            window.location.href = "{{ url('admin/lead/export/all')}}";
        }
        if (VAL == 'today') {
            window.location.href = "{{ url('admin/lead/export/today')}}";
        }
        if (VAL == 'month') {
            window.location.href = "{{ url('admin/lead/export/month')}}";
        }

    }
    $(document).ready(function() {
        $($('#srrassign')).selectize({
            sortField: 'text'

        });
    });
    $(document).ready(function() {
            $('#examplesss11').DataTable({
                "paging": false,

            });
        });
</script>
@endsection()
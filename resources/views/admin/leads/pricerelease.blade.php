@extends('admin.layout')



@section('leads','active')

@section('content')


<meta name="csrf-token" content="{{ csrf_token() }}" />

<script src="https://code.jquery.com/jquery-3.6.1.js" integrity="sha256-3zlB5s2uwoUzrXK3BT7AX3FyvojsraNFxCc2vC/7pNI=" crossorigin="anonymous"></script>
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

                    <div class="col-sm-1">

                        <h5 class="card-title mb-0">Leads</h5>

                    </div>
                    @if(isset($countleads))
                    <div class="alert alert-info col-md-12">
                        <b>Total @if(isset($type)) {{$type}} @endif() Leads : @if(isset($countleads)) {{$countleads ?? 0}} @endif()</b>



                    </div>
                    @endif()
                    <div class="col-sm-6">
                        <form action="{{url('admin/getlist')}}" method="post" style="display:flex;">
                            @csrf()

                            <input type="date" value="{{$date ??''}}" name="lead_date" class="form-control">

                            <select class="form-control" name="type">
                                <option value="All" selected>All</option>
                                <option value="Buy" @if(isset($type)) @if($type=='Buy' ) {{'selected'}} @endif() @endif()>Buy</option>
                                <option value="Sell" @if(isset($type)) @if($type=='Sell' ) {{'selected'}} @endif() @endif()>Sell</option>

                            </select>
                            <div class="">
                                <input type="submit" class="btn btn-sm btn-success p-2" value="submit">
                            </div>
                        </form>
                    </div>
                    <div class="col-sm-5">
                        <div class="row">
                            <div class="col-md-2">
                                <a href="{{url('admin/leads')}}" class="btn btn-sm  btn-primary p-2">All leads</a>
                            </div>

                            <div class="col-md-5">




                                <form action="{{url('admin/leadsindex')}}" method="post" style="display:flex;">
                                    @csrf()

                                    <input class='form-control search' required placeholder="Search UNC" name="searchlead_id">








                                    <input type="submit" class="btn btn-sm btn-primary" style="
    height: 33px;
" value="Search">

                                </form>

                            </div>
                            <div class="col-md-3">



                                <div class="list-grid-nav gap-1">
                                    @if(getlogindetail('role') == 'admin' || getlogindetail('role') == 'Customer Executive')
                                    <div class="list-grid-nav gap-1">
                                        <a class="nav-link menu-link @yield('leads')" href="{{ url('admin/leads/create');}}" class="btn btn-success btn-sm"><i class="ri-add-fill me-1 align-bottom"></i> Leads</a>
                                    </div>


                                    @endif()

                                </div>
                            </div>

                        </div>


                    </div>
                </div>

                <div class="card-body">

                    <table id="examplesss" class="table table-bordered dt-responsive nowrap table-striped align-middle" >

                        <thead>

                            <tr>

                                <th data-ordering="false">S.no.</th>

                                <th data-ordering="false">Lead Code</th>
                                <th data-ordering="false">Vehicle</th>
                                <th data-ordering="false">Price Offer</th>
                                <th data-ordering="false">Price Offered Date</th>

                                <th data-ordering="false">Assign To</th>

                                <th data-ordering="false">Client Name</th>

                                <th data-ordering="false">Mobile Number</th>
                                <th data-ordering="false">Request For </th>
                                <th data-ordering="false">Status</th>


                                <th data-ordering="false">Call Now</th>
                                <th data-ordering="false">Source</th>


                                <th data-ordering="false">Action</th>
                                <th data-ordering="false">Assign</th>
                                <th data-ordering="false">Assigned to SRA Or QC or B2b Department</th>
                                <th data-ordering="false">Assigned to CE</th>
                                <th data-ordering="false">Assigned to DRM</th>
                                <th data-ordering="false">Assigned to CA</th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach($leads as $list)

                            @php

                            $assigned = DB::table('users')->where('id',$list->assign[0]->user_id ?? 0 )->get(['id','name']);

                            @endphp

                            @if($list->status =='Precured' ||$list->status =='Sold' )

                            @php

                            $trcolor = '#36b336';
                            $colors ='white';

                            @endphp



                            @else
                            @php
                            $trcolor = '';
                            $colors ='';

                            @endphp

                            @endif()

                            <tr style="background: {{$trcolor}} ; color : {{$colors}};">

                                <td>{{$loop->index+1}}</td>

                                <td>
                                    <a href="{{url('admin/leads/details/'.$list->id)}}">{{$list->unique_id}}</a></br>

                                    @php
                                    $inspectedInspection = DB::table('inspect_details')->where('lead_id', $list->id)->select('id', 'final_submission')->first();
                                    @endphp

                                    @if (!empty($inspectedInspection))
                                    @if ($inspectedInspection->final_submission == 1)
                                    <span class="btn btn-sm btn-soft-success material-shadow-none">Inspection Completed</span>
                                    @else
                                    <span class="btn btn-sm btn-soft-warning material-shadow-none">Inspection Started</span>
                                    @endif
                                    @endif


                                </td>
                                <td>
                                    {{$list->brand ?? ''}} {{$list->model ?? ''}}
                                </td>
                                <td> {{$list->finalpriceoffer ?? ''}}</td>
                                <td> {{$list->customer_offer_date ?? ''}}</td>

                                <td>{{$assigned[0]->name ?? ''}}</td>

                                <td><a href="{{url('admin/leads/details/'.$list->id)}}">{{$list->cli_name}}</a>

                               <a href="{{url('admin/chats/'.$list->id)}}"><img src ="{{asset('WhatsApp_icon.png.webp')}}" style="width: 45px;"></a> 
                            </td>

                                @if(getlogindetail('role')=='admin' || getlogindetail('role')=='subadmin' )
                                <td>{{$list->mobile}}</td>
                                @else()
                                <td>{{ maskingNumber($list->mobile) }} </td>
                                @endif()


                                <td>{{$list->request_for}}</td>
                                <td>@if($list->status!='')<button class="btn btn-info btn-sm">{{$list->status}}</button>@endif()</td>
                                <td><button onclick="callnow('{{$list->mobile ?? 0}}' ,'{{$list->id }}')" class="btn btn-primary btn-sm hstackloader{{$list->id }}">Call Now</button><span id="error{{$list->id}}"></span></td>

                                <td>{{$list->source}}</td>



                                <td>
                                    @if(getlogindetail('role')=='admin')



                                    <div class="dropdown d-inline-block">

                                        <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">

                                            <i class="ri-more-fill align-middle"></i>

                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end">

                                            <li><a href="{{route('leads.edit',$list->id)}}" class="dropdown-item edit-item-btn"><i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit</a></li>
                                            @if(getlogindetail('role') =='admin')

                                            <li>

                                                <a class="dropdown-item" data-bs-target="#deletepopup" data-bs-toggle="modal" onclick="deletepopup({{ $list->id }},'leads','delete')" href="javascript:void(0);">

                                                    <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Delete

                                                </a>

                                            </li>
                                            @endif()


                                        </ul>

                                    </div>
                                    @endif()


                                    @if(getlogindetail('role')=='Manager')


                                    @php
                                    $inspectedInspection = DB::table('inspect_details')->where('lead_id', $list->id)->select('id', 'final_submission')->first();
                                    @endphp

                                    @if (!empty($inspectedInspection))
                                    @if ($inspectedInspection->final_submission == 1)
                                    <span class="btn btn-sm btn-soft-success material-shadow-none">Inspection Completed</span>
                                    @else
                                    <span class="btn btn-sm btn-soft-warning material-shadow-none">Inspection Started</span>
                                    @endif
                                    @endif


                                    @endif()

                                </td>

                                <td>
                                    @php $assignedrm = DB::table('users')->where('role','Customer Associate')->where('is_active',1)->get(); @endphp
                                    @php
                                    $checkdrm = DB::table('assign_lead_to_fbca')->where('lead_id',$list->id)->first();
                                    @endphp
                                    
                                    <br>

                                    @php
                                    $reatailers = DB::table('users')->where('role','Retail Associate')->where('is_active',1)->where('flag',0)->get();
                                    $assignedd =DB::table('further_assigneds')->where('lead_id',$list->id ?? 0)->get();
                                    @endphp
                                    @if( count($assignedd) > 0 )
                                    @php $lead_id =$assignedd[0]->assigned_user; @endphp
                                    @else
                                    @php $lead_id = 0;@endphp
                                    @endif()

                                    <select class="form-control" onchange="changestatus22('{{ $list->id }}', this.value)">
                                        <option value="">Assign RA
                                        </option>
                                        @if(!empty( $reatailers))
                                        @foreach ($reatailers as $reatailerslist)
                                        <option value="{{ $reatailerslist->id }}" {{ ($lead_id ==$reatailerslist->id) ? 'selected' : '';}}>{{ $reatailerslist->name ?? '' }}</option>

                                        @endforeach


                                        @endif()
                                    </select>

                                </td>

                                <td>
                                    @if(!empty($list->id))
                                    @php
                                    $assignedd = DB::table('sra_assigns')->where('lead_id', $list->id ?? 0)->get();
                                    $assigneddCJJJ = DB::table('assign_lead_to_c_j_s')->where('lead_id', $list->id ?? 0)->get();
                                    $assigneddB2B = DB::table('assign_to_b2_b_s')->where('lead_id', $list->id ?? 0)->get();

                                    if (count($assignedd) > 0) {
                                    $lead_id = $assignedd[0]->assigned_user;
                                    } elseif (count($assigneddCJJJ) > 0) {
                                    $lead_id = $assigneddCJJJ[0]->cj_id;
                                    } elseif (count($assigneddB2B) > 0) {
                                    $lead_id = $assigneddB2B[0]->user_id;
                                    } else {
                                    $lead_id = 0;
                                    }
                                    @endphp

                                    @if($lead_id == 4)
                                    <span>Assign to Preeti Sukla</span>
                                    @else
                                    @php $manager = DB::table('users')->where('id', 66)->first(); @endphp
                                    <select class="form-control" onchange="changestatus('{{ $list->id }}', this.value)">
                                        <option value="">Assign Lead</option>
                                        @foreach($staff as $staffs)
                                        <option value="{{ $staffs['id'] }}" {{ $lead_id == $staffs['id'] ? 'selected' : '' }}>
                                            {{ $staffs['name'] }} - {{ $staffs['role'] }}
                                        </option>
                                        @endforeach
                                        <option value="{{ $manager->id }}" {{ $lead_id == $manager->id ? 'selected' : '' }}>
                                            {{ $manager->name }} - {{ $manager->role }}
                                        </option>
                                    </select>
                                    <span id="status_{{ $list->id }}"></span>
                                    @endif
                                    @endif
                                </td>


                                <td>

                                @if( !empty($list) )
                                @php $assignedce =DB::table('c_e_s')->where('lead_id',$list->id ?? 0)->get(); @endphp

                                @if( count($assignedce) > 0 )
                                @php $lead_id =$assignedce[0]->assigned_user; @endphp
                                @else
                                @php $lead_id =0; @endphp
                                @endif()


                                <select class="form-control" onchange="changestatus('{{ $list->id }}', this.value)">
                                    <option value="">Assign Lead</option>
                                    @foreach($staff1 as $cestaff)
                                    <option value="{{$cestaff->id}}" {{ ($lead_id ==$cestaff->id) ? 'selected' : '';}}>{{$cestaff->name}} - {{$cestaff->role}}</option>
                                    @endforeach()
                                </select>

                                <span id="status11_{{$list->id}}"></span>
                                @endif()



                            </td>
                            <td>
                                @if( !empty($list->id) )
                                @php $assignedrm = DB::table('users')->where('role','Drm')->where('is_active',1)->get(); @endphp

                                @php 
                                $checkdrm = DB::table('assign_lead_to_drm')->where('lead_id',$list->id)->first();
                                @endphp

                                <select class="form-control" onchange="changedrmstatus('{{ $list->id }}', this.value)">
                                    <option value="">Assign Lead</option>
                                    @foreach($assignedrm as $drm)
                                    <option value="{{$drm->id}}" @if(!empty($checkdrm)) {{ ($checkdrm->drm_id == $drm->id) ? 'selected' : ''}} @endif()>{{$drm->name}} - {{$drm->role}}</option>
                                    @endforeach()
                                </select>
                                {{-- <span id="status11_{{$list->id}}"></span> --}}
                                @endif()

                            </td>
                            <td>
                            @if( !empty($list->id) )
                                @php $assignedrm = DB::table('users')->where('role','Customer Associate')->where('is_active',1)->get(); @endphp
                                @php 
                                $checkdrm = DB::table('assign_lead_to_fbca')->where('lead_id',$list->id)->first();
                                @endphp
                                <select class="form-control" onchange="assignto_fbca(this.value,'{{ $list->id }}')">
                                    <option value="">Assign Lead</option>
                                    @foreach($assignedrm as $drm)
                                    <option value="{{$drm->id}}" @if(!empty($checkdrm)) {{ ($checkdrm->ca_id == $drm->id) ? 'selected' : ''}} @endif()>{{$drm->name}} - {{$drm->role}}</option>
                                    @endforeach()
                                </select>
                                {{-- <span id="status11_{{$list->id}}"></span> --}}
                                @endif()
                            </td>


                            </tr>

                            @endforeach()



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


    <script>
        // $(document).ready(function() {
        //     $('select').selectize({
        //         sortField: 'text'
        //     });
        // });
        $(document).ready(function() {
            $('#examplesss').DataTable({
                "paging": false,

            });
        });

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

        function changestatus22(id, value) {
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
                    if (result.code == 200) {
                        swal('Assigned Successfully', '', 'success');
                    } else if (result.code == 401) {
                        $.each(result.message, function(prefix, val) {
                            $('#' + prefix + '_error').text(val[0]);
                        });
                        swal(result.message, ' ', 'error');
                    } else {
                        swal(result.message, ' ', 'error');
                    }
                    // $("#status11_" + id).html(result.message);
                }
            })

            
        }

        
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
    </script>


    @include('admin.deactivate')

    @endsection()
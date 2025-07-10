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
                    <div class="alert alert-info col-md-12" >
                            <b>Total  @if(isset($type))  {{$type}} @endif()  Leads   :  @if(isset($countleads))  {{$countleads ?? 0}} @endif()</b>
                        


                    </div>
                    @endif()
                    <div class="col-sm-6">
                        <form action="{{url('admin/getlist')}}" method="post" style="display:flex;">
                            @csrf()

                            <input type="date"  value="{{$date ??''}}" name="lead_date" class="form-control">

                            <select class="form-control" name="type">
                                <option value="All" selected>All</option>
                                <option value="Buy" @if(isset($type)) @if($type =='Buy') {{'selected'}} @endif() @endif()>Buy</option>
                                <option value="Sell"  @if(isset($type)) @if($type =='Sell') {{'selected'}} @endif() @endif()>Sell</option>

                            </select>
                            <div class="">
                                <input  type="submit"   class="btn btn-sm btn-success p-2" value="submit">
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

                    <table id="examplesss" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">

                        <thead>

                            <tr>

                                <th data-ordering="false">S.no.</th>

                                <th data-ordering="false">Lead Code</th>
                                <th data-ordering="false">Vehicle</th>
                                <th data-ordering="false">Lead Date</th>

                                <th data-ordering="false">Assign To</th>

                                <th data-ordering="false">Client Name</th>

                                <th data-ordering="false">Mobile Number</th>
                                <th data-ordering="false">Request For </th>
                                <th data-ordering="false">Status</th>


                                <th data-ordering="false">Call Now</th>
                                <th data-ordering="false">Source</th>


                                <th data-ordering="false">Action</th>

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

                                <td><a href="{{url('admin/leads/details/'.$list->id)}}">{{$list->unique_id}}</a></td>
                                <td>
                                {{$list->brand ?? ''}} {{$list->model ?? ''}}
                                </td>
                                <td>@if(!empty($list->created_at)){{date('d M Y' , strtotime($list->created_at))}} @endif()</td>

                                <td>{{$assigned[0]->name ?? ''}}</td>

                                <td><a href="{{url('admin/leads/details/'.$list->id)}}">{{$list->cli_name}}</a></td>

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
        $(document).ready(function() {
            $('select').selectize({
                sortField: 'text'
            });
        });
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
    </script>


    @include('admin.deactivate')

    @endsection()
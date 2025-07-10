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




                </div>


                <div class="card-body">

                    <table id="examplesss" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">

                        <thead>

                            <tr>

                                <th data-ordering="false">S.no.</th>

                                <th data-ordering="false">Lead Code</th>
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
                                <td>{{date('d M Y' , strtotime($list->created_at))}}</td>

                                <td>{{$assigned[0]->name ?? ''}}</td>

                                <td><a href="{{url('admin/leads/details/'.$list->id)}}">{{$list->cli_name}}</a></td>

                                @if(getlogindetail('role')=='admin')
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
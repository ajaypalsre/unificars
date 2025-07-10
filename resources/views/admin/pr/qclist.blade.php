@extends('admin.layout')



@section('leads','active')

@section('content')


<meta name="csrf-token" content="{{ csrf_token() }}" />

<script src="https://code.jquery.com/jquery-3.6.1.js" integrity="sha256-3zlB5s2uwoUzrXK3BT7AX3FyvojsraNFxCc2vC/7pNI=" crossorigin="anonymous"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>


<!-- start page title -->


<div class="row">

    <div class="col-12">

        <div class="page-title-box d-sm-flex align-items-center justify-content-between">

            <h4 class="mb-sm-0">All PR Request</h4>



            <div class="page-title-right">

                <ol class="breadcrumb m-0">

                    <li class="breadcrumb-item"><a href="javascript: void(0);">All PR Request</a></li>

                    <li class="breadcrumb-item active">All PR Request</li>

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

                        <h5 class="card-title mb-0">PR Request</h5>

                    </div>



                    <div class="card-body">

                        <table id="examplesss" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">

                            <thead>

                                <tr>

                                    <th data-ordering="false">S.no.</th>

                                    <th data-ordering="false">Lead Code</th>
                                    <th data-ordering="false">Brand</th>
                                    <th data-ordering="false">View /QC approval</th>
                                    <th data-ordering="false">Lead Date</th>

                                    <th data-ordering="false">Assign To</th>

                                    <th data-ordering="false">Client Name</th>

                                    <th data-ordering="false">Mobile Number</th>
                                    <th data-ordering="false">Request For </th>
                                    <th data-ordering="false">Status</th>

                                    <th data-ordering="false">Lead Generated Date</th>

                                    <th data-ordering="false">Call Now</th>
                                    <th data-ordering="false">Source</th>


                                    <th data-ordering="false">Action</th>

                                </tr>

                            </thead>

                            <tbody>
                                @if(!empty($request))
                                @foreach($request as $list)

                                @php

                                $assigned = DB::table('users')->where('id',$list->assign[0]->user_id ?? 0 )->get(['id','name']);

                                @endphp

                                <tr>

                                    <td>{{$loop->index+1}}</td>


                                    <td><a href="{{url('admin/pr/qclist/'.$list->PRID)}}">{{$list->unique_id}}</a></td>
                                    <td><a href="{{url('admin/pr/qclist/'.$list->PRID)}}">{{$list->brand ?? ''}}</a></td>
                                    <td> <a href="{{url('admin/pr/qclist/'.$list->PRID)}}" class="btn btn-primary btn-sm">View PR</a>
                                        @if($list->qc_approval ==1)
                                        <span class="text-success">Approved BY QC</span>

                                        @elseif($list->qc_approval ==2)
                                        <span class="text-danger">Rejected BY QC</span>

                                        @endif
                                
                                </td>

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
                                    <td>{{date('d M Y',strtotime($list->lead_date))}}</td>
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
                            {{ $request->links() }}

                        </div>

                    </div>

                </div>

            </div>

            @endif()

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
        </script>


        @include('admin.deactivate')

        @endsection()
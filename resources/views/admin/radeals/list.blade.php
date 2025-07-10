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

                    <div class="col-sm-4">

                        <h5 class="card-title mb-0">Legal Request</h5>

                    </div>
                    
                </div>

                <div class="card-body">

                    <table id="examplesss" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">

                        <thead>

                            <tr>

                                <th data-ordering="false">S.no.</th>

                                <th data-ordering="false">Lead Unc</th>
                                <th data-ordering="false">Raised By</th>

                                <th data-ordering="false">Raised Date</th>
                                <th data-ordering="false">Status</th>
                                @if(getlogindetail('role')=='admin' ||  getlogindetail('role') == 'Legal Check')

                                <th data-ordering="false">View Detail</th>
                                @endif()
                            </tr>

                        </thead>

                        <tbody>

                            @foreach($request as $list)

                        

                            <tr >

                                <td>{{$loop->index+1}}</td>

                                <td><a href="{{url('admin/leads/details/'.$list->lead_id)}}">{{$list->unique_id}}</a></td>
                                <td>
                                <span class="badge badge-label bg-secondary"><i class="mdi mdi-circle-medium"></i>  {{$list->name ?? ''}}
                            
                            
                            
                            
                            </span>
                                   
                                </td>
                                <td>@if(!empty($list->created_at)){{date('d M Y h:i:s a' , strtotime($list->created_at))}} @endif()</td>
                                <td>

                              
                                
                                    @if($list->status == 0)
                                        @php 
                                            $color  = 'success';
                                            $msg  = 'Pending';

                                        @endphp
                                        @endif()


                                    @if($list->status == '2')
                                        @php 
                                            $color  = 'danger';
                                            $msg  = 'Customer want more price';

                                        @endphp

                                    @endif()


                                    @if($list->status == '1')
                                        @php 
                                            $color  = 'sucess';
                                            $msg  = 'Approved';


                                        @endphp

                                    @endif()
                                    
                                    
                                <button class="btn btn-info btn-{{$color}} btn-sm">{{$msg}}</button>
                                
                                
                                
                                
                                </td>
                                @if(getlogindetail('role')=='admin' ||  getlogindetail('role') == 'Legal Check')

                                <td>
                                    <a href="{{ url('admin/legal-staus/verify/'.$list->lead_id) }}" class="btn btn-info btn-sm">Verify</a>
                                </td>

                                @endif()


                               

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
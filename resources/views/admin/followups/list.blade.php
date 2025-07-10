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

                    <div class="col-sm-11">

                        <h5 class="card-title mb-0">Leads</h5>

                    </div>
                    <div class="col-md-1">
                        <a href="{{url('admin/leads')}}" class="btn btn-sm  btn-primary p-2">All leads</a>
                    </div>



                </div>

                <div class="card-body">

                    <table id="examplesss" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">

                        <thead>

                            <tr>

                                <th data-ordering="false">S.no.</th>

                                <th data-ordering="false">Lead Code</th>
                                <th data-ordering="false">Next Call Date</th>

                                <th data-ordering="false">Next Call Time</th>






                            </tr>

                        </thead>

                        <tbody>

                            @foreach($leads as $list)



                            <tr>

                                <td>{{$loop->index+1}}</td>

                                <td><a href="{{url('admin/leads/details/'.$list->lead_id)}}">{{$list->leads->unique_id}}</a></td>

                                <td>{{$list->nextcall_date ?? ''}}</td>
                                <td>{{$list->nextcall_time ?? ''}}</td>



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
    </script>


    @include('admin.deactivate')

    @endsection()
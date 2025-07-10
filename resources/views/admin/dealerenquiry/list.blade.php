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

            <h4 class="mb-sm-0">All Dealer Enquiry</h4>



            <div class="page-title-right">

                <ol class="breadcrumb m-0">

                    <li class="breadcrumb-item"><a href="javascript: void(0);">All Dealer Enquiry</a></li>

                    <li class="breadcrumb-item active">All Dealer Enquiry</li>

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

                        <h5 class="card-title mb-0"> </h5>

                    </div>

                </div>

                <div class="card-body">

                    <table id="examplesss" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">

                        <thead>

                            <tr>
                                <th data-ordering="false">S.no.</th>
                                <th data-ordering="false">Name</th>
                                <th data-ordering="false">Email</th>
                                <th data-ordering="false">Mobile</th>
                                <th data-ordering="false">State</th>
                                <th data-ordering="false">Date</th>
                                {{-- <th data-ordering="false">Action</th> --}}
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($enquiry as $list)

                            <tr>
                                <td>{{$loop->index+1}}</td>
                                <td>{{$list->fname }} {{$list->lname }}</td>
                                <td>
                                    {{$list->email ?? ''}}
                                </td>
                                <td>{{$list->mobile ?? ''}}</td>
                                <td>{{$list->state ?? ''}}</td>
                                <td>@if(!empty($list->created_at)){{date($list->created_at)}} @endif()</td>
                                {{-- <td>
                                    <a href="#" class="btn btn-success btn-sm">Verify</a>
                                </td> --}}

                            </tr>

                            @endforeach()

                        </tbody>

                    </table>
                    <div class=" d-flex justify-content-end">
                        {{-- {{ $enquiry->links() }} --}}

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
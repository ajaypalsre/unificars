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

                    <table id="examplesss" class="table table-bordered dt-responsive nowrap table-striped align-middle">

                        <thead>

                            <tr>

                                <th data-ordering="false">S.no.</th>

                                <th data-ordering="false">Lead Unc/ Delear Unc</th>
                                <th data-ordering="false">Missed By</th>
                                <th data-ordering="false">Call Now</th>
                                <th data-ordering="false">Created At</th>



                            </tr>

                        </thead>

                        <tbody>

                            @if(!empty($missedcalls))
                            @foreach($missedcalls as $key=> $listing)
                            @php
                                $decoedJson = json_decode($listing->json_data);
                                @endphp
                            @if(!empty($decoedJson->missed_agent[0]->name))
                            <tr>
                               
                                <td>
                                    {{++$key}}

                                </td>


                                <td>



                                @if(getlogindetail('role') != 'Drm')
    @php
        $getleads = DB::table('leads')->where('mobile', $decoedJson->caller_id_number)->orderby('id', 'desc')->first();
    @endphp

    @if (!empty($getleads))
        <a href="{{ url('admin/leads/details/' . $getleads->id) }}"> {{ $getleads->unique_id ?? '' }} </a>
    @else
        @php
            $gedeleads = DB::table('delears')->where('contact', $decoedJson->caller_id_number)->orderby('id', 'desc')->first();
        @endphp

        @if (!empty($gedeleads))
            <a href="#"> {{ $gedeleads->dealer_code ?? '' }} </a>
        @endif
    @endif
    
@endif

@if(empty($getleads))
        Random user try to call 
@endif()

                                    


                                </td>
                                <td>
                                  

                                {{$decoedJson->missed_agent[0]->name ?? ''}}




                                </td>
                                <td>
                                    @if(!empty($decoedJson->missed_agent[0]->name))

                                    <button onclick="callnow('{{$decoedJson->caller_id_number ?? 0}}' ,'{{$key}}')" class="btn btn-primary btn-sm hstackloader{{$key }}">Call Now</button><span id="error{{$key}}"></span>


                                    @endif()

                                </td>
                                <td> {{$listing->created_at ?? ''}}</td>


                            </tr>
                            
                            @endif()
                            @endforeach()

                            @endif()





                        </tbody>

                    </table>
                    <div class=" d-flex justify-content-end">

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
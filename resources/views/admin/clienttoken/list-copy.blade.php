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

            <h4 class="mb-sm-0">All Client Request Token</h4>



            <div class="page-title-right">

                <ol class="breadcrumb m-0">

                    <li class="breadcrumb-item"><a href="javascript: void(0);">All Request</a></li>

                    <li class="breadcrumb-item active">All Request</li>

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

                        <h5 class="card-title mb-0"> {{$name ?? '   '}}</h5>

                    </div>

                </div>

                <div class="card-body">

                    <table id="examplesss" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">

                        <thead>

                            <tr>

                                <th data-ordering="false">S.no.</th>
                                <th data-ordering="false">UNC</th>
                                <th data-ordering="false">Raised By</th>
                                <th data-ordering="false">Raised Date</th>
                                <th data-ordering="false">Status</th>
                                <th data-ordering="false">Verify Details</th>

                            </tr>

                        </thead>

                        <tbody>
                            @if(!empty($deals))

                            @foreach($deals as $key=> $list)

                            <tr>

                                <td>{{++$key}}</td>


                                <td><a href="{{url('admin/leads/details/'.$list->lead_id)}}">{{ $list->unique_id }}</a></td>
                                <td>
                                    <span class="badge badge-label bg-secondary"><i class="mdi mdi-circle-medium"></i> {{$list->name ?? ''}}</span>
                                </td>
                                <td>@if(!empty($list->raised_time)){{date('d M Y' , strtotime($list->raised_time))}} @endif()</td>
                                <td>

                                    @php
                                    $color = "warning";
                                    $msg = 'Pending Token confirmation';

                                    if ($list->notify == 0) {
                                    $color = "warning";
                                    $msg = 'Pending Token confirmation';
                                    } elseif ($list->notify == 1) {
                                    $color = "danger";
                                    $msg = 'Release client token';
                                    } elseif ($list->notify == 2) {
                                    $color = "success";
                                    $msg = 'Token has been released';
                                    } elseif ($list->notify == 3) {
                                    $color = "success";
                                    $msg = 'Request for remaining amount release';
                                    }
                                    elseif ($list->notify == 4) {
                                    $color = "success";
                                    $msg = 'Remaining Client Payment Has been released!';
                                    }

                                    
                                    @endphp
                                    <span class="badge badge-label bg-{{$color}}"><i class="mdi mdi-circle-medium"></i> {{$msg}}</span>
                                </td>
                                <td>
                                    @if(getlogindetail('role') =='Drm' )
                                    @php
                                    $auctionid = DB::table('auctions')->where('lead_id',$list->lead_id)->first();
                                    @endphp
                                    <a href="{{ url('admin/carsettlement/'.$auctionid->id) }}" class="btn btn-warning btn-sm">View</a>

                                    @else
                                    {{-- <button type="button" onclick="clienttokenverify({{ $list->lead_id }})" class="btn btn-warning btn-sm">Verify</button> --}}
                                    <a href="{{ url('admin/clienttoken/verify/'.$list->lead_id) }}" class="btn btn-warning btn-sm">Verify</a>
                                    @endif()
                                </td>

                            </tr>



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

        function clienttokenverify(token) {

            $.ajax({
                url: "{{ url('admin/clienttokenverify') }}",
                type: 'post',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    lead_id: token,
                },
                success: function(result) {
                    if (result.code == 200) {
                        swal(result.message, ' ', 'success');
                        // setTimeout(() => {
                        //     window.location.href = window.location.href;
                        // }, 2000)();
                    } else {
                        swal(result.message, ' ', 'error');
                    }
                    // $("#status_" + id).html(result.message);
                }
            })
        }
    </script>


    @include('admin.deactivate')

    @endsection()
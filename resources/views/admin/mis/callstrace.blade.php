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
<div class="card ">
<form id="filterForm" method="post">
    @csrf()
    <div class="row mt-5 p-3">
        <div class="col-md-4">
            <label>Select User</label>
            <select class="form-control" name="user_id" required>
                <option value="">Select User</option>
                @if(!empty($roles))
                    @foreach($roles as $list)
                        <option value="{{$list->id}}">{{$list->name ?? ''}} ({{$list->role}})</option>
                    @endforeach
                @endif
            </select>
        </div>
        <div class="col-md-4">
            <div class="row">
                <div class="col-md-6">
                    <label>From</label>
                    <input type="date" class="form-control" name="date_from" required>
                </div>
                <div class="col-md-6">
                    <label>To</label>
                    <input type="date" class="form-control" name="date_to">
                </div>
            </div>
        </div>
        <div class="col-md-4 mt-3">
            <button type="submit" class="btn btn-primary" id="filterbutton">Apply Filter</button>
        </div>
    </div>
    <div id="pleaseWaitMessage" style="display:none;">Please wait...</div>
</form>


    <div class="row">

        <div class="col-lg-12">

            <div class="card">

                <div class="card-header">


                    <div class="card-body" id="appenddata">

                        <table id="examplesss" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">

                            <thead>

                                <tr>

                                    <th data-ordering="false">S.no.</th>

                                    <th data-ordering="false">Caller Name with role</th>
                                    <th data-ordering="false">Lead Person</th>

                                    <th data-ordering="false">Call Date and time</th>

                                    <th data-ordering="false">Call Status</th>
                                   



                                </tr>

                            </thead>

                            <tbody >
                                @if(!empty($traking))

                                @foreach($traking as $key=> $list)
                                <tr>
                                    <td>{{++$key}}</td>
                                    <td>{{$list->name ?? ''}} ({{$list->role ?? ''}})</td>
                                    <td>
                                    <span class="text-bold text-info">
                @if($list->role =='Drm' || $list->role == 'Drm Manager' )
                    @php
                    $userinfo= DB::table('delears')->where('id',$list->lead_id)->select('id','dealer_code as unique_id','name_of_dealership as cli_name','contact as mobile')->first(); 
                    @endphp

                @else 

                    @php
                     $userinfo =    DB::table('leads')->where('id',$list->lead_id)->select('id','unique_id','cli_name','mobile')->first(); 
                    @endphp
                @endif()

                {{$userinfo->unique_id ?? ''}}
                {{$userinfo->cli_name ?? ''}}



                </span>
                @if(isset($userinfo->mobile))
                <a onclick="getcallhistory('{{$userinfo->mobile}}')" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight" class="btn btn-sm btn-info">Call Records</a>

                @endif()


                <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel"></div>
                                    </td>
                                    <td>{{$list->created_at }}</td>
                                    <td>{{$list->message ?? '' }}</td>


                                </tr>

                                @endforeach()
                                @endif()



                            </tbody>

                        </table>
                        <div class=" d-flex justify-content-end">
                            {{ $traking->links() }}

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


<script>
    $(document).ready(function() {

       
        $('#filterForm').on('submit', function(e) {
            e.preventDefault(); // Prevent the form from submitting the traditional way

            var formData = $(this).serialize(); // Serialize form data
            $('#filterbutton').html('Please Wait ...');

            $.ajax({
                url: '{{ route("filter.route") }}', // Replace with your route
                type: 'POST',
                data: formData,
                success: function(response) {
                    $('#filterbutton').html('Apply Filter');
                    $('#appenddata').html(response);

                },
                error: function(xhr, status, error) {
                    $('#filterbutton').html('Apply Filter');

                    alert('An error occurred: ' + xhr.responseText);
                }
            });
        });
    });

    function getcallhistory(mobile) {
            $.ajax({
                url: "{{ url('admin/callrecordings') }}",
                type: 'post',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    mobile: mobile,
                },
                success: function(result) {
                    $("#offcanvasRight").html(result);
                }
            })
        }
</script>


        @include('admin.deactivate')

        @endsection()
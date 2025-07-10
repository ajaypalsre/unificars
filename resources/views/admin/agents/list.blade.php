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
                <form name="agentform" action="{{route('getagents')}}" id="getagents">
                    @csrf()

                    <div class="row">

                        <div class="col-md-4">
                            <select class="form-control"  name="agent_id" required>
                                <option value="">Select Agents</option>
                                @if(!empty($agents))
                                @foreach($agents as $key => $agentslist)
                                <option value="{{$agentslist->id}}">{{$agentslist->name ?? ''}}</option>
                                @endforeach()

                                @endif()

                            </select>

                        </div>
                        <div class="col-md-4">
                            <input type="date" class="form-control"  name="date" value="{{date('Y-m-d')}}">

                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary">Search</button>

                        </div>

                    </div>

                </form>




            </div>

            <div class="card-body">

                <table  id="agentable" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">

                    <thead>

                        <tr>

                            <th data-ordering="false">S.no.</th>

                            <th data-ordering="false">Lead Code</th>
                            <th data-ordering="false">Assigned Date</th>


                            <th data-ordering="false">Client Name</th>

                            <th data-ordering="false">Mobile Number</th>
                            <th data-ordering="false">Request For </th>
                            <th data-ordering="false">Status</th>


                            <th data-ordering="false">Call Now</th>
                            <th data-ordering="false">Source</th>


                            <th data-ordering="false">Action</th>

                        </tr>

                    </thead>

                    <tbody >
                        

                       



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
        $('#examplesss').DataTable({
            "paging": false,

        });
    });
    $(document).on('submit', '#getagents', function(ev) {
        $('.error').html('');
        ev.preventDefault(); // Prevent browers default submit.
        var formData = new FormData(this);
        var error = false;
        _url = $(this).attr('action');
        if (error == false) {
            $.ajax({
                url: _url,
                type: 'post',
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
               
                success: function(result) {
                    $('#agentable tbody').html('');

                        $('#agentable tbody').append(result);
                },
                    error: function(show) {
                        $(".hstack").css('display', 'flex');
                        $.each(show.responseJSON.errors, function(prefix, val) {
                            $('#' + prefix + '_error').text(val[0]);
                        });
                    },
                complete: function() {
                    $(".hstack").css('display', 'flex');
                    $(".hstackloader").text('');
                },
            })
        }
    })
   
</script>


@include('admin.deactivate')

@endsection()
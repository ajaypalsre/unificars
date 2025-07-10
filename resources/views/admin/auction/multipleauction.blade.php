@extends('admin.layout')

@section('content')

<!-- start page title -->
<div id="demo"></div>

<!-- end page title -->

<!-- end card body -->
</div>
<!-- end card -->

<div class="page-content" style="margin-top:-50px;">
    <div class="container-fluid">

        <div class="row">
            <div class="col-lg-12">
                <div class="card mt-n4 mx-n4 mb-n5">
                    <div class="bg-soft-warning">
                        <div class="card-body pb-4 mb-5">
                            <div class="row">
                                <div class="col-md">
                                    <div class="row align-items-center">
                                        <div class="col-md-auto">
                                            <div class="avatar-md mb-md-0 mb-4">
                                                <div class="avatar-title bg-white rounded-circle">
                                                    <img src="https://unificars.com/logo.png" style="width:200px;" alt="" class="avatar-sm" />
                                                </div>
                                            </div>
                                        </div>
                                        <!--end col-->
                                        <div class="col-md">
                                            <h4 class="fw-semibold" id="ticket-title">Set Auction For This Report</h4>
                                            <div class="hstack gap-3 flex-wrap">
                                                <div class="text-muted"><i class="ri-building-line align-bottom me-1"></i><span id="ticket-client"><a href="https://unificars.com/">unificars.com</a></span></div>
                                                <div class="vr"></div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!--end col-->
                            </div>
                            <!--end row-->
                        </div><!-- end card body -->
                    </div>
                </div><!-- end card -->
            </div><!-- end col -->
        </div><!-- end row -->
        <form id="addauction" method="post" action="{{url('admin/leads/multiplesection')}}" enctype="multipart/form-data">
            @csrf()
            <div class="tab-content">
            </div>
            <div class="row">
                <div class="col-xxl-9">
                    <div class="card">
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-lg-9 col-md-9">
                                    <h6 class="fw-semibold text-uppercase mb-3">SET Auction </h6>

                                </div>
                                <div class=" col-lg-3 col-md-3">
                                    <div class="hstack gap-2 justify-content-end">
                                        <button type="submit" class="btn btn-success btn-sm">Submit</button>
                                    </div>
                                    <div class="hstackloader"></div>

                                </div>

                            </div>


                        </div>

                        <div class="container">

                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="mb-2">
                                        <label class="form-label" for="manufacturer-name-input">Start Date</label>

                                        <input type="date" class="form-control" id="manufacturer-name-input" value="{{$auction->start_date ?? date('Y-m-d')}}" min={{date('Y-m-d')}} name="start_date" placeholder="Enter Start Price">
                                        <div id="start_date_error" class="text-danger error"></div>

                                    </div>
                                </div>
                                <div class="col-lg-4">

                                    <div class="mb-2">
                                        <label class="form-label" for="manufacturer-name-input">Start Time</label>

                                        <input type="time" onchange="onTimeChange()" class="form-control" value="{{$auction->start_time ?? ''}}" id="timeInput" name="start_time" placeholder="Enter Start Price">
                                        <div id="start_time_error" class="text-danger error"></div>
                                        <div id="showexacttime"></div>

                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="manufacturer-name-input">End Time</label>
                                        <input type="time" class="form-control" onchange="onTimeChange1()" value="{{$auction->end_time ?? ''}}" id="end_time" name="end_time" placeholder="Enter End Price">
                                        <div id="end_time_error" class="text-danger error"></div>
                                        <div id="showexacttime1"></div>

                                    </div>
                                </div>

                                <div class="col-md-12 p-3">
                                    <textarea class="form-control" name="multplesection" required placeholder="Enter UNCAUC id here   seprated by quoma (,)"></textarea>
                                </div>

                                <div class="mt-4">
                                        EXAMPLE Like : UNCAUC-1042,
                                        UNCAUC-1043,
                                        UNCAUC-1045,
                                        UNCAUC-1044,
                                        UNCAUC-1046,
                                        UNCAUC-1047,
                                        UNCAUC-1048,
                                        UNCAUC-1049,
                                        UNCAUC-1050,
                                        UNCAUC-1052,
                                        UNCAUC-1053,
                                        UNCAUC-1054,
                                        UNCAUC-1057,
                                        UNCAUC-1055,
                                        UNCAUC-1056,
                                        UNCAUC-1058,
                                        UNCAUC-1060,
                                        UNCAUC-1059,
                                        UNCAUC-1064,
                                        UNCAUC-1061,
                                        UNCAUC-1062,
                                        UNCAUC-1063,
                                        UNCAUC-1064,
                                        UNCAUC-1065,
                                        UNCAUC-1066,
                                        UNCAUC-1067,
                                        UNCAUC-1070,
                                        UNCAUC-1071
                                </div>
                                


                            </div>
                            

                        </div>

                    </div>
                    <!--end card-->
                </div>

            </div>
        </form>
        <!--end row-->



    </div><!-- container-fluid -->
</div><!-- End Page-content -->

<!--end card-->

@endsection()
<script src="https://code.jquery.com/jquery-3.6.1.js" integrity="sha256-3zlB5s2uwoUzrXK3BT7AX3FyvojsraNFxCc2vC/7pNI=" crossorigin="anonymous"></script>
<script>
    $(document).on('submit', '#addanchoramount', function(ev) {
        $('.error').html('');
        ev.preventDefault(); // Prevent browers default submit.
        var formData = new FormData(this);
        var error = false;
        _url = $(this).attr('action');
        if (error == false) {
            $.ajax({
                url: _url,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: 'post',
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $(".hstackloader").html(
                        '<lord-icon src="https://cdn.lordicon.com/dpinvufc.json" trigger="loop" colors="primary:#4bb543,secondary:#4bb543" style="width:50px;"> </lord-icon>'
                    );
                    $(".error").text('');
                },
                success: function(result) {
                    if (result.code == 200) {
                        swal(result.message, ' ', 'success');
                        setTimeout(() => {
                            window.location.reload();
                        }, 2000)
                    } else {
                        if (result.code == 401) {
                            $.each(result.message, function(prefix, val) {
                                $('#' + prefix + '_error').text(val[0]);
                            });
                        }
                    }
                    $(".hstackloader").text('Submit');
                },
                error: function(show) {
                    $.each(show.responseJSON.errors, function(prefix, val) {
                        $('#' + prefix + '_error').text('Required');
                    });
                    $(".hstackloader").text('Submit');
                },
                complete: function() {
                    $(".hstack").css('display', 'flex');
                    $(".hstackloader").text('');
                },
            })
        }
    });
    $(document).on('submit', '#addauction', function(ev) {
        $('.error').html('');
        ev.preventDefault(); // Prevent browers default submit.
        var formData = new FormData(this);
        var error = false;
        _url = $(this).attr('action');
        if (error == false) {
            $.ajax({
                url: _url,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: 'post',
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $(".hstackloader").html(
                        '<lord-icon src="https://cdn.lordicon.com/dpinvufc.json" trigger="loop" colors="primary:#4bb543,secondary:#4bb543" style="width:50px;"> </lord-icon>'
                    );
                    $(".error").text('');
                },
                success: function(result) {
                    if (result.code == 200) {
                        swal(result.message, ' ', 'success');
                        setTimeout(() => {
                            window.location.href =window.location.href;
                        }, 2000)
                    } else {
                        if (result.code == 400) {
                            swal(result.message, ' ', 'error');
                        }
                    }
                    $(".hstackloader").text('Submit');
                },
                error: function(show) {
                    $.each(show.responseJSON.errors, function(prefix, val) {
                        $('#' + prefix + '_error').text('Required');
                    });
                    $(".hstackloader").text('Submit');
                },
                complete: function() {
                    $(".hstack").css('display', 'flex');
                    $(".hstackloader").text('');
                },
            })
        }
    });



    function calculateancher(value, tp) {
        if (value == '' || value == 0) {
            $('#ancherAmount').val('');
            $('#anchervalue').html('');

        } else {

            if (value.length < 3) {
                $('#anchervalue').html('✔ correct');
                tpamount = parseFloat(tp);
                ancher = parseFloat(value);
                if (ancher > 100) {
                    $('#anchervalue').html('❌ Maximum percentage can be 100 ');
                }
                $('#ancherAmount').val(tpamount * value / 100);

            } else {
                $('#anchervalue').html('❌ Maximum percentage can be 100 ');
                $('#ancherAmount').val('');

            }
        }


    }

   



    
</script>
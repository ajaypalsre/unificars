@extends('admin.layout')

@section('content')

<!-- start page title -->
<div id="demo"></div>
<div class="row">
    <div class="col-12">


        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Set Auction Details</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Auction</a></li>
                    <li class="breadcrumb-item active">Set Auction Details </li>
                </ol>
            </div>

        </div>
    </div>
</div>
<!-- end page title -->
 @if(getlogindetail('role') == 'admin' || getlogindetail('role')=='Price Discovery' || getlogindetail('role') == 'subadmin')

<div class="card">
    <div class="card-header">
        <ul class="nav nav-tabs-custom card-header-tabs border-bottom-0" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#addproduct-general-info" role="tab">
                    Set Auction Details
                </a>
            </li>
        </ul>
    </div>
    <!-- end card header -->
    <div class="card-body">
        <form id="addanchoramount" method="post" action="{{url('admin/leads/anchor-info')}}" enctype="multipart/form-data">
            @csrf()

            <div class="tab-content">
                <input type="hidden" value={{$lead_id}} name="lead_id">
            </div>

            <div class="tab-pane active" id="addproduct-general-info" role="tabpanel">
                <div class="row">
                    <div class="col-lg-3">
                        <div class="mb-3">
                            <label class="form-label" for="manufacturer-name-input">TP Amount</label>
                            <input type="text" class="form-control" id="manufacturer-name-input" value="{{$report[0]->pd_tcp ?? 0}}" readonly placeholder="Enter TP Amount">
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="mb-3">
                            <label class="form-label" for="manufacturer-name-input">FMV Breaker</label>
                            <input type="text" class="form-control" name="fmv_amount" value="{{fmvamount($report[0]->pd_tcp,30)}}" id="manufacturer-name-input" placeholder="Enter FMV Breaker" readonly>
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="mb-3">
                            <label class="form-label" for="manufacturer-brand-input">Set Anchor percentage</label>
                            <input type="number" class="form-control" id="manufacturer-brand-input" value="{{$auction->ancherpercentage ?? ''}}" onkeyup="calculateancher(this.value,'{{$report[0]->pd_tcp ?? 0}}')" placeholder="Set Ancher percentage" name="ancherpercentage">
                            <div id="ancherpercentage_error" class="text-danger error"></div>
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="mb-3">
                            <label class="form-label" for="manufacturer-brand-input">Anchor Amount</label>
                            <input type="text" class="form-control" id="ancherAmount" name="ancheramount" value="{{$auction->ancheramount ?? ''}}" placeholder="Enter Anchor Amount">
                            <div id="ancheramount_error" class="text-danger error"></div>

                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="m-3 text-center ">
                            <input type="submit" class="btn btn-success" value="submit">
                        </div>
                    </div>
                </div>
                <!-- end row -->

            </div>
            <!-- end tab-pane -->

    </div>
    </form>
    <!-- end tab content -->
</div>

<!-- end card body -->
</div>
<!-- end card -->
@if(!empty($auction->ancherpercentage) )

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
                                                    <img src="{{asset('unifi_logo/1.png')}}" style="width:200px;" alt="" class="avatar-sm" />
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
                                <div class="col-md-auto mt-md-0 mt-4">
                                    <div class="hstack gap-1 flex-wrap">
                                        <a class="dropdown-item" href="{{url('admin/inspections/report/'.$report[0]->lead_id)}}"><i class="ri-eye-fill align-bottom me-2 text-muted"></i> View</a>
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
        <form id="addauction" method="post" action="{{url('admin/leads/set-auction-info')}}" enctype="multipart/form-data">
            @csrf()
            <div class="tab-content">
                <input type="hidden" value={{$lead_id}} name="lead_id">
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
                                <div class="col-lg-3">
                                    <div class="mb-2">
                                        <label class="form-label" for="manufacturer-name-input">Start Date</label>

                                        <input type="date" class="form-control" id="manufacturer-name-input" value="{{$auction->start_date ?? date('Y-m-d')}}" min={{date('Y-m-d')}} name="start_date" placeholder="Enter Start Price">
                                        <div id="start_date_error" class="text-danger error"></div>

                                    </div>
                                </div>
                                <div class="col-lg-3">

                                    <div class="mb-2">
                                        <label class="form-label" for="manufacturer-name-input">Start Time</label>

                                        <input type="time" onchange="onTimeChange()" class="form-control" value="{{$auction->start_time ?? ''}}" id="timeInput" name="start_time" placeholder="Enter Start Price">
                                        <div id="start_time_error" class="text-danger error"></div>
                                        <div id="showexacttime"></div>

                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="mb-3">
                                        <label class="form-label" for="manufacturer-name-input">End Time</label>
                                        <input type="time" class="form-control" onchange="onTimeChange1()" value="{{$auction->end_time ?? ''}}" id="end_time" name="end_time" placeholder="Enter End Price">
                                        <div id="end_time_error" class="text-danger error"></div>
                                        <div id="showexacttime1"></div>

                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="mb-3">
                                        <label class="form-label" for="manufacturer-brand-input">Step Price</label>
                                        <input type="number" class="form-control" value="{{$auction->step_price ?? ''}}" id="manufacturer-brand-input" name="step_price" placeholder="Set Ancher percentage">
                                        <div id="step_price_error" class="text-danger error"></div>

                                    </div>
                                </div>


                            </div>
                            @if(!empty($auction->step_price))

                            <div class="row mt-4 p-3">
                                <p class="text-success" id="changestatus">Time Remaining to start auction</p>
                                <div class="showstatus row">
                                <div class="col-lg-3 col-sm-6">
                                    <div class="p-2 border border-dashed rounded text-center">
                                        <div>
                                            <p class="text-muted fw-medium mb-1">Days :</p>
                                            <h5 class="fs-17 text-success mb-0" id="showdays"><i class="mdi mdi-ethereum me-1"></i> 83.06 ETH
                                            </h5>
                                        </div>
                                    </div>
                                </div>
                                <!-- end col -->
                                <div class="col-lg-3 col-sm-6">
                                    <div class="p-2 border border-dashed rounded text-center">
                                        <div>
                                            <p class="text-muted fw-medium mb-1">Hours</p>
                                            <h5 class="fs-17 mb-0  text-success " id="showhours"></h5>
                                        </div>
                                    </div>
                                </div>
                                <!-- end col -->
                                <div class="col-lg-3 col-sm-6">
                                    <div class="p-2 border border-dashed rounded text-center">
                                        <div>
                                            <p class="text-muted fw-medium mb-1">Minutes</p>
                                            <h5 class="fs-17 mb-0  text-success " id="showminutes"></h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-6">
                                    <div class="p-2 border border-dashed rounded text-center">
                                        <div>
                                            <p class="text-muted fw-medium mb-1">Second</p>
                                            <h5 class="fs-17 mb-0  text-success " id="showseconds"></h5>
                                        </div>
                                    </div>
                                </div>
                                <!-- end col -->

                                </div>
                              

                            </div>
                            @endif()

                        </div>

                    </div>
                    <!--end card-->
                </div>

            </div>
        </form>
        <!--end row-->



    </div><!-- container-fluid -->
</div><!-- End Page-content -->
@endif()

<!--end card-->
@endif()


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

    // var inputEle = document.getElementById('start_time');

    // var inputEle = document.getElementById('timeInput');


    function onTimeChange() {
        var timeSplit = $('#timeInput').val().split(':'),

            hours,
            minutes,
            meridian;
        hours = timeSplit[0];
        minutes = timeSplit[1];
        if (hours > 12) {
            meridian = 'PM';
            hours -= 12;
        } else if (hours < 12) {
            meridian = 'AM';
            if (hours == 0) {
                hours = 12;
            }
        } else {
            meridian = 'PM';
        }
        $('#showexacttime').html(hours + ':' + minutes + ' ' + meridian);
    }

    function onTimeChange1() {
        var timeSplit = $('#end_time').val().split(':'),

            hours,
            minutes,
            meridian;
        hours = timeSplit[0];
        minutes = timeSplit[1];
        if (hours > 12) {
            meridian = 'PM';
            hours -= 12;
        } else if (hours < 12) {
            meridian = 'AM';
            if (hours == 0) {
                hours = 12;
            }
        } else {
            meridian = 'PM';
        }
        $('#showexacttime1').html(hours + ':' + minutes + ' ' + meridian);
    }



    // Set the date we're counting down to

    var countDownDate = new Date("{{date('M d,Y',strtotime($auction->start_date ?? '')) }} {{$auction->start_time  ?? ''}}").getTime();

    // Update the count down every 1 second
    var x = setInterval(function() {

        // Get today's date and time
        var now = new Date().getTime();

        // Find the distance between now and the count down date
        var distance = countDownDate - now;
        // console.log(distance);

        // Time calculations for days, hours, minutes and seconds
        var days = Math.floor(distance / (1000 * 60 * 60 * 24));
        var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        var seconds = Math.floor((distance % (1000 * 60)) / 1000);

        // Display the result in the element with id="demo"
        $('#showdays').html(days + " d");
        $('#showhours').html(hours + " h");
        $('#showminutes').html(minutes + " m");
        $('#showseconds').html(seconds + " s");
        // document.getElementById("demo").innerHTML = days + "d " + hours + "h " +
        //     minutes + "m " + seconds + "s ";

        // If the count down is finished, write some text
        if (distance < 0) {
            $('#changestatus').html('Auction Started');
            $('#showdays').html(0+ " d");
            $('#showhours').html(0 + " h");
            $('#showminutes').html(0 + " m");
            $('#showseconds').html(0 + " s");
            clearInterval(x);
            document.getElementById("demo").innerHTML = "EXPIRED";
            // auction start senario
    var auctionstarted = new Date("{{date('M d,Y',strtotime($auction->start_date ?? '')) }} {{$auction->end_time  ?? ''}}").getTime();
    console.log(auctionstarted);

    // Update the count down every 1 second
    var y = setInterval(function() {

        // Get today's date and time
        var endtime = new Date().getTime();

        

        // Find the distance between now and the count down date
        var started = auctionstarted- endtime;
        // console.log(started);

        // Time calculations for days, hours, minutes and seconds
        var dayss = Math.floor(started / (1000 * 60 * 60 * 24));
        var hourss = Math.floor((started % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        var minutess = Math.floor((started % (1000 * 60 * 60)) / (1000 * 60));
        var secondss = Math.floor((started % (1000 * 60)) / 1000);

        // Display the result in the element with id="demo"
        $('#showdays').html(dayss + " d");
        $('#showhours').html(hourss + " h");
        $('#showminutes').html(minutess + " m");
        $('#showseconds').html(secondss + " s");
        console.log(dayss + "d " + hourss + "h " + minutess + "m " + secondss + "s ");

        // If the count down is finished, write some text
        if (started < 0) {
            $('#changestatus').html('Auction Expired');
            $('.showstatus').html("<h3 style='color:red;'>Auction Stop</h3>");
            // $('#showdays').html(0+ " d");
            // $('#showhours').html(0 + " h");
            // $('#showminutes').html(0 + " m");
            // $('#showseconds').html(0 + " s");
            clearInterval(y);
            document.getElementById("demo").innerHTML = "EXPIRED";
        }
    }, 1000);








        }
    }, 1000);




    
</script>
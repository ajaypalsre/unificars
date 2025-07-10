@extends('admin.layout')
@section('content')
@section('leads','active')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<!-- Google Maps JavaScript library -->
<script src="https://maps.googleapis.com/maps/api/js?v=3.exp&libraries=places&key=AIzaSyAb4PL9D7OVTV_cgOvM-OxJvtrifGAq6OE"></script>
<script src="https://code.jquery.com/jquery-3.6.3.js" integrity="sha256-nQLuAZGRRcILA+6dMBOvcRh5Pe310sBpanc6+QBmyVM=" crossorigin="anonymous"></script>
<script>
    $(window).on('load', function() {
        getLocation();



    });
</script>


<style>
    .nav-pills .nav-link {
        border: 1px solid black;
    }

    .choices__list--dropdown .choices__item--selectable {
        padding-right: 0px
    }
</style>
<script type="text/javascript">
    function showLocation(position) {
        console.log(position.coords.latitude);
        console.log(position.coords.longitude);
        var latitude = position.coords.latitude;
        var longitude = position.coords.longitude;
        var latlongvalue = position.coords.latitude + "," + position.coords.longitude;
        getAddress(latitude, longitude);
        // var img_url = "https://maps.googleapis.com/maps/api/staticmap?center=" + latlongvalue + "&amp;zoom=14&amp;size=400x300&amp;key=AIzaSyAa8HeLH2lQMbPeOiMlM9D1VxZ7pbGQq8o";
        // document.getElementById("mapholder").innerHTML = "<img src='" + img_url + "'>";
    }

    function errorHandler(err) {
        if (err.code == 1) {
            alert("Error: Access is denied!");
        } else if (err.code == 2) {
            alert("Error: Position is unavailable!");
        }
    }

    function getLocation() {
        if (navigator.geolocation) {
            // timeout at 60000 milliseconds (60 seconds)
            var options = {
                timeout: 60000
            };
            navigator.geolocation.getCurrentPosition(showLocation, errorHandler, options);
        } else {
            alert("Sorry, browser does not support geolocation!");
        }
    }

    function getAddress(latitude, longitude) {
        latlng = new google.maps.LatLng(latitude, longitude); // New York, US


        new google.maps.Geocoder().geocode({
            'latLng': latlng
        }, function(results, status) {
            if (status == google.maps.GeocoderStatus.OK) {
                $.ajax({
                    url: "{{url('admin/updategoogleaddress')}}",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    type: 'post',
                    data: {
                        address: results[1].formatted_address,
                        lead_id: $('#googlemapid').val()
                    },
                    cache: false,

                    success: function(result) {

                    },
                })

            } else {
                getLocation();

            }
        });

    };
</script>



<meta name="csrf-token" content="{{ csrf_token() }}" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0"> Inspection against {{ $leadId}}</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Inspection</a></li>
                    <li class="breadcrumb-item active">Inspection</li>
                </ol>
            </div>
        </div>
    </div>
</div>
<!-- end page title -->
<form method="post" action="{{url('admin/inspections/assigntora')}}" novalidate id="inspectdetailsra" enctype="multipart/form-data" autocomplete="off">

    <div class="row">
        <div class="col-md-9">
            <div class="page-title-box bg-success d-sm-flex align-items-center justify-content-between m-0">
                <h4 class="mb-sm-0 text-white"> Assign This lead to RA's</h4>
                <div class="page-title-right">
                    <select class="form-control w-100" name="raid">
                        <option value="">Select RA</option>

                        @if(!empty($roles))
                        @foreach($roles as $newlisting)
                        <option value="{{$newlisting->id}}"  @if(!empty($item)) @if($item->raid == $newlisting->id) {{ 'selected' }} @endif @endif> {{$newlisting->name ?? ''}}</option>
                        @endforeach()
                        @endif()



                    </select>
                   <b> <span class="text-danger" id="raid_error"></span></b>
                </div>
                <input type='hidden' name="lead_id" id="googlemapid" value="{{ $leadId }}">

            </div>
        </div>
        <div class="col-md-3 d-flex justify-content-end">
            <input type="submit" class="btn btn-primary w-100" value="Submit">

        </div>
    </div>


</form>

@php

$requirement = array('Registration and fitness','Bumper', 'Bonnet/Hood', 'Roof', 'Fender', 'Door', 'Quarter Panel', 'Pillar', 'Running Border', 'Dicky Door / Boot Door', 'Boot Floor', 'Apron', 'Firewall', 'Cowl Top', 'Lower Cross Member', 'Upper Cross Member(Bonnet Patti)', 'Head Light Support', 'Radiator Support', 'Front Show', 'Windshield', 'ORVM - Manual / Electrical', 'Light', 'Alloy Wheel', 'Tyres', 'Electricals + Interior', 'Engine + Transmission' ,'Engine Video', 'Steering/Suspension + Brakes', 'Air Conditioning' ,'Car Document','other Info','Final Commitment','Final');

@endphp
<!--$requirement = array('Fender', 'Door', 'Quarter Panel', 'Dicky Door / Boot Door', 'Windshield', 'Bumper', 'Light');-->


<div class="accordion lefticon-accordion custom-accordionwithicon accordion-border-box" id="accordionlefticon">

    @if(!empty($requirement))
    @foreach($requirement as $key => $value)

    <div class="accordion-item">
        <h2 class="accordion-header" id="accordionlefticonExample{{$key + 1}}">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#accor_lefticonExamplecollapse{{$key + 1}}" aria-expanded="true" aria-controls="accor_lefticonExamplecollapse{{$key + 1}}">
                {{$value}}
            </button>
        </h2>
        <div id="accor_lefticonExamplecollapse{{$key + 1}}" class="accordion-collapse collapse show" aria-labelledby="accordionlefticonExample{{$key + 1}}" data-bs-parent="#accordionlefticon">
            <div class="accordion-body">
                <form method="post" action="{{url('admin/inspections/review2')}}" novalidate id="inspectdetails" enctype="multipart/form-data" autocomplete="off">
                    @csrf()
                    <h5> {{($value=='Car Document' ? 'Important Document' : $value)}}</h5>

                    <input type="hidden" name="inspect_by" value="{{ getlogindetail('id') }}">
                    <input type='hidden' name="img_title" value="{{ $value }}">
                    <input type='hidden' name="lead_id" id="googlemapid" value="{{ $leadId }}">
                    <input type='hidden' name="key_id" value="{{ $key + 1 }}">
                    <input type='hidden' name="formvalidation" value="{{ Str::slug($value)}}">

                    @include('admin/inspection/innerdetails/'.Str::slug($value))

                    <div class="text-center m-5">
                        <button type="submit" id="hstackloader_{{$key}}" class="btn btn-primary hstackloader ">Submit </button>
                        <span id="success_{{$key + 1}}" style='color:green'></span>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @endforeach
    @endif
</div>

<!--
<form method="post" action="{{url('admin/inspections/image-upload2')}}" id="inspectdetailsImages" enctype="multipart/form-data">
    @csrf()
    <input type="hidden" name="lead_id" value="{{$leadId}}">
    <div class="col-md-12 mt-3">
        <div class="card">
            <table class="table table-bordered table-prescription">
                <thead>
                    <tr>
                        <th>Standard  images</th>
                        <th></th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="prescription-row">
                        <td>
                            <label>Select</label>
                            <select class="form-control" required name="title[]">
                                <option value=""> Select</option>
                                <option value="Tyres">Tyres </option>
                                <option value="Main Images">Main Images </option>
                                <option value="Dickey, Bonnet Append"> Dickey/Bonnet Append</option>
                                <option value="Interior">Interior</option>
                                <option value="Vinplate"> Vinplate</option>
                                <option value="Silencer ">Silencer</option>
                                <option value="Bumper ">Bumper</option>
                                <option value="Fender ">Fender</option>
                                <option value="Door ">Door</option>
                                <option value="Quater Pennel ">Quater Pennel</option>
                                <option value="Running Board ">Running Board</option>
                                <option value="Dicky Door ">Dicky Door</option>
                                <option value="Bonnet ">Bonnet</option>
                                <option value="Taillight ">Taillight</option>
                                <option value="Headlight ">Headlight</option>
                                <option value="Boot Floor ">Boot Floor</option>
                                <option value="Front Windshield/ Rear Window ">Front Windshield/ Rear Windshield</option>
                                <option value="A Pillers ">A Pillers</option>
                                <option value="B Pillers ">B Pillers</option>
                                <option value="C Pillers ">C Pillers</option>
                                <option value="Engine Oil Oipstic ">Engine Oil Oipstic</option>
                            </select>
                        </td>
                        <td>
                            <label>Choose Image</label>
                            <input type="file" class="form-control my-image-field" placeholder="Step Name" name="image[]" accept="image/*">
                        </td>
                        <td><a class="delete-row btn-danger  btn-sm" style="cursor: pointer; margin:20px 0px 0px 10px;"><i class="fa fa-trash"></i> </a></td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td><a class="add-new btn-sm btn-success" style="cursor: pointer;">+ Add </a></td>
                    </tr>
                </tfoot>
            </table>
            <div class="row p-3">
                <div class="col-md-10"></div>
                <div class=" col-md-2 ">
                    <div class="hstackloader"></div>
                    <div class="hstack gap-2 justify-content-end">
                        <button type="submit" class="btn btn-success">Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form> -->
@include('admin.deactivate')


<script>
    //  add modal
    $(document).on('submit', '#inspectdetails', function(ev) {
        $('.error').html('');
        ev.preventDefault(); // Prevent browers default submit.
        const activesubmitbutton = $(document.activeElement).attr('id');
        $("#" + activesubmitbutton).html(
            '<lord-icon src="https://cdn.lordicon.com/dpinvufc.json" trigger="loop" colors="primary:#4bb543,secondary:#4bb543" style="width:50px;"> </lord-icon>'
        );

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
                success: function(result) {
                    if (result.code == 200) {
                        $("#" + activesubmitbutton).html(
                            'Submit'
                        );
                        $("#success_" + result.key_id).html(result.message)
                    } else {
                        $("#" + activesubmitbutton).html(
                            'Submit'
                        );
                        $.each(result.message, function(prefix, val) {
                            $('#' + prefix + '_error').text(val[0]);
                        });
                    }
                },
            })
        }
    })


     //  assignto  ra
     $(document).on('submit', '#inspectdetailsra', function(ev) {
        $('.error').html('');
        ev.preventDefault(); // Prevent browers default submit.
        const activesubmitbutton = $(document.activeElement).attr('id');
        $("#" + activesubmitbutton).html(
            '<lord-icon src="https://cdn.lordicon.com/dpinvufc.json" trigger="loop" colors="primary:#4bb543,secondary:#4bb543" style="width:50px;"> </lord-icon>'
        );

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
                success: function(result) {
                    if (result.code == 200) {
                        swal(result.message, ' ', 'success');

                    } else {
                        $("#" + activesubmitbutton).html(
                            'Submit'
                        );
                        $.each(result.message, function(prefix, val) {
                            $('#' + prefix + '_error').text(val[0]);
                        });
                    }
                },
            })
        }
    })


    $('.add-new').click(function() {
        var formTemplate = $('.prescription-row').first().html();
        var newForm = "<tr class='prescription-row'>" + formTemplate + "</tr>";
        $('table.table-prescription > tbody').append(newForm);
    });
    $('body').on('click', '.delete-row', function() {
        if ($('table').find('.prescription-row').length > 1) {
            $(this).parents('.prescription-row').remove();
        } else {
            var formTemplate = $('.prescription-row').first().html();
            var newForm = "<tr class='prescription-row'>" + formTemplate + "</tr>";
            $(this).parents('.prescription-row').remove();
            $('table.table-prescription > tbody').append(newForm);
        }
    });

    $('.add-new-labTest').click(function() {
        var formTemplate = $('.labTest-row').first().html();
        var newForm = "<tr class='labTest-row'>" + formTemplate + "</tr>";
        $('table.table-labTest > tbody').append(newForm);
    });
    $('body').on('click', '.delete-labTest-row', function() {
        if ($('table').find('.labTest-row').length > 1) {
            $(this).parents('.labTest-row').remove();
        } else {
            var formTemplate = $('.labTest-row').first().html();
            var newForm = "<tr class='labTest-row'>" + formTemplate + "</tr>";
            $(this).parents('.labTest-row').remove();
            $('table.table-labTest > tbody').append(newForm);
        }
    });



    $(document).on('submit', '#inspectdetailsImages', function(ev) {
        $('.error').html('');
        ev.preventDefault(); // Prevent browers default submit.
        var formData = new FormData(this);
        var error = false;
        var _url = $(this).attr('action');
        if (error == false) {
            $.ajax({
                url: _url,
                type: 'post',
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $(".hstackloader").html(
                        '<lord-icon src="https://cdn.lordicon.com/dpinvufc.json" trigger="loop" colors="primary:#4bb543,secondary:#4bb543" style="width:50px;"> </lord-icon>'
                    );
                    $(".hstack").css('display', 'none');
                    $(".error").text('');
                },
                success: function(result) {
                    if (result.code == 200) {
                        swal(result.message, ' ', 'success');
                        setTimeout(() => {
                            window.location.href = "{{url('admin/inspections/pending')}}";
                        }, 2000)();
                    } else {
                        $.each(result.message, function(prefix, val) {
                            $('#' + prefix + '_error').text(val[0]);
                        });
                    }
                },
                error: function(show) {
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

<script>
    const compressImage = async (file, {
        quality = 1,
        type = file.type
    }) => {
        // Get as image data
        const imageBitmap = await createImageBitmap(file);

        // Draw to canvas
        const canvas = document.createElement('canvas');
        canvas.width = imageBitmap.width;
        canvas.height = imageBitmap.height;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(imageBitmap, 0, 0);

        // Turn into Blob
        const blob = await new Promise((resolve) =>
            canvas.toBlob(resolve, type, quality)
        );

        // Turn Blob into File
        return new File([blob], file.name, {
            type: blob.type,
        });
    };

    // Get the selected file from the file input
    const inputs = document.querySelectorAll('.my-image-field');

    inputs.forEach(function(input) {
        input.addEventListener('change', async (e) => {

            // Get the files
            const {
                files
            } = e.target;

            // No files selected
            if (!files.length) return;

            // We'll store the files in this data transfer object
            const dataTransfer = new DataTransfer();

            // For every file in the files list
            for (const file of files) {
                // We don't have to compress files that aren't images
                if (!file.type.startsWith('image')) {
                    // Ignore this file, but do add it to our result
                    dataTransfer.items.add(file);
                    continue;
                }

                // We compress the file by 50%
                const compressedFile = await compressImage(file, {
                    quality: 0.5,
                    type: 'image/jpeg',
                });

                // Save back the compressed file instead of the original file
                dataTransfer.items.add(compressedFile);
            }

            // Set value of the file input to our new files list
            e.target.files = dataTransfer.files;
        });
    });
</script>
@endsection()
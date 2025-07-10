@extends('admin.layout')
@section('users','active')

@section('content')

<style>
    .gallery img,
    .gallery1 img,
    .gallery2 img {
        max-height: 111px;
        max-width: 120px;
        margin: 10px;
    }
</style>
<meta name="csrf-token" content="{{ csrf_token() }}" />

<!-- start page title -->

<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Sent to Website</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Sent to Website</a></li>
                    <li class="breadcrumb-item active">Upload Images</li>
                </ol>
            </div>

        </div>
    </div>
</div>
<!-- end page title -->

<div class="row" style="display:flex; justify-content:flex-end; ">
    <div class="col-md-2 mb-3" style="background-color:#c0c32c9c;"> 
        <input type="checkbox" name="markassold"  {{ ($lead->status=='sold') ? 'checked' :'' }} onclick="markassold('{{$lead->id ?? 0 }}' ,' {{ ($lead->status=='sold') ? '0' :'1' }}')" name="largerCheckbox" style=" width: 20px;
            height: 20px;">
        <label class="form-check-label" for="flexCheckDefault" style="margin-top:10px;font-size:1rem;">
            <span class="text-dark">Mark Sold</span>
        </label>
    </div>
</div>

<div class="card">
    <div class="row">
        <div class="col-md-3">
            <div id="list-example" class="list-group">
                <a class="list-group-item list-group-item-action" href="#demographics">{{$lead->unique_id ?? ''}}</a>

            </div>
        </div>
        <div class="col-md-9" style="padding: 5px 20px 0px 5px;">
            <div data-bs-spy="scroll" data-bs-target="#list-example" data-bs-offset="0" class="scrollspy-example mt-0">
                <div class="text-muted">
                    <form method="post" action="{{route('website.store')}}" id="adddealer" enctype="multipart/form-data">
                        @csrf()
                        @method('post')

                        <div id="demographics" class="mb-3">
                            <div class="accordion custom-accordionwithicon" id="accordionWithicon">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="accordionwithiconExample1">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#accor_iconExamplecollapse1" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">
                                            <i class="ri-global-line"></i> Details
                                        </button>
                                    </h2>
                                    <div id="accor_iconExamplecollapse1" class="accordion-collapse collapse show" aria-labelledby="accordionwithiconExample1" data-bs-parent="#accordionWithicon">
                                        <div class="accordion-body">

                                            <input type="hidden" name="lead_id" value="{{$lead->id}}">

                                            <div class="row">

                                                <div class="col-md-6 mb-3">
                                                    <label> Amount</label>
                                                    <input type="text" class="form-control" name="amount" placeholder="Enter Amount" required>
                                                    <span id="amount_error" class="error"></span>

                                                </div>



                                                <div class="col-md-6 mb-3">
                                                    <label> Front Main Image</label>
                                                    <input type="file" class="form-control" name="frontimage" accept="image/png, image/gif, image/jpeg" id="gallery-photo-add2" />
                                                    <span id="frontimage_error" class="error"></span>
                                                    <div class="gallery2"></div>

                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label>Interior Image</label>
                                                    <input type="file" name="interior[]" class="form-control" multiple id="gallery-photo-add" accept="image/png, image/gif, image/jpeg" />
                                                    <div class="gallery"></div>


                                                    <span id="interior_error" class="error"></span>

                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label>Exterior Image</label>
                                                    <input type="file" name="exterior[]" class="form-control" multiple id="gallery-photo-add1" accept="image/png, image/gif, image/jpeg" />
                                                    <div class="gallery1"></div>

                                                    <span id="exterior_error" class="error"></span>

                                                </div>


                                            </div>
                                            <input type="submit" value="submit" class="btn btn-primary">
                                        </div>
                                    </div>
                                </div>
                            </div>





                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <div class="row g-2">
                    <div class="col-sm-4">
                        <h5 class="card-title mb-0">All Images</h5>
                    </div>
                    <div class="col-sm-4">
                        <h5 class="card-title mb-0">UNIFICARS PRICE : {{!empty($lead->website_price) ? IND_money_format((int)$lead->website_price) : ''}}</h5>
                    </div>
                    <div class="col-sm-4">
                        <h1>{{$lead->unique_id ?? ''}}</h1>
                    </div>


                </div>
            </div>
            <div class="card-body">
                <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th data-ordering="false">S.no.</th>
                            <th data-ordering="false">Title</th>
                            <th data-ordering="false">Image</th>
                            <th data-ordering="false">Created At</th>
                            <th data-ordering="false">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($uploadedinfo as $list)
                        <tr>
                            <td>{{$loop->index+1}}</td>
                            <td>{{$list->title}}</td>
                            <td>
                                @php if(!empty($list->image)) { @endphp
                                <a href="{{asset('uploads/website/'.$list->image)}}" target="_blank">
                                    <img src="{{asset('uploads/website/'.$list->image)}}" style="width: 100px;">
                                </a>
                                @php } @endphp

                            </td>
                            <td>{{$list->created_at}}</td>




                            <td>

                                <div class="dropdown d-inline-block">
                                    <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="ri-more-fill align-middle"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item" data-bs-target="#deletepopup" data-bs-toggle="modal" onclick="deletepopup({{ $list->id }},'websites','delete')" href="javascript:void(0);">
                                                <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Delete
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @endforeach()

                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!--end col-->
</div>


@include('admin.deactivate')


<script>
    $(function() {
        // Multiple images preview in browser
        var imagesPreview = function(input, placeToInsertImagePreview) {

            if (input.files) {
                var filesAmount = input.files.length;

                for (i = 0; i < filesAmount; i++) {
                    var reader = new FileReader();

                    reader.onload = function(event) {
                        $($.parseHTML('<img>')).attr('src', event.target.result).appendTo(placeToInsertImagePreview);


                    }

                    reader.readAsDataURL(input.files[i]);
                }
            }

        };


        $('#gallery-photo-add').on('change', function() {
            imagesPreview(this, 'div.gallery');
        });
        $('#gallery-photo-add1').on('change', function() {
            imagesPreview(this, 'div.gallery1');
        });
        $('#gallery-photo-add2').on('change', function() {
            imagesPreview(this, 'div.gallery2');
        });
    });
    //  add modal
    $(document).on('submit', '#adddealer', function(ev) {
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
                beforeSend: function() {
                    $(".hstackloader").html('<lord-icon src="https://cdn.lordicon.com/dpinvufc.json" trigger="loop" colors="primary:#4bb543,secondary:#4bb543" style="width:50px;"> </lord-icon>');
                    $(".error").text('');
                },
                success: function(result) {
                    if (result.code == 200) {
                        $(".hstackloader").html('');
                        swal(result.message, ' ', 'success');
                        setTimeout(function() {
                            window.location.href = window.location.href;

                        }, 2000);

                    } else {
                        swal(result.message, ' ', 'error');

                    }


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
    function markassold(leadid,value) {
        $.ajax({
            url: "{{url('admin/markassold')}}",
            type: 'post',
            data: {leadid:leadid,value :value},
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },

            success: function(result) {
                if (result.code == 200) {
                    // $(".hstackloader").html('');
                    swal(result.msg, ' ', 'success');

                } else {
                    swal(result.message, ' ', 'error');

                }


            },

        })

    }
</script>

@endsection()
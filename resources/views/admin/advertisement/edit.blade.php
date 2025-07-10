@extends('admin.layout')
@section('content')
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Edit Enquiries</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Edit Enquiries</a></li>
                    <li class="breadcrumb-item active">Edit Enquiries</li>
                </ol>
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
                        <h5 class="card-title mb-0">Edit Enquiries</h5>
                    </div>
                    
                </div>
            </div>
            <div class="card-body">
                <form method="post" action="{{url('admin/advertisement/buy/update')}}" id="editdealer" enctype="multipart/form-data">
                    @csrf()
                    <div  class="mb-3">
                        <div class="accordion custom-accordionwithicon" id="accordionWithicon">
                            <div class="accordion-item">
                                {{-- <h2 class="accordion-header" id="accordionwithiconExample1">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#personal" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">
                                        <i class="ri-global-line"></i> Dealer Personal Information
                                    </button>
                                </h2> --}}
                                <div id="personal" class="accordion-collapse collapse show" aria-labelledby="accordionwithiconExample1" data-bs-parent="#accordionWithicon">
                                    <div class="accordion-body">
                                        <div class="row">
                                            <div class="col-md-3 mb-3">
                                                <label>Lead UNC</label>
                                                <input type="hidden" class="form-control" name="editid" value="{{$buyedit->id}}" placeholder="Enter Lead UNC">
                                                <input type="text" class="form-control" name="unique_id" value="{{$buyedit->unique_id}}" placeholder="Enter Lead UNC" disabled>
                                                <span id="unique_id_error" class="error"></span>
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label>Name </label>
                                                <input type="text" class="form-control" value="{{$buyedit->name}}" name="name" placeholder="Enter Name">
                                                <span id="name_error" class="error"></span>
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label>Phone</label>
                                                <input oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" type="number" value="{{$buyedit->phone}}" maxlength="10" class="form-control" name="phone" placeholder="Enter Mobile Number">
                                                <span id="phone_error" class="error"></span>
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label>E-mail </label>
                                                <input type="text" class="form-control" value="{{$buyedit->email}}" name="email" placeholder="Enter E-mail Address">
                                                <span id="email_error" class="error"></span>
                                            </div>

                                            <div class="col-md-3 mb-3">
                                                <label>Brand</label>
                                                <input type="text" class="form-control" value="{{$buyedit->brand}}" name="permanent_address" placeholder="Enter Permanent Address" disabled>
                                                <span id="permanent_address_error" class="error"></span>
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label>Model</label>
                                                <input type="text" class="form-control" value="{{$buyedit->model}}" name="permanent_pincode" placeholder="Enter  Pincode" disabled>
                                                <span id="permanent_pincode_error" class="error"></span>
                                            </div>
                                            <div class="col-md-3 mb-3 " style="place-self: flex-end;">
                                                <div class="list-grid-nav gap-1">
                                                    <button class="btn btn-success" type="submit">Update</button>
                                                </div>
                                            </div>
                                            
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>
    <!--end col-->
</div>

<script>
    //  add modal
    $(document).on('submit', '#editdealer', function(ev) {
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
                        $('#adddealer')[0].reset();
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
</script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="{{ asset('admin/js/pages/datatables.init.js') }}"></script>
@endsection()
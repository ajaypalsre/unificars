@extends('admin.layout')

@section('content')

<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
<script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>

<style>
    .choices[data-type*=select-multiple] .choices__list--dropdown,
    .choices[data-type*=text] .choices__list--dropdown {
        padding: 20px;

    }
</style>

<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Register New Inspector</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Registeration</a></li>
                    <li class="breadcrumb-item active">Register New Inspector</li>
                </ol>
            </div>

        </div>
    </div>
</div>
<!-- end page title -->


<div class="card">
    <div class="row">
        <div class="col-md-3">
            <div id="list-example" class="list-group">
                <a class="list-group-item list-group-item-action" href="#demographics">Inspector Details </a>
                <!-- <a class="list-group-item list-group-item-action active" href="#address">Address Details</a>
                <a class="list-group-item list-group-item-action" href="#payer_selection">Payer Selection</a>
                <a class="list-group-item list-group-item-action" href="#payer">Payer Details</a>
                <a class="list-group-item list-group-item-action" href="#kin">Kin Details</a>
                <a class="list-group-item list-group-item-action" href="#other">Other Details</a>
                <a class="list-group-item list-group-item-action" href="#remarks">Remarks</a> -->
            </div>
        </div>
        <div class="col-md-9" style="padding: 5px 20px 0px 5px;">
            <div data-bs-spy="scroll" data-bs-target="#list-example" data-bs-offset="0" class="scrollspy-example mt-0">
                <div class="text-muted">
                    <form method="post" action="{{route('inspectors.store')}}" id="adddealer" enctype="multipart/form-data">
                        @csrf()
                        @method('post')

                        <div id="demographics" class="mb-3">
                            <div class="accordion custom-accordionwithicon" id="accordionWithicon">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="accordionwithiconExample1">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#accor_iconExamplecollapse1" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">
                                            <i class="ri-global-line"></i> Inspectors Details
                                        </button>
                                    </h2>
                                    <div id="accor_iconExamplecollapse1" class="accordion-collapse collapse show" aria-labelledby="accordionwithiconExample1" data-bs-parent="#accordionWithicon">
                                        <div class="accordion-body">

                                            <div class="row">

                                                <div class="col-md-6 mb-3">
                                                    <label> Genrate CE Code</label>
                                                    <input type="text" class="form-control" name="ce_code" placeholder="Enter CE code">
                                                    <span id="ce_code_error" class="error"></span>

                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label> Name</label>
                                                    <input type="text" class="form-control" name="name" placeholder="Enter First Name">
                                                    <span id="name_error" class="error"></span>

                                                </div>










                                                <!-- <div class="col-md-3 mb-3">
                                                    <label>Gender</label>
                                                    <select class="form-control" name="gender" required>
                                                        <option selected disabled value>Select Gender</option>
                                                        <option value="Male">Male</option>
                                                        <option value="Female">Female</option>
                                                        <option value="Other">Other</option>
                                                    </select>
                                                </div> -->

                                                <!-- <div class="col-md-3 mb-3">
                                                    <label>Marital Status</label>
                                                    <select class="form-control" name="marital_status" required>
                                                        <option value selected disabled>Marital Status</option>
                                                        <option value="Married">Married</option>
                                                        <option value="Unmarried">Unmarried</option>
                                                    </select>
                                                </div> -->

                                                <!-- <div class="col-md-3 mb-3">
                                                    <label>Mother's Name</label>
                                                    <input type="text" class="form-control" name="mother_name" required placeholder="Enter Mother's Name">
                                                </div>

                                                <div class="col-md-3 mb-3">
                                                    <label>Father's Name</label>
                                                    <input type="text" class="form-control" name="father_name" placeholder="Enter Father's Name" required>
                                                </div> -->

                                                <div class="col-md-6 mb-3">
                                                    <label>E-mail </label>
                                                    <input type="text" class="form-control" name="email" placeholder="Enter E-mail Address">
                                                    <span id="email_error" class="error"></span>

                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label>Password </label>
                                                    <input type="text" class="form-control" name="password" placeholder="Enter Password">
                                                    <span id="password_error" class="error"></span>

                                                </div>
                                                <div class="col-md-6">
                                                    <select id="choices-multiple-remove-button" name="assign_dealer[]" placeholder="Dealer" multiple>
                                                        @if(!empty($dealers ))
                                                        @foreach($dealers as $dealerslist)
                                                        <option value="{{$dealerslist->id}}" >  {{$dealerslist->code}}  </span>
                                                        @endforeach()
                                                        @endif()
                                                    </select>
                                                </div>




                                            </div>
                                            <div class="col-md-6 mt-3">

                                                <input type="submit" value="submit" class="btn btn-primary">
                                            </div>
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




<script>
    $(document).ready(function() {

        var multipleCancelButton = new Choices('#choices-multiple-remove-button', {
            removeItemButton: true,
            maxItemCount: 5,
            searchResultLimit: 5,
            renderChoiceLimit: 5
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
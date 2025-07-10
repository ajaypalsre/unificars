@extends('admin.layout')
@section('users','active')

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
            <h4 class="mb-sm-0"> User</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Update</a></li>
                    <li class="breadcrumb-item active">Update User</li>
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
                <a class="list-group-item list-group-item-action" href="#demographics">Update Details </a>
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
                    <form method="post" action="{{route('users.update',$users->id)}}" id="adddealer" enctype="multipart/form-data">
                        @csrf()
                        @method('patch')

                        <div id="demographics" class="mb-3">
                            <div class="accordion custom-accordionwithicon" id="accordionWithicon">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="accordionwithiconExample1">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#accor_iconExamplecollapse1" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">
                                            <i class="ri-global-line"></i> User Details
                                        </button>
                                    </h2>
                                    <div id="accor_iconExamplecollapse1" class="accordion-collapse collapse show" aria-labelledby="accordionwithiconExample1" data-bs-parent="#accordionWithicon">
                                        <div class="accordion-body">

                                            <div class="row">

                                                <div class="col-md-4 mb-3">
                                                    <label> Assign Role </label>
                                                    <select class="form-control" name="role">
                                                        <option value="">Select Role</option>
                                                        @foreach($roles as $roleslist)
                                                        <option value="{{Str::title($roleslist->name)}}" {{ (Str::title($roleslist->name) == $users->role)? 'selected' :'' }}>{{$roleslist->name}}</option>
                                                        @endforeach()
                                                    </select>
                                                    <span id="role_error" class="error"></span>


                                                </div>
                                                {{$roleslist->team_id}}
                                                <div class="col-md-4 mb-3">
                                                    <label> Assign Team</label>
                                                    <select class="form-control" name="team_id">
                                                        <option value="">Select Team</option>
                                                        @foreach($team as $teamlist)
                                                        <option value="{{$teamlist->id}}" {{($teamlist->id == $users->team_id) ? 'selected' :'' }}>{{$teamlist->name}}</option>
                                                        @endforeach()

                                                    </select>
                                                    <span id="team_id_error" class="error"></span>


                                                </div>

                                                <div class="col-md-4 mb-3">
                                                    <label> Name</label>
                                                    <input type="text" class="form-control" name="name" value="{{$users->name}}" placeholder="Enter  Name">
                                                    <span id="name_error" class="error"></span>

                                                </div>

                                                <div class="col-md-4 mb-3">
                                                    <label>E-mail </label>
                                                    <input type="text" class="form-control" name="email" value="{{$users->email}}" placeholder="Enter E-mail Address">
                                                    <span id="email_error" class="error"></span>

                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label>Joining Date </label>
                                                    <input type="date" class="form-control" name="joining_date" value="{{$users->joining_date}}" placeholder="Enter Joining Date">
                                                    <span id="joining_date_error" class="error"></span>

                                                </div>

                                                <div class="col-md-4 mb-3">
                                                    <label>Mobile Number</label>
                                                    <input oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" type="number" maxlength="10" class="form-control" name="phone" value="{{$users->phone}}" placeholder="Enter Mobile Number">
                                                    <span id="phone_error" class="error"></span>

                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label>Emergency Mobile Number</label>
                                                    <input oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" type="number" maxlength="10" class="form-control" value="{{$users->emergency_phone}}" name="emergency_phone" placeholder="Enter Emergency Mobile Number">
                                                    <span id="emergency_phone_error" class="error"></span>

                                                </div>

                                                <div class="col-md-4 mb-3">
                                                    <label>Id Proof</label>
                                                    <input type="file" class="form-control" name="id_proof">
                                                    <span id="id_proof_error" class="error"></span>

                                                </div>
                                                <div class="col-md-12 mb-3">

                                                    <label>Branch</label>



                                                    <select class="form-control" name="branch_id" placeholder="Select Branch">

                                                        <option value=""> Branch </span>

                                                            @foreach($branches as $blisting)

                                                        <option value="{{$blisting->id}}" {{$blisting->id == $users->branch_id ? 'selected' : ''}}> {{$blisting->branch_name}}</span>

                                                            @endforeach()







                                                    </select>







                                                </div>
                                                <div class="col-md-12 mb-3">
                                                    <label>Address</label>
                                                    <textarea class="form-control" name="address" rows="3" cols="20">{{$users->address}}</textarea>
                                                    <span id="address_error" class="error"></span>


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


    }); //  add modal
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
                        window.reload();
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
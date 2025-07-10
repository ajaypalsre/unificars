@extends('admin.layout')
@section('content')


<div class="row">
    <div class="col-xl-6">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Add New Customer Visit</h4>
                    <!-- <button type="submit" class="btn btn-success btn-sm">Create Lead</button> -->
                </div><!-- end card header -->

                <div class="card-body">
                    <div class="live-preview">
                        <form  action="{{url('admin/customer-visits/store')}}" id="addvisit"  enctype="multipart/form-data">

                        @csrf()
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="firstNameinput" class="form-label">Customer Name</label>
                                        <input type="text" class="form-control" name="customer_name" placeholder="Enter Customer name" id="firstNameinput">
                                    
                                        <span class="text-danger error" id="customer_name_error"> </span>
                                    </div>
                                </div>
                                <!--end col-->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="lastNameinput" class="form-label">Mobile No.</label>
                                        <input type="number" class="form-control" name="customer_mobile" placeholder="Enter your mobile no." id="lastNameinput">
                                        <span class="text-danger error" id="customer_mobile_error"> </span>

                                    </div>
                                </div>
                                <!--end col-->
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="compnayNameinput" class="form-label">Address</label>
                                        <input type="text" class="form-control" name="address" placeholder="Enter address" id="compnayNameinput">
                                        <span class="text-danger error" id="address_error"> </span>

                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="compnayNameinput" class="form-label">Upload visit  Photo</label>
                                        <input type="file" class="form-control" name="photo"  accept="image/png, image/gif, image/jpeg" />
                                        <span class="text-danger error" id="address_error"> </span>

                                    </div>
                                </div>
                                <!--end col-->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="compnayNameinput" class="form-label">Requirment</label>
                                        <select class="form-select mb-3" name="requirment" aria-label=".form-select-lg example">
                                            <option  value="">Your Requirment</option>
                                            <option value="Sale">Sale</option>
                                            <option value="Purchase">Purchase</option>
                                        </select>

                                        <span class="text-danger error" id="requirment_error"> </span>

                                    </div>
                                </div>
                                <!--end col-->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="emailidInput" class="form-label">Car Name</label>
                                        <input type="text" class="form-control" name="car_name" placeholder="Car Name" id="carInput">
                                
                                        <span class="text-danger error" id="car_name_error"> </span>

                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="VertimeassageInput" class="form-label">Feedback</label>
                                        <textarea class="form-control" id="VertimeassageInput" rows="3" name="feedback" placeholder="Enter your message"></textarea>
                                    </div>
                                </div>
                                <!--end col-->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="compnayNameinput" class="form-label">Status</label>
                                        <select class="form-select mb-3" name="status" aria-label=".form-select-lg example">
                                            <option value="">Status</option>
                                            <option value="In Negotiation">In Negotiation</option>
                                            <option value="Followup">Followup</option>
                                            <option value="Lost">Lost</option>
                                            <option value="Sold">Sold</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="compnayNameinput" class="form-label">Source</label>
                                        <select class="form-select mb-3" name="source" aria-label=".form-select-lg example">
                                            <option value="">Source</option>
                                            <option value="Just Dial">Just Dial</option>
                                            <option value="Facebook">Facebook</option>
                                            <option value="Web enquiries">Web enquiries</option>
                                            <option value="Others">Others</option>
                                        </select>
                                    </div>
                                </div>



                                <!--end col-->

                                <!--end col-->
                                <div class="col-lg-12">
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </div>
                                <div id="challantick" class="text-success"></div>
                                <!--end col-->
                            </div>
                            <!--end row-->
                        </form>
                    </div>

                </div>
            </div>
    </div> <!-- end col -->

    
</div>

<script>



  // when user upload challan 
  $(document).on('submit', '#addvisit', function(ev) {
    $('.error').html('');

    ev.preventDefault(); // Prevent browers default submit.
    var formData = new FormData(this);
    var error = false;

    if (error == false) {
      $.ajax({
        url: "{{ url('admin/customer-visits/store') }} ",
        type: 'post',
        data: formData,
        cache: false,
        contentType: false,
        processData: false,
        beforeSend: function() {
          $(".hstackloader").html('<lord-icon src="https://cdn.lordicon.com/dpinvufc.json" trigger="loop" colors="primary:#4bb543,secondary:#4bb543" style="width:50px;"> </lord-icon>');
          $(".hstack").css('display', 'none');
          $(".error").text('');
        },
        success: function(result) {
          if (result.code == 200) {
            $('#challantick').html('Uploaded Successfully');

            setTimeout(function() {
              window.location.href = window.location.href;
            }, 1000);

          } else if (result.code == 401) {
            $.each(result.message, function(prefix, val) {
              $('#' + prefix + '_error').text(val[0]);
            });
            swal(result.message, ' ', 'error');
          } else {
            swal(result.message, ' ', 'error');
          }
        },
        error: function(xhr) {
          $(".hstack").css('display', 'flex');
        },
        complete: function() {
          $(".hstack").css('display', 'flex');
          $(".hstackloader").text('');
        },
      })
    }
  })
</script>

@endsection()
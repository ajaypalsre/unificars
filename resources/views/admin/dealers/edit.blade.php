@extends('admin.layout')
@section('content')
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Add New Dealer</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Add New Dealer</a></li>
                    <li class="breadcrumb-item active">Add New Dealer</li>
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
                <a class="list-group-item list-group-item-action" href="#demographics"> Dealer Personal Information </a>
                <a class="list-group-item list-group-item-action active" href="#kyc">Kyc Information Of Dealer</a>
                <a class="list-group-item list-group-item-action" href="#dealership">Dealership Information</a>
                <a class="list-group-item list-group-item-action" href="#payer">Banking Detail</a>
                <a class="list-group-item list-group-item-action" href="#companybanking">Company Banking Detail</a>

                <!--<a class="list-group-item list-group-item-action" href="#kin">Kin Details</a>
                <a class="list-group-item list-group-item-action" href="#other">Other Details</a>
                <a class="list-group-item list-group-item-action" href="#remarks">Remarks</a> -->
            </div>
        </div>
        <div class="col-md-9" style="padding: 5px 20px 0px 5px;">
            <div data-bs-spy="scroll" data-bs-target="#list-example" data-bs-offset="0" class="scrollspy-example mt-0">
                <div class="text-muted">
                    <form method="post" action="{{route('dealers.update',$dealer[0]->id)}}" id="adddealer" enctype="multipart/form-data">
                        @csrf()
                        @method('PATCH')
                        <div id="demographics" class="mb-3">
                            <div class="accordion custom-accordionwithicon" id="accordionWithicon">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="accordionwithiconExample1">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#personal" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">
                                            <i class="ri-global-line"></i> Dealer Personal Information
                                        </button>
                                    </h2>
                                    <div id="personal" class="accordion-collapse collapse show" aria-labelledby="accordionwithiconExample1" data-bs-parent="#accordionWithicon">
                                        <div class="accordion-body">
                                            <div class="row">
                                                <div class="col-md-3 mb-3">
                                                    <label> Name</label>
                                                    <input type="text" class="form-control" name="name" value="{{$dealer[0]->name}}" placeholder="Enter First Name">
                                                    <span id="name_error" class="error"></span>
                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label>Son Of/Daughter of </label>
                                                    <input type="text" class="form-control" value="{{$dealer[0]->son}}" name="son" placeholder="Enter Son Of/Daughter of">
                                                    <span id="son_error" class="error"></span>
                                                </div>
                                                <!-- <div class="col-md-3 mb-3">
                                                    <label>E-mail </label>
                                                    <input type="text" class="form-control" value="{{$dealer[0]->email}}" name="email" placeholder="Enter E-mail Address">
                                                    <span id="email_error" class="error"></span>
                                                </div> -->

                                                <div class="col-md-3 mb-3">
                                                    <label>Permanent Address</label>
                                                    <input type="text" class="form-control" value="{{$dealer[0]->permanent_address}}" name="permanent_address" placeholder="Enter Permanent Address">
                                                    <span id="permanent_address_error" class="error"></span>
                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label></label>
                                                    <input type="text" class="form-control" value="{{$dealer[0]->permanent_pincode}}" name="permanent_pincode" placeholder="Enter  Pincode">
                                                    <span id="permanent_pincode_error" class="error"></span>
                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label>Present Address</label>
                                                    <input type="text" class="form-control" name="present_address" value="{{$dealer[0]->present_address}}" placeholder="Enter Permanent Address">
                                                    <span id="present_address_error" class="error"></span>

                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label></label>
                                                    <input type="text" class="form-control" name="present_pincode" value="{{$dealer[0]->present_pincode}}" placeholder="Enter  Pincode">
                                                    <span id="present_pincode_error" class="error"></span>

                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label>Mobile Number</label>
                                                    <input oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" type="number" value="{{$dealer[0]->contact}}" maxlength="10" class="form-control" name="contact" placeholder="Enter Mobile Number">
                                                    <span id="contact_error" class="error"></span>
                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label>Alternate Mobile Number</label>
                                                    <input oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" type="number" value="{{$dealer[0]->aleternate_mobile}}" maxlength="10" class="form-control" name="aleternate_mobile" placeholder="Enter Alter Mobile Number">
                                                    <span id="aleternate_mobile_error" class="error"></span>
                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label> Adharcard</label>
                                                    <input type="file" class="form-control" name="adharcardphoto"   accept="image/png, image/gif, image/jpeg" >
                                                    <span id="adharcardphoto_error" class="error"></span>

                                                    @if(!empty($dealer[0]->adharcardphoto))
                                                    <a href="{{url('uploads/dealerdocs/'.$dealer[0]->adharcardphoto)}}"  target="__blank">
                                                        <img src="{{asset('uploads/dealerdocs/'.$dealer[0]->adharcardphoto)}}" width="100">
                                                    </a>


                                                @endif()
                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label> Pancard</label>
                                                    <input type="file" class="form-control" name="pancardphoto"  accept="image/png, image/gif, image/jpeg" >
                                                    <span id="pancardphoto_error" class="error"></span>

                                                    @if(!empty($dealer[0]->pancardphoto))
                                                    <a href="{{url('uploads/dealerdocs/'.$dealer[0]->pancardphoto)}}"  target="__blank">
                                                        <img src="{{asset('uploads/dealerdocs/'.$dealer[0]->pancardphoto)}}" width="100">
                                                    </a>


                                                @endif()
                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label> Cancel Cheque</label>
                                                    <input type="file" class="form-control" name="checque"  accept="image/png, image/gif, image/jpeg" >
                                                    <span id="checque_error" class="error"></span>

                                                    @if(!empty($dealer[0]->checque))
                                                    <a href="{{url('uploads/dealerdocs/'.$dealer[0]->checque)}}"  target="__blank">
                                                        <img src="{{asset('uploads/dealerdocs/'.$dealer[0]->checque)}}" width="100">
                                                    </a>


                                                @endif()
                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label> Photo</label>
                                                    <input type="file" class="form-control" name="photo"  accept="image/png, image/gif, image/jpeg" >
                                                    <span id="photo_error" class="error"></span>
                                                    @if(!empty($dealer[0]->photo))
                                                    <a href="{{url('uploads/dealerdocs/'.$dealer[0]->photo)}}"  target="__blank">
                                                        <img src="{{asset('uploads/dealerdocs/'.$dealer[0]->photo)}}" width="100">
                                                    </a>


                                                @endif()
                                                </div>

                                               
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="kyc" class="mb-3">
                            <div class="accordion custom-accordionwithicon" id="key-icon">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="kyc-delear">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#kyc" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">
                                            <i class="ri-global-line"></i> Kyc Information Of Dealer
                                        </button>
                                    </h2>
                                    <div id="kyc" class="accordion-collapse collapse show" aria-labelledby="kyc-delear" data-bs-parent="#key-icon">
                                        <div class="accordion-body">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label>Dealer Pancard</label>
                                                    <input type="text" class="form-control" value="{{$dealer[0]->pancard}}" name="pancard" placeholder="Enter Pancard">
                                                    <span id="pancard_error" class="error"></span>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label>Dealer Adhar Card </label>
                                                    <input type="text" class="form-control" value="{{$dealer[0]->adharcard}}" name="adharcard" placeholder="Dealer  Adhar Card">
                                                    <span id="adharcard_error" class="error"></span>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="dealership" class="mb-3">
                            <div class="accordion custom-accordionwithicon" id="dealership-icon">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="dealership-delear">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#dealership" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">
                                            <i class="ri-global-line"></i>Dealership Information
                                        </button>
                                    </h2>
                                    <div id="dealership" class="accordion-collapse collapse show" aria-labelledby="dealership-delear" data-bs-parent="#dealership-icon">
                                        <div class="accordion-body">
                                            <div class="row">
                                                <div class="col-md-4 mb-3">
                                                    <label>Name of Dealership </label>
                                                    <input type="text" class="form-control" value="{{$dealer[0]->name_of_dealership}}" name="name_of_dealership" placeholder="Enter Name of Dealership">
                                                    <span id="name_of_dealership_error" class="error"></span>
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label>Dealership type</label>
                                                    <input type="text" class="form-control" value="{{$dealer[0]->dealership_type}}" name="dealership_type" placeholder="Enter Dealership type">
                                                    <span id="dealership_type_error" class="error"></span>

                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label>Dealership Address</label>
                                                    <input type="text" class="form-control" value="{{$dealer[0]->dealership_address}}" name="dealership_address" placeholder="Enter Dealership  Address">
                                                    <span id="dealership_address_error" class="error"></span>

                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label> City</label>
                                                    <input type="text" class="form-control" value="{{$dealer[0]->dealership_city}}" name="dealership_city" placeholder="Enter Dealership  City">
                                                    <span id="dealership_city_error" class="error"></span>

                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label>State</label>
                                                    <input type="text" class="form-control" value="{{$dealer[0]->dealership_state}}" name="dealership_state" placeholder="Enter Dealership  State">

                                                    <span id="dealership_state_error" class="error"></span>
                                                </div>

                                                <div class="col-md-3 mb-3">
                                                    <label>Pincode</label>
                                                    <input type="text" class="form-control" name="dealership_pincode" value="{{$dealer[0]->dealership_pincode}}" placeholder="Enter Dealership  Pincode">
                                                    <span id="dealership_pincode_error" class="error"></span>

                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label>Dealership PAN</label>
                                                    <input type="text" class="form-control" name="dealership_pan" value="{{$dealer[0]->dealership_pan}}" placeholder="Enter Dealership PAN">
                                                    <span id="dealership_pan_error" class="error"></span>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="banking" class="mb-3">
                            <div class="accordion custom-accordionwithicon" id="banking-icon">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="banking-delear">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#banking" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">
                                            <i class="ri-global-line"></i>Bank Information
                                        </button>
                                    </h2>
                                    <div id="banking" class="accordion-collapse collapse show" aria-labelledby="dealership-delear" data-bs-parent="#dealership-icon">
                                        <div class="accordion-body">
                                            <div class="row">
                                                <div class="col-md-4 mb-3">
                                                    <label>Account Number </label>
                                                    <input type="text" value="{{$dealer[0]->account_no}}" class="form-control" name="account_no" placeholder="Enter Account Number">
                                                    <span id="account_no_error" class="error"></span>
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label>Bank Name</label>
                                                    <input type="text" class="form-control" value="{{$dealer[0]->bank_name}}" name="bank_name" placeholder="Enter Bank Name">
                                                    <span id="bank_name_error" class="error"></span>

                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label>Complete Bank Branch Address</label>
                                                    <input type="text" class="form-control" value="{{$dealer[0]->bank_branch_address}}" name="bank_branch_address" placeholder="Enter Dealership  Address">
                                                    <span id="bank_branch_address_error" class="error"></span>

                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label> IFSC</label>
                                                    <input type="text" class="form-control" value="{{$dealer[0]->ifsc_code}}" name="ifsc_code" placeholder="Enter IFSC">
                                                    <span id="ifsc_code_error" class="error"></span>

                                                </div>

                                                <div class="col-md-3 mb-3">
                                                    <label>Nature of Account</label>
                                                    <input type="text" class="form-control" value="{{$dealer[0]->nature_of_account}}" name="nature_of_account" placeholder="Enter Nature of Account">
                                                    <span id="nature_of_account_error" class="error"></span>

                                                </div>
                                               
                                                
                                                <div class="col-md-3 mb-3">
                                                    <label>Payment Status</label>

                                                    <select class="form-control" name="status">
                                                        <option value="1" {{($dealer[0]->status == '1' ? 'selected' : '')}}>Paid</option>
                                                        <option value="0" {{($dealer[0]->status == '0' ? 'selected' : '')}}>Pending</option>
                                                        <option value="2" {{($dealer[0]->status == '2' ? 'selected' : '')}}>Refund</option>

                                                    </select>


                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="companybanking" class="mb-3">
                            <div class="accordion custom-accordionwithicon" id="banking-icon">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="banking-delear">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#banking" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">
                                            <i class="ri-global-line"></i>Company Bank info
                                        </button>
                                    </h2>
                                    <div id="banking" class="accordion-collapse collapse show" aria-labelledby="dealership-delear" data-bs-parent="#dealership-icon">
                                        <div class="accordion-body">
                                            <div class="row">

                                                <div class="col-md-6 mt-5">

                                                    <img src="{{ asset('images/unifiupi1.jpg') }}" width="300" height="300"> 

                                                </div>
                                                <div class="col-md-6 ">

                                                    <h5 class="text-center mt-4"><b>BANK TRANSFER INFORMATION</b></h5>
                                                    <hr>

                                                    <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col">Bank Name</th>
                                                                <th scope="col">Yes Bank</th>
                                                               
                                                              </tr>
                                                          <tr>
                                                            <th scope="col">Account Name</th>
                                                            <th scope="col">UNIFI WHEELS PVT LTD</th>
                                                           
                                                          </tr>
                                                          <tr>
                                                            <th scope="col">Account Number</th>
                                                            <th scope="col">061463300008230</th>
                                                           
                                                          </tr>
                                                          <tr>
                                                            <th scope="col">IFSC Code</th>
                                                            <th scope="col">YESB0000614</th>
                                                           
                                                          </tr>
                                                          <tr>
                                                            <th scope="col">Branch </th>
                                                            <th scope="col">Moti Nagar</th>
                                                           
                                                          </tr>
                                                         
                                                        </thead>
                                                       
                                                      </table>

                                                      <div class="row">
                                                    
                                                        <div class="col-md-12 mb-3">
                                                            <label> Payment Proof</label>
                                                            <input type="file" class="form-control" name="paymentproof"  accept="image/*;capture=camera" >
                                                            <span id="paymentproof_error" class="error"></span>
                                                        </div>

                                                        @if(!empty($dealer[0]->paymentproof))
                                                    <a href="{{url('uploads/paymentproof/'.$dealer[0]->paymentproof)}}"  target="__blank">
                                                        <img src="{{asset('uploads/paymentproof/'.$dealer[0]->paymentproof)}}" width="100">
                                                    </a>


                                                @endif()
                                                      </div>


                                                </div>
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 text-center">
                                <input type="submit" value="submit" class="btn btn-primary">

                            </div>
                        </div>
                        </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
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
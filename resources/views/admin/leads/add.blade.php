@extends('admin.layout')



@section('content')

@section('leads','active')

<meta name="csrf-token" content="{{ csrf_token() }}" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />



<!-- start page title -->

<div class="row">

    <div class="col-12">

        <div class="page-title-box d-sm-flex align-items-center justify-content-between">

            <h4 class="mb-sm-0"> Add New Lead</h4>



            <div class="page-title-right">

                <ol class="breadcrumb m-0">

                    <li class="breadcrumb-item"><a href="javascript: void(0);">Add New Lead</a></li>

                    <li class="breadcrumb-item active">Add New Lead</li>

                </ol>

            </div>



        </div>

    </div>

</div>

<!-- end page title -->





<form method="post" action="{{url('admin/leads/store')}}" id="addleader" enctype="multipart/form-data" autocomplete="off">

    @csrf()

    @method('post')



    <div class="card">

        <div class="row">

            <div class="col-md-3">

                <div id="list-example" class="list-group">

                    <a class="list-group-item list-group-item-action " href="#demographics">Overview </a>

                    <a class="list-group-item list-group-item-action" href="#shodetailss">Car Detail</a>



                    <a class="list-group-item list-group-item-action " href="#cardetails"> Details</a>

                    <!-- <a class="list-group-item list-group-item-action" href="#payer">Payer Details</a>

                <a class="list-group-item list-group-item-action" href="#kin">Kin Details</a>

                <a class="list-group-item list-group-item-action" href="#other">Other Details</a>

                <a class="list-group-item list-group-item-action" href="#remarks">Remarks</a> -->

                </div>

                <div class="row mt-5">

                    <div class="col-md-1"></div>

                    <div class="col-md-10 ">

                        <div class="card">







                        </div>

                    </div>

                    <div class="col-md-1"></div>



                </div>

                <div class="row " style="

    margin-left: 10px; margin-top: 40px;

">

                    <!-- <input type="text" id="assignedLead" name="assignedid" required>

                    <input type="text" id="assignedLeadTeam" name="assigned_team_id" required> -->









                </div>



            </div>

            <div class="col-md-9" style="padding: 5px 20px 0px 5px;">

                <div data-bs-spy="scroll" data-bs-target="#list-example" data-bs-offset="0" class="scrollspy-example mt-0">

                    <div class="text-muted">





                        <div id="demographics" class="mb-3">

                            <div class="accordion custom-accordionwithicon" id="accordionWithicon">

                                <div class="accordion-item">

                                    <h2 class="accordion-header" id="accordionwithiconExample1">

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#accor_iconExamplecollapse1" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i> Basic Information

                                        </button>

                                    </h2>

                                    <div id="accor_iconExamplecollapse1" class="accordion-collapse collapse show" aria-labelledby="accordionwithiconExample1" data-bs-parent="#accordionWithicon">

                                        <div class="accordion-body">



                                            <div class="row">



                                                <div class="col-md-3 mb-3">

                                                    <label>Client Name</label>

                                                    <input type="text" class="form-control" value="{{old('cli_name')}}" name="cli_name" placeholder="Enter First Name">

                                                    @error('cli_name')

                                                    <div class="text-danger">{{$message}}</div>

                                                    @enderror()



                                                </div>



                                                <div class="col-md-3 mb-3">

                                                    <label>Mobile Number</label>

                                                    <input value="{{old('mobile')}}" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" type="number" maxlength="10" class="form-control" name="mobile" placeholder="Enter Mobile Number">

                                                    @error('mobile')

                                                    <div class="text-danger">{{$message}}</div>

                                                    @enderror()



                                                </div>



                                                <div class="col-md-3 mb-3">

                                                    <label>Email</label>

                                                    <input type="email" value="{{old('email')}}" class="form-control" name="email" placeholder="Enter First Name">





                                                </div>



                                                <div class="col-md-3 mb-3 ">

                                                    <label> Request For</label>

                                                    <select class="form-control" onchange="visibleoption(this.value)" name="request_for">

                                                        <option value="">Select </option>

                                                        <option value="Buy">Buy</option>

                                                        <option value="Sell">Sell</option>

                                                        <option value="Buy and Sell Both">Buy and Sell Both</option>
                                                        <option value="Did not Answer">Did not Answer</option>

                                                        <option value="Scrap">Scrap</option>



                                                    </select>

                                                    @error('request_for')

                                                    <div class="text-danger">{{$message}}</div>

                                                    @enderror()





                                                </div>

                                                <div class="col-md-6 mb-3">

                                                    <label> Address</label>



                                                    <input class="form-control" value="{{old('address')}}" name="address" placeholder="Enter Address">



                                                    <div class="row mt-2">

                                                        <div class="col-md-6">
                                                            @if(!empty($states))
                                                            <select class="form-control" id="select-state" name="state" required>
                                                                <option value="">Select State</option>


                                                                @foreach($states as $states)
                                                                <option value="{{$states->name}}">{{$states->name }}</option>
                                                                @endforeach()
                                                            </select>

                                                            @endif()




                                                        </div>

                                                        <div class="col-md-6">

                                                            <input class="form-control" value="{{old('city')}}" name="city" placeholder="city" required>





                                                        </div>



                                                        <div class="col-md-6">

                                                            <input class="form-control" value="{{old('postel_code')}}" name="postel_code" placeholder="Postel Code">





                                                        </div>



                                                    </div>





                                                </div>

                                                <div class="col-md-6">

                                                    <label> Country</label>



                                                    <input class="form-control" value="{{old('country')}}" name="country" placeholder="Enter Country">



                                                </div>


                                                




                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>



                        <div id="shodetailss" class="mb-3">

                            <div class="accordion custom-accordionwithicon" id="address">

                                <div class="accordion-item">

                                    <h2 class="accordion-header" id="address">

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#accor_iconExamplecollapse1" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i> Car Detail

                                        </button>

                                    </h2>

                                    <div id="accor_iconExamplecollapse1" class="accordion-collapse collapse show" aria-labelledby="address1" data-bs-parent="#address">

                                        <div class="accordion-body">



                                            <div class="row">



                                                <div class="col-md-3 mb-3">

                                                    <label>Brand</label>
                                                    @if(!empty($brands))
                                                    <select class="form-control" id="select-state" name="brand">
                                                        <option value="">Select</option>


                                                        @foreach($brands as $brandlist)
                                                        <option value="{{$brandlist->brand_name}}">{{$brandlist->brand_name}}</option>
                                                        @endforeach()
                                                    </select>

                                                    @endif()



                                                </div>



                                                <div class="col-md-3 mb-3">

                                                    <label>Model</label>

                                                    <input type="text" value="{{old('model')}}" class="form-control" name="model" placeholder="Enter Model ">





                                                </div>



                                                <div class="col-md-3 mb-3">

                                                    <label>Colour </label>

                                                    <input type="text" value="{{old('colour')}}" class="form-control" name="colour" placeholder="Enter Colour ">



                                                </div>

                                                <div class="col-md-3 mb-3">

                                                    <label>Kilometer Driven </label>

                                                    <input type="text" value="{{old('km_driven')}}" class="form-control" name="km_driven" placeholder="Enter Kilometer Driven ">





                                                </div>



                                                <div class="col-md-3 mb-3">

                                                    <label>Ownership </label>

                                                    <select class="form-control" name="ownership" placeholder="Assign To Team">

                                                        <option value=""> Select</span>



                                                        <option value="1st Ownership"> 1st Ownership </span>

                                                        <option value="2nd Ownership"> 2nd Ownership </span>

                                                        <option value="3rd Ownership"> 3rd Ownership </span>

                                                        <option value="4th Ownership"> 4th Ownership </span>

                                                        <option value="5th Ownership"> 5th Ownership </span>

                                                    </select>





                                                </div>

                                                <div class="col-md-3 mb-3">

                                                    <label>Engine Type </label>

                                                    <select class="form-control" name="engine_type" placeholder="Assign To Team">

                                                        <option value=""> Select</span>



                                                        <option value="Petrol"> Petrol </span>

                                                        <option value="Diesel"> Diesel </span>

                                                        <option value="Electric"> Electric</span>
                                                        <option value="CNG"> CNG</span>

                                                        <option value="CNG/Petrol"> CNG/Petrol</span>



                                                    </select>





                                                </div>

                                                <div class="col-md-3 mb-3">

                                                    <label>Registration In</label>

                                                    <input type="text" value="{{old('registration_in')}}" class="form-control" name="registration_in" placeholder="Enter Registration In">



                                                </div>

                                                <div class="col-md-3 mb-3">

                                                    <label>Transmission</label>

                                                    <select class="form-control" name="transmission" placeholder="Assign To Team">

                                                        <option value=""> Select</span>
                                                        <option value="Automatic"> Automatic </span>
                                                        <option value="Manual"> Manual </span>
                                                        <option value="Semi-Automatic"> Semi-Automatic</span>



                                                    </select>





                                                </div>

                                                <div class="col-md-3 mb-3">

                                                    <label>Lead Generated Date </label>

                                                    <input type="date" class="form-control" name="lead_date" value="{{date('Y-m-d')}}">



                                                </div>
                                                <div class="col-md-3 mb-3">

                                                    <label>Source</label>



                                                    <select class="form-control" name="source" placeholder="Assign To Team">

                                                        <option value=""> Source </span>

                                                            @foreach($source as $listing)

                                                        <option value="{{$listing->name}}"> {{$listing->name}}</span>

                                                            @endforeach()







                                                    </select>

                                                    @error('source')

                                                    <div class="text-danger">{{$message}}</div>

                                                    @enderror()





                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label>Status</label>


                                                    <select class="form-control" name="status" placeholder="Assign To Team">
                                                        <option value=""> Select Status </span>
                                                        <option value="declined"> Declined</span>
                                                        <option value="Not Answer"> Not Answer</span>
                                                        <option value="Answered"> Answered</span>



                                                    </select>


                                                </div>

                                                <div class="col-md-3 mb-3" id="exp" style="display:none ;">

                                                    <label>Expected Price </label>

                                                    <input type="text" value="{{old('expected_price')}}" class="form-control" name="expected_price" placeholder="Enter Expected Price  ">





                                                </div>

                                                <div class="col-md-3 mb-3" id="bp" style="display:none ;">

                                                    <label>Budget Price </label>

                                                    <input type="text" value="{{old('budget_price')}}" class="form-control" name="budget_price" placeholder="Enter Budget Price  ">



                                                </div>








                                                <div class="col-md-12 mb-3">

                                                    <label>Description</label>

                                                    <textarea class="form-control" name="car_description" value="{{old('car_description')}}" rows="3" cols="20"></textarea>





                                                </div>



                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>



                        <div id="cardetails" class="mb-3">

                            <div class="accordion custom-accordionwithicon" id="shodetailss">

                                <div class="accordion-item">

                                    <h2 class="accordion-header" id="address">

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#accor_iconExamplecollapse1" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i> Details

                                        </button>

                                    </h2>

                                    <div id="accor_iconExamplecollapse1" class="accordion-collapse collapse show" aria-labelledby="shodetailss" data-bs-parent="#shodetailss">

                                        <div class="accordion-body">


                                            <label><b>ASSIGN USER</b></label>

                                            <select class="form-control" name="user_id" onchange="getUserid(this.value)" id="user_id" placeholder="Assign To Team">

                                                <option value=""> Assign USER </span>

                                                    @foreach($users as $listing)

                                                    <option value="{{$listing->id}}"> {{$listing->name}}</span>

                                                    @endforeach()

                                                   




                                            </select>

                                            @error('user_id')

                                            <div class="text-danger">{{$message}}</div>

                                            @enderror()
                                           
                                        </div>

                                    </div>

                                </div>


                            </div>


                        </div>

                        <div class="col-md-2" style="margin-left: 600px; padding-bottom:20px; ">

                            <input type="submit" value="Assign and Submit" class="btn btn-primary ">



                        </div>













                    </div>

                </div>

            </div>

        </div>

    </div>

</form>







<!-- Modal -->

<!-- <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title " id="exampleModalLabel">Assign This Lead</h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

            </div>

            <div class="modal-body" id="showassignteams">



            </div>

            <div class="modal-footer">

                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>

                 <button type="button" class="btn btn-primary">Save changes</button>

</div>

</div>

</div>

</div> -->





<script>
    function getUserid(userid) {

        if (userid == '') {

            $('#showassignteams2').html('');

        }







        $.ajax({

            type: "post",

            headers: {

                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

            },

            url: "{{URL::to('admin/users/assignteam')}}",

            data: {

                userid: userid

            },

            success: function(response) {

                // $('#exampleModal').modal('show')

                // $('#showassignteams').html(response);
                $('#showassignteams2').html(response);

            }

        });



    }



    function assignthisLead(value, teamid) {

        $('.assinged').html('');

        if ($('#assignTeamMemberId_' + value).html("Assigned")) {

            $('#assignTeamMemberId_' + value).removeClass('btn-primary');

            $('#assignTeamMemberId_' + value).addClass('btn-success');

            $("#assignedLead").val(value);

            $("#assignedLeadTeam").val(teamid);

            toastr.success("Assigned Successfully");

        }

    }

    function visibleoption(value) {
        if (value == 'Sell' || value == 'Scrap') {
            $('#exp').show();
            $('#bp').hide();

        }
        if (value == 'Buy') {
            $('#bp').show();
            $('#exp').hide();

        }

        if (value == 'Buy and Sell Both') {
            $('#bp').show();
            $('#exp').show();
        }

    }
    $(document).ready(function() {
        $('select').selectize({
            sortField: 'text'
        });
    });
    
</script>





@endsection()
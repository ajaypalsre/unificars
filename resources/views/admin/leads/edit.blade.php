@extends('admin.layout')



@section('content')

@section('leads','active')

<meta name="csrf-token" content="{{ csrf_token() }}" />



<!-- start page title -->

<div class="row">

    <div class="col-12">

        <div class="page-title-box d-sm-flex align-items-center justify-content-between">

            <h4 class="mb-sm-0"> Update Lead</h4>



            <div class="page-title-right">

                <ol class="breadcrumb m-0">

                    <li class="breadcrumb-item"><a href="javascript: void(0);">Update Lead</a></li>

                    <li class="breadcrumb-item active">Update Lead</li>

                </ol>

            </div>



        </div>

    </div>

</div>

<!-- end page title -->





<form method="post" action="{{route('leads.update',$lead->id)}}" id="addleader" enctype="multipart/form-data">

    @csrf()

    @method('PATCH')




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

                                                    <input type="text" class="form-control" value="{{$lead->cli_name}}" name="cli_name" placeholder="Enter First Name">

                                                    @error('cli_name')

                                                    <div class="text-danger">{{$message}}</div>

                                                    @enderror()



                                                </div>

                                                @if(getlogindetail('role')!='admin')
                                                @php $type = 'hidden';
                                                $label = "";


                                                @endphp

                                                @else()
                                                @php $type = 'number';
                                                $label = "Mobile Number";


                                                @endphp
                                                @endif()

                                                <div class="col-md-3 mb-3">

                                                <label> {{$label}}</label>

                                                    <input oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" type="{{$type}}" maxlength="10" value="{{$lead->mobile}}" class="form-control" name="mobile" placeholder="Enter Mobile Number">

                                                    @error('mobile')

                                                    <div class="text-danger">{{$message}}</div>

                                                    @enderror()



                                                </div>



                                                <div class="col-md-3 mb-3">

                                                    <label>Email</label>

                                                    <input type="email" value="{{$lead->email}}" class="form-control" name="email" placeholder="Enter First Name">





                                                </div>



                                                <div class="col-md-3 mb-3 ">

                                                    <label> Request For</label>

                                                    <select class="form-control" name="request_for">

                                                        <option value="">Select </option>

                                                        <option value="Buy" {{($lead->request_for == 'Buy') ?  'selected' : ''}}>Buy
                                                        </option>

                                                        <option value="Sell" {{($lead->request_for == 'Sell') ?  'selected' : ''}}>Sell
                                                        </option>

                                                        <option value="Buy and Sell Both" {{($lead->request_for == 'Buy and Sell Both') ?  'selected' : ''}}>
                                                            Buy and Sell Both</option>

                                                        <option value="Did not Answer" {{($lead->request_for == 'Did not Answer') ?  'selected' : ''}}>Did not Answer</option>

                                                        <option value="Scrap" {{($lead->request_for == 'Scrap') ?  'selected' : ''}}>Scrap</option>

                                                    </select>

                                                    @error('request_for')

                                                    <div class="text-danger">{{$message}}</div>

                                                    @enderror()





                                                </div>

                                                <div class="col-md-6 mb-3">

                                                    <label> Address</label>



                                                    <input class="form-control" name="address" placeholder="Enter Address" value="{{$lead->address}}">



                                                    <div class="row mt-2">

                                                        <div class="col-md-3">

                                                            <input class="form-control" name="city" value="{{$lead->city}}" placeholder=" City">



                                                        </div>

                                                        <div class="col-md-4">

                                                            <input class="form-control" name="state" placeholder=" State" value="{{$lead->state}}">





                                                        </div>

                                                        <div class="col-md-5">

                                                            <input class="form-control" value="{{$lead->postel_code}}" name="postel_code" placeholder="Postel Code">





                                                        </div>



                                                    </div>





                                                </div>

                                                <div class="col-md-6">

                                                    <label> Country</label>



                                                    <input class="form-control" value="{{$lead->country}}" name="country" placeholder="Enter Country">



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

                                                    <input type="text" class="form-control" value="{{$lead->brand}}" name="brand" placeholder="Enter Brand Name">



                                                </div>



                                                <div class="col-md-3 mb-3">

                                                    <label>Model</label>

                                                    <input type="text" class="form-control" value="{{$lead->model}}" name="model" placeholder="Enter Model ">





                                                </div>



                                                <div class="col-md-3 mb-3">

                                                    <label>Colour </label>

                                                    <input type="text" class="form-control" value="{{$lead->colour}}" name="colour" placeholder="Enter Colour ">



                                                </div>

                                                <div class="col-md-3 mb-3">

                                                    <label>Kilometer Driven </label>

                                                    <input type="text" class="form-control" value="{{$lead->km_driven}}" name="km_driven" placeholder="Enter Kilometer Driven ">





                                                </div>

                                                <div class="col-md-3 mb-3">

                                                    <label>Expected Price </label>

                                                    <input type="text" class="form-control" value="{{$lead->expected_price}}" name="expected_price" placeholder="Enter Expected Price  ">





                                                </div>

                                                <div class="col-md-3 mb-3">

                                                    <label>Budget Price </label>

                                                    <input type="text" class="form-control" value="{{$lead->budget_price}}" name="budget_price" placeholder="Enter Budget Price  ">



                                                </div>

                                                <div class="col-md-3 mb-3">

                                                    <label>Ownership </label>

                                                    <select class="form-control" name="ownership" placeholder="Assign To Team">

                                                        <option value=""> Select</span>



                                                        <option value="1st Ownership" {{($lead->ownership == '1st Ownership') ?  'selected' : ''}}>
                                                            1st Ownership </span>

                                                        <option value="2nd Ownership" {{($lead->ownership == '2nd Ownership') ?  'selected' : ''}}>
                                                            2nd Ownership </span>

                                                        <option value="3rd Ownership" {{($lead->ownership == '3rd Ownership') ?  'selected' : ''}}>
                                                            3rd Ownership </span>

                                                        <option value="4th Ownership" {{($lead->ownership == '4th Ownership') ?  'selected' : ''}}>
                                                            4th Ownership </span>

                                                        <option value="5th Ownership" {{($lead->ownership == '5th Ownership') ?  'selected' : ''}}>
                                                            5th Ownership </span>

                                                    </select>





                                                </div>

                                                <div class="col-md-3 mb-3">

                                                    <label>Engine Type </label>

                                                    <select class="form-control" name="engine_type" placeholder="Assign To Team">

                                                        <option value=""> Select</span>



                                                        <option value="Petrol" {{($lead->engine_type == 'Petrol') ?  'selected' : ''}}>
                                                            Petrol </span>

                                                        <option value="Diesel" {{($lead->engine_type == 'Diesel') ?  'selected' : ''}}>
                                                            Diesel </span>

                                                        <option value="Electric" {{($lead->engine_type == 'Electric') ?  'selected' : ''}}>
                                                            Electric</span>
                                                        <option value="CNG" {{($lead->engine_type == 'CNG') ?  'selected' : ''}}>
                                                            CNG</span>

                                                        <option value="CNG/Petrol" {{($lead->engine_type == 'CNG/Petrol') ?  'selected' : ''}}>
                                                            CNG/Pentrol</span>



                                                    </select>





                                                </div>

                                                <div class="col-md-3 mb-3">

                                                    <label>Registration In</label>

                                                    <input type="text" class="form-control" name="registration_in" value="{{$lead->registration_in}}" placeholder="Enter Registration In">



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

                                                    <input type="date" value="{{$lead->lead_date}}" class="form-control" name="lead_date" value="{{date('Y-m-d')}}">



                                                </div>
                                                @if(getlogindetail('role')!='admin')
                                                <input type="hidden" name="source" value="{{$lead->source}}">



                                                @else

                                                <div class="col-md-3 mb-3">

                                                    <label>Source</label>



                                                    <select class="form-control" name="source" placeholder="Assign To Team">

                                                        <option value=""> Source </span>

                                                            @foreach($source as $listing)

                                                        <option value="{{$listing->name}}" {{($listing->name == $lead->source) ? 'selected' : ''}}> {{$listing->name}}</span>

                                                            @endforeach()







                                                    </select>

                                                    @error('source')

                                                    <div class="text-danger">{{$message}}</div>

                                                    @enderror()





                                                </div>
                                                @endif()




                                                <div class="col-md-3 mb-3">
                                                    <label>Status</label>


                                                    <select class="form-control" name="status">
                                                        <option value=""> Select Status </span>
                                                        <option value="declined" {{($lead->status == 'declined') ? 'selected' : ''}}> Declined</span>
                                                        <option value="Not Answer" {{($lead->status == 'Not Answer') ? 'selected' : ''}}> Not Answer</span>



                                                    </select>


                                                </div>




                                                <div class="col-md-12 mb-3">

                                                    <label>Description</label>

                                                    <textarea class="form-control" name="car_description" rows="3" cols="20">{{$lead->car_description}}</textarea>





                                                </div>



                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>


                        @if(getlogindetail('role')!='admin')
                        <input type="hidden" name="user_id" value="{{$lead->user_id}}">



                        @else
                        <div id="cardetails" class="mb-3">

                            <div class="accordion custom-accordionwithicon" id="shodetailss">

                                <div class="accordion-item">

                                    <h2 class="accordion-header" id="address">

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#accor_iconExamplecollapse1" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i> Details

                                        </button>

                                    </h2>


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

                                                            <option value="{{$listing->id}}" {{($lead->user_id== $listing->id) ? 'selected' : ''}}> {{$listing->name}}</span>

                                                                @endforeach()







                                                        </select>

                                                        @error('user_id')

                                                        <div class="text-danger">{{$message}}</div>

                                                        @enderror()
                                                        <div class="row" id="showassignteams2">

                                                        </div>
                                                    </div>

                                                </div>

                                            </div>


                                        </div>


                                    </div>
                                    @endif()


                                </div>


                            </div>


                        </div>
                        <div class="col-md-10 "></div>

                        <div class="col-md-2 mt-3" style="padding-bottom:20px;float:end; ">

                            <input type="submit" value="Update" class="btn btn-success ">



                        </div>












</form>

</div>

</div>

</div>

</div>

</div>



<!-- Modal -->
<!--
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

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

</div>
 -->





<script>
    // function getUserid(userid) {

    //     if (userid == '') {

    //         $('#showassignteams').html('');

    //     }







    //     $.ajax({

    //         type: "post",

    //         headers: {

    //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

    //         },

    //         url: "{{URL::to('admin/users/assignteam')}}",

    //         data: {

    //             userid: userid

    //         },

    //         success: function(response) {

    //             $('#exampleModal').modal('show')

    //             $('#showassignteams').html(response);

    //         }

    //     });



    // }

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
</script>





@endsection()
@extends('admin.layout')



@section('content')

@section('leads','active')
<meta name="csrf-token" content="{{ csrf_token() }}" />



<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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







<form action="{{url('admin/inspections/update/.',$details[0]->id)}}" id="inspectdetails" enctype="multipart/form-data" autocomplete="off">

    @csrf()

    @method('PUT')



    <div class="card">

        <div class="row">

            <div class="col-md-3">

                <div id="list-example" class="list-group text-center m-3" style="align-items: center;">
                    <img src="{{asset('admin/black.png')}}" alt="" height="17" style="vertical-align: middle;width: 150px;height: 81px;">

                    <!-- <a class="list-group-item list-group-item-action " href="#demographics">Exterior + Tyres </a>

                    <a class="list-group-item list-group-item-action" href="#shodetailss">Car Detail</a>



                    <a class="list-group-item list-group-item-action " href="#cardetails"> Details</a> -->

                    <!-- <a class="list-group-item list-group-item-action" href="#payer">Payer Details</a>

                <a class="list-group-item list-group-item-action" href="#kin">Kin Details</a>

                <a class="list-group-item list-group-item-action" href="#other">Other Details</a>

                <a class="list-group-item list-group-item-action" href="#remarks">Remarks</a> -->

                </div>





            </div>




            <div class="col-md-9" style="padding: 5px 20px 0px 5px;">

                <div data-bs-spy="scroll" data-bs-target="#list-example" data-bs-offset="0" class="scrollspy-example mt-0">

                    <div class="text-muted">

                        <input type="hidden" name="inspect_by" value="{{ getlogindetail('id') }}">
                        <input type="hidden" name="lead_id" value="{{$leadId}}" placeholder="lead_id">



                        <div id="demographics" class="mb-3">

                            <div class="accordion custom-accordionwithicon" id="accordionWithicon">

                                <div class="accordion-item">

                                    <h2 class="accordion-header" id="accordionwithiconExample1">

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#accor_iconExamplecollapse1" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i> Bumper
                                        </button>

                                    </h2>

                                    <div id="accor_iconExamplecollapse1" class="accordion-collapse collapse  " aria-labelledby="accordionwithiconExample1" data-bs-parent="#accordionWithicon">

                                        <div class="accordion-body">



                                            <div class="row">



                                                <div class="col-lg-12 col-12 col-sm-12 col-xm-12">
                                                    <div class="row">

                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Front</h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="bumper_front_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->bumper_front_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->bumper_front_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="bumper_front_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                    <option value="scratched" {{$details[0]->bumper_front_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>
                                                                                <option value="repainted" {{$details[0]->bumper_front_condition == "repainted" ? 'selected' : ''}}>Repainted
                                                                                </option>
                                                                                <option value="repaired" {{$details[0]->bumper_front_condition == "repaired" ? 'selected' : ''}}>Repaired
                                                                                </option>
                                                                                <option value="Replaced" {{$details[0]->bumper_front_condition == "Replaced" ? 'selected' : ''}}>Replaced</option>
                                                                                <option value="Dented" {{$details[0]->bumper_front_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Faded" {{$details[0]->bumper_front_condition == "Faded" ? 'selected' : ''}}>Faded</option>
                                                                                <option value="Ok" {{$details[0]->bumper_front_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Damaged" {{$details[0]->bumper_front_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>




                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-6">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Rear</h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="bumper_rear_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->bumper_rear_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->bumper_rear_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="bumper_rear_condition">
                                                                            <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched" {{$details[0]->bumper_rear_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>
                                                                                <option value="repainted" {{$details[0]->bumper_rear_condition == "repainted" ? 'selected' : ''}}>Repainted
                                                                                </option>
                                                                                <option value="repaired" {{$details[0]->bumper_rear_condition == "repaired" ? 'selected' : ''}}>Repaired
                                                                                </option>
                                                                                <option value="Replaced" {{$details[0]->bumper_rear_condition == "Replaced" ? 'selected' : ''}}>Replaced</option>
                                                                                <option value="Dented" {{$details[0]->bumper_rear_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Faded" {{$details[0]->bumper_rear_condition == "Faded" ? 'selected' : ''}}>Faded</option>
                                                                                <option value="Ok" {{$details[0]->bumper_rear_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Damaged" {{$details[0]->bumper_rear_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>





                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                        </div>





                                                    </div>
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

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#accor_iconExamplecollapse2" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i> Bonnet/Hood

                                        </button>

                                    </h2>

                                    <div id="accor_iconExamplecollapse2" class="accordion-collapse collapse  " aria-labelledby="address1" data-bs-parent="#address">

                                        <div class="accordion-body">



                                            <div class="row">



                                                <div class="col-lg-12 col-12 col-sm-12 col-xm-12">
                                                    <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                        <h5>Subpart</h5>
                                                        <div class="row">
                                                            <div class="col-md-6 mt-2">
                                                                <select class="form-control" required name="boonet_subpart_status">
                                                                    <option>Status </option>
                                                                    <option {{$details[0]->boonet_subpart_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                    <option {{$details[0]->boonet_subpart_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6 mt-2">
                                                                <select class="form-control" required name="boonet_subpart_condition">

                                                                <option value=""> Work Done/ Current
                                                                        Condition</option>
                                                                    <option value="scratched" {{$details[0]->boonet_subpart_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                    </option>
                                                                    <option value="repainted" {{$details[0]->boonet_subpart_condition == "repainted" ? 'selected' : ''}}>Repainted
                                                                    </option>
                                                                    <option value="repaired" {{$details[0]->boonet_subpart_condition == "repaired" ? 'selected' : ''}}>Repaired
                                                                    </option>
                                                                    <option value="Dented" {{$details[0]->boonet_subpart_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                    <option value="Damaged" {{$details[0]->boonet_subpart_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>

                                                                    <option value="Replaced" {{$details[0]->boonet_subpart_condition == "Replaced" ? 'selected' : ''}}>Replaced</option>
                                                                    <option value="Faded" {{$details[0]->boonet_subpart_condition == "Faded" ? 'selected' : ''}}>Faded</option>
                                                                    <option value="Ok" {{$details[0]->boonet_subpart_condition == "Ok" ? 'selected' : ''}}>Ok
                                                                    </option>
                                                                    <option value="Rusting" {{$details[0]->boonet_subpart_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>





                                                                </select>

                                                            </div>
                                                        </div>
                                                    </div>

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

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#accor_iconExamplecollapse3" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i> Roof

                                        </button>

                                    </h2>

                                    <div id="accor_iconExamplecollapse3" class="accordion-collapse collapse  " aria-labelledby="address1" data-bs-parent="#address">

                                        <div class="accordion-body">



                                            <div class="row">



                                                <div class="col-lg-12 col-12 col-sm-12 col-xm-12">
                                                    <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                        <h5>Subpart</h5>
                                                        <div class="row">
                                                            <div class="col-md-6 mt-2">
                                                                <select class="form-control" required name="roof_subpart_status">
                                                                    <option>Status </option>
                                                                    <option {{$details[0]->roof_subpart_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                    <option {{$details[0]->roof_subpart_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6 mt-2">
                                                                <select class="form-control" required name="roof_subpart_condition">

                                                                <option value=""> Work Done/ Current
                                                                        Condition</option>
                                                                    <option value="scratched" {{$details[0]->roof_subpart_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                    </option>
                                                                    <option value="repainted" {{$details[0]->roof_subpart_condition == "repainted" ? 'selected' : ''}}>Repainted
                                                                    </option>
                                                                    <option value="repaired" {{$details[0]->roof_subpart_condition == "repaired" ? 'selected' : ''}}>Repaired
                                                                    </option>
                                                                    <option value="Replaced" {{$details[0]->roof_subpart_condition == "Replaced" ? 'selected' : ''}}>Replaced</option>
                                                                    <option value="Faded" {{$details[0]->roof_subpart_condition == "Faded" ? 'selected' : ''}}>Faded</option>
                                                                    <option value="Ok" {{$details[0]->roof_subpart_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                    <option value="Dented" {{$details[0]->roof_subpart_condition == "Dented" ? 'selected' : ''}}>Dented</option>







                                                                </select>

                                                            </div>
                                                        </div>
                                                    </div>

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

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#accor_iconExamplecollapse4" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i> Fender

                                        </button>

                                    </h2>

                                    <div id="accor_iconExamplecollapse4" class="accordion-collapse collapse  " aria-labelledby="shodetailss" data-bs-parent="#shodetailss">

                                        <div class="accordion-body">




                                            <div class="row">



                                                <div class="col-lg-12 col-12 col-sm-12 col-xm-12">
                                                    <div class="row">

                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>LHS</h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="fender_lhs_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->fender_lhs_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->fender_lhs_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="fender_lhs_condition">


                                                                            <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched" {{$details[0]->fender_lhs_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>
                                                                                <option value="repainted" {{$details[0]->fender_lhs_condition == "repainted" ? 'selected' : ''}}>Repainted
                                                                                </option>
                                                                                <option value="Dented" {{$details[0]->fender_lhs_condition == "Dented" ? 'selected' : ''}}>Dented</option>

                                                                                <option value="repaired" {{$details[0]->fender_lhs_condition == "repaired" ? 'selected' : ''}}>Repaired
                                                                                </option>
                                                                                <option value="Replaced" {{$details[0]->fender_lhs_condition == "Replaced" ? 'selected' : ''}}>Replaced</option>
                                                                                <option value="Faded" {{$details[0]->fender_lhs_condition == "Faded" ? 'selected' : ''}}>Faded</option>
                                                                                <option value="Ok" {{$details[0]->fender_lhs_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Damaged" {{$details[0]->fender_lhs_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->fender_lhs_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>




                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-6">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>RHS</h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="fender_rhs_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->fender_rhs_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->fender_rhs_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="fender_rhs_condition">
                                                                            <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched" {{$details[0]->fender_rhs_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>
                                                                                <option value="repainted" {{$details[0]->fender_rhs_condition == "repainted" ? 'selected' : ''}}>Repainted
                                                                                </option>
                                                                                <option value="Dented" {{$details[0]->fender_rhs_condition == "Dented" ? 'selected' : ''}}>Dented</option>

                                                                                <option value="repaired" {{$details[0]->fender_rhs_condition == "repaired" ? 'selected' : ''}}>Repaired
                                                                                </option>
                                                                                <option value="Replaced" {{$details[0]->fender_rhs_condition == "Replaced" ? 'selected' : ''}}>Replaced</option>
                                                                                <option value="Faded" {{$details[0]->fender_rhs_condition == "Faded" ? 'selected' : ''}}>Faded</option>
                                                                                <option value="Ok" {{$details[0]->fender_rhs_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Damaged" {{$details[0]->fender_rhs_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->fender_rhs_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>


                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                        </div>





                                                    </div>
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

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#accor_iconExamplecollapse5" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i> Door

                                        </button>

                                    </h2>

                                    <div id="accor_iconExamplecollapse5" class="accordion-collapse collapse  " aria-labelledby="shodetailss" data-bs-parent="#shodetailss">

                                        <div class="accordion-body">




                                            <div class="row">



                                                <div class="col-lg-12 col-12 col-sm-12 col-xm-12">
                                                    <div class="row">

                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>LHS Front</h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="door_lhs_front_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->door_lhs_front_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->door_lhs_front_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="door_lhs_front_condition">

                                                                            <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched" {{$details[0]->door_lhs_front_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>
                                                                                <option value="repainted" {{$details[0]->door_lhs_front_condition == "repainted" ? 'selected' : ''}}>Repainted
                                                                                </option>
                                                                                <option value="repaired" {{$details[0]->door_lhs_front_condition == "repaired" ? 'selected' : ''}}>Repaired
                                                                                </option>
                                                                                <option value="Replaced" {{$details[0]->door_lhs_front_condition == "Replaced" ? 'selected' : ''}}>Replaced</option>
                                                                                <option value="Faded" {{$details[0]->door_lhs_front_condition == "Faded" ? 'selected' : ''}}>Faded</option>
                                                                                <option value="Ok" {{$details[0]->door_lhs_front_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Dented" {{$details[0]->door_lhs_front_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Damaged" {{$details[0]->door_lhs_front_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->door_lhs_front_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>


                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>LHS Rear </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="door_rhs_rear_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->door_rhs_rear_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->door_rhs_rear_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="door_rhs_rear_condition">


                                                                            <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched" {{$details[0]->door_rhs_rear_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>
                                                                                <option value="repainted" {{$details[0]->door_rhs_rear_condition == "repainted" ? 'selected' : ''}}>Repainted
                                                                                </option>
                                                                                <option value="repaired" {{$details[0]->door_rhs_rear_condition == "repaired" ? 'selected' : ''}}>Repaired
                                                                                </option>
                                                                                <option value="Replaced" {{$details[0]->door_rhs_rear_condition == "Replaced" ? 'selected' : ''}}>Replaced</option>
                                                                                <option value="Faded" {{$details[0]->door_rhs_rear_condition == "Faded" ? 'selected' : ''}}>Faded</option>
                                                                                <option value="Ok" {{$details[0]->door_rhs_rear_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Dented" {{$details[0]->door_rhs_rear_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Damaged" {{$details[0]->door_rhs_rear_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->door_rhs_rear_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>



                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>RHS Front</h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="door_rhs_front_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->bumper_front_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->bumper_front_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="door_rhs_front_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                    <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched" {{$details[0]->door_rhs_front_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>
                                                                                <option value="repainted" {{$details[0]->door_rhs_front_condition == "repainted" ? 'selected' : ''}}>Repainted
                                                                                </option>
                                                                                <option value="repaired" {{$details[0]->door_rhs_front_condition == "repaired" ? 'selected' : ''}}>Repaired
                                                                                </option>
                                                                                <option value="Replaced" {{$details[0]->door_rhs_front_condition == "Replaced" ? 'selected' : ''}}>Replaced</option>
                                                                                <option value="Faded" {{$details[0]->door_rhs_front_condition == "Faded" ? 'selected' : ''}}>Faded</option>
                                                                                <option value="Ok" {{$details[0]->door_rhs_front_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Dented" {{$details[0]->door_rhs_front_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Damaged" {{$details[0]->door_rhs_front_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->door_rhs_front_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>







                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                        </div>





                                                    </div>
                                                </div>

                                            </div>


                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <!-- PILLER -->
                        <div id="cardetails" class="mb-3">

                            <div class="accordion custom-accordionwithicon" id="shodetailss">

                                <div class="accordion-item">

                                    <h2 class="accordion-header" id="address">

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#accor_iconExamplecollapse6" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i> Pillar

                                        </button>

                                    </h2>

                                    <div id="accor_iconExamplecollapse6" class="accordion-collapse collapse  " aria-labelledby="shodetailss" data-bs-parent="#shodetailss">

                                        <div class="accordion-body">




                                            <div class="row">



                                                <div class="col-lg-12 col-12 col-sm-12 col-xm-12">
                                                    <div class="row">

                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>RHS Rear</h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="pillar_rhs_rear_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->pillar_rhs_rear_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->pillar_rhs_rear_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="pillar_rhs_rear_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched" {{$details[0]->pillar_rhs_rear_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>
                                                                                <option value="repainted" {{$details[0]->pillar_rhs_rear_condition == "repainted" ? 'selected' : ''}}>Repainted
                                                                                </option>
                                                                                <option value="repaired" {{$details[0]->pillar_rhs_rear_condition == "repaired" ? 'selected' : ''}}>Repaired
                                                                                </option>
                                                                                <option value="Replaced" {{$details[0]->pillar_rhs_rear_condition == "Replaced" ? 'selected' : ''}}>Replaced</option>
                                                                                <option value="Ok" {{$details[0]->pillar_rhs_rear_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Dented" {{$details[0]->pillar_rhs_rear_condition == "Dented" ? 'selected' : ''}}>Dented</option>


                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>LHS A </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="pillar_lhs_a_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->pillar_lhs_a_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->pillar_lhs_a_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="pillar_lhs_a_condition">

                                                                            <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched"  {{$details[0]->pillar_lhs_a_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>
                                                                                <option value="repainted"  {{$details[0]->pillar_lhs_a_condition == "repainted" ? 'selected' : ''}}>Repainted
                                                                                </option>
                                                                                <option value="repaired"  {{$details[0]->pillar_lhs_a_condition == "repaired" ? 'selected' : ''}}>Repaired
                                                                                </option>
                                                                                <option value="Replaced"  {{$details[0]->pillar_lhs_a_condition == "Replaced" ? 'selected' : ''}}>Replaced</option>

                                                                                <option value="Ok"  {{$details[0]->pillar_lhs_a_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Dented"  {{$details[0]->pillar_lhs_a_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Damaged"  {{$details[0]->pillar_lhs_a_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting"  {{$details[0]->pillar_lhs_a_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>



                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>LHS B</h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="pillar_lhs_b_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->pillar_lhs_b_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->pillar_lhs_b_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="pillar_lhs_b_condition">

                                                                            <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched"  {{$details[0]->pillar_lhs_b_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>
                                                                                <option value="repainted"  {{$details[0]->pillar_lhs_b_condition == "repainted" ? 'selected' : ''}}>Repainted
                                                                                </option>
                                                                                <option value="repaired"  {{$details[0]->pillar_lhs_b_condition == "repaired" ? 'selected' : ''}}>Repaired
                                                                                </option>
                                                                                <option value="Replaced"  {{$details[0]->pillar_lhs_b_condition == "Replaced" ? 'selected' : ''}}>Replaced</option>

                                                                                <option value="Ok"  {{$details[0]->pillar_lhs_b_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Dented"  {{$details[0]->pillar_lhs_b_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Damaged"  {{$details[0]->pillar_lhs_b_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting"  {{$details[0]->pillar_lhs_b_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>











                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>LHS C </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="pillar_lhs_c_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->pillar_lhs_c_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->pillar_lhs_c_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="pillar_lhs_c_condition">

                                                                            <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched"  {{$details[0]->pillar_lhs_c_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>
                                                                                <option value="repainted"  {{$details[0]->pillar_lhs_c_condition == "repainted" ? 'selected' : ''}}>Repainted
                                                                                </option>
                                                                                <option value="repaired"  {{$details[0]->pillar_lhs_c_condition == "repaired" ? 'selected' : ''}}>Repaired
                                                                                </option>
                                                                                <option value="Replaced"  {{$details[0]->pillar_lhs_c_condition == "Replaced" ? 'selected' : ''}}>Replaced</option>

                                                                                <option value="Ok"  {{$details[0]->pillar_lhs_c_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Dented"  {{$details[0]->pillar_lhs_c_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Damaged"  {{$details[0]->pillar_lhs_c_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting"  {{$details[0]->pillar_lhs_c_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>






                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>RHS A</h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="pillar_rhs_a_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->pillar_rhs_a_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->pillar_rhs_a_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="pillar_rhs_a_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>


                                                                                <option value="scratched"  {{$details[0]->pillar_rhs_a_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>
                                                                                <option value="repainted"  {{$details[0]->pillar_rhs_a_condition == "repainted" ? 'selected' : ''}}>Repainted
                                                                                </option>
                                                                                <option value="repaired"  {{$details[0]->pillar_rhs_a_condition == "repaired" ? 'selected' : ''}}>Repaired
                                                                                </option>
                                                                                <option value="Replaced"  {{$details[0]->pillar_rhs_a_condition == "Replaced" ? 'selected' : ''}}>Replaced</option>

                                                                                <option value="Ok"  {{$details[0]->pillar_rhs_a_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Dented"  {{$details[0]->pillar_rhs_a_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Damaged"  {{$details[0]->pillar_rhs_a_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting"  {{$details[0]->pillar_rhs_a_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>








                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>RHS B</h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="pillar_rhs_b_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->pillar_rhs_b_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->pillar_rhs_b_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="pillar_rhs_b_condition">


                                                                            <option value=""> Work Done/ Current
                                                                                    Condition</option>


                                                                                <option value="scratched"  {{$details[0]->pillar_rhs_b_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>
                                                                                <option value="repainted"  {{$details[0]->pillar_rhs_b_condition == "repainted" ? 'selected' : ''}}>Repainted
                                                                                </option>
                                                                                <option value="repaired"  {{$details[0]->pillar_rhs_b_condition == "repaired" ? 'selected' : ''}}>Repaired
                                                                                </option>
                                                                                <option value="Replaced"  {{$details[0]->pillar_rhs_b_condition == "Replaced" ? 'selected' : ''}}>Replaced</option>

                                                                                <option value="Ok"  {{$details[0]->pillar_rhs_b_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Dented"  {{$details[0]->pillar_rhs_b_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Damaged"  {{$details[0]->pillar_rhs_b_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting"  {{$details[0]->pillar_rhs_b_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>




                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>RHS C </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="pillar_rhs_c_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->pillar_rhs_c_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->pillar_rhs_c_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="pillar_rhs_c_condition">

                                                                            <option value=""> Work Done/ Current
                                                                                    Condition</option>


                                                                                <option value="scratched"  {{$details[0]->pillar_rhs_c_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>
                                                                                <option value="repainted"  {{$details[0]->pillar_rhs_c_condition == "repainted" ? 'selected' : ''}}>Repainted
                                                                                </option>
                                                                                <option value="repaired"  {{$details[0]->pillar_rhs_c_condition == "repaired" ? 'selected' : ''}}>Repaired
                                                                                </option>
                                                                                <option value="Replaced"  {{$details[0]->pillar_rhs_c_condition == "Replaced" ? 'selected' : ''}}>Replaced</option>

                                                                                <option value="Ok"  {{$details[0]->pillar_rhs_c_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Dented"  {{$details[0]->pillar_rhs_c_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Damaged"  {{$details[0]->pillar_rhs_c_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting"  {{$details[0]->pillar_rhs_c_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>





                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                        </div>





                                                    </div>
                                                </div>

                                            </div>


                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <!-- Running Border -->
                        <div id="cardetails" class="mb-3">

                            <div class="accordion custom-accordionwithicon" id="shodetailss">

                                <div class="accordion-item">

                                    <h2 class="accordion-header" id="address">

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#running" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i> Running Border

                                        </button>

                                    </h2>

                                    <div id="running" class="accordion-collapse collapse  " aria-labelledby="shodetailss" data-bs-parent="#shodetailss">

                                        <div class="accordion-body">




                                            <div class="row">



                                                <div class="col-lg-12 col-12 col-sm-12 col-xm-12">
                                                    <div class="row">

                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>RHS </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="running_border_rhs_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->running_border_rhs_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->running_border_rhs_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="running_border_rhs_condition">
                                                                            <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                            <option value="scratched" {{$details[0]->running_border_rhs_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>
                                                                                <option value="repainted" {{$details[0]->running_border_rhs_condition == "repainted" ? 'selected' : ''}}>Repainted
                                                                                </option>
                                                                                <option value="repaired" {{$details[0]->running_border_rhs_condition == "repaired" ? 'selected' : ''}}>Repaired
                                                                                </option>
                                                                                <option value="Replaced" {{$details[0]->running_border_rhs_condition == "Replaced" ? 'selected' : ''}}>Replaced</option>
                                                                                <option value="Ok" {{$details[0]->running_border_rhs_condition == "Ok" ? 'selected' : ''}}>Ok</option>

                                                                                <option value="Damaged" {{$details[0]->running_border_rhs_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->running_border_rhs_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>
                                                                                <option value="Dented" {{$details[0]->running_border_rhs_condition == "Dented" ? 'selected' : ''}}>Dented</option>
















                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-6">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>LHS </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="running_border_lhs_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->running_border_lhs_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->running_border_lhs_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="running_border_lhs_condition">



                                                                            <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                            <option value="scratched" {{$details[0]->running_border_lhs_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>
                                                                                <option value="repainted" {{$details[0]->running_border_lhs_condition == "repainted" ? 'selected' : ''}}>Repainted
                                                                                </option>
                                                                                <option value="repaired" {{$details[0]->running_border_lhs_condition == "repaired" ? 'selected' : ''}}>Repaired
                                                                                </option>
                                                                                <option value="Replaced" {{$details[0]->running_border_lhs_condition == "Replaced" ? 'selected' : ''}}>Replaced</option>
                                                                                <option value="Ok" {{$details[0]->running_border_lhs_condition == "Ok" ? 'selected' : ''}}>Ok</option>

                                                                                <option value="Damaged" {{$details[0]->running_border_lhs_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->running_border_lhs_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>
                                                                                <option value="Dented" {{$details[0]->running_border_lhs_condition == "Dented" ? 'selected' : ''}}>Dented</option>






                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>

                                                        </div>





                                                    </div>
                                                </div>

                                            </div>


                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>


                        <!-- Quarter Panel -->
                        <div id="cardetails" class="mb-3">

                            <div class="accordion custom-accordionwithicon" id="shodetailss">

                                <div class="accordion-item">

                                    <h2 class="accordion-header" id="address">

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#portel" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i> Quarter Panel

                                        </button>

                                    </h2>

                                    <div id="portel" class="accordion-collapse collapse  " aria-labelledby="shodetailss" data-bs-parent="#shodetailss">

                                        <div class="accordion-body">




                                            <div class="row">



                                                <div class="col-lg-12 col-12 col-sm-12 col-xm-12">
                                                    <div class="row">

                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>RHS </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="quarter_panel_rhs_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->quarter_panel_rhs_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->quarter_panel_rhs_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="quarter_panel_rhs_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                <option value="scratched" {{$details[0]->quarter_panel_rhs_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>
                                                                                <option value="repainted" {{$details[0]->quarter_panel_rhs_condition == "repainted" ? 'selected' : ''}}>Repainted
                                                                                </option>
                                                                                <option value="repaired" {{$details[0]->quarter_panel_rhs_condition == "repaired" ? 'selected' : ''}}>Repaired
                                                                                </option>
                                                                                <option value="Replaced" {{$details[0]->quarter_panel_rhs_condition == "Replaced" ? 'selected' : ''}}>Replaced</option>
                                                                                <option value="Faded" {{$details[0]->quarter_panel_rhs_condition == "Faded" ? 'selected' : ''}}>Faded</option>
                                                                                <option value="Ok" {{$details[0]->quarter_panel_rhs_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Dented" {{$details[0]->quarter_panel_rhs_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Damaged" {{$details[0]->quarter_panel_rhs_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->quarter_panel_rhs_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>



                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-6">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>LHS </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="quarter_panel_lhs_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->quarter_panel_lhs_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->quarter_panel_lhs_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="quarter_panel_lhs_condition">
                                                                            <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                <option value="scratched" {{$details[0]->quarter_panel_lhs_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>
                                                                                <option value="repainted" {{$details[0]->quarter_panel_lhs_condition == "repainted" ? 'selected' : ''}}>Repainted
                                                                                </option>
                                                                                <option value="repaired" {{$details[0]->quarter_panel_lhs_condition == "repaired" ? 'selected' : ''}}>Repaired
                                                                                </option>
                                                                                <option value="Replaced" {{$details[0]->quarter_panel_lhs_condition == "Replaced" ? 'selected' : ''}}>Replaced</option>
                                                                                <option value="Faded" {{$details[0]->quarter_panel_lhs_condition == "Faded" ? 'selected' : ''}}>Faded</option>
                                                                                <option value="Ok" {{$details[0]->quarter_panel_lhs_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Dented" {{$details[0]->quarter_panel_lhs_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Damaged" {{$details[0]->quarter_panel_lhs_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->quarter_panel_lhs_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>




                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>

                                                        </div>





                                                    </div>
                                                </div>

                                            </div>


                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <!-- Dicky Door / Boot Door  -->
                        <div id="cardetails" class="mb-3">

                            <div class="accordion custom-accordionwithicon" id="shodetailss">

                                <div class="accordion-item">

                                    <h2 class="accordion-header" id="address">

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#door" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i> Dicky Door / Boot Door

                                        </button>

                                    </h2>

                                    <div id="door" class="accordion-collapse collapse  " aria-labelledby="shodetailss" data-bs-parent="#shodetailss">

                                        <div class="accordion-body">




                                            <div class="row">



                                                <div class="col-lg-12 col-12 col-sm-12 col-xm-12">
                                                    <div class="row">

                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="dicky_boot_door_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->dicky_boot_door_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->dicky_boot_door_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="dicky_boot_door_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                    <option value="scratched" {{$details[0]->dicky_boot_door_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>
                                                                                <option value="repainted" {{$details[0]->dicky_boot_door_condition == "repainted" ? 'selected' : ''}}>Repainted
                                                                                </option>
                                                                                <option value="repaired" {{$details[0]->dicky_boot_door_condition == "repaired" ? 'selected' : ''}}>Repaired
                                                                                </option>
                                                                                <option value="Replaced" {{$details[0]->dicky_boot_door_condition == "Replaced" ? 'selected' : ''}}>Replaced</option>
                                                                                <option value="Faded" {{$details[0]->dicky_boot_door_condition == "Faded" ? 'selected' : ''}}>Faded</option>
                                                                                <option value="Ok" {{$details[0]->dicky_boot_door_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Dented" {{$details[0]->dicky_boot_door_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Damaged" {{$details[0]->dicky_boot_door_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->dicky_boot_door_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>





                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>

                                                        </div>





                                                    </div>
                                                </div>

                                            </div>


                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>



                        <!-- Boot Floor   -->
                        <div id="cardetails" class="mb-3">

                            <div class="accordion custom-accordionwithicon" id="shodetailss">

                                <div class="accordion-item">

                                    <h2 class="accordion-header" id="address">

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#boot" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i> Boot Floor

                                        </button>

                                    </h2>

                                    <div id="boot" class="accordion-collapse collapse  " aria-labelledby="shodetailss" data-bs-parent="#shodetailss">

                                        <div class="accordion-body">




                                            <div class="row">



                                                <div class="col-lg-12 col-12 col-sm-12 col-xm-12">
                                                    <div class="row">

                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="boot_floor_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->boot_floor_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->boot_floor_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="boot_floor_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                    <option value="scratched" {{$details[0]->boot_floor_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>
                                                                                <option value="repainted" {{$details[0]->boot_floor_condition == "repainted" ? 'selected' : ''}}>Repainted
                                                                                </option>
                                                                                <option value="repaired" {{$details[0]->boot_floor_condition == "repaired" ? 'selected' : ''}}>Repaired
                                                                                </option>

                                                                                <option value="Ok" {{$details[0]->boot_floor_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Dented" {{$details[0]->boot_floor_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Damaged" {{$details[0]->boot_floor_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->boot_floor_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>








                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>

                                                        </div>





                                                    </div>
                                                </div>

                                            </div>


                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>



                        <!-- Apron   -->
                        <div id="cardetails" class="mb-3">

                            <div class="accordion custom-accordionwithicon" id="shodetailss">

                                <div class="accordion-item">

                                    <h2 class="accordion-header" id="address">

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#apron" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i> Apron

                                        </button>

                                    </h2>

                                    <div id="apron" class="accordion-collapse collapse  " aria-labelledby="shodetailss" data-bs-parent="#shodetailss">

                                        <div class="accordion-body">




                                            <div class="row">



                                                <div class="col-lg-12 col-12 col-sm-12 col-xm-12">
                                                    <div class="row">

                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="apron_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->apron_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->apron_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="apron_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>



                                                                                <option value="repainted" {{$details[0]->apron_condition == "repainted" ? 'selected' : ''}}>Repainted
                                                                                </option>
                                                                                <option value="repaired" {{$details[0]->apron_condition == "repaired" ? 'selected' : ''}}>Repaired
                                                                                </option>
                                                                                <option value="Ok" {{$details[0]->apron_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Dented" {{$details[0]->apron_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Damaged" {{$details[0]->apron_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->apron_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>







                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>

                                                        </div>





                                                    </div>
                                                </div>

                                            </div>


                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>






                        <!-- Firewall   -->
                        <div id="cardetails" class="mb-3">

                            <div class="accordion custom-accordionwithicon" id="shodetailss">

                                <div class="accordion-item">

                                    <h2 class="accordion-header" id="address">

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#firewell" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i> Firewall

                                        </button>

                                    </h2>

                                    <div id="firewell" class="accordion-collapse collapse" aria-labelledby="shodetailss" data-bs-parent="#shodetailss">

                                        <div class="accordion-body">




                                            <div class="row">



                                                <div class="col-lg-12 col-12 col-sm-12 col-xm-12">
                                                    <div class="row">

                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="firewall_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->firewall_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->firewall_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="firewall_condition">

                                                                                    <option value=""> Work Done/ Current
                                                                                    Condition</option>


                                                                                <option value="Ok" {{$details[0]->firewall_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Dented" {{$details[0]->firewall_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Damaged" {{$details[0]->firewall_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->firewall_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>
                                                                                <option value="Repaired" {{$details[0]->firewall_condition == "Repaired" ? 'selected' : ''}}>Repaired</option>

                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>

                                                        </div>





                                                    </div>
                                                </div>

                                            </div>


                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>


                        <!-- Cowl Top   -->
                        <div id="cardetails" class="mb-3">

                            <div class="accordion custom-accordionwithicon" id="shodetailss">

                                <div class="accordion-item">

                                    <h2 class="accordion-header" id="address">

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#cowl" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i> Cowl Top

                                        </button>

                                    </h2>

                                    <div id="cowl" class="accordion-collapse collapse  " aria-labelledby="shodetailss" data-bs-parent="#shodetailss">

                                        <div class="accordion-body">




                                            <div class="row">



                                                <div class="col-lg-12 col-12 col-sm-12 col-xm-12">
                                                    <div class="row">

                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="cowl_top_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->cowl_top_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->cowl_top_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="cowl_top_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="repaired" {{$details[0]->cowl_top_condition == "repaired" ? 'selected' : ''}}>Repaired
                                                                                </option>
                                                                                <option value="Replaced" {{$details[0]->cowl_top_condition == "Replaced" ? 'selected' : ''}}>Replaced</option>
                                                                                <option value="Ok" {{$details[0]->cowl_top_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Dented" {{$details[0]->cowl_top_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Damaged" {{$details[0]->cowl_top_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->cowl_top_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>



                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>

                                                        </div>





                                                    </div>
                                                </div>

                                            </div>


                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>





                        <!-- Lower Cross Member   -->
                        <div id="cardetails" class="mb-3">

                            <div class="accordion custom-accordionwithicon" id="shodetailss">

                                <div class="accordion-item">

                                    <h2 class="accordion-header" id="address">

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#lower" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i> Lower Cross Member

                                        </button>

                                    </h2>

                                    <div id="lower" class="accordion-collapse collapse  " aria-labelledby="shodetailss" data-bs-parent="#shodetailss">

                                        <div class="accordion-body">




                                            <div class="row">



                                                <div class="col-lg-12 col-12 col-sm-12 col-xm-12">
                                                    <div class="row">

                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="lower_cross_member_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->lower_cross_member_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->lower_cross_member_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="lower_cross_member_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                    <option value="repaired" {{$details[0]->lower_cross_member_condition == "repaired" ? 'selected' : ''}}>Repaired
                                                                                </option>
                                                                                <option value="Replaced" {{$details[0]->lower_cross_member_condition == "Replaced" ? 'selected' : ''}}>Replaced</option>
                                                                                <option value="Ok" {{$details[0]->lower_cross_member_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Dented" {{$details[0]->lower_cross_member_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Damaged" {{$details[0]->lower_cross_member_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->lower_cross_member_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>





                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>

                                                        </div>





                                                    </div>
                                                </div>

                                            </div>


                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>



                        <!-- Upper Cross Member(Bonnet Patti)   -->
                        <div id="cardetails" class="mb-3">

                            <div class="accordion custom-accordionwithicon" id="shodetailss">

                                <div class="accordion-item">

                                    <h2 class="accordion-header" id="address">

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#upper" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i> Upper Cross Member(Bonnet Patti)

                                        </button>

                                    </h2>

                                    <div id="upper" class="accordion-collapse collapse  " aria-labelledby="shodetailss" data-bs-parent="#shodetailss">

                                        <div class="accordion-body">




                                            <div class="row">



                                                <div class="col-lg-12 col-12 col-sm-12 col-xm-12">
                                                    <div class="row">

                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="upper_cross_member_boonet_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->upper_cross_member_boonet_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->upper_cross_member_boonet_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="upper_cross_member_boonet_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                    <option value="repainted" {{$details[0]->upper_cross_member_boonet_condition == "repainted" ? 'selected' : ''}}>Repainted
                                                                                </option>
                                                                                <option value="repaired" {{$details[0]->upper_cross_member_boonet_condition == "repaired" ? 'selected' : ''}}>Repaired
                                                                                </option>
                                                                                <option value="Replaced" {{$details[0]->upper_cross_member_boonet_condition == "Replaced" ? 'selected' : ''}}>Replaced</option>
                                                                                <option value="Ok" {{$details[0]->upper_cross_member_boonet_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Dented" {{$details[0]->upper_cross_member_boonet_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Damaged" {{$details[0]->upper_cross_member_boonet_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->upper_cross_member_boonet_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>

                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>

                                                        </div>





                                                    </div>
                                                </div>

                                            </div>


                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>
                        <!-- Head Light Support   -->
                        <div id="cardetails" class="mb-3">

                            <div class="accordion custom-accordionwithicon" id="shodetailss">

                                <div class="accordion-item">

                                    <h2 class="accordion-header" id="address">

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#head" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i>Head Light Support

                                        </button>

                                    </h2>

                                    <div id="head" class="accordion-collapse collapse  " aria-labelledby="shodetailss" data-bs-parent="#shodetailss">

                                        <div class="accordion-body">




                                            <div class="row">



                                                <div class="col-lg-12 col-12 col-sm-12 col-xm-12">
                                                    <div class="row">

                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="head_light_support_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->head_light_support_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->head_light_support_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="head_light_support_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>


                                                                                    <option value="Broken" {{$details[0]->head_light_support_condition == "Broken" ? 'selected' : ''}}>Broken
                                                                                </option>
                                                                                <option value="Replaced" {{$details[0]->head_light_support_condition == "Replaced" ? 'selected' : ''}}>Replaced
                                                                                </option>
                                                                                <option value="repaired" {{$details[0]->head_light_support_condition == "repaired" ? 'selected' : ''}}>Repaired
                                                                                </option>
                                                                                <option value="Ok" {{$details[0]->head_light_support_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Damaged" {{$details[0]->head_light_support_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->head_light_support_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>
                                                                                <option value="Dented" {{$details[0]->head_light_support_condition == "Dented" ? 'selected' : ''}}>Dented</option>






                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>

                                                        </div>





                                                    </div>
                                                </div>

                                            </div>


                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>
                        <!-- Radiator Support    -->
                        <div id="cardetails" class="mb-3">

                            <div class="accordion custom-accordionwithicon" id="shodetailss">

                                <div class="accordion-item">

                                    <h2 class="accordion-header" id="address">

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#raditor" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i>Radiator Support

                                        </button>

                                    </h2>

                                    <div id="raditor" class="accordion-collapse collapse  " aria-labelledby="shodetailss" data-bs-parent="#shodetailss">

                                        <div class="accordion-body">




                                            <div class="row">



                                                <div class="col-lg-12 col-12 col-sm-12 col-xm-12">
                                                    <div class="row">

                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="radiator_support_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->radiator_support_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->radiator_support_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="radiator_support_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>




                                                                                <option value="Broken" {{$details[0]->radiator_support_condition == "Broken" ? 'selected' : ''}}>Broken
                                                                                </option>
                                                                                <option value="Replaced" {{$details[0]->radiator_support_condition == "Replaced" ? 'selected' : ''}}>Replaced
                                                                                </option>
                                                                                <option value="repaired" {{$details[0]->radiator_support_condition == "repaired" ? 'selected' : ''}}>Repaired
                                                                                </option>
                                                                                <option value="Ok" {{$details[0]->radiator_support_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Damaged" {{$details[0]->radiator_support_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->radiator_support_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>
                                                                                <option value="Dented" {{$details[0]->radiator_support_condition == "Dented" ? 'selected' : ''}}>Dented</option>








                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>

                                                        </div>





                                                    </div>
                                                </div>

                                            </div>


                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>
                        <!-- Front Show   -->
                        <div id="cardetails" class="mb-3">

                            <div class="accordion custom-accordionwithicon" id="shodetailss">

                                <div class="accordion-item">

                                    <h2 class="accordion-header" id="address">

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#front" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i>Front Show

                                        </button>

                                    </h2>

                                    <div id="front" class="accordion-collapse collapse  " aria-labelledby="shodetailss" data-bs-parent="#shodetailss">

                                        <div class="accordion-body">




                                            <div class="row">



                                                <div class="col-lg-12 col-12 col-sm-12 col-xm-12">
                                                    <div class="row">

                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="front_show_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->front_show_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->front_show_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="front_show_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                    <option value="scratched" {{$details[0]->front_show_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>
                                                                                <option value="Broken" {{$details[0]->front_show_condition == "Broken" ? 'selected' : ''}}>Broken
                                                                                </option>

                                                                                <option value="Ok" {{$details[0]->front_show_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Damaged" {{$details[0]->front_show_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->front_show_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>
                                                                                <option value="Dented" {{$details[0]->front_show_condition == "Dented" ? 'selected' : ''}}>Dented</option>







                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>

                                                        </div>





                                                    </div>
                                                </div>

                                            </div>


                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>


                        <!-- Windshield -->
                        <div id="cardetails" class="mb-3">

                            <div class="accordion custom-accordionwithicon" id="shodetailss">

                                <div class="accordion-item">

                                    <h2 class="accordion-header" id="address">

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#wind" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i> Windshield

                                        </button>

                                    </h2>

                                    <div id="wind" class="accordion-collapse collapse  " aria-labelledby="shodetailss" data-bs-parent="#shodetailss">

                                        <div class="accordion-body">




                                            <div class="row">



                                                <div class="col-lg-12 col-12 col-sm-12 col-xm-12">
                                                    <div class="row">

                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Front </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="windshield_front_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->windshield_front_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->windshield_front_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="windshield_front_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>


                                                                                    <option value="scratched" {{$details[0]->windshield_front_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>
                                                                                <option value="Broken" {{$details[0]->windshield_front_condition == "Broken" ? 'selected' : ''}}>Broken
                                                                                </option>

                                                                                <option value="Replaced" {{$details[0]->windshield_front_condition == "Replaced" ? 'selected' : ''}}>Replaced</option>
                                                                                <option value="Ok" {{$details[0]->windshield_front_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Damaged" {{$details[0]->windshield_front_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->windshield_front_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>
                                                                                <option value="Dented" {{$details[0]->windshield_front_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Spot" {{$details[0]->windshield_front_condition == "Spot" ? 'selected' : ''}}>Spot</option>








                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-6">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Rear </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="windshield_rear_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->windshield_rear_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->windshield_rear_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="windshield_rear_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                    <option value="scratched" {{$details[0]->windshield_rear_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>
                                                                                <option value="Broken" {{$details[0]->windshield_rear_condition == "Broken" ? 'selected' : ''}}>Broken
                                                                                </option>

                                                                                <option value="Replaced" {{$details[0]->windshield_rear_condition == "Replaced" ? 'selected' : ''}}>Replaced</option>
                                                                                <option value="Ok" {{$details[0]->windshield_rear_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Damaged" {{$details[0]->windshield_rear_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->windshield_rear_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>
                                                                                <option value="Dented" {{$details[0]->windshield_rear_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Spot" {{$details[0]->windshield_rear_condition == "Spot" ? 'selected' : ''}}>Spot</option>










                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>

                                                        </div>





                                                    </div>
                                                </div>

                                            </div>


                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>
                        <!-- ORVM - Manual / Electrical - - -->
                        <div id="cardetails" class="mb-3">

                            <div class="accordion custom-accordionwithicon" id="shodetailss">

                                <div class="accordion-item">

                                    <h2 class="accordion-header" id="address">

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#orvm" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i> ORVM - Manual / Electrical

                                        </button>

                                    </h2>

                                    <div id="orvm" class="accordion-collapse collapse  " aria-labelledby="shodetailss" data-bs-parent="#shodetailss">

                                        <div class="accordion-body">

                                            <div class="row">

                                                <div class="col-lg-12 col-12 col-sm-12 col-xm-12">
                                                    <div class="row">

                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="m-1 alert" style="background-color:#f6f5fb;">
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="orvm_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->orvm_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->orvm_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="orvm_condition">
                                                                                <option value=""> Work Done/ Current Condition</option>


                                                                                <option value="scratched" {{$details[0]->orvm_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>
                                                                                <option value="Broken" {{$details[0]->orvm_condition == "Broken" ? 'selected' : ''}}>Broken
                                                                                </option>

                                                                                <option value="Ok" {{$details[0]->orvm_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Dented" {{$details[0]->orvm_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Damaged" {{$details[0]->orvm_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->orvm_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>





                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>


                                                        </div>





                                                    </div>
                                                </div>

                                            </div>


                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>






                        <!-- Light -->
                        <div id="cardetails" class="mb-3">

                            <div class="accordion custom-accordionwithicon" id="shodetailss">

                                <div class="accordion-item">

                                    <h2 class="accordion-header" id="address">

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#accor_iconExamplecollapse6" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i> Light

                                        </button>

                                    </h2>

                                    <div id="accor_iconExamplecollapse6" class="accordion-collapse collapse  " aria-labelledby="shodetailss" data-bs-parent="#shodetailss">

                                        <div class="accordion-body">




                                            <div class="row">



                                                <div class="col-lg-12 col-12 col-sm-12 col-xm-12">
                                                    <div class="row">

                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>LHS Headlight</h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="light_lhs_headlight_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->light_lhs_headlight_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->light_lhs_headlight_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="light_lhs_headlight_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                    <option value="scratched"  {{$details[0]->light_lhs_headlight_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>

                                                                                <option value="Faded"  {{$details[0]->light_lhs_headlight_condition == "Faded" ? 'selected' : ''}}>Faded</option>
                                                                                <option value="Broken"  {{$details[0]->light_lhs_headlight_condition == "Broken" ? 'selected' : ''}}>Broken</option>
                                                                                <option value="Ok"  {{$details[0]->light_lhs_headlight_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Dented"  {{$details[0]->light_lhs_headlight_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Damaged"  {{$details[0]->light_lhs_headlight_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting"  {{$details[0]->light_lhs_headlight_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>


                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>LHS Taillight </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="light_lhs_taillight_stauts">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->light_lhs_taillight_stauts == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->light_lhs_taillight_stauts == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="light_lhs_taillight_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                    <option value="scratched"  {{$details[0]->light_lhs_taillight_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>

                                                                                <option value="Faded"  {{$details[0]->light_lhs_taillight_condition == "Faded" ? 'selected' : ''}}>Faded</option>
                                                                                <option value="Broken"  {{$details[0]->light_lhs_taillight_condition == "Broken" ? 'selected' : ''}}>Broken</option>
                                                                                <option value="Ok"  {{$details[0]->light_lhs_taillight_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Dented"  {{$details[0]->light_lhs_taillight_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Damaged"  {{$details[0]->light_lhs_taillight_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting"  {{$details[0]->light_lhs_taillight_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>

                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>RHS Headlight </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="light_rhs_headlight_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->light_rhs_headlight_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->light_rhs_headlight_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="light_rhs_headlight_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                    <option value="scratched"  {{$details[0]->light_rhs_headlight_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>

                                                                                <option value="Faded"  {{$details[0]->light_rhs_headlight_condition == "Faded" ? 'selected' : ''}}>Faded</option>
                                                                                <option value="Broken"  {{$details[0]->light_rhs_headlight_condition == "Broken" ? 'selected' : ''}}>Broken</option>
                                                                                <option value="Ok"  {{$details[0]->light_rhs_headlight_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Dented"  {{$details[0]->light_rhs_headlight_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Damaged"  {{$details[0]->light_rhs_headlight_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting"  {{$details[0]->light_rhs_headlight_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>











                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>RHS Taillight </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="light_rhs_taillight_stauts">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->light_rhs_taillight_stauts == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->light_rhs_taillight_stauts == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="light_rhs_taillight_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                    <option value="scratched"  {{$details[0]->light_rhs_taillight_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>

                                                                                <option value="Faded"  {{$details[0]->light_rhs_taillight_condition == "Faded" ? 'selected' : ''}}>Faded</option>
                                                                                <option value="Broken"  {{$details[0]->light_rhs_taillight_condition == "Broken" ? 'selected' : ''}}>Broken</option>
                                                                                <option value="Ok"  {{$details[0]->light_rhs_taillight_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Dented"  {{$details[0]->light_rhs_taillight_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Damaged"  {{$details[0]->light_rhs_taillight_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting"  {{$details[0]->light_rhs_taillight_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>






                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>LHS Fog Light </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="light_lhs_fog_light_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->light_lhs_fog_light_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->light_lhs_fog_light_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="light_lhs_fog_light_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                    <option value="scratched"  {{$details[0]->light_lhs_fog_light_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>

                                                                                <option value="Faded"  {{$details[0]->light_lhs_fog_light_condition == "Faded" ? 'selected' : ''}}>Faded</option>
                                                                                <option value="Broken"  {{$details[0]->light_lhs_fog_light_condition == "Broken" ? 'selected' : ''}}>Broken</option>
                                                                                <option value="Ok"  {{$details[0]->light_lhs_fog_light_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Dented"  {{$details[0]->light_lhs_fog_light_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Damaged"  {{$details[0]->light_lhs_fog_light_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting"  {{$details[0]->light_lhs_fog_light_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>


                                                                                <option value="NA"  {{$details[0]->light_lhs_fog_light_condition == "NA" ? 'selected' : ''}}>NA</option>








                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>RHS Fog Light</h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="light_rhs_fog_light_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->light_rhs_fog_light_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->light_rhs_fog_light_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="light_rhs_fog_light_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                    <option value="scratched"  {{$details[0]->light_rhs_fog_light_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>

                                                                                <option value="Faded"  {{$details[0]->light_rhs_fog_light_condition == "Faded" ? 'selected' : ''}}>Faded</option>
                                                                                <option value="Broken"  {{$details[0]->light_rhs_fog_light_condition == "Broken" ? 'selected' : ''}}>Broken</option>
                                                                                <option value="Ok"  {{$details[0]->light_rhs_fog_light_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Dented"  {{$details[0]->light_rhs_fog_light_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Damaged"  {{$details[0]->light_rhs_fog_light_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting"  {{$details[0]->light_rhs_fog_light_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>
                                                                                <option value="NA"  {{$details[0]->light_rhs_fog_light_condition == "NA" ? 'selected' : ''}}>NA</option>







                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>

                                                        </div>





                                                    </div>
                                                </div>

                                            </div>


                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>



                        <!-- Alloy Whee- - -->
                        <div id="cardetails" class="mb-3">

                            <div class="accordion custom-accordionwithicon" id="shodetailss">

                                <div class="accordion-item">

                                    <h2 class="accordion-header" id="address">

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#alloy" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i> Alloy Wheel

                                        </button>

                                    </h2>

                                    <div id="alloy" class="accordion-collapse collapse  " aria-labelledby="shodetailss" data-bs-parent="#shodetailss">

                                        <div class="accordion-body">




                                            <div class="row">



                                                <div class="col-lg-12 col-12 col-sm-12 col-xm-12">
                                                    <div class="row">

                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="alloy_wheel_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->alloy_wheel_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->alloy_wheel_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="alloy_wheel_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                    <option value="scratched" {{$details[0]->alloy_wheel_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>

                                                                                <option value="Ok" {{$details[0]->alloy_wheel_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Dented" {{$details[0]->alloy_wheel_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Damaged" {{$details[0]->alloy_wheel_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->alloy_wheel_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>





                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>


                                                        </div>





                                                    </div>
                                                </div>

                                            </div>


                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>






                        <!-- Tyres -->
                        <div id="cardetails" class="mb-3">

                            <div class="accordion custom-accordionwithicon" id="shodetailss">

                                <div class="accordion-item">

                                    <h2 class="accordion-header" id="address">

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#tyres" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i> Tyres

                                        </button>

                                    </h2>

                                    <div id="tyres" class="accordion-collapse collapse  " aria-labelledby="shodetailss" data-bs-parent="#shodetailss">

                                        <div class="accordion-body">




                                            <div class="row">



                                                <div class="col-lg-12 col-12 col-sm-12 col-xm-12">
                                                    <div class="row">

                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>LHS Front Tyre </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <input type="text" class="form-control" name="tyre_lhs_front_status" value="{{ $details[0]->tyre_lhs_front_status }}" placeholder="4-5 mm">
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="tyre_lhs_front_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                <option value="Good" {{$details[0]->tyre_lhs_front_condition == "Good" ? 'selected' : ''}}>Good (0 TO 40%)</option>
                                                                                <option value="Very Good" {{$details[0]->tyre_lhs_front_condition == "Very Good" ? 'selected' : ''}}>Very Good (40 TO 60%)</option>
                                                                                <option value="Excellent" {{$details[0]->tyre_lhs_front_condition == "Excellent" ? 'selected' : ''}}>Excellent (60 TO 80%)</option>

                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>RHS Front Tyre </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <input type="text" class="form-control" name="tyre_rhs_front_status" value="{{ $details[0]->tyre_rhs_front_status }}" placeholder="4-5 mm">
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="tyre_rhs_front_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                <option value="Good" {{$details[0]->tyre_rhs_front_condition == "Good" ? 'selected' : ''}}>Good (0 TO 40%)</option>
                                                                                <option value="Very Good" {{$details[0]->tyre_rhs_front_condition == "Very Good" ? 'selected' : ''}}>Very Good (40 TO 60%)</option>
                                                                                <option value="Excellent" {{$details[0]->tyre_rhs_front_condition == "Excellent" ? 'selected' : ''}}>Excellent (60 TO 80%)</option>





                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>LHS Rear Tyre </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <input type="text" class="form-control" name="tyre_lhs_rear_status" value="{{$details[0]->tyre_lhs_rear_status}}" placeholder="4-5 mm">
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="tyre_lhs_rear_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>


                                                                                <option value="Good" {{$details[0]->tyre_lhs_rear_condition == "Good" ? 'selected' : ''}}>Good (0 TO 40%)</option>
                                                                                <option value="Very Good" {{$details[0]->tyre_lhs_rear_condition == "Very Good" ? 'selected' : ''}}>Very Good (40 TO 60%)</option>
                                                                                <option value="Excellent" {{$details[0]->tyre_lhs_rear_condition == "Excellent" ? 'selected' : ''}}>Excellent (60 TO 80%)</option>



                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>RHS Rear Tyre </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <input type="text" class="form-control" name="tyre_rhs_rear_status" value="{{$details[0]->tyre_rhs_rear_status}}" placeholder="4-5 mm">
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="tyre_rhs_rear_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                <option value="Good" {{$details[0]->tyre_rhs_rear_condition == "Good" ? 'selected' : ''}}>Good (0 TO 40%)</option>
                                                                                <option value="Very Good" {{$details[0]->tyre_rhs_rear_condition == "Very Good" ? 'selected' : ''}}>Very Good (40 TO 60%)</option>
                                                                                <option value="Excellent" {{$details[0]->tyre_rhs_rear_condition == "Excellent" ? 'selected' : ''}}>Excellent (60 TO 80%)</option>



                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Spare Tyre </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <input type="text" class="form-control" name="tyre_spare_status" value="{{$details[0]->tyre_spare_status}}" placeholder="4-5 mm">
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="tyre_spare_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>


                                                                                <option value="Good" {{$details[0]->tyre_spare_condition == "Good" ? 'selected' : ''}}>Good (0 TO 40%)</option>
                                                                                <option value="Very Good" {{$details[0]->tyre_spare_condition == "Very Good" ? 'selected' : ''}}>Very Good (40 TO 60%)</option>
                                                                                <option value="Excellent" {{$details[0]->tyre_spare_condition == "Excellent" ? 'selected' : ''}}>Excellent (60 TO 80%)</option>






                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Grill </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="tyre_grill_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->pillar_lhs_a_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->pillar_lhs_a_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="tyre_grill_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                    <option value="Scratched" {{$details[0]->tyre_grill_condition == "Scratched" ? 'selected' : ''}}>Scratched </option>
                                                                                <option value="Damaged" {{$details[0]->tyre_grill_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Missing" {{$details[0]->tyre_grill_condition == "Missing" ? 'selected' : ''}}>Missing </option>
                                                                                <option value="Rusting" {{$details[0]->tyre_grill_condition == "Rusting" ? 'selected' : ''}}>Rusting </option>
                                                                                <option value="Ok" {{$details[0]->tyre_grill_condition == "Ok" ? 'selected' : ''}}>Ok </option>





                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                        </div>





                                                    </div>
                                                </div>

                                            </div>


                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>








                        <!-- Electricals + Interior -->
                        <div id="cardetails" class="mb-3">

                            <div class="accordion custom-accordionwithicon" id="shodetailss">

                                <div class="accordion-item">

                                    <h2 class="accordion-header" id="address">

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#interior" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i> Electricals + Interior

                                        </button>

                                    </h2>

                                    <div id="interior" class="accordion-collapse collapse  " aria-labelledby="shodetailss" data-bs-parent="#shodetailss">

                                        <div class="accordion-body">




                                            <div class="row">



                                                <div class="col-lg-12 col-12 col-sm-12 col-xm-12">
                                                    <div class="row">

                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>No. Of Power Windows </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <input type="number" name="electrical_interior_no_power_window_status" value="{{$details[0]->electrical_interior_no_power_window_status}}" class="form-control">
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" name="electrical_interior_no_power_window_condition" required>
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>



                                                                                <option value="Working" {{$details[0]->electrical_interior_no_power_window_condition == "Working" ? 'selected' : ''}}>Working
                                                                                </option>
                                                                                <option value="Not Working" {{$details[0]->electrical_interior_no_power_window_condition == "Not Working" ? 'selected' : ''}}>Not Working
                                                                                </option>
                                                                                <option value="Switch Broken" {{$details[0]->electrical_interior_no_power_window_condition == "Switch Broken" ? 'selected' : ''}}>Switch Broken
                                                                                </option>



                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>No. Of Airbags </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <input type="number" name="electrical_interior_airbags_status" value="{{$details[0]->electrical_interior_airbags_status}}" class="form-control">
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_airbags_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                    <option value="Ok" {{$details[0]->electrical_interior_airbags_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Damaged" {{$details[0]->electrical_interior_airbags_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->electrical_interior_airbags_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>
                                                                                <option value="Dented" {{$details[0]->electrical_interior_airbags_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="Damaged" {{$details[0]->electrical_interior_airbags_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->electrical_interior_airbags_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>



                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Power Windows </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_power_window_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->electrical_interior_power_window_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->electrical_interior_power_window_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_power_window_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>


                                                                                <option value="Working" {{$details[0]->electrical_interior_power_window_condition == "Working" ? 'selected' : ''}}>Working
                                                                                </option>
                                                                                <option value="Not Working" {{$details[0]->electrical_interior_power_window_condition == "Not Working" ? 'selected' : ''}}>Not Working
                                                                                </option>







                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Electrical </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_electrical_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->electrical_interior_electrical_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->electrical_interior_electrical_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_electrical_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                <option value="Damaged" {{$details[0]->electrical_interior_electrical_condition == "Damaged" ? 'selected' : ''}}> Damaged</option>
                                                                                <option value="Ok" {{$details[0]->electrical_interior_electrical_condition == "Ok" ? 'selected' : ''}}> Ok</option>





                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Interior Dashboard </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_interior_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->electrical_interior_interior_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->electrical_interior_interior_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_interior_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                <option value="scratched" {{$details[0]->electrical_interior_interior_condition == "scratched" ? 'selected' : ''}}>Scratched
                                                                                </option>
                                                                                <option value="Broken" {{$details[0]->electrical_interior_interior_condition == "Broken" ? 'selected' : ''}}>Broken
                                                                                </option>
                                                                                <option value="Ok" {{$details[0]->electrical_interior_interior_condition == "Ok" ? 'selected' : ''}}> Ok</option>







                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Airbag Feature </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_airbags_feature_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->electrical_interior_airbags_feature_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->electrical_interior_airbags_feature_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_airbags_feature_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>


                                                                                    <option value="Available" {{$details[0]->electrical_interior_airbags_feature_condition == " Available" ? 'selected' : ''}}>Available</option>
                                                                                <option value="Not Available" {{$details[0]->electrical_interior_airbags_feature_condition == "Not Available" ? 'selected' : ''}}>Not Available</option>
                                                                                <option value="Replaced" {{$details[0]->electrical_interior_airbags_feature_condition == "Replaced" ? 'selected' : ''}}>Replaced</option>

                                                                                <option value="Working" {{$details[0]->electrical_interior_airbags_feature_condition == "Working" ? 'selected' : ''}}>Working</option>
                                                                                <option value="Not Working" {{$details[0]->electrical_interior_airbags_feature_condition == "Not Working" ? 'selected' : ''}}>Not Working</option>






                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Music System</h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_music_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->electrical_interior_music_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->electrical_interior_music_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_music_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                    <option value="Working" {{$details[0]->electrical_interior_music_condition == "Working" ? 'selected' : ''}}>Working
                                                                                </option>
                                                                                <option value="Not Working" {{$details[0]->electrical_interior_music_condition == "Not Working" ? 'selected' : ''}}>Not Working
                                                                                </option>

                                                                                <option value="Ok" {{$details[0]->electrical_interior_music_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Damaged" {{$details[0]->electrical_interior_music_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->electrical_interior_music_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>
                                                                                <option value="Dented" {{$details[0]->electrical_interior_music_condition == "Dented" ? 'selected' : ''}}>Dented</option>







                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Leather Seat</h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_leather_seat_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->electrical_interior_leather_seat_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->electrical_interior_leather_seat_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_leather_seat_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>


                                                                                <option value="Cut" {{$details[0]->electrical_interior_leather_seat_condition == "Cut" ? 'selected' : ''}}>Cut
                                                                                </option>
                                                                                <option value="Torn" {{$details[0]->electrical_interior_leather_seat_condition == "Torn" ? 'selected' : ''}}>Torn
                                                                                </option>

                                                                                <option value="Ok" {{$details[0]->electrical_interior_leather_seat_condition == "Ok" ? 'selected' : ''}}>Ok</option>


                                                                                <option value="NA" {{$details[0]->electrical_interior_leather_seat_condition == "NA" ? 'selected' : ''}}>NA
                                                                                </option>
                                                                                <option value="Damaged"  {{$details[0]->electrical_interior_leather_seat_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting"  {{$details[0]->electrical_interior_leather_seat_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>








                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>






                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Fabric Seat</h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_fabric_seat_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->electrical_interior_fabric_seat_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->electrical_interior_fabric_seat_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_fabric_seat_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                    <option value="Cut" {{$details[0]->electrical_interior_fabric_seat_condition == "Cut" ? 'selected' : ''}}>Cut
                                                                                </option>
                                                                                <option value="Torn" {{$details[0]->electrical_interior_fabric_seat_condition == "Torn" ? 'selected' : ''}}>Torn
                                                                                </option>

                                                                                <option value="Good" {{$details[0]->electrical_interior_fabric_seat_condition == "Good" ? 'selected' : ''}}>Ok</option>


                                                                                <option value="NA" {{$details[0]->electrical_interior_fabric_seat_condition == "NA" ? 'selected' : ''}}>NA
                                                                                </option>

                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Sunroof</h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_sunroof_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->electrical_interior_sunroof_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->electrical_interior_sunroof_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_sunroof_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>




                                                                                <option value="Working" {{$details[0]->electrical_interior_sunroof_condition == "Working" ? 'selected' : ''}}>Working
                                                                                </option>
                                                                                <option value="Not Working" {{$details[0]->electrical_interior_sunroof_condition == "Not Working" ? 'selected' : ''}}>Not Working
                                                                                </option>
                                                                                <option value="Not Available" {{$details[0]->electrical_interior_sunroof_condition == "Not Available" ? 'selected' : ''}}>Not Available</option>
                                                                                <option value="Ok" {{$details[0]->electrical_interior_sunroof_condition == "Ok" ? 'selected' : ''}}>Ok</option>

                                                                                <option value="Damaged" {{$details[0]->electrical_interior_sunroof_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->electrical_interior_sunroof_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>
                                                                                <option value="Dented" {{$details[0]->electrical_interior_sunroof_condition == "Dented" ? 'selected' : ''}}>Dented</option>
                                                                                <option value="NA" {{$details[0]->electrical_interior_sunroof_condition == "NA" ? 'selected' : ''}}>NA</option>



                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Steering Mounted Audio Control</h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_steering_mounted_audio_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->electrical_interior_steering_mounted_audio_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->electrical_interior_steering_mounted_audio_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_steering_mounted_audio_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Working" {{$details[0]->electrical_interior_steering_mounted_audio_condition == "Working" ? 'selected' : ''}}>Working
                                                                                </option>
                                                                                <option value="Not Working" {{$details[0]->electrical_interior_steering_mounted_audio_condition == "Not Working" ? 'selected' : ''}}>Not Working
                                                                                </option>
                                                                                <option value="Broken" {{$details[0]->electrical_interior_steering_mounted_audio_condition == "Broken" ? 'selected' : ''}}>Broken
                                                                                </option>

                                                                                <option value="Ok" {{$details[0]->electrical_interior_steering_mounted_audio_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Damaged" {{$details[0]->electrical_interior_steering_mounted_audio_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->electrical_interior_steering_mounted_audio_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>
                                                                                <option value="Dented" {{$details[0]->electrical_interior_steering_mounted_audio_condition == "Dented" ? 'selected' : ''}}>Dented</option>




                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>ABS</h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_abs_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->electrical_interior_abs_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->electrical_interior_abs_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_abs_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                <option value="Available" {{$details[0]->electrical_interior_abs_condition == "Available" ? 'selected' : ''}}>Available
                                                                                </option>
                                                                                <option value="Not Available" {{$details[0]->electrical_interior_abs_condition == "Not Available" ? 'selected' : ''}}>Not Available
                                                                                </option>







                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Rear Defogger </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_rear_deforgger_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->electrical_interior_rear_deforgger_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->electrical_interior_rear_deforgger_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_rear_deforgger_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>


                                                                                <option value="Available" {{$details[0]->electrical_interior_rear_deforgger_condition == "Available" ? 'selected' : ''}}>Available
                                                                                </option>
                                                                                <option value="Not Available" {{$details[0]->electrical_interior_rear_deforgger_condition == "Not Available" ? 'selected' : ''}}>Not Available
                                                                                </option>







                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Reverse Camera </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_reverse_camera_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->electrical_interior_reverse_camera_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->electrical_interior_reverse_camera_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_reverse_camera_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                <option value="Working" {{$details[0]->electrical_interior_reverse_camera_condition == "Working" ? 'selected' : ''}}>Working
                                                                                </option>
                                                                                <option value="Not Working" {{$details[0]->electrical_interior_reverse_camera_condition == "Not Working" ? 'selected' : ''}}>Not Working
                                                                                </option>

                                                                                <option value="Ok" {{$details[0]->electrical_interior_reverse_camera_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="NA" {{$details[0]->electrical_interior_reverse_camera_condition == "NA" ? 'selected' : ''}}>NA</option>

                                                                                <option value="Damaged" {{$details[0]->electrical_interior_reverse_camera_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->electrical_interior_reverse_camera_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>
                                                                                <option value="Dented" {{$details[0]->electrical_interior_reverse_camera_condition == "Dented" ? 'selected' : ''}}>Dented</option>



                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Parking Sensor </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_parking_sensor_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->electrical_interior_parking_sensor_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->electrical_interior_parking_sensor_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_parking_sensor_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>


                                                                                <option value="Working" {{$details[0]->electrical_interior_parking_sensor_condition == "Working" ? 'selected' : ''}}>Working
                                                                                </option>
                                                                                <option value="Not Working" {{$details[0]->electrical_interior_parking_sensor_condition == "Not Working" ? 'selected' : ''}}> Not Working
                                                                                </option>

                                                                                <option value="Not Available" {{$details[0]->electrical_interior_parking_sensor_condition == "Not Available" ? 'selected' : ''}}>Not Available</option>
                                                                                <option value="Ok" {{$details[0]->electrical_interior_parking_sensor_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="NA" {{$details[0]->electrical_interior_parking_sensor_condition == "NA" ? 'selected' : ''}}>NA</option>
                                                                                <option value="Damaged" {{$details[0]->electrical_interior_parking_sensor_condition == "Damaged" ? 'Damaged' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->electrical_interior_parking_sensor_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>








                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>

                                                        </div>





                                                    </div>
                                                </div>

                                            </div>


                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>


                        <!-- Engine + Transmission -->
                        <div id="cardetails" class="mb-3">

                            <div class="accordion custom-accordionwithicon" id="shodetailss">

                                <div class="accordion-item">

                                    <h2 class="accordion-header" id="address">

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#transmission" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i> Engine + Transmission

                                        </button>

                                    </h2>

                                    <div id="transmission" class="accordion-collapse collapse  " aria-labelledby="shodetailss" data-bs-parent="#shodetailss">

                                        <div class="accordion-body">




                                            <div class="row">



                                                <div class="col-lg-12 col-12 col-sm-12 col-xm-12">
                                                    <div class="row">

                                                        <div class="row">

                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Engine </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_engine_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->electrical_transmission_engine_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->electrical_transmission_engine_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_engine_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                <option value="Abnormal Noise" {{$details[0]->electrical_transmission_engine_condition == "Abnormal Noise" ? 'selected' : ''}}>Abnormal Noise
                                                                                </option>
                                                                                <option value="Tappet Noise" {{$details[0]->electrical_transmission_engine_condition == "Tappet Noise" ? 'selected' : ''}}>Tappet Noise
                                                                                </option>
                                                                                <option value="Timming Noise" {{$details[0]->electrical_transmission_engine_condition == "Timming Noise" ? 'selected' : ''}}>Timming Noise
                                                                                </option>




                                                                                <option value="repaired" {{$details[0]->electrical_transmission_engine_condition == "repaired" ? 'selected' : ''}}>Repaired
                                                                                </option>
                                                                                <option value="Ok" {{$details[0]->electrical_transmission_engine_condition == "Ok" ? 'selected' : ''}}>Ok</option>

                                                                                <option value="Damaged"  {{$details[0]->electrical_transmission_engine_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>






                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Battery </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_batter_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->electrical_transmission_batter_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->electrical_transmission_batter_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_batter_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Good" {{$details[0]->electrical_transmission_batter_condition == "Good" ? 'selected' : ''}}>Good</option>
                                                                                <option value="Weak" {{$details[0]->electrical_transmission_batter_condition == "Weak" ? 'selected' : ''}}>Weak</option>



                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Engine Oil Level Dipstik </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_engine_oil_level_dipstik_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->electrical_transmission_engine_oil_level_dipstik_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->electrical_transmission_engine_oil_level_dipstik_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_engine_oil_level_dipstik_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Broken" {{$details[0]->electrical_transmission_engine_oil_level_dipstik_condition == "Broken" ? 'selected' : ''}}>Broken
                                                                                </option>
                                                                                <option value="Ok" {{$details[0]->electrical_transmission_engine_oil_level_dipstik_condition == "Ok" ? 'selected' : ''}}>Ok
                                                                                </option>





                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>



                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Engine Oil </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_engine_oil_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->electrical_transmission_engine_oil_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->electrical_transmission_engine_oil_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_engine_oil_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                <option value="Low" {{$details[0]->electrical_transmission_engine_oil_condition == "Low" ? 'selected' : ''}}>Low</option>
                                                                                <option value="Dirty" {{$details[0]->electrical_transmission_engine_oil_condition == "Dirty" ? 'selected' : ''}}>Dirty</option>
                                                                                <option value="Ok" {{$details[0]->electrical_transmission_engine_oil_condition == "Ok" ? 'selected' : ''}}>Ok</option>

                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>

                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Coolant </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_coolant_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->electrical_transmission_coolant_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->electrical_transmission_coolant_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_coolant_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                    <option value="Low" {{$details[0]->electrical_transmission_coolant_condition == "Low" ? 'selected' : ''}}>Low</option>
                                                                                <option value="Dirty" {{$details[0]->electrical_transmission_coolant_condition == "Dirty" ? 'selected' : ''}}>Dirty</option>
                                                                                <option value="Ok" {{$details[0]->electrical_transmission_coolant_condition == "Ok" ? 'selected' : ''}}>Ok</option>
                                                                                <option value="Damaged" {{$details[0]->electrical_transmission_coolant_condition == "Damaged" ? 'selected' : ''}}>Damaged</option>
                                                                                <option value="Rusting" {{$details[0]->electrical_transmission_coolant_condition == "Rusting" ? 'selected' : ''}}>Rusting</option>
                                                                                <option value="Dented" {{$details[0]->electrical_transmission_coolant_condition == "Dented" ? 'selected' : ''}}>Dented</option>





                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Engine Mounting </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_engine_mounting_status">
                                                                                <option value="">Status </option>

                                                                                <option {{$details[0]->electrical_transmission_engine_mounting_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->electrical_transmission_engine_mounting_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_engine_mounting_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Good" {{$details[0]->electrical_transmission_engine_mounting_condition == "Good" ? 'selected' : ''}}>Good
                                                                                </option>
                                                                                <option value="Excess Vibration" {{$details[0]->electrical_transmission_engine_mounting_condition == "Excess Vibration" ? 'selected' : ''}}>Excess Vibration
                                                                                </option>


                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Engine Sound </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_engine_sound_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->electrical_transmission_engine_sound_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->electrical_transmission_engine_sound_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_engine_sound_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Abnormal Noise" {{$details[0]->electrical_transmission_engine_sound_condition == "Abnormal Noise" ? 'selected' : ''}}>Abnormal Noise
                                                                                </option>
                                                                                <option value="Ok" {{$details[0]->electrical_transmission_engine_sound_condition == "Ok" ? 'selected' : ''}}>Ok
                                                                                </option>


                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Exhaust Smoke </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_exhaust_smoke_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->electrical_transmission_exhaust_smoke_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->electrical_transmission_exhaust_smoke_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_exhaust_smoke_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>


                                                                                <option value="Blue Smoke" {{$details[0]->electrical_transmission_exhaust_smoke_condition == "Blue Smoke" ? 'selected' : ''}}>Blue Smoke</option>
                                                                                <option value="Black Smoke" {{$details[0]->electrical_transmission_exhaust_smoke_condition == "Black Smoke" ? 'selected' : ''}}>Black Smoke</option>
                                                                                <option value="White Smoke" {{$details[0]->electrical_transmission_exhaust_smoke_condition == "White Smoke" ? 'selected' : ''}}>White Smoke</option>
                                                                                <option value="No Smoke" {{$details[0]->electrical_transmission_exhaust_smoke_condition == "No Smoke" ? 'selected' : ''}}>No Smoke</option>







                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Engine Permissible Blow by (Back Compression)
                                                                    </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_engine_permissible_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->electrical_transmission_engine_permissible_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->electrical_transmission_engine_permissible_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_engine_permissible_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>


                                                                                <option value="Yes" {{$details[0]->electrical_transmission_engine_permissible_condition == "Yes" ? 'selected' : ''}}>Yes
                                                                                </option>
                                                                                <option value="No" {{$details[0]->electrical_transmission_engine_permissible_condition == "No" ? 'selected' : ''}}>No
                                                                                </option>
                                                                                <option value="Permissible  Blow" {{$details[0]->electrical_transmission_engine_permissible_condition == "Permissible  Blow" ? 'selected' : ''}}>Permissible Blow (Ideal Condition)
                                                                                </option>








                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Clutch</h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_clutch_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->electrical_transmission_clutch_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->electrical_transmission_clutch_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_clutch_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>


                                                                                <option value="Good" {{$details[0]->electrical_transmission_clutch_condition == "Good" ? 'selected' : ''}}>Good
                                                                                </option>
                                                                                <option value="spongy" {{$details[0]->electrical_transmission_clutch_condition == "spongy" ? 'selected' : ''}}>spongy
                                                                                </option>

                                                                                <option value="Hard" {{$details[0]->electrical_transmission_clutch_condition == "Hard" ? 'selected' : ''}}>Hard
                                                                                </option>





                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>

                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Gear Shifting </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_gear_shifting_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->electrical_transmission_gear_shifting_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->electrical_transmission_gear_shifting_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_gear_shifting_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>


                                                                                <option value="Hard" {{$details[0]->electrical_transmission_gear_shifting_condition == "Hard" ? 'selected' : ''}}>Hard
                                                                                </option>
                                                                                <option value="Normal" {{$details[0]->electrical_transmission_gear_shifting_condition == "Normal" ? 'selected' : ''}}>Normal
                                                                                </option>





                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>









                                                        </div>





                                                    </div>
                                                </div>

                                            </div>


                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>





                        <!-- Steering/Suspension + Brakes -->
                        <div id="cardetails" class="mb-3">

                            <div class="accordion custom-accordionwithicon" id="shodetailss">

                                <div class="accordion-item">

                                    <h2 class="accordion-header" id="address">

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#steraing" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i> Steering/Suspension + Brakes
                                        </button>

                                    </h2>

                                    <div id="steraing" class="accordion-collapse collapse  " aria-labelledby="shodetailss" data-bs-parent="#shodetailss">

                                        <div class="accordion-body">




                                            <div class="row">



                                                <div class="col-lg-12 col-12 col-sm-12 col-xm-12">
                                                    <div class="row">

                                                        <div class="row">

                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Steering </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="steering_suspension_brakes_steering_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->steering_suspension_brakes_steering_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->steering_suspension_brakes_steering_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="steering_suspension_brakes_steering_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                <option value="Hard" {{$details[0]->steering_suspension_brakes_steering_condition == "Hard" ? 'selected' : ''}}>Hard
                                                                                </option>
                                                                                <option value="Noise" {{$details[0]->steering_suspension_brakes_steering_condition == "Noise" ? 'selected' : ''}}>Noise
                                                                                </option>
                                                                                <option value="Good" {{$details[0]->steering_suspension_brakes_steering_condition == "Good" ? 'selected' : ''}}>Good
                                                                                </option>





                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Suspension </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="steering_suspension_brakes_suspension_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->steering_suspension_brakes_suspension_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->steering_suspension_brakes_suspension_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="steering_suspension_brakes_suspension_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>


                                                                                <option value="Abnormal Noise" {{$details[0]->steering_suspension_brakes_suspension_condition == "Abnormal Noise" ? 'selected' : ''}}>Abnormal Noise
                                                                                </option>

                                                                                <option value="Good" {{$details[0]->steering_suspension_brakes_suspension_condition == "Good" ? 'selected' : ''}}>Good
                                                                                </option>





                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>

                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Brake </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="steering_suspension_brakes_braks_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->steering_suspension_brakes_braks_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->steering_suspension_brakes_braks_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="steering_suspension_brakes_braks_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>


                                                                                <option value="Noise" {{$details[0]->steering_suspension_brakes_braks_condition == "Noise" ? 'selected' : ''}}> Noise
                                                                                </option>
                                                                                <option value="Effective" {{$details[0]->steering_suspension_brakes_braks_condition == "Effective" ? 'selected' : ''}}> Effective
                                                                                </option>
                                                                                <option value="Not Effective" {{$details[0]->steering_suspension_brakes_braks_condition == "Not Effective" ? 'selected' : ''}}>Not Effective
                                                                                </option>


                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>











                                                        </div>





                                                    </div>
                                                </div>

                                            </div>


                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>





                        <!-- Air Conditioning -->
                        <div id="cardetails" class="mb-3">

                            <div class="accordion custom-accordionwithicon" id="shodetailss">

                                <div class="accordion-item">

                                    <h2 class="accordion-header" id="address">

                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#ac" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                                            <i class="ri-global-line"></i> Air Conditioning
                                        </button>

                                    </h2>

                                    <div id="ac" class="accordion-collapse collapse  " aria-labelledby="shodetailss" data-bs-parent="#shodetailss">

                                        <div class="accordion-body">




                                            <div class="row">



                                                <div class="col-lg-12 col-12 col-sm-12 col-xm-12">
                                                    <div class="row">

                                                        <div class="row">

                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>AC Cooling </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="air_coditioning_ac_cooling_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->air_coditioning_ac_cooling_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->air_coditioning_ac_cooling_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="air_coditioning_ac_cooling_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>


                                                                                <option value="Effective" {{$details[0]->air_coditioning_ac_cooling_condition == "Effective" ? 'selected' : ''}}>Effective
                                                                                </option>
                                                                                <option value="Not Effective" {{$details[0]->air_coditioning_ac_cooling_condition == "Not Effective" ? 'selected' : ''}}>Not Effective
                                                                                </option>

                                                                                <option value="Compressor Noise" {{$details[0]->air_coditioning_ac_cooling_condition == "Compressor Noise" ? 'selected' : ''}}>Compressor Noise
                                                                                </option>
                                                                                <option value="Blower noise" {{$details[0]->air_coditioning_ac_cooling_condition == "Blower noise" ? 'selected' : ''}}>Blower noise
                                                                                </option>
                                                                                <option value="Ac fan Noise" {{$details[0]->air_coditioning_ac_cooling_condition == "Ac fan Noise" ? 'selected' : ''}}>Ac fan Noise
                                                                                </option>





                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Heater </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="air_coditioning_heater_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->air_coditioning_heater_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->air_coditioning_heater_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="air_coditioning_heater_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                <option value="Effective" {{$details[0]->air_coditioning_heater_condition == "Effective" ? 'selected' : ''}}>Effective
                                                                                </option>
                                                                                <option value="Not Effective" {{$details[0]->air_coditioning_heater_condition == "Not Effective" ? 'selected' : ''}}>Not Effective
                                                                                </option>







                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>

                                                            <div class="col-md-4">

                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Climate Control AC </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="air_coditioning_climate_control_ac_status">
                                                                                <option>Status </option>
                                                                                <option {{$details[0]->air_coditioning_climate_control_ac_status == "ok" ? 'selected' : ''}} value="ok">Ok </option>
                                                                                <option {{$details[0]->air_coditioning_climate_control_ac_status == "notok" ? 'selected' : ''}} value="notok">Not Ok</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="air_coditioning_climate_control_ac_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                <option value="Available" {{$details[0]->air_coditioning_climate_control_ac_condition == "Available" ? 'selected' : ''}}>Available
                                                                                </option>
                                                                                <option value="Not Available" {{$details[0]->air_coditioning_climate_control_ac_condition == "Not Available" ? 'selected' : ''}}>Not Available
                                                                                </option>
                                                                                <option value="Compressor Noise" {{$details[0]->air_coditioning_climate_control_ac_condition == "Compressor Noise" ? 'selected' : ''}}>Compressor Noise
                                                                                </option>
                                                                                <option value="Blower noise" {{$details[0]->air_coditioning_climate_control_ac_condition == "Blower noise" ? 'selected' : ''}}>Blower noise
                                                                                </option>
                                                                                <option value="Ac fan Noise" {{$details[0]->air_coditioning_climate_control_ac_condition == "Ac fan Noise" ? 'selected' : ''}}>Ac fan Noise
                                                                                </option>



                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>











                                                        </div>





                                                    </div>
                                                </div>

                                            </div>


                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="col-md-12">
                            <textarea class="form-control" name="comments" placeholder="add your comments if any!"> {{$details[0]->comments ?? ''}}</textarea>
                        </div>












                    </div>

                    <div class="text-center m-5">
                        <button type="submit" class="btn btn-primary hstackloader ">Submit Data</button>
                    </div>

                </div>

            </div>

        </div>

    </div>

</form>


<script>
    //  add modal
    $(document).on('submit', '#inspectdetails', function(ev) {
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
                type: 'POST',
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
                        $(".hstackloader").html('Submit');
                        swal(result.message, ' ', 'success');
                        setTimeout(() => {
                            window.location.reload();

                        }, 2000)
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
                            window.location.href = "{{url('admin/inspections')}}";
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



@endsection()
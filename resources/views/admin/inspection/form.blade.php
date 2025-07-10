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
@php
$inspected = DB::table('inspect_details')->where('lead_id',$leadId)->first()
@endphp
@if(!empty($inspected) > 0 )
<form method="post" action="{{url('admin/inspections/image-upload')}}" id="inspectdetailsImages" enctype="multipart/form-data">
    @csrf()
    <input type="hidden" name="inspectDeatailId" value="{{$inspected->id}}">
    <div class="col-md-12 mt-3">
        <div class="card">
            <table class="table table-bordered table-prescription">
                <thead>
                    <tr>
                        <th>Inspection images</th>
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
</form>
@else
<form method="post" action="{{url('admin/inspections/review')}}" novalidate id="inspectdetails" enctype="multipart/form-data" autocomplete="off">
    @csrf()
    @method('post')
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
                                    <div id="accor_iconExamplecollapse1" class="accordion-collapse collapse active " aria-labelledby="accordionwithiconExample1" data-bs-parent="#accordionWithicon">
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="bumper_front_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="bumper_front_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>
                                                                                <option value="repainted">Repainted
                                                                                </option>
                                                                                <option value="repaired">Repaired
                                                                                </option>
                                                                                <option value="Replaced">Replaced</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Faded">Faded</option>
                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                            </select>
                                                                            <div class="error" id="bumper_front_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="bumper_rear_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="bumper_rear_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>
                                                                                <option value="repainted">Repainted
                                                                                </option>
                                                                                <option value="repaired">Repaired
                                                                                </option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Replaced">Replaced</option>
                                                                                <option value="Faded">Faded</option>
                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                            </select>
                                                                            <div class="error" id="bumper_rear_condition_error" class="text-danger"></div>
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
                                                                    <option value="">Status </option>
                                                                    <option value="ok">Ok </option>
                                                                    <option value="notok">Not Ok</option>
                                                                </select>
                                                                <div class="error" id="boonet_subpart_status_error" class="text-danger"></div>
                                                            </div>
                                                            <div class="col-md-6 mt-2">
                                                                <select class="form-control" required name="boonet_subpart_condition">
                                                                    <option value=""> Work Done/ Current
                                                                        Condition</option>
                                                                    <option value="scratched">Scratched
                                                                    </option>
                                                                    <option value="repainted">Repainted
                                                                    </option>
                                                                    <option value="repaired">Repaired
                                                                    </option>
                                                                    <option value="Dented">Dented</option>
                                                                    <option value="Damaged">Damaged</option>

                                                                    <option value="Replaced">Replaced</option>
                                                                    <option value="Faded">Faded</option>
                                                                    <option value="Ok">Ok
                                                                    </option>
                                                                    <option value="Rusting">Rusting</option>

                                                                </select>
                                                                <div class="error" id="boonet_subpart_condition_error" class="text-danger"></div>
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
                                                                    <option value="">Status </option>
                                                                    <option value="ok">Ok </option>
                                                                    <option value="notok">Not Ok</option>
                                                                </select>
                                                                <div class="error" id="roof_subpart_status_error" class="text-danger"></div>
                                                            </div>
                                                            <div class="col-md-6 mt-2">
                                                                <select class="form-control" required name="roof_subpart_condition">
                                                                    <option value=""> Work Done/ Current
                                                                        Condition</option>
                                                                    <option value="scratched">Scratched
                                                                    </option>
                                                                    <option value="repainted">Repainted
                                                                    </option>
                                                                    <option value="repaired">Repaired
                                                                    </option>
                                                                    <option value="Replaced">Replaced</option>
                                                                    <option value="Faded">Faded</option>
                                                                    <option value="Ok">Ok</option>
                                                                    <option value="Dented">Dented</option>

                                                                </select>
                                                                <div class="error" id="roof_subpart_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="fender_lhs_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="fender_lhs_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>
                                                                                <option value="repainted">Repainted
                                                                                </option>
                                                                                <option value="Dented">Dented</option>

                                                                                <option value="repaired">Repaired
                                                                                </option>
                                                                                <option value="Replaced">Replaced</option>
                                                                                <option value="Faded">Faded</option>
                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                            </select>
                                                                            <div class="error" id="fender_lhs_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="fender_rhs_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="fender_rhs_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>
                                                                                <option value="repainted">Repainted
                                                                                </option>
                                                                                <option value="repaired">Repaired
                                                                                </option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Replaced">Replaced</option>
                                                                                <option value="Faded">Faded</option>
                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                            </select>
                                                                            <div class="error" id="fender_rhs_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="door_lhs_front_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="door_lhs_front_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>
                                                                                <option value="repainted">Repainted
                                                                                </option>
                                                                                <option value="repaired">Repaired
                                                                                </option>
                                                                                <option value="Replaced">Replaced</option>
                                                                                <option value="Faded">Faded</option>
                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                            </select>
                                                                            <div class="error" id="door_lhs_front_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="door_rhs_rear_status" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="door_rhs_rear_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>
                                                                                <option value="repainted">Repainted
                                                                                </option>
                                                                                <option value="repaired">Repaired
                                                                                </option>
                                                                                <option value="Replaced">Replaced</option>
                                                                                <option value="Faded">Faded</option>
                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>

                                                                            </select>
                                                                            <div class="error" id="door_rhs_rear_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="door_rhs_front_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="door_rhs_front_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>
                                                                                <option value="repainted">Repainted
                                                                                </option>
                                                                                <option value="repaired">Repaired
                                                                                </option>
                                                                                <option value="Replaced">Replaced</option>
                                                                                <option value="Faded">Faded</option>
                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>

                                                                            </select>
                                                                            <div class="error" id="door_rhs_front_condition_error" class="text-danger"></div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>RHS Rear</h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="pillar_rhs_rear_status">
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="pillar_rhs_rear_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="pillar_rhs_rear_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>
                                                                                <option value="repainted">Repainted
                                                                                </option>
                                                                                <option value="repaired">Repaired
                                                                                </option>
                                                                                <option value="Replaced">Replaced</option>

                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                            </select>
                                                                            <div class="error" id="pillar_rhs_rear_condition_error" class="text-danger"></div>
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
                                                                    <h5>LHS A </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="pillar_lhs_a_status">
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="pillar_lhs_a_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="pillar_lhs_a_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>
                                                                                <option value="repainted">Repainted
                                                                                </option>
                                                                                <option value="repaired">Repaired
                                                                                </option>
                                                                                <option value="Replaced">Replaced</option>

                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>

                                                                            </select>
                                                                            <div class="error" id="pillar_lhs_a_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="pillar_lhs_b_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="pillar_lhs_b_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>
                                                                                <option value="repainted">Repainted
                                                                                </option>
                                                                                <option value="repaired">Repaired
                                                                                </option>
                                                                                <option value="Replaced">Replaced</option>

                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>

                                                                            </select>
                                                                            <div class="error" id="pillar_lhs_b_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="pillar_lhs_c_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="pillar_lhs_c_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>
                                                                                <option value="repainted">Repainted
                                                                                </option>
                                                                                <option value="repaired">Repaired
                                                                                </option>
                                                                                <option value="Replaced">Replaced</option>

                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>

                                                                            </select>
                                                                            <div class="error" id="pillar_lhs_c_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="pillar_rhs_a_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="pillar_rhs_a_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>
                                                                                <option value="repainted">Repainted
                                                                                </option>
                                                                                <option value="repaired">Repaired
                                                                                </option>
                                                                                <option value="Replaced">Replaced</option>

                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>

                                                                            </select>
                                                                            <div class="error" id="pillar_rhs_a_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="pillar_rhs_b_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="pillar_rhs_b_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>
                                                                                <option value="repainted">Repainted
                                                                                </option>
                                                                                <option value="repaired">Repaired
                                                                                </option>
                                                                                <option value="Replaced">Replaced</option>

                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>

                                                                            </select>
                                                                            <div class="error" id="pillar_rhs_b_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="pillar_rhs_c_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="pillar_rhs_c_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>
                                                                                <option value="repainted">Repainted
                                                                                </option>
                                                                                <option value="repaired">Repaired
                                                                                </option>
                                                                                <option value="Replaced">Replaced</option>
                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>

                                                                            </select>
                                                                            <div class="error" id="pillar_rhs_c_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="running_border_rhs_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="running_border_rhs_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>
                                                                                <option value="repainted">Repainted
                                                                                </option>
                                                                                <option value="repaired">Repaired
                                                                                </option>
                                                                                <option value="Replaced">Replaced</option>
                                                                                <option value="Ok">Ok</option>

                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                                <option value="Dented">Dented</option>
                                                                            </select>
                                                                            <div class="error" id="running_border_rhs_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="running_border_lhs_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="running_border_lhs_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>
                                                                                <option value="repainted">Repainted
                                                                                </option>
                                                                                <option value="repaired">Repaired
                                                                                </option>
                                                                                <option value="Replaced">Replaced</option>
                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                            </select>
                                                                            <div class="error" id="running_border_lhs_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="quarter_panel_rhs_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="quarter_panel_rhs_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>
                                                                                <option value="repainted">Repainted
                                                                                </option>
                                                                                <option value="repaired">Repaired
                                                                                </option>
                                                                                <option value="Replaced">Replaced</option>
                                                                                <option value="Faded">Faded</option>
                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                            </select>
                                                                            <div class="error" id="quarter_panel_rhs_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="quarter_panel_lhs_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="quarter_panel_lhs_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>
                                                                                <option value="repainted">Repainted
                                                                                </option>
                                                                                <option value="repaired">Repaired
                                                                                </option>
                                                                                <option value="Replaced">Replaced</option>
                                                                                <option value="Faded">Faded</option>
                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                            </select>
                                                                            <div class="error" id="quarter_panel_lhs_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="dicky_boot_door_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="dicky_boot_door_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>
                                                                                <option value="repainted">Repainted
                                                                                </option>
                                                                                <option value="repaired">Repaired
                                                                                </option>
                                                                                <option value="Replaced">Replaced</option>
                                                                                <option value="Faded">Faded</option>
                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                            </select>
                                                                            <div class="error" id="dicky_boot_door_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="boot_floor_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="boot_floor_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>
                                                                                <option value="repainted">Repainted
                                                                                </option>
                                                                                <option value="repaired">Repaired
                                                                                </option>

                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                            </select>
                                                                            <div class="error" id="boot_floor_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="apron_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="apron_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                <option value="repainted">Repainted
                                                                                </option>
                                                                                <option value="repaired">Repaired
                                                                                </option>
                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                            </select>
                                                                            <div class="error" id="apron_condition_error" class="text-danger"></div>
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
                                    <div id="firewell" class="accordion-collapse collapse  " aria-labelledby="shodetailss" data-bs-parent="#shodetailss">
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="firewall_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="firewall_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>


                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                                <option value="Repaired">Repaired</option>
                                                                            </select>
                                                                            <div class="error" id="firewall_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="cowl_top_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="cowl_top_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                </option>

                                                                                <option value="repaired">Repaired
                                                                                </option>
                                                                                <option value="Replaced">Replaced</option>
                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                            </select>
                                                                            <div class="error" id="cowl_top_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="lower_cross_member_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="lower_cross_member_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>


                                                                                <option value="repaired">Repaired
                                                                                </option>
                                                                                <option value="Replaced">Replaced</option>
                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                            </select>
                                                                            <div class="error" id="lower_cross_member_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="upper_cross_member_boonet_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="upper_cross_member_boonet_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                <option value="repainted">Repainted
                                                                                </option>
                                                                                <option value="repaired">Repaired
                                                                                </option>
                                                                                <option value="Replaced">Replaced</option>
                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                            </select>
                                                                            <div class="error" id="upper_cross_member_boonet_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="head_light_support_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="head_light_support_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Broken">Broken
                                                                                </option>
                                                                                <option value="Replaced">Replaced
                                                                                </option>
                                                                                <option value="repaired">Repaired
                                                                                </option>
                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                                <option value="Dented">Dented</option>
                                                                            </select>
                                                                            <div class="error" id="head_light_support_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="radiator_support_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="radiator_support_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Broken">Broken
                                                                                </option>
                                                                                <option value="Replaced">Replaced
                                                                                </option>
                                                                                <option value="repaired">Repaired
                                                                                </option>
                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                            </select>
                                                                            <div class="error" id="radiator_support_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="front_show_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="front_show_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>
                                                                                <option value="Broken">Broken
                                                                                </option>

                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                                <option value="Dented">Dented</option>
                                                                            </select>
                                                                            <div class="error" id="front_show_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="windshield_front_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="windshield_front_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>
                                                                                <option value="Broken">Broken
                                                                                </option>

                                                                                <option value="Replaced">Replaced</option>
                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Spot">Spot</option>

                                                                            </select>
                                                                            <div class="error" id="windshield_front_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="windshield_rear_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="windshield_rear_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>

                                                                                <option value="Broken">Broken
                                                                                </option>

                                                                                <option value="Replaced">Replaced</option>
                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                                <option value="Dented">Dented</option>
                                                                            </select>
                                                                            <div class="error" id="windshield_rear_condition_error" class="text-danger"></div>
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
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="orvm_status">
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="orvm_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="orvm_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>
                                                                                <option value="Broken">Broken
                                                                                </option>

                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                            </select>
                                                                            <div class="error" id="orvm_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="light_lhs_headlight_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="light_lhs_headlight_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>

                                                                                <option value="Faded">Faded</option>
                                                                                <option value="Broken">Broken</option>
                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                            </select>
                                                                            <div class="error" id="light_lhs_headlight_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="light_lhs_taillight_stauts_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="light_lhs_taillight_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>

                                                                                <option value="Faded">Faded</option>
                                                                                <option value="Broken">Broken</option>

                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                            </select>
                                                                            <div class="error" id="light_lhs_taillight_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="light_rhs_headlight_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="light_rhs_headlight_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>

                                                                                <option value="Faded">Faded</option>
                                                                                <option value="Broken">Broken</option>

                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                            </select>
                                                                            <div class="error" id="light_rhs_headlight_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="light_rhs_taillight_stauts_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="light_rhs_taillight_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>

                                                                                <option value="Faded">Faded</option>
                                                                                <option value="Broken">Broken</option>

                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                            </select>
                                                                            <div class="error" id="light_rhs_taillight_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="light_lhs_fog_light_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="light_lhs_fog_light_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>
                                                                                <option value="NA">NA
                                                                                </option>

                                                                                <option value="Faded">Faded</option>
                                                                                <option value="Broken">Broken</option>

                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                            </select>
                                                                            <div class="error" id="light_lhs_fog_light_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="light_rhs_fog_light_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="light_rhs_fog_light_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>
                                                                                <option value="NA">NA
                                                                                </option>

                                                                                <option value="Faded">Faded</option>
                                                                                <option value="Broken">Broken</option>

                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                            </select>
                                                                            <div class="error" id="light_rhs_fog_light_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="alloy_wheel_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="alloy_wheel_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>

                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                            </select>
                                                                            <div class="error" id="alloy_wheel_condition_error" class="text-danger"></div>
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
                                                                            <input type="text" class="form-control" name="tyre_lhs_front_status" placeholder="4-5 mm">
                                                                            <div class="error" id="tyre_lhs_front_status_error" class="text-danger" required></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="tyre_lhs_front_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Good">Good (0 TO 40%)</option>
                                                                                <option value="Very Good">Very Good (40 TO 60%)</option>
                                                                                <option value="Excellent">Excellent (60 TO 80%)</option>
                                                                            </select>
                                                                            <div class="error" id="tyre_lhs_front_condition_error" class="text-danger"></div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>RHS Front Tyre </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <input type="text" class="form-control" name="tyre_rhs_front_status" placeholder="4-5 mm">
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="tyre_rhs_front_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Good">Good (0 TO 40%)</option>
                                                                                <option value="Very Good">Very Good (40 TO 60%)</option>
                                                                                <option value="Excellent">Excellent (60 TO 80%)</option>
                                                                            </select>
                                                                            <div class="error" id="tyre_rhs_front_condition_error" class="text-danger"></div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>LHS Rear Tyre </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <input type="text" class="form-control" name="tyre_lhs_rear_status" placeholder="4-5 mm">
                                                                            <div class="error" id="tyre_lhs_rear_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="tyre_lhs_rear_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Good">Good (0 TO 40%)</option>
                                                                                <option value="Very Good">Very Good (40 TO 60%)</option>
                                                                                <option value="Excellent">Excellent (60 TO 80%)</option>
                                                                            </select>
                                                                            <div class="error" id="tyre_lhs_rear_condition_error" class="text-danger"></div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>RHS Rear Tyre </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <input type="text" required class="form-control" name="tyre_rhs_rear_status" placeholder="4-5 mm">
                                                                            <div class="error" id="tyre_rhs_rear_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="tyre_rhs_rear_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Good">Good (0 TO 40%)</option>
                                                                                <option value="Very Good">Very Good (40 TO 60%)</option>
                                                                                <option value="Excellent">Excellent (60 TO 80%)</option>
                                                                            </select>
                                                                            <div class="error" id="tyre_rhs_rear_condition_error" class="text-danger"></div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>Spare Tyre </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <input type="text" required class="form-control" name="tyre_spare_status" placeholder="4-5 mm">
                                                                            <div class="error" id="tyre_spare_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="tyre_spare_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Good">Good (0 TO 40%)</option>
                                                                                <option value="Very Good">Very Good (40 TO 60%)</option>
                                                                                <option value="Excellent">Excellent (60 TO 80%)</option>
                                                                            </select>
                                                                            <div class="error" id="tyre_spare_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="tyre_grill_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="tyre_grill_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Scratched">Scratched </option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Missing">Missing </option>
                                                                                <option value="Rusting">Rusting </option>
                                                                                <option value="Ok">Ok </option>

                                                                            </select>
                                                                            <div class="error" id="tyre_grill_condition_error" class="text-danger"></div>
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
                                                                            <input type="number" name="electrical_interior_no_power_window_status" value="0" class="form-control">
                                                                            <div class="error" id="electrical_interior_no_power_window_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_no_power_window_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Working">Working
                                                                                </option>
                                                                                <option value="Not Working">Not Working
                                                                                </option>
                                                                                <option value="Switch Broken">Switch Broken
                                                                                </option>

                                                                            </select>
                                                                            <div class="error" id="electrical_interior_no_power_window_condition_error" class="text-danger"></div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="m-1 alert " style="background-color:#f6f5fb;">
                                                                    <h5>No. Of Airbags </h5>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mt-2">
                                                                            <input type="number" name="electrical_interior_airbags_status" class="form-control">
                                                                            <div class="error" id="electrical_interior_airbags_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_airbags_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Air Bag Deployed">Air Bag Deployed
                                                                                </option>

                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_interior_airbags_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_interior_power_window_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_power_window_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Working ">Working
                                                                                </option>
                                                                                <option value="Not Working">Not Working
                                                                                </option>

                                                                            </select>
                                                                            <div class="error" id="electrical_interior_power_window_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="Ok">Ok </option>
                                                                                <option value="Not Ok">Not Ok </option>

                                                                            </select>
                                                                            <div class="error" id="electrical_interior_electrical_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_electrical_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Damaged"> Damaged</option>
                                                                                <option value="Ok"> Ok</option>

                                                                            </select>
                                                                            <div class="error" id="electrical_interior_electrical_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_interior_interior_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_interior_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="scratched">Scratched
                                                                                </option>
                                                                                <option value="Broken">Broken
                                                                                </option>
                                                                                <option value="Ok"> Ok</option>


                                                                            </select>
                                                                            <div class="error" id="electrical_interior_interior_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_interior_airbags_feature_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_airbags_feature_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                <option value="Available">Available</option>
                                                                                <option value="Not Available">Not Available</option>
                                                                                <option value="Replaced">Replaced</option>
                                                                                <option value="Working">Working</option>
                                                                                <option value="Not Working">Not Working</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_interior_airbags_feature_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_interior_music_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_music_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Working">Working
                                                                                </option>
                                                                                <option value="Not Working">Not Working
                                                                                </option>

                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                                <option value="Dented">Dented</option>

                                                                            </select>
                                                                            <div class="error" id="electrical_interior_music_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_interior_leather_seat_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_leather_seat_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Cut">Cut
                                                                                </option>
                                                                                <option value="Torn">Torn
                                                                                </option>

                                                                                <option value="Ok">Ok</option>
                                                                                <option value="NA">NA
                                                                                </option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>

                                                                            </select>
                                                                            <div class="error" id="electrical_interior_leather_seat_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_interior_fabric_seat_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_fabric_seat_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Cut">Cut
                                                                                </option>
                                                                                <option value="Torn">Torn
                                                                                </option>
                                                                                <option value="Good">Good
                                                                                </option>
                                                                                <option value="NA">NA
                                                                                </option>

                                                                            </select>
                                                                            <div class="error" id="electrical_interior_fabric_seat_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_interior_sunroof_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_sunroof_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Working">Working
                                                                                </option>
                                                                                <option value="Not Working">Not Working
                                                                                </option>
                                                                                <option value="Not Available">Not Available</option>
                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="NA">NA</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_interior_sunroof_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_interior_steering_mounted_audio_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_steering_mounted_audio_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Working">Working
                                                                                </option>
                                                                                <option value="Not Working">Not Working
                                                                                </option>
                                                                                <option value="Broken">Broken
                                                                                </option>

                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_interior_steering_mounted_audio_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_interior_abs_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_abs_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Available">Available
                                                                                </option>
                                                                                <option value="Not Available">Not Available
                                                                                </option>


                                                                            </select>
                                                                            <div class="error" id="electrical_interior_abs_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_interior_rear_deforgger_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_rear_deforgger_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Available">Available
                                                                                </option>
                                                                                <option value="Not Available">Not Available
                                                                                </option>

                                                                            </select>
                                                                            <div class="error" id="electrical_interior_rear_deforgger_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_interior_reverse_camera_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_reverse_camera_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Working">Working
                                                                                </option>
                                                                                <option value="Not Working">Not Working
                                                                                </option>

                                                                                <option value="Ok">Ok</option>
                                                                                <option value="NA">NA</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                                <option value="Dented">Dented</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>

                                                                            </select>
                                                                            <div class="error" id="electrical_interior_reverse_camera_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_interior_parking_sensor_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_interior_parking_sensor_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Working">Working
                                                                                </option>
                                                                                <option value="Not Working">Not Working
                                                                                </option>

                                                                                <option value="Not Available">Not Available</option>
                                                                                <option value="Ok">Ok</option>
                                                                                <option value="NA">NA</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                                <option value="Dented">Dented</option>

                                                                            </select>
                                                                            <div class="error" id="electrical_interior_parking_sensor_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_transmission_engine_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_engine_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                </option>
                                                                                <option value="Abnormal Noise">Abnormal Noise
                                                                                </option>
                                                                                <option value="Tappet Noise">Tappet Noise
                                                                                </option>
                                                                                <option value="Timming Noise">Timming Noise
                                                                                </option>




                                                                                <option value="repaired">Repaired
                                                                                </option>
                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Damaged">Damaged</option>


                                                                            </select>
                                                                            <div class="error" id="electrical_transmission_engine_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_transmission_batter_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_batter_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                <option value="Good">Good</option>
                                                                                <option value="Weak">Weak</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_transmission_batter_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_transmission_engine_oil_level_dipstik_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_engine_oil_level_dipstik_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                <option value="Broken">Broken
                                                                                </option>
                                                                                <option value="Ok">Ok
                                                                                </option>
                                                                            </select>
                                                                            <div class="error" id="electrical_transmission_engine_oil_level_dipstik_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_transmission_engine_oil_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_engine_oil_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>

                                                                                <option value="Low">Low</option>
                                                                                <option value="Dirty">Dirty</option>
                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>
                                                                                <option value="Dented">Dented</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_transmission_engine_oil_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_transmission_coolant_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_coolant_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Low">Low</option>
                                                                                <option value="Dirty">Dirty</option>
                                                                                <option value="Ok">Ok</option>
                                                                                <option value="Damaged">Damaged</option>
                                                                                <option value="Rusting">Rusting</option>


                                                                            </select>
                                                                            <div class="error" id="electrical_transmission_coolant_condition_error" class="text-danger"></div>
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
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_transmission_engine_mounting_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_engine_mounting_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Good">Good
                                                                                </option>
                                                                                <option value="Excess Vibration">Excess Vibration
                                                                                </option>

                                                                            </select>
                                                                            <div class="error" id="electrical_transmission_engine_mounting_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_transmission_engine_sound_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_engine_sound_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Abnormal Noise">Abnormal Noise
                                                                                </option>
                                                                                <option value="Ok">Ok
                                                                                </option>

                                                                            </select>
                                                                            <div class="error" id="electrical_transmission_engine_sound_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_transmission_exhaust_smoke_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_exhaust_smoke_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>


                                                                                <option value="Blue Smoke">Blue Smoke</option>
                                                                                <option value="Black Smoke">Black Smoke</option>
                                                                                <option value="White Smoke">White Smoke</option>
                                                                                <option value="No Smoke">No Smoke</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_transmission_exhaust_smoke_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_transmission_engine_permissible_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_engine_permissible_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Yes">Yes
                                                                                </option>
                                                                                <option value="No">No
                                                                                </option>
                                                                                <option value="Permissible  Blow">Permissible Blow (Ideal Condition)
                                                                                </option>

                                                                            </select>
                                                                            <div class="error" id="electrical_transmission_engine_permissible_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_transmission_clutch_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_clutch_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Good">Good
                                                                                </option>
                                                                                <option value="spongy">spongy
                                                                                </option>

                                                                                <option value="Hard">Hard
                                                                                </option>
                                                                                <option value="Weak">Weak
                                                                                </option>

                                                                            </select>
                                                                            <div class="error" id="electrical_transmission_clutch_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="electrical_transmission_gear_shifting_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="electrical_transmission_gear_shifting_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Hard">Hard
                                                                                </option>
                                                                                <option value="Normal">Normal
                                                                                </option>

                                                                            </select>
                                                                            <div class="error" id="electrical_transmission_gear_shifting_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="steering_suspension_brakes_steering_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="steering_suspension_brakes_steering_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Hard">Hard
                                                                                </option>
                                                                                <option value="Noise">Noise
                                                                                </option>
                                                                                <option value="Good">Good
                                                                                </option>

                                                                            </select>
                                                                            <div class="error" id="steering_suspension_brakes_steering_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="steering_suspension_brakes_suspension_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="steering_suspension_brakes_suspension_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Abnormal Noise">Abnormal Noise
                                                                                </option>

                                                                                <option value="Good">Good
                                                                                </option>
                                                                            </select>
                                                                            <div class="error" id="steering_suspension_brakes_suspension_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="steering_suspension_brakes_braks_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="steering_suspension_brakes_braks_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Noise">Noise
                                                                                </option>
                                                                                <option value="Effective">Effective
                                                                                </option>
                                                                                <option value="Not Effective">Not Effective
                                                                                </option>

                                                                            </select>
                                                                            <div class="error" id="steering_suspension_brakes_braks_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="air_coditioning_ac_cooling_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="air_coditioning_ac_cooling_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Effective">Effective
                                                                                </option>
                                                                                <option value="Not Effective">Not Effective
                                                                                </option>
                                                                                <option value="Not Effective">Not Effective
                                                                                </option>
                                                                                <option value="Compressor Noise">Compressor Noise
                                                                                </option>
                                                                                <option value="Blower noise">Blower noise
                                                                                </option>
                                                                                <option value="Ac fan Noise">Ac fan Noise
                                                                                </option>
                                                                            </select>
                                                                            <div class="error" id="air_coditioning_ac_cooling_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="air_coditioning_heater_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="air_coditioning_heater_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Effective">Effective
                                                                                </option>
                                                                                <option value="Not Effective">Not Effective
                                                                                </option>
                                                                            </select>
                                                                            <div class="error" id="air_coditioning_heater_condition_error" class="text-danger"></div>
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
                                                                                <option value="">Status </option>
                                                                                <option value="ok">Ok </option>
                                                                                <option value="notok">Not Ok</option>
                                                                            </select>
                                                                            <div class="error" id="air_coditioning_climate_control_ac_status_error" class="text-danger"></div>
                                                                        </div>
                                                                        <div class="col-md-6 mt-2">
                                                                            <select class="form-control" required name="air_coditioning_climate_control_ac_condition">
                                                                                <option value=""> Work Done/ Current
                                                                                    Condition</option>
                                                                                <option value="Available">Available
                                                                                </option>
                                                                                <option value="Not Available">Not Available
                                                                                </option>
                                                                                <option value="Compressor Noise">Compressor Noise
                                                                                </option>
                                                                                <option value="Blower noise">Blower noise
                                                                                </option>
                                                                                <option value="Ac fan Noise">Ac fan Noise
                                                                                </option>
                                                                            </select>
                                                                            <div class="error" id="air_coditioning_climate_control_ac_condition_error" class="text-danger"></div>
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
                            <textarea class="form-control" name="comments" placeholder="add your comments if any!"> </textarea>
                        </div>
                        <div class="allerrors" >
                            <ul  id ="allerrors" class="text-danger" >

                            </ul>

                        </div>


                    </div>
                    <div class="text-center m-5">
                        <button type="submit" class="btn btn-primary hstackloader ">Submit </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

@endif()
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
                type: 'post',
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
                        swal(result.message, ' ', 'success');
                        setTimeout(() => {
                            window.location.reload();
                        }, 2000)
                    } else {
                        swal(result.message, ' ', 'error');
                    }
                    $(".hstackloader").text('Submit');
                },
                error: function(show) {
                    $('#allerrors').html('');

                    $.each(show.responseJSON.errors, function(prefix, val) {
                        $('#' + prefix + '_error').text('Required');
                        $('#allerrors').append('<li>'+val[0]+'</li>');
                    });
                    $(".hstackloader").text('Submit');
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
@endsection()
@extends('admin.layout')
@section('request','active')

@section('content')

@php $vahaan = json_decode($checkVahanRecord->details); $detail = $vahaan->result ?? ''; @endphp



<style>
  .pricon {
    font-size: 1.3rem;
  }
</style>
<!-- pr layout start -->
<div class="col-xl-12">
  <div class="card">
    <div class="card-header">
      <h4 class="card-title mb-0">Purchasing Request</h4>
      @if(!empty($pr_docs) && $pr_docs->add_by !='')

      <p class="float-end" style="margin-top:-1.2rem;">Raised by  : 
      

        @php 
              $qcname =DB::table('users')->where('id',$pr_docs->add_by)->select('id','name')->first();
         @endphp


           <b class="text-info">{{$qcname->name ?? ''}}</b> 


      @endif()
      
      <br>
          @if(!empty($pr_docs) && $pr_docs->qc_approval  == 1)
              @php 
                $message = "Approved BY QC";
                $color  = 'success';
                $reason = '';


              @endphp

            @elseif(!empty($pr_docs) && $pr_docs->qc_approval  == 2)
            @php 

            $message = "Reject BY QC";
            $color  = 'danger';
            $reason = $pr_docs->reason
            @endphp

            @endif
            @if(!empty($pr_docs) && $pr_docs->qc_approval  != '')

            <span class="badge badge-label bg-{{$color ?? ''}} "><i class="mdi mdi-circle-medium"></i> {{  $message ?? ''}}             @if(!empty($request) && $request->qc_approval_date  != '') {{ $request->qc_approval_date ?? ''}} @endif()</span>
            @endif()
          <br>
            @if(!empty($reason))
            <b>Reason: </b>

            <span class="badge badge-label bg-info "><i class="mdi mdi-circle-medium"></i> {{  $reason ?? ''}}         </span>

            @else


<span class="badge badge-label bg-info  "><i class="mdi mdi-circle-medium"></i>QC Action Pending</span>
@endif

          
            @if(!empty($request) && $request->admin_approval  == 1)
              @php 
                $message = "Approved BY Admin";
                $color  = 'success';


              @endphp

            @elseif(!empty($request) && $request->admin_approval  == 2)
            @php 

            $message = "Rejected BY Admin";
            $color  = 'danger';
            @endphp

            @endif
            @if(!empty($request) && $request->admin_approval  != '0')

            <span class="badge badge-label bg-{{$color ?? ''}} "><i class="mdi mdi-circle-medium"></i> {{  $message ?? ''}}             @if(!empty($request) && $request->qc_approval_date  != '') {{ $request->qc_approval_date ?? ''}} @endif()</span>
            @else 

              <span class="badge badge-label bg-info  "><i class="mdi mdi-circle-medium"></i>Admin Action Pending</span>
            @endif
    
    
    
    </p>
    </div><!-- end card header -->
    <div class="card-body">

      <div class="step-arrow-nav mb-4">

        <ul class="nav nav-pills custom-nav nav-justified" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="steparrow-gen-info-tab" data-bs-toggle="pill" data-bs-target="#steparrow-gen-info" type="button" role="tab" aria-controls="steparrow-gen-info" aria-selected="true">Background Check</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" disabled id="steparrow-invoice-info-tab" data-bs-toggle="pill" data-bs-target="#steparrow-invoice-info" type="button" role="tab" aria-controls="bankdetails" aria-selected="true">Bank Details</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link " id="steparrow-description-info-tab" data-bs-target="#steparrow-description-info" type="button" role="tab" aria-controls="steparrow-description-info" aria-selected="false">Payment</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="pills-experience-tab"  data-bs-target="#pills-experience" type="button" role="tab" aria-controls="pills-experience" aria-selected="false">Buying Docket</button>
          </li>
        </ul>
      </div>

      <div class="tab-content">
        <div class="tab-pane fade show active" id="steparrow-gen-info" role="tabpanel" aria-labelledby="steparrow-gen-info-tab">


          <table class="table table-striped table-hover">
            <thead>
              <tr>
                <th scope="col">Details</th>
                <th scope="col">Details By UNIFICARS</th>
                <th scope="col">Details By API</th>
                <th scope="col">Validity</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <th scope="row">MAKE</th>

                @php similar_text($detail->model ?? '' , $lead->brand .' '.$cjdata->varient, $makeperc); @endphp

                @if($makeperc >= 50)
                @php
                $makecolor = 'success';
                $makecondition =1;



                @endphp


                @else()
                @php
                $makecolor = 'danger';
                $makecondition =0;

                @endphp

                @endif()





                @if(date('Y',strtotime($detail->regDate ?? '')) ==$lead->model )
                @php

                $makemodelcolor = 'success';
                $makemodelcondition =1;




                @endphp


                @else()
                @php
                $makemodelcolor = 'danger';
                $makemodelcondition =0;




                @endphp

                @endif()




                <td> <span class="text-{{$makecolor ?? ''}} "> {{$lead->brand ?? ''}} {{$cjdata->varient ?? ''}}</span></td>
                <td>{{ $detail->model ?? ''}}</td>
                <td>
                  @if($makecondition ==1)
                  <i class="ri-checkbox-circle-fill pricon text-success"></i>
                  @else

                  <i class=" ri-close-circle-fill pricon text-danger"></i>
                  @endif()


                </td>
              </tr>
              <tr>
                <th scope="row">MODEL</th>
                <td><span class="text-{{$makemodelcolor ?? ''}}">{{$lead->model ?? ''}}</span></td>
                <td>{{ date('Y',strtotime($detail->regDate ?? ''))}}</td>
                <td>
                  @if($makemodelcondition ==1)
                  <i class="ri-checkbox-circle-fill pricon text-success"></i>
                  @else

                  <i class=" ri-close-circle-fill pricon text-danger"></i>
                  @endif()
                </td>
              </tr>

              @switch($detail->ownerCount ?? 0)
              @case(1)
              @php $exactowner = '1st Owner' @endphp
              @break
              @case(2)
              @php $exactowner = '2nd Owner' @endphp
              @break

              @case(3)
              @php $exactowner = '3rd Owner' @endphp

              @break


              @case(4)
              @php $exactowner = '4rth Owner' @endphp

              @break

              @default
              @php $exactowner = $detail->ownerCount?? 0 @endphp

              @break





              @endswitch()


              @switch($cjdata->ownership)
              @case('1 Owner')
              @php $excatcjowner = '1st Owner' @endphp
              @break
              @case('2 Owner')
              @php $excatcjowner = '2nd Owner' @endphp
              @break

              @case('3 Owner')
              @php $excatcjowner = '3rd Owner' @endphp

              @break


              @case('4 Owner')
              @php $excatcjowner = '4rth Owner' @endphp

              @break

              @default
              @php $excatcjowner = $detail->ownerCount @endphp

              @break





              @endswitch()



              @if($excatcjowner == $exactowner)

              @php

              $exacrownercolor = 'success';
              $exacrownercondition =true;




              @endphp


              @else()
              @php
              $exacrownercolor = 'danger';
              $exacrownercondition =false;




              @endphp

              @endif()








              <tr>
                <th scope="row">OWNER</th>
                <td class="text-{{$exacrownercolor ?? ''}}">{{$excatcjowner ?? ''}}</td>
                <td>{{$exactowner ?? ''}}</td>
                <td>
                  @if($exacrownercondition ==true)
                  <i class="ri-checkbox-circle-fill pricon text-success"></i>
                  @else

                  <i class=" ri-close-circle-fill pricon text-danger"></i>
                  @endif()

                </td>
              </tr>

              <form method="POST" id="addchallan">
                <input type="hidden" name="leadid" value="{{$lead->id}}">
                @csrf()
                <tr>
                  <th scope="row">CHALLAN</th>
                  <td>
                    <select name="challanoccurence" class="form-select w-50" onchange="visiblechallan(this.value);" aria-label="Default select example">
                      <option selected value="">Select</option>
                      <option value="Yes" @if(!empty($pr_docs)) @if($pr_docs->challan == 'Yes') {{ 'selected' }} @endif()@endif(); >Yes</option>
                      <option value="No" @if(!empty($pr_docs)) @if($pr_docs->challan == 'No') {{ 'selected' }} @endif()@endif(); >No</option>
                    </select>

                    <br>
                    <div class="" id="uploadchallansec" style="display:none;">
                      <label for="formFile" class="form-label">Upload Challan </label>
                      <input class="form-control form-control-sm w-50" id="challanuploadinput" type="file" name="chllanproof" id="formFile" accept="image/png, image/gif, image/jpeg" />
                    </div>
                    <span class="text-success" id="showsuccesschallan"></span>
                  </td>
                  <td>
                    <input type="number" id="challanamt" name="challanamt" placeholder="Enter Challan Amount" value="@if(!empty($pr_docs)){{ $pr_docs->challanamt ?? 0 }}@endif()" class="form-control w-50" id="#">

                    <input type="submit" class="btn btn-primary btn-sm mt-4" id="uploadchallanbtn" style="display:none;" value="Submit">
                  </td>
                  <td>
                    @if(!empty($pr_docs) && ( !empty($pr_docs->challan_image) || !empty($pr_docs->challan) ))
                    <i class="ri-checkbox-circle-fill pricon text-success"></i>



                    @endif()
                    <span id="challantick" style="display:none;">
                      <i class="ri-checkbox-circle-fill pricon text-success"></i>
                    </span>
                    <!-- <i class="ri-close-circle-fill pricon text-danger"></i> -->

                  </td>
                </tr>
              </form>
              <form method="POST" id="addblacklist">
                @csrf()
                <tr>
                  <th scope="row">BLACKLIST</th>
                  <td>
                    <select name="blacklist" class="form-select w-50" aria-label="Default select example" onchange="visibleblacklist(this.value);">
                      <option value="">Select</option>
                      <option value="Yes" @if(!empty($pr_docs)) @if($pr_docs->blacklisted == 'Yes') {{ 'selected' }} @endif()@endif(); >Yes</option>
                      <option value="No" @if(!empty($pr_docs)) @if($pr_docs->blacklisted == 'No') {{ 'selected' }} @endif()@endif(); >No</option>
                    </select>
                    @if(!empty($pr_docs) && !empty($pr_docs->blacklisted_image))
                    <a href="{{asset('uploads/prdocx/'.$pr_docs->blacklisted_image)}}" target="__blank">View challan</a>

                    @endif()
                  </td>
                  <td>
                    <div id="uploadblacklistsec" style="display:none;">
                      <label for="formFileSm" class="form-label">Upload Blacklist</label>
                      <input id="blacklistdocupload" accept="image/png, image/gif, image/jpeg" name="addblacklist" class="form-control form-control-sm w-50" id="formFileSm" type="file">
                    </div>
                    <br>
                    <input type="submit" style="display:none;" class="btn btn-primary btn-sm" id="uploadblacklistbtn" value="Submit">
                  </td>
                  <input type="hidden" name="leadid" value="{{$lead->id}}">

                  <td>
                    @if(!empty($pr_docs) && !empty($pr_docs->blacklisted))
                    <i class="ri-checkbox-circle-fill pricon text-success"></i>



                    @endif()
                    <span id="blacklistedshow" style="display:none;">
                      <i class="ri-checkbox-circle-fill pricon text-success"></i>
                    </span>
                    <!-- <i class="ri-checkbox-circle-fill pricon text-success"></i>
                    <i class=" ri-close-circle-fill pricon text-danger"></i> -->
                  </td>
                </tr>
              </form>

            </tbody>
          </table>
          <!-- Form head ended -->

          <div class="d-flex align-items-start gap-3 mt-4">
            <button type="button" disabled onclick="enablebttn();" id="bankdetailtab" class="btn btn-success btn-label right ms-auto nexttab nexttab" data-nexttab="#bankdetails-tab">Submit & Next </button>
          </div>
        </div>








        <!-- start tab pane -->
        <div class="tab-pane fade " id="steparrow-invoice-info" role="tabpanel" aria-labelledby="steparrow-invoice-info-tab">


          <div class="card">

            <div class="row">

              <div class="col-md-3">

                <div id="list-example" class="list-group">

                  <a class="list-group-item list-group-item-action " href="#demographics">Overview </a>

                  <a class="list-group-item list-group-item-action" href="#shodetailss">KYC</a>

                  <a class="list-group-item list-group-item-action" href="#forms">Forms</a>

                  <a class="list-group-item list-group-item-action " href="#otherdoc">Other Docs</a>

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
                              <form action="" method="post" name="form" id="form">

                                <div class="row">
                                  <div class="col-md-6">

                                    <label>Owner Name</label>



                                    <input required class="form-control" value="{{$detail->owner ?? ''}}" name="ownername" placeholder="Owner Name" disabled>

                                  </div>
                                  <div class="col-md-6">

                                    <label> Registration No.</label>
                                    <input required class="form-control" value="{{ strtoupper($cjdata->registration_number ?? '')}}" name="RegistrationNo." placeholder="Registration No." disabled>
                                  </div>


                                </div>



                              </form>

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

                            <i class="ri-global-line"></i> KYC

                          </button>

                        </h2>
                        @if(!empty($pr_docs) && !empty($pr_docs->pan) && !empty($pr_docs->adharCard) && !empty($pr_docs->cancelCheque) )


                        <div class="alert alert-success mt-2">KYC docs uploaded successfully</div>

                        @endif()

                        <div id="accor_iconExamplecollapse1" class="accordion-collapse collapse show" aria-labelledby="address1" data-bs-parent="#address">

                          <div class="accordion-body">
                            <form method="post" name="form" id="kycform">
                              @csrf()
                              <div class="row">

                                <div class="col-md-6 mb-3">

                                  <label>Aadhar Card</label>

                                  <input required type="file" value="" class="form-control" name="adharCard" placeholder="Upload Aadhar" accept="image/png, image/gif, image/jpeg" />
                                  <span id="adharCard_error" class="text-danger"></span>

                                  @if(!empty($pr_docs) && !empty($pr_docs->adharCard))
                                  <a href="{{asset('uploads/prdocx/'.$pr_docs->adharCard)}}" target="__blank">View challan</a>

                                  @endif()
                                </div>
                                <input type="hidden" name="leadid" value="{{$lead->id}}">

                                <div class="col-md-6 mb-3">

                                  <label>PAN Card</label>

                                  <input required type="file" value="" class="form-control" name="pan" placeholder="Upload PAN" accept="image/png, image/gif, image/jpeg" />
                                  <span id="pan_error" class="text-danger"></span>
                                  @if(!empty($pr_docs) && !empty($pr_docs->pan))
                                  <a href="{{asset('uploads/prdocx/'.$pr_docs->pan)}}" target="__blank">View PAN Card</a>

                                  @endif()

                                </div>
                                <div class="col-md-6 mb-3">

                                  <label>Passport Size photo</label>

                                  <input required type="file" value="" class="form-control" name="passportphoto" placeholder="Upload Passport Size photo" accept="image/png, image/gif, image/jpeg" />
                                  <span id="passportphoto_error" class="text-danger"></span>
                                  @if(!empty($pr_docs) && !empty($pr_docs->passportphoto))
                                  <a href="{{asset('uploads/prdocx/'.$pr_docs->passportphoto)}}" target="__blank">View Passport Size photo</a>

                                  @endif()
                                </div>

                                <div class="col-md-6 mb-3">

                                  <label>Cancel Cheque</label>

                                  <input required type="file" value="" class="form-control" name="cancelCheque" placeholder="Upload Cancel Cheque" accept="image/png, image/gif, image/jpeg" />
                                  <span id="cancelCheque_error" class="text-danger"></span>
                                  @if(!empty($pr_docs) && !empty($pr_docs->cancelCheque))
                                  <a href="{{asset('uploads/prdocx/'.$pr_docs->cancelCheque)}}" target="__blank">View challan</a>

                                  @endif()
                                </div>

                                <div class="col-md-2" style=" padding-bottom:20px; ">
                                  <input type="submit" value="Submit" class="btn btn-primary ">
                                </div>
                                <span id="kycformstatus" class="text-success"></span>

                            </form>


                          </div>

                        </div>

                      </div>

                    </div>

                  </div>

                </div>


                <!-- form upload sec start -->

                <div class="accordion custom-accordionwithicon" id="shodetailss">

                  <div class="accordion-item">

                    <h2 class="accordion-header" id="address">

                      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#accor_iconExamplecollapse1" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                        <i class="ri-global-line"></i> Forms Upload

                      </button>

                    </h2>

                    @if(!empty($pr_docs) && !empty($pr_docs->form28) && !empty($pr_docs->form29) && !empty($pr_docs->form30) )


                    <div class="alert alert-success mt-2">Form docs uploaded successfully</div>

                    @endif()

                    <div id="accor_iconExamplecollapse1" class="accordion-collapse collapse show" aria-labelledby="shodetailss" data-bs-parent="#shodetailss">

                      <div class="accordion-body">
                        <form action="" method="post" id="formsection">
                          @csrf()
                          <input type="hidden" name="leadid" value="{{$lead->id}}">

                          <div class="row">
                            <div class="col-md-6 mb-3">

                              <label>Form 28</label>

                              <input required name="form28" type="file" class="form-control" name="form28" placeholder="Upload Form 28" accept="image/png, image/gif, image/jpeg" />
                              @if(!empty($pr_docs) && !empty($pr_docs->form28))
                              <a href="{{asset('uploads/prdocx/'.$pr_docs->form28)}}" target="__blank">View Form 28</a>

                              @endif()
                            </div>

                            <div class="col-md-6 mb-3">

                              <label>Form 29</label>

                              <input required name="form29" type="file" class="form-control" name="form29" placeholder="Upload Form 29" accept="image/png, image/gif, image/jpeg" />
                              @if(!empty($pr_docs) && !empty($pr_docs->form29))
                              <a href="{{asset('uploads/prdocx/'.$pr_docs->form29)}}" target="__blank">View Form 29</a>

                              @endif()
                            </div>

                            <div class="col-md-6 mb-3">

                              <label>Form 30</label>

                              <input required type="file" name="form30" class="form-control" name="form30" placeholder="Upload Form 30" accept="image/png, image/gif, image/jpeg" />
                              @if(!empty($pr_docs) && !empty($pr_docs->form30))
                              <a href="{{asset('uploads/prdocx/'.$pr_docs->form30)}}" target="__blank">View Form 30</a>

                              @endif()
                            </div>

                          </div>

                          <div class="col-md-2" style=" padding-bottom:20px; ">
                            <input type="submit" value="Submit" class="btn btn-primary ">
                          </div>
                          <span id="formsectionstatus" class="text-success"></span>

                        </form>


                        <div class="row" id="showassignteams2">

                        </div>
                      </div>

                    </div>

                  </div>


                </div>





                <div id="otherdoc" class="mb-3">

                  <div class="accordion custom-accordionwithicon" id="shodetailss">

                    <div class="accordion-item">

                      <h2 class="accordion-header" id="address">

                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#accor_iconExamplecollapse1" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">

                          <i class="ri-global-line"></i> Other Docs

                        </button>

                      </h2>

                      <div id="accor_iconExamplecollapse1" class="accordion-collapse collapse show" aria-labelledby="shodetailss" data-bs-parent="#shodetailss">

                        <div class="accordion-body">
                          @if(!empty($pr_docs) && !empty($pr_docs->insurancetransfer) && !empty($pr_docs->salesaffidavit) && !empty($pr_docs->banknoc) )


                          <div class="alert alert-success mt-2">Other docs uploaded successfully</div>

                          @endif()
                          <form method="post" name="form" id="otherdocsss">
                            @csrf()

                            <div class="row">

                              <div class="col-md-6 mb-3">

                                <label>Insurance Transfer</label>

                                <input required type="file" class="form-control" name="insurancetransfer" placeholder="Upload Insurance Transfer" accept="image/png, image/gif, image/jpeg" />

                                @if(!empty($pr_docs) && !empty($pr_docs->insurancetransfer))
                                <a href="{{asset('uploads/prdocx/'.$pr_docs->insurancetransfer)}}" target="__blank">View Insurance Transfer</a>

                                @endif()
                              </div>

                              <div class="col-md-6 mb-3">
                                <input type="hidden" name="leadid" value="{{$lead->id}}">

                                <label>Sales affidavit </label>

                                <input required type="file" value="" class="form-control" name="salesaffidavit" placeholder="Upload Sales Affidavit" accept="image/png, image/gif, image/jpeg" />
                                @if(!empty($pr_docs) && !empty($pr_docs->salesaffidavit))
                                <a href="{{asset('uploads/prdocx/'.$pr_docs->salesaffidavit)}}" target="__blank">View Sales affidavi</a>

                                @endif()
                              </div>

                              <div class="col-md-6 mb-3">

                                <label>Bank NOC</label>

                                <input required type="file" value="" class="form-control" name="banknoc" placeholder="Upload Bank NOC" accept="image/png, image/gif, image/jpeg" />
                                @if(!empty($pr_docs) && !empty($pr_docs->banknoc))
                                <a href="{{asset('uploads/prdocx/'.$pr_docs->banknoc)}}" target="__blank">View Bank NOC</a>

                                @endif()
                              </div>
                              <div class="col-md-6 mb-3">

                                <label>State NOC (If Applicable)</label>

                                <input type="file" value="" class="form-control" name="statenoc" placeholder="Upload State NOC" accept="image/png, image/gif, image/jpeg" />
                                @if(!empty($pr_docs) && !empty($pr_docs->statenoc))
                                <a href="{{asset('uploads/prdocx/'.$pr_docs->statenoc)}}" target="__blank">View State Noc</a>

                                @endif()
                              </div>

                            </div>

                            <div class="col-md-2" style=" padding-bottom:20px; ">
                              <input type="submit" value="Submit" class="btn btn-primary ">
                            </div>
                            <span id="otherdocsstatus" class="text-success"></span>

                          </form>

                          <div class="row" id="showassignteams2">

                          </div>
                        </div>

                      </div>

                    </div>


                  </div>


                </div>





              </div>

            </div>



          </div>

          </form>


          <!-- bank form ended -->




          <div class="d-flex align-items-start gap-3 mt-4 justify-content-between">
            <button type="button" class="btn btn-light btn-label previestab" data-previous="steparrow-gen-info-tab"><i class="ri-arrow-left-line label-icon align-middle fs-16 me-2"></i> Back Background Check</button>
            <button type="button" disabled onclick="paymentsection();" class="btn btn-success btn-label right" id="thirdstep" data-nexttab="payment-tab">Submit</button>
          </div>
        </div>

      </div>
      <!-- end tab pane -->
      <!-- start tab pane -->
      <div class="tab-pane fade " id="steparrow-description-info" role="tabpanel" aria-labelledby="steparrow-description-info-tab">

        <form id="submitpaymentsection" method="post">
          @csrf();
          <!--payment start tab pane -->
          <input type="hidden" name="leadid" value="{{$lead->id}}">



          <table class="table table-striped table-hover table align-middle">
            <thead>
              <tr>
                <th scope="col" style="width: 70%">
                  <h5 class="text-dark">Details</h5>
                </th>
                <th scope="col">
                  <h5 class="text-dark">Amount</h5>
                </th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <th scope="row">VERIFIED BID AMOUNT</th>
                <td>
                  <input type="number" readonly class="form-control form-control-sm w-50" id="verifiedbidamt" value="{{$pdrfc->pd_tcp ?? 0}}" placeholder="VERIFIED BID AMOUNT">
                </td>

              </tr>
              <tr>

                <th scope="row">CHALLAN AMOUNT</th>
                <td>
                  <input type="number" class="form-control form-control-sm w-50" readonly id="paymentchallan" value="@if(!empty($pr)){{$pr->challanamt??0}}@endif()" placeholder="CHALLAN AMOUNT">
                </td>

              </tr>
              <tr>
                <th scope="row">SERVICE CHARGE</th>
                <td>
                  <input type="number" onkeyup="calculateservic(this.value)" onkeydown="calculateservic(this.value)" class="form-control form-control-sm w-50" id="paymentserviceamt" name="serviceamt" value="@if(!empty($pr)){{$pr->serviceamt??0}}@endif()" placeholder="SERVICE CHARGE">
                </td>
              </tr>
              <tr>
                <th scope="row">TOWING CHARGE</th>
                <td>
                  <input type="number" onkeyup="calculateservic(this.value)" onkeydown="calculateservic(this.value)" class="form-control form-control-sm w-50" id="paymenttowingamt" name="paymenttowingamt" value="@if(!empty($pr)){{$pr->paymenttowingamt??0}}@endif()" placeholder="TOWING CHARGE">
                </td>
              </tr>
              <tr>
                <th scope="row">PARTY PESHI CHARGE</th>
                <td>
                  <input type="number" onkeyup="calculateservic(this.value)" onkeydown="calculateservic(this.value)" class="form-control form-control-sm w-50" id="paymentpartypeshiamt" value="@if(!empty($pr)){{$pr->paymentpartypeshiamt??0}}@endif()" name="paymentpartypeshiamt" placeholder="PARTY PESHI">
                </td>

              </tr>
              <tr>
                <th scope="row">BANK NOC (If Applicable)</th>
                <td>
                  <input type="number" onkeyup="calculateservic(this.value)" onkeydown="calculateservic(this.value)" class="form-control form-control-sm w-50" id="paymentbanknoc" value="@if(!empty($pr)){{$pr->paymentbanknoc??0}}@endif()" name="paymentbanknoc" placeholder="BANK NOC">
                </td>
              </tr>
              <tr>
                <th scope="row">STATE NOC (If Applicable)</th>
                <td>
                  <input type="number" onkeyup="calculateservic(this.value)" onkeydown="calculateservic(this.value)" class="form-control form-control-sm w-50" id="paymentstatenoc" value="@if(!empty($pr)){{$pr->paymentstatenoc??0}}@endif()" name="paymentstatenoc" placeholder="STATE NOC">
                </td>

              </tr>


            </tbody>
            <caption>
              <div class="float-end" style="margin-right:5.5rem;">
                <label for="rg-from" class="text-primary">FINAL AMOUNT: </label>
                <div class="form-group">
                  <input type="number" id="paymentfinalpayment" value="@if(!empty($pr)){{$pr->paymentfinalpayment??0}}@endif()" readonly name="paymentfinalpayment" class="form-control" placeholder="FINAL AMOUNT">
                </div>

              </div>
            </caption>
          </table>





          <div class="d-flex align-items-start gap-3 mt-4">
            <button type="button" class="btn btn-light btn-label previestab" data-previous="steparrow-gen-info-tab" onclick="enablebttn()"><i class="ri-arrow-left-line label-icon align-middle fs-16 me-2"></i> Back to Bank Detail Section</button>
            <button type="submit" onclick="submitpaymentsection()" class="btn btn-success btn-label right ms-auto nexttab nexttab" id="sumitpaymentsectionbtn" data-nexttab="pills-experience-tab">Submit & next</button>

          </div>
        </form>

      </div>
      <!-- end tab pane -->

      <!-- start docket -->
      <div class="tab-pane fade" id="pills-experience" role="tabpanel">


        <table class="table table-striped table-hover table align-middle">
          <thead>
            <tr>
              <th scope="col" style="width: 80%">
                <h4 class="text-primary">Checklist</h4>
              </th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <th scope="row">FORM 28,29,30</th>
              <td>
                <i class="ri-checkbox-circle-fill pricon text-success"></i>
              </td>
             
            </tr>
            <tr>

              <th scope="row">SALES AFFIDAVIT</th>
              <td>
                <i class="ri-checkbox-circle-fill pricon text-success"></i>
              </td>

            </tr>
            <tr>
              <th scope="row">APPLICATION FOR INSURANCE TRANSFER</th>
              <td>
                <i class="ri-checkbox-circle-fill pricon text-success"></i>
              </td>
            </tr>
            <tr>
              <th scope="row">KYC INFORMATION</th>
              <td>
                <i class="ri-checkbox-circle-fill pricon text-success"></i>
              </td>
            </tr>
        </table>
        <form  method="post" action="{{url('admin/praccepetencebyra')}}" >
          @csrf()
        <div class="form-check mt-4 mx-2">
          <input class="form-check-input" required @if(!empty($pr_docs)) @if($pr_docs->acceptencebyra == 1)  {{'checked'}} @endif @endif  type="checkbox" name="acceptencebyra" value="1" id="flexCheckDefault">
          <input type="hidden" name="leadid" value="{{$lead->id}}">
          <input type="hidden" name="add_by" value="{{getlogindetail('id')}}">
          <label class="form-check-label" for="flexCheckDefault">
            <h5>I Hearby Declare that all the Forms and related documents are verified and submitted succesfully</h5>
          </label>
          @if(!empty($allqc))

          <div class="row  mt-3"> 
                <div class="col-md-12">
                  <select class="form-control" name="qc_id" required>
                  <option  value="">Select Quality Check</option>
                      @foreach($allqc as  $qcname)
                          <option  value="{{$qcname->id}}" @if(!empty($pr_docs)) @if($pr_docs->qc_id == $qcname->id)  {{'selected'}} @endif  @endif>{{$qcname->name ?? ''}}</option>

                        @endforeach




                  </select>
                </div>

          </div>
          @endif()

        </div>

        <div class="d-flex align-items-end gap-3 mt-4">
          <button type="button" onclick="paymentsection();" class="btn btn-light btn-label previestab" data-previous="steparrow-gen-info-tab"><i class="ri-arrow-left-line label-icon align-middle fs-16 me-2"></i> Back to Payment section</button>

          <input type="submit" value="Submit" class="btn btn-success btn-label right ms-auto" >

        </div>
        </form>


      </div>
      <!-- end docket pane -->


    </div>
    <!-- end tab content -->
  </div>
  <!-- end card body -->
</div>
<!-- end card -->
</div>
<!-- end col -->
</div><!-- end row -->
<!-- pr layout ended -->

<script>
  $(window).on("load", function() {
    @if(!empty($pr_docs) && (!empty($pr_docs-> challan_image || $pr_docs-> challan)) && !empty($pr_docs) && (!empty($pr_docs-> blacklisted || $pr_docs-> blacklisted_image)))
    enablebttn1();

    @endif()


    @if(!empty($pr_docs) && !empty($pr_docs-> pan) && !empty($pr_docs-> adharCard) && !empty($pr_docs-> cancelCheque) && !empty($pr_docs) && !empty($pr_docs-> form28) && !empty($pr_docs-> form29) && !empty($pr_docs-> form30) && !empty($pr_docs) && !empty($pr_docs-> insurancetransfer) && !empty($pr_docs-> salesaffidavit) && !empty($pr_docs-> banknoc))

    thirdstep();

    @endif()




    // Handler for .load() called.
  });
</script>
<script>
  function visiblechallan(value) {
    if (value == "Yes") {
      $('#uploadchallansec').show();
      $('#uploadchallanbtn').show();
      $('#challanamt').attr('disabled', false);
      $('#challanamt').show();
      $('#challanuploadinput').prop('required', true);
      $('#challanamt').prop('required', true);



    } else if (value == 'No') {
      $('#challanamt').hide();

      $('#uploadchallansec').hide();
      $('#uploadchallanbtn').show();
      $('#challanamt').attr('disabled', true);
      $('#challanuploadinput').prop('required', false);
      $('#challanamt').prop('required', false);

    } else {
      $('#uploadchallanbtn').hide();

    }

  }


  thirdstep = () => {
    $('#thirdstep').attr('disabled', false);

  }


  buyingdocketsection =()=>{


    $("#steparrow-description-info").removeClass('active');


    $('#steparrow-description-info-tab').removeClass('active');
    
    $("#pills-experience").removeClass('fade');
    $("#pills-experience").addClass('active');
    $("#pills-experience-tab").addClass('active');

  }



  // blacklist programming start
  function visibleblacklist(value) {
    if (value == "Yes") {
      $('#uploadblacklistsec').show();
      $('#uploadblacklistbtn').show();

      $('#blacklistdocupload').prop('required', true);

    } else if (value == 'No') {
      $('#uploadblacklistsec').hide();
      $('#blacklistdocupload').prop('required', false);
      $('#uploadblacklistbtn').show();


    } else {
      $('#uploadblacklistbtn').hide();

    }

  }







  // when user upload challan 
  $(document).on('submit', '#addchallan', function(ev) {
    $('.error').html('');

    ev.preventDefault(); // Prevent browers default submit.
    var formData = new FormData(this);
    var error = false;

    if (error == false) {
      $.ajax({
        url: "{{ url('admin/uploadprchallan') }} ",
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
            $('#challantick').show();
            setTimeout(function() {
              window.location.href = window.location.href;
            }, 1000);

            $('#showsuccesschallan').html('Uploaded Successfully');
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
  // when user upload addblacklist 
  $(document).on('submit', '#addblacklist', function(ev) {
    $('.error').html('');

    ev.preventDefault(); // Prevent browers default submit.
    var formData = new FormData(this);
    var error = false;

    if (error == false) {
      $.ajax({
        url: "{{ url('admin/addblacklist') }} ",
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
            setTimeout(function() {
              window.location.href = window.location.href;
            }, 1000);

            $('#blacklistedshow').show();
            $('#blacklistedshow').show();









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
  // when user upload kyc 
  $(document).on('submit', '#kycform', function(ev) {
    $('.error').html('');

    ev.preventDefault(); // Prevent browers default submit.
    var formData = new FormData(this);
    var error = false;

    if (error == false) {
      $.ajax({
        url: "{{ url('admin/addkycinfo') }} ",
        type: 'post',
        data: formData,
        cache: false,
        contentType: false,
        processData: false,

        success: function(result) {
          if (result.code == 200) {

            $('#kycformstatus').html(result.message);
            // setTimeout(function() {
            //   window.location.href = window.location.href;
            // }, 1000);

            // $('#blacklistedshow').show();
            // $('#blacklistedshow').show();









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
  // when user upload form27 
  $(document).on('submit', '#formsection', function(ev) {
    $('.error').html('');

    ev.preventDefault(); // Prevent browers default submit.
    var formData = new FormData(this);
    var error = false;

    if (error == false) {
      $.ajax({
        url: "{{ url('admin/formsection') }} ",
        type: 'post',
        data: formData,
        cache: false,
        contentType: false,
        processData: false,

        success: function(result) {
          if (result.code == 200) {

            $('#formsectionstatus').html(result.message);
            // setTimeout(function() {
            //   window.location.href = window.location.href;
            // }, 1000);

            // $('#blacklistedshow').show();
            // $('#blacklistedshow').show();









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
  // when user upload otherdocs 
  $(document).on('submit', '#otherdocsss', function(ev) {
    $('.error').html('');

    ev.preventDefault(); // Prevent browers default submit.
    var formData = new FormData(this);
    var error = false;

    if (error == false) {
      $.ajax({
        url: "{{ url('admin/otherdocs') }} ",
        type: 'post',
        data: formData,
        cache: false,
        contentType: false,
        processData: false,

        success: function(result) {
          if (result.code == 200) {

            $('#otherdocsstatus').html(result.message);
            // setTimeout(function() {
            //   window.location.href = window.location.href;
            // }, 1000);

            // $('#blacklistedshow').show();
            // $('#blacklistedshow').show();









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



  // whene user  submit the payment section


  $(document).on('submit', '#submitpaymentsection', function(ev) {
    $('.error').html('');
    $('#sumitpaymentsectionbtn').html('Please Wait ....');

    ev.preventDefault(); // Prevent browers default submit.
    var formData = new FormData(this);
    var error = false;

    if (error == false) {
      $.ajax({
        url: "{{ url('admin/submitpaymentsection') }} ",
        type: 'post',
        data: formData,
        cache: false,
        contentType: false,
        processData: false,

        success: function(result) {
          if (result.code == 200) {
            buyingdocketsection();
            $('#sumitpaymentsectionbtn').html('Submited Sucessfully');

            $('#otherdocsstatus').html(result.message);
           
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

<script>
  function enablebttn() {
    $("#steparrow-gen-info-tab").removeClass('active');
    $("#steparrow-gen-info").removeClass('active');
    $("#steparrow-gen-info").removeClass('fade');
    $("#steparrow-invoice-info").removeClass('fade');
    $("#steparrow-invoice-info").addClass('active');
    $("#steparrow-description-info").removeClass('active');
    $("#steparrow-description-info-tab").removeClass('active');
    $("#steparrow-invoice-info-tab").addClass('active');
    $(".proceedbtn").attr('disabled', true);
  }
  enablebttn1 = () => {
    $("#bankdetailtab").attr('disabled', false);

  }

  paymentsection = () => {
    $("#steparrow-invoice-info-tab").removeClass('active');
    $("#steparrow-invoice-info").removeClass('active');
    $("#steparrow-invoice-info").removeClass('fade');
    $("#steparrow-description-info-tab").addClass('active');
    $("#steparrow-description-info").addClass('active');
    $("#steparrow-description-info").removeClass('fade');
    $("#pills-experience-tab").removeClass('active');
    $("#pills-experience").removeClass('active');


    // $("#steparrow-description-info").removeClass('fade');
    $(".proceedbtn").attr('disabled', true);

  }


  function calculateservic(value) {
    var paymentchallan = Number($('#paymentchallan').val()) ?? 0;
    var verified = Number($('#verifiedbidamt').val()) ?? 0;
    var paymentserviceamt = Number($('#paymentserviceamt').val()) ?? 0;
    var paymenttowingamt = Number($('#paymenttowingamt').val()) ?? 0;
    var paymentpartypeshiamt = Number($('#paymentpartypeshiamt').val()) ?? 0;
    var paymentbanknoc = Number($('#paymentbanknoc').val()) ?? 0;
    var paymentstatenoc = Number($('#paymentstatenoc').val()) ?? 0;

    var finalamunt = Number(paymentchallan) + Number(paymentserviceamt) + Number(paymenttowingamt) + Number(paymentpartypeshiamt) + Number(paymentbanknoc) + Number(paymentstatenoc);
    var newfinalamt = Number(verified) - Number(finalamunt);
    $('#paymentfinalpayment').val(newfinalamt);

    // console.log(finalamunt);


  }



  // summarForm
</script>

@endsection()
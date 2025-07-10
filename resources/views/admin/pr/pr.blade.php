@extends('admin.layout')
@section('request','active')

@section('content')

@if(!empty($checkVahanRecord))
@php $vahaan = json_decode($checkVahanRecord->details); $detail = $vahaan->result ?? ''; @endphp

@else


@php $detail =''; @endphp

@endif()




<div class="main-pr">
  <div class="row">
    <div class="col-xxl-12">
      <div class="card">
        <div class="card-header align-items-center d-flex">
          <h4 class="card-title mb-0 flex-grow-1">PRICE REQUEST</h4>

          <h1 class="card-title mb-0 flex-grow-1 text-primary">@if(!empty($lead)) {{$lead->unique_id ?? ''}} @endif()</h1>

          <div class="flex-shrink-0 mt-3 d-flex flex-column">
            @if(!empty($request) && $request->add_by !='')

            <p class="float-end" style="margin-top:-1.2rem;">Raised by :


              @php
              $qcname =DB::table('users')->where('id',$request->add_by)->select('id','name')->first();
              @endphp


              <b class="text-info">{{$qcname->name ?? ''}}</b>


              @endif()



            </p>
            @if(!empty($request) && $request->qc_approval == 1)
            @php
            $message = "Approved BY QC";
            $color = 'success';


            @endphp

            @elseif(!empty($request) && $request->qc_approval == 2)
            @php

            $message = "Rejected BY QC";
            $color = 'danger';
            @endphp

            @endif




            @if(!empty($request) && $request->qc_approval != '')

            <span class="badge badge-label bg-{{$color ?? ''}} "><i class="mdi mdi-circle-medium"></i> {{ $message ?? ''}} @if(!empty($request) && $request->qc_approval_date != '') {{ $request->qc_approval_date ?? ''}} @endif()</span>
            @endif()











            @if(!empty($request) && $request->admin_approval == 1)
            @php
            $message = "Approved BY Admin";
            $color = 'success';


            @endphp

            @elseif(!empty($request) && $request->admin_approval == 2)
            @php

            $message = "Rejected BY Admin";
            $color = 'danger';
            @endphp

            @endif
            @if(!empty($request) && $request->admin_approval != '0')

            <span class="badge badge-label bg-{{$color ?? ''}} mt-2"><i class="mdi mdi-circle-medium"></i> {{ $message ?? ''}} @if(!empty($request) && $request->qc_approval_date != '') {{ $request->qc_approval_date ?? ''}} @endif()</span>
            @else

            <span class="badge badge-label bg-info  mt-2"><i class="mdi mdi-circle-medium"></i>Admin Action Pending</span>
            @endif

            @if(!empty($request) && $request->pr_date != '')

          <span class="badge badge-label bg-warning  mt-2 text-dark"><i class="mdi mdi-circle-medium"></i>PR DATE:  {{$request->pr_date}}
          </span>
            
          
          @endif

          </div>


       




</div><!-- end card header -->


        <div class="card-body">

          <div class="live-preview">
            <div class="accordion custom-accordionwithicon accordion-primary" id="accordionWithicon">
              <div class="accordion-item">
                <h2 class="accordion-header" id="accordionwithiconExample1">
                  <button class="accordion-button py-3" type="button" data-bs-toggle="collapse" data-bs-target="#accor_iconExamplecollapse1" aria-expanded="true" aria-controls="accor_iconExamplecollapse1">
                    <i class="ri-global-line me-2"></i> BACKGROUND CHECK
                  </button>
                </h2>
                <div id="accor_iconExamplecollapse1" class="accordion-collapse collapse show" aria-labelledby="accordionwithiconExample1" data-bs-parent="#accordionWithicon">
                  <div class="accordion-body">

                    <table class="table table-striped">
                      <thead>

                      </thead>
                      <tbody>
                        <tr>
                          <td>MAKE</td>
                          <td>@if(!empty($lead)) {{$lead->brand ?? ''}} @endif</td>
                        </tr>
                        <tr>
                          <td>MODEL</td>
                          <td>@if(!empty($lead)) {{$lead->model ?? ''}} @endif</td>
                        </tr>
                        <tr>
                          <td>OWNER</td>
                          <td>@if(!empty($lead)) {{$lead->ownership ?? ''}} @endif</td>
                        </tr>
                        <tr>
                          <td>CHALLAN</td>
                          <td>@if(!empty($request)) {{$request->challan ?? ''}} @endif</td>
                        </tr>
                        <tr>
                          <td>BLACKLIST</td>
                          <td>@if(!empty($request)) {{$request->blacklisted ?? ''}} @endif</td>
                        </tr>
                      </tbody>
                    </table>

                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h2 class="accordion-header" id="accordionwithiconExample2">
                  <button class="accordion-button collapsed py-3" type="button" data-bs-toggle="collapse" data-bs-target="#accor_iconExamplecollapse2" aria-expanded="false" aria-controls="accor_iconExamplecollapse2">
                    <i class="ri-user-location-line me-2"></i> BANK DETAILS
                  </button>
                </h2>
                <div id="accor_iconExamplecollapse2" class="accordion-collapse collapse" aria-labelledby="accordionwithiconExample2" data-bs-parent="#accordionWithicon">
                  <div class="accordion-body">
                    <table class="table table-striped">
                      <thead>

                      </thead>
                      <tbody>
                        <tr>
                          <td>Owner Name</td>
                          <td>@if(!empty( $detail)){{$detail->owner ?? ''}} @endif()</td>
                        </tr>
                        <tr>
                          <td>Registration No.</td>
                          <td>{{ strtoupper($cjdata->registration_number ?? '')}}</td>
                        </tr>
                        <tr>
                          <td>Adhaar Card</td>
                          <td>
                            @if(!empty($request) && !empty($request->adharCard))
                            <a href="{{asset('uploads/prdocx/'.$request->adharCard)}}" target="__blank">View challan</a>

                            @endif()
                          </td>
                        </tr>
                        <tr>
                          <td>PAN Card</td>
                          <td>
                            @if(!empty($request) && !empty($request->pan))
                            <a href="{{asset('uploads/prdocx/'.$request->pan)}}" target="__blank">View Pancard</a>

                            @endif()
                          </td>
                        </tr>
                        <tr>

                          <td>Passport Size photo</td>
                          <td>
                            @if(!empty($request) && !empty($request->passportphoto))
                            <a href="{{asset('uploads/prdocx/'.$request->passportphoto)}}" target="__blank">View Photo</a>

                            @endif()
                          </td>
                        </tr>
                        <tr>
                          <td>Form 28</td>
                          <td>
                            @if(!empty($request) && !empty($request->form28))
                            <a href="{{asset('uploads/prdocx/'.$request->form28)}}" target="__blank">View Form 28</a>

                            @endif()



                          </td>
                        </tr>
                        <tr>
                          <td>Form 29</td>
                          <td>
                            @if(!empty($request) && !empty($request->form29))
                            <a href="{{asset('uploads/prdocx/'.$request->form29)}}" target="__blank">View Form 29</a>

                            @endif()
                          </td>
                        </tr>
                        <tr>
                          <td>Form 30</td>
                          <td>
                            @if(!empty($request) && !empty($request->form30))
                            <a href="{{asset('uploads/prdocx/'.$request->form30)}}" target="__blank">View Form 30</a>

                            @endif()
                          </td>
                        </tr>
                        <tr>

                          <td>Insurance Transfer</td>
                          <td>
                            @if(!empty($request) && !empty($request->insurancetransfer))
                            <a href="{{asset('uploads/prdocx/'.$request->insurancetransfer)}}" target="__blank">View Insurance Transfer</a>

                            @endif()
                          </td>
                        </tr>
                        <tr>
                          <td>Sales Affidavit</td>
                          <td>


                            @if(!empty($request) && !empty($request->salesaffidavit))
                            <a href="{{asset('uploads/prdocx/'.$request->salesaffidavit)}}" target="__blank">View Sales Affidavit</a>

                            @endif()
                            </button>
                          </td>
                        </tr>
                        <tr>
                          <td>Bank NOC</td>
                          <td>
                            @if(!empty($request) && !empty($request->banknoc))
                            <a href="{{asset('uploads/prdocx/'.$request->banknoc)}}" target="__blank">View Bank NOC</a>

                            @endif()
                          </td>
                        </tr>
                        <tr>
                          <td>State NOC (If Applicable)</td>
                          <td>
                            @if(!empty($request) && !empty($request->statenoc))
                            <a href="{{asset('uploads/prdocx/'.$request->statenoc)}}" target="__blank">View State NOC</a>

                            @endif()
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h2 class="accordion-header" id="accordionwithiconExample3">
                  <button class="accordion-button collapsed py-3" type="button" data-bs-toggle="collapse" data-bs-target="#accor_iconExamplecollapse3" aria-expanded="false" aria-controls="accor_iconExamplecollapse3">
                    <i class="ri-pen-nib-line me-2"></i> PAYMENT
                  </button>
                </h2>
                <div id="accor_iconExamplecollapse3" class="accordion-collapse collapse" aria-labelledby="accordionwithiconExample3" data-bs-parent="#accordionWithicon">
                  <div class="accordion-body">
                    <table class="table table-striped">
                      <thead>

                      </thead>
                      <tbody>
                        <tr>
                          <td>VERIFIED BID AMOUNT</td>
                          <td>₹ {{$pdrfc->pd_tcp ?? 0}}</td>
                        </tr>
                        <tr>
                          <td>CHALLAN AMOUNT</td>
                          <td>₹ {{$request->challanamt ?? 0}}</td>
                        </tr>
                        <tr>
                          <td>SERVICE CHARGE</td>
                          <td>₹ {{$request->serviceamt ?? 0}} </td>
                        </tr>
                        <tr>
                          <td>TOWING CHARGE</td>
                          <td>₹ {{$request->paymenttowingamt ?? 0}} </td>
                        </tr>
                        <tr>
                          <td>PARTY PESHI CHARGE</td>
                          <td>₹ {{$request->paymentpartypeshiamt ?? 0}} </td>
                        </tr>
                        <tr>
                          <td>BANK NOC (If Applicable)</td>
                          <td>₹ {{$request->paymentbanknoc ?? 0}}</td>
                        </tr>
                        <tr>
                          <td>STATE NOC (If Applicable)</td>
                          <td>₹ {{$request->paymentstatenoc ?? 0}} </td>
                        </tr>
                        <tr>
                          <td>Final Amount</td>
                          <td>₹ {{$request->paymentfinalpayment ?? 0}} </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>


      @if(getlogindetail('role') =='Quality Check')

      <form action="{{url('admin/pr/qcacceptence')}}" method="post">
        @csrf()

        <div class="decisionpr mb-3 bg-white py-3 px-2">
          <div class="d-flex flex-row ">

            <div class="form-check form-check-inline mx-2 my-2">
              <input class="form-check-input" @if(!empty($request) && $request->qc_approval == 1) {{'checked'}} @endif() type="radio" required name="acceptence" id="acceptpr" value="1">
              <label class="form-check-label" for="inlineRadio1">Approve </label>
            </div>
            <div class="form-check form-check-inline mx-2 my-2">
              <input class="form-check-input" @if(!empty($request) && $request->qc_approval == 2) {{'checked'}} @endif() type="radio" required name="acceptence" id="rejectpr" value="2">
              <label class="form-check-label" for="inlineRadio2">Reject</label>
            </div>

          </div>

          <input type="hidden" name="prid" value=" {{$request->id ?? 0}} ">



          <div class="mb-3 mx-2" id="decisionprmsg" style=display:none;>
            <label for="exampleFormControlTextarea1" class="form-label">Reason of Rejection</label>
            <textarea class="form-control" name="reason" id="decisionprmsg1" rows="3">@if(!empty($request)) {{$request->reason ?? ''}} @endif() </textarea>
          </div>
          <button class="btn btn-success mx-2">Submit</button>
        </div>

      </form>
      @endif()

      @if(getlogindetail('role') =='admin')

      <form action="{{url('admin/pr/qcacceptence')}}" method="post" enctype="multipart/form-data">
        @csrf()

        <div class="decisionpr mb-3 bg-white py-3 px-2">
          <div class="d-flex flex-row ">

            <div class="form-check form-check-inline mx-2 my-2">
              <input class="form-check-input" name="admin_approval" @if(!empty($request) && $request->admin_approval == 1) {{'checked'}} @endif() type="radio" required name="admin_approval" id="acceptpr1" value="1">


              <input type="hidden" name="lead_id" value="{{$request->lead_id ?? 0}}">
              <label class="form-check-label" for="inlineRadio1">Approve </label>
            </div>
            <div class="form-check form-check-inline mx-2 my-2">
              <input class="form-check-input" name="admin_approval" @if(!empty($request) && $request->admin_approval == 2) {{'checked'}} @endif() type="radio" required name="admin_approval" id="rejectpr1" value="2">
              <label class="form-check-label" for="inlineRadio2">Reject</label>
            </div>

          </div>

          <input type="hidden" name="prid" value=" {{$request->id ?? 0}} ">



          <div class="col-md-4" id="utrupload" style="display:none;">
            <h6 for="">Upload UTR</h6>
            <div class="input-group mb-3">
              <input type="file" class="form-control" id="utrupload1" name="utr[]" multiple>
            </div>
            <textarea class="form-control" name="description" placeholder="Enter description">{{$request->description ?? ''}}</textarea>

            <label for="choosedate mt-3">Choose Date:</label>
            <input type="date" class="form-control mb-3 " value="{{date('Y-m-d')}}" id="choosedate" name="prdate">
          </div>






          <div class="mb-3 mx-2" id="decisionprmsg22" style=display:none;>
            <label for="exampleFormControlTextarea1" class="form-label">Reason of Rejection</label>
            <textarea class="form-control" name="admin_reason" id="decisionprmsg122" rows="3">@if(!empty($request)) {{$request->admin_reason ?? ''}} @endif() </textarea>
          </div>
          <button class="btn btn-success mx-2">Submit</button>
          @php

          $prrequestimages = DB::table('pr_images')->where('pr_id',$request->id ?? 0 )->get();


          @endphp


          <div class="row">
            <div class="col-md-9"  style="height:2px;">

            </div>
            <div class="col-md-3 " style="margin-top:-4rem;">
              @if(!empty( $prrequestimages))

              @foreach( $prrequestimages as $newimages)
              <a href="{{asset('files/'.$newimages->image)}}" target="__blank">
              <img src="{{asset('files/'.$newimages->image)}}" width="100">
              </a>
              @endforeach


              <p>{{$request->description ?? ''}}</p>
              @endif()
            </div>
          </div>







        </div>

      </form>


      @endif()










      <script>
        $("#rejectpr").click(function() {
          $("#decisionprmsg").show();
          $("#decisionprmsg1").attr("required", "true");
        });

        $("#acceptpr").click(function() {
          $("#decisionprmsg").hide();
          $("#decisionprmsg").attr("required", "false");
        });


        $("#rejectpr1").click(function() {
          $("#utrupload").hide();
          $("#decisionprmsg22").show();
          $("#decisionprmsg122").attr("required", true);
          $("#utrupload1").attr("required", false);
          $("#choosedate").attr("required", false);

        });

        $("#acceptpr1").click(function() {
          $("#utrupload").show();
          $("#decisionprmsg22").hide();
          $("#decisionprmsg22").attr("required", false);
          $("#utrupload1").attr("required", true);
          $("#choosedate").attr("required", true);
        });
      </script>






      @endsection()
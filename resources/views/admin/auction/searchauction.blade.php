  <!--end col-->




  @if(!empty($auction) )

  @foreach($auction as $key=>$listings)

  <div class="col-xxl-4 col-lg-4 col-md-6 product-item upto-30">
      <div class="card explore-box card-animate">
          <div class="rounded overflow-hidden p-2">

              <div class="position-relative">
                  @php
                  $inspected_image = DB::table('inspect_details')->where('lead_id',$listings->id )->first('id');

                  $mainimage = DB::table('inspected_images')->where('inspect_detail_id',$inspected_image->id
                  )->where('title','Front Main')->get();
                  @endphp
                  @if(count($mainimage) >0)

                  @if (strpos($mainimage[0]->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false)
                  @php

                  $url = $mainimage[0]->image;


                  @endphp

                  @else
                  @php

                  $url = asset('uploads/inpectedImages/' . $mainimage[0]->image);


                  @endphp

                  @php


                  @endphp


                  @endif()

                  <img src="{{$url}}" style=" width: 100%; object-fit: contain; " alt="" class="card-img-top explore-img">
                  @else()
                  <img src="https://img.themesbrand.com/velzon/images/img-1.gif" alt="" style="position: absolute">
                  @endif()

                  @if(!empty($listings->auction))
                  @if(!empty($listings->auction[0]->winner))
                  <img src="{{ asset('images/winner.png') }}" alt="" style="position: absolute; top: 25px; width: 60%; left: 18%;">
                  @endif
                  @endif
              </div>

              <div class="discount-time text-center mt-2 ">
                  <p class="text-success" id="changestatus{{$key}}">Time Remaining to start auction</p>
                  <div class="showstatus{{$key}} row  text-center">
                      @php
                      $totalbids = DB::table('bid_amounts')->where('auction_id',$listings->auction[0]->id)->count();


                      @endphp
                      <div class="alert alert-info">Total Bids : {{ $totalbids ?? 0    }} <a href="javascript:void(0)" onclick="changepopupvalue12('{{ $listings->auction[0]->id }}')" data-bs-target="#openpopup12" data-bs-toggle="modal">View</a></div>
                      <div class="col-lg-3 col-sm-6">
                          <div class="p-2 border border-dashed rounded text-center">
                              <div>
                                  <p class="text-muted fw-medium mb-1">D :</p>
                                  <h5 class="fs-17 text-success mb-0" id="showdays{{$key}}">
                                  </h5>
                              </div>
                          </div>
                      </div>
                      <!-- end col -->
                      <div class="col-lg-3 col-sm-6">
                          <div class="p-2 border border-dashed rounded text-center">
                              <div>
                                  <p class="text-muted fw-medium mb-1">H</p>
                                  <h5 class="fs-17 mb-0  text-success " id="showhours{{$key}}"></h5>
                              </div>
                          </div>
                      </div>
                      <!-- end col -->
                      <div class="col-lg-3 col-sm-6">
                          <div class="p-2 border border-dashed rounded text-center">
                              <div>
                                  <p class="text-muted fw-medium mb-1">M</p>
                                  <h5 class="fs-17 mb-0  text-success " id="showminutes{{$key}}"></h5>
                              </div>
                          </div>
                      </div>
                      <div class="col-lg-3 col-sm-6">
                          <div class="p-2 border border-dashed rounded text-center">
                              <div>
                                  <p class="text-muted fw-medium mb-1">S</p>
                                  <h5 class="fs-17 mb-0  text-success " id="showseconds{{$key}}"></h5>
                              </div>
                          </div>
                      </div>

                  </div>
              </div>

              @if(!empty($listings->auction) )
              @if(!empty($listings->auction[0]->id))

              @if(empty($listings->auction[0]->winner))
              <div class="row mt-2">
                  <div class="col-md-12" style="text-align:center">
                      <button class="btn btn-sm btn-success" data-bs-target="#openpopup" data-bs-toggle="modal" onclick="changepopupvalue('{{ $listings->auction[0]->id }}', '{{ $listings->auction[0]->auction_id }}')">Send Auction to OCB</button>
                  </div>
              </div>
              @endif

              <div class="row mt-3">
                  <div class="col-md-6">
                      <b>FMV Amount:</b> ₹{{ number_format($listings->auction[0]->fmv_amount,2) }}/-
                  </div>
                  <div class="col-md-6" style="text-align:right">
                      <b>Ancher Amount:</b> ₹{{ number_format($listings->auction[0]->ancheramount,2) }}/-
                  </div>
              </div>
              @endif
              @endif

          </div>
          <div class="card-body">
              <h6 class="fs-16 mb-3">
                  <a href="{{url('admin/live-auction/'.strtolower($listings->auction[0]->auction_id  ?? 0))}}">{{$listings->brand ?? ''}} {{$listings->model ?? ''}} </a>
              </h6>

              <div>
                  <span class="text-muted float-end">Auction Id : ({{ $listings->auction[0]->auction_id  ?? ''}})</span>
                  <span class="text-muted">Lead Id : ({{ $listings->unique_id  ?? ''}})</span>
              </div>
              <div>
                  <span class="text-muted float-end">{{$listings->engine_type ?? ''}} {{$listings->colour ?? ''}}</span>
                  <span class="text-muted">{{$listings->km_driven ?? ''}}</span>
              </div>
          </div>
      </div>
  </div>

  @endforeach()
  @endif()
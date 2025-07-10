
<div class="mt-5" id="showdatable" >

    <!--end col-->
    <div class="row">

    @if(!empty($auction) )
    @foreach($auction as $key=>$listings)

    <div class="col-xxl-3 col-lg-4 col-md-6 product-item upto-30">
        <div class="card explore-box card-animate">
            <div class="rounded overflow-hidden p-2">

                <div class="position-relative">
                    @php
                    $inspected_image = DB::table('inspect_details')
                    ->where('lead_id', $listings->lead_id)
                    ->first('id');

                    $mainimage = DB::table('inspected_images')
                    ->where('inspect_detail_id', $inspected_image->id)
                    ->where('title', 'Front Main')
                    ->limit(1)
                    ->get();
                    @endphp









                    @if(count($mainimage) >0)


                    @if (strpos($mainimage[0]->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false)
                    @php

                    $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $mainimage[0]->image);


                    @endphp
                    <img src="{{$url}}" alt="" style="width:400px;  object-fit: contain; height:400px;">


                    @else
                    <img src="{{asset('uploads/inpectedImages/'.$mainimage[0]->image)}}" alt="" style="width:100%;  object-fit: contain; height:400px;">

                    @endif







                    @else()
                    <img src="https://img.themesbrand.com/velzon/images/img-1.gif" alt="" style="position: absolute">
                    @endif()

                    @if(!empty($listings->winner))
                    <img src="{{ asset('images/winner.png') }}" alt="" style="position: absolute; top: 25px; width: 60%; left: 18%;">
                    @endif
                </div>

                @if(!empty($listings->id))
                <div class="row mt-2">
                    <div class="col-md-6" >
                        <b>Closure Amount:</b> ₹{{ number_format($listings->closure_amount,2) }}/-
                    </div>
                    <div class="col-md-6" >
                        Ocb Start Date: </br> <b> {{ $listings->ocb_send_date ?? ''}} </b>
                    </div>
                </div>

                @endif

            </div>
            <div class="card-body">
                <h6 class="fs-16 mb-3">
                    <a href="{{url('admin/live-auction/'.strtolower($listings->auction_id ?? 0))}}">{{$listings->brand ?? ''}} {{$listings->model ?? ''}}</a>
                </h6>
                <div>
                    <span class="text-muted float-end">{{$listings->engine_type ?? ''}} {{$listings->colour ?? ''}}</span>
                    <span class="text-muted">{{$listings->km_driven ?? ''}}</span>
                    <span class="text-muted">{{$listings->unique_id ?? ''}}</span>
                </div>
            </div>
        </div>
    </div>

    @endforeach()
    @endif()

    </div>

    <!--end col-->
</div>

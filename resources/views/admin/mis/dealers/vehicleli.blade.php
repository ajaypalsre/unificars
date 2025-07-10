<h5 class="pl-5" style="
    text-align: center;
"><b>Selected Day Auction : {{$todayauctionlive ?? 0 }}</b> </h5>
<p class="text-center"><b>All Auction : {{$allauction ?? 0 }} </b></p>
<ul class="list-group">
    @if(!empty($results))
    @foreach($results as $listing)
    <li class="list-group-item bgshow makebgcolor_{{$listing->id}}">
        <div class="d-flex align-items-center">
            <div class="flex-grow-1">
                <div class="d-flex">
                    <div class="flex-shrink-0 avatar-xs " style="width: 50px !important;">
                        <div class="  text-danger rounded">
                            @php
                            $inspected_image = DB::table('inspect_details')
                            ->where('lead_id', $listing->lead_id)
                            ->first('id');

                            $mainimage = DB::table('inspected_images')
                            ->where('inspect_detail_id', $inspected_image->id)
                            ->where('title', 'Front Main')
                            ->get();
                            @endphp
                            @if (count($mainimage) > 0)

                                @if (strpos($mainimage[0]->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) 

                                    @php 
                                    $url = $mainimage[0]->image;

                                    @endphp
                                @else 

                                    @php 
                                    $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $mainimage[0]->image;

                                    @endphp
                                
                                @endif()
                                















                            <img src="{{$url}}" style=" width: 100%; object-fit: contain; " alt="" class="card-img-top explore-img">
                            @else()
                            <img src="https://img.themesbrand.com/velzon/images/img-1.gif" alt="" style="position: absolute">
                            @endif()
                        </div>
                    </div>
                    <div class="flex-shrink-0 ms-2" style="
    text-align: justify;
">
                        <h6 class="fs-14 mb-0 " style="cursor: pointer !important;" onclick="getdealears('{{$listing->id}}')">{{$listing->brand ?? ''}}</h6>
                        <small class="text-muted" style="text-align:justify !important;">{{date('d-m-Y h:i:s',strtotime($listing->created_at))}}</small>
                    </div>
                </div>
            </div>
            <div class="flex-shrink-0">
                <span class="text-success">
                    @php
                    $totalbids = DB::table('bid_amounts')
                    ->where('auction_id', $listing->id)
                    ->count();

                    @endphp

                    {{ $totalbids ?? 0 }}

                </span>
            </div>
        </div>
    </li>

    @endforeach()
    @endif()

</ul>

<script>
    function getdealears(id) {
        $('.bgshow').css('background', 'white');
        $('.makebgcolor_' + id).css('background', 'wheat');
        var csrfToken = $('meta[name="csrf-token"]').attr('content');
        $('#biddertable').html('Please wait ...');
        $('#biddertable').css('text-align', 'center');
        $('#nonbiddertable').html('Please wait ...');
        $('#nonbiddertable').css('text-align', 'center');
        $('#selectedauction_id').val(id);

        $('.raconversation').show();

        $.ajax({
            url: "{{ url('admin/mis/fiterdealers') }} ",
            type: 'post',
            data: {
                id: id
            },

            headers: {
                'X-CSRF-TOKEN': csrfToken // Include the CSRF token in the request headers
            },

            success: function(result) {
                $('#biddertable').html(result.bidder);
                $('#nonbiddertable').html(result.nonbidder);


            },

        })
    }
</script>
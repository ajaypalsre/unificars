@extends('admin.layout')

@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

@push('live-auction')
<script src="{{ asset('admin/js/live-auction.js') }}" defer></script>
@endpush

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <div class="hstack gap-2 flex-wrap">

                    <a href="{{ url('admin/live-auctions') }}"
                        class="btn btn-soft-success"
                        @if($ending==1) style="background:green;color:white" @endif>
                        All Auctions
                    </a>

                    <a href="{{ url('admin/live-auctions/today-auction') }}"
                        class="btn btn-soft-success"
                        @if($ending==6) style="background:green;color:white" @endif>
                        Today Auctions
                    </a>

                    <a href="{{ url('admin/live-auctions/ending-soon') }}"
                        class="btn btn-soft-success"
                        @if($ending==2) style="background:green;color:white" @endif>
                        Ending Soon
                    </a>

                    <a href="{{ url('admin/live-auctions/recent-bids') }}"
                        class="btn btn-soft-success"
                        @if($ending==3) style="background:green;color:white" @endif>
                        Latest Bids
                    </a>

                    <a href="{{ url('admin/live-auctions/ended-auctions') }}"
                        class="btn btn-soft-success"
                        @if($ending==4) style="background:green;color:white" @endif>
                        Auction Ended
                    </a>

                    <a href="{{ url('admin/live-auctions/my-dealers-bids') }}"
                        class="btn btn-soft-success"
                        @if($ending==5) style="background:green;color:white" @endif>
                        My Dealers Bid
                    </a>

                    <input type="text"
                        class="form-control"
                        placeholder="Search Auction"
                        onkeyup="searchauction(this.value)">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row" id="showliveauctionssearchbar">

    @foreach($auction as $key => $listings)

    @php
    $auctionData = $listings->auctions->first();
    if(!$auctionData) continue;

    $image = $listings->inspectDetail?->images?->first()?->image ?? null;

    if ($image && str_contains($image, 'cloudfront.net')) {
    $imageUrl = asset('uploads/inpectedImages/' . basename($image));
    } elseif ($image && str_contains($image, 'https')) {
    $imageUrl = $image;
    } elseif ($image) {
    $imageUrl = asset('uploads/inpectedImages/' . $image);
    } else {
    $imageUrl = 'https://img.themesbrand.com/velzon/images/img-1.gif';
    }
    @endphp

    <div class="col-xxl-4 col-lg-4 col-md-6">
        <div class="card">
            <div class="p-2 position-relative">

                <a href="{{ url('admin/live-auction/'.strtolower($auctionData->auction_id)) }}">
                    <img src="{{ $imageUrl }}"
                        loading="lazy"
                        onerror="this.onerror=null;this.style.display='none';"
                        class="card-img-top"
                        style="height:220px;object-fit:contain">


                    @if(!empty($auctionData->winner))
                    <img src="{{ asset('images/winner.png') }}"
                        style="position:absolute;top:25px;width:60%;left:18%">
                    @endif
                </a>

                <div class="alert alert-info text-center mt-2">
                    Total Bids : {{ $auctionData->bids_count ?? 0 }}
                    <a href="javascript:void(0)"
                        onclick="gettotalbids('{{ $auctionData->id }}')"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#offcanvasRight">
                        View
                    </a>
                </div>

                <div class="discount-time text-center mt-2">
                    <p class="text-success" id="changestatus{{ $key }}"></p>
                    <div class="row showstatus{{ $key }}">
                        @foreach(['days'=>'D','hours'=>'H','minutes'=>'M','seconds'=>'S'] as $k=>$v)
                        <div class="col-3">
                            <div class="border border-dashed rounded p-2">
                                <p class="text-muted mb-1">{{ $v }}</p>
                                <h5 class="text-success mb-0" id="show{{ $k }}{{ $key }}"></h5>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                @if(
                empty($auctionData->winner) &&
                in_array(getlogindetail('role'), [
                'admin','subadmin','Operation Manager',
                'Manager','Price Discovery','Quality Check'
                ])
                )
                <div class="text-center mt-2">
                    <button class="btn btn-sm btn-success"
                        data-bs-toggle="modal"
                        data-bs-target="#openpopup"
                        onclick="changepopupvalue('{{ $auctionData->id }}','{{ $auctionData->auction_id }}')">
                        Send Auction to OCB
                    </button>
                </div>
                @endif

                <div class="row mt-3">
                    <div class="col-4">
                        <b>TP:</b>
                        ₹{{ number_format($listings->vahan?->first()?->pd_tcp ?? 0, 2) }}
                    </div>
                    <div class="col-4">
                        <b>FMV:</b>
                        ₹{{ number_format($auctionData->fmv_amount ?? 0,2) }}
                    </div>
                    <div class="col-4 text-end">
                        <b>Anchor:</b>
                        ₹{{ number_format($auctionData->ancheramount ?? 0,2) }}
                    </div>
                </div>

            </div>

            <div class="card-body">
                <h6 class="mb-2">
                    <a href="{{ url('admin/live-auction/'.strtolower($auctionData->auction_id)) }}">
                        {{ $listings->brand }} {{ $listings->model }}
                    </a>
                </h6>

                <div>
                    <span class="text-muted">Lead : {{ $listings->unique_id }}</span>
                    <span class="text-muted float-end">Auction : {{ $auctionData->auction_id }}</span>
                </div>

                <div>
                    <span class="text-muted">{{ $listings->km_driven }}</span>
                    <span class="text-muted float-end">
                        {{ $listings->engine_type }} {{ $listings->colour }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    @endforeach

    {{ $auction->links() }}

</div>

<div class="offcanvas offcanvas-end" id="offcanvasRight" style="width:600px"></div>

{{-- MODAL --}}
<div class="modal fade zoomIn" id="openpopup" tabindex="-1" aria-hidden="true" style="top:-424px!important;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-soft-info p-3">
                <h3>Add Closure Amount for <span id="ocbauction_idname"></span></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST" id="sendtoocb">
                    @csrf
                    <input type="hidden" name="auction_id" id="ocbauction_id">
                    <div class="mb-3">
                        <label class="form-label">Closure Amount</label>
                        <input type="text" class="form-control" name="closure_amount">
                    </div>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success" id="ocbtn">Send to OCB</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- BATCHED TIMER START --}}
@php
$timers = [];
foreach ($auction as $k => $l) {
$a = $l->auctions->first();
if ($a) {
$timers[] = [
'key' => $k,
'start' => $a->start_date.' '.$a->start_time,
'end' => $a->start_date.' '.$a->end_time,
];
}
}
@endphp

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const timers = @json($timers);
        let index = 0;

        function startNextTimer() {
            if (index >= timers.length) return;

            const t = timers[index];
            TimeStamp(t.key, t.start, t.end);

            index++;
            setTimeout(startNextTimer, 120);
        }

        startNextTimer();
    });
</script>

@endsection
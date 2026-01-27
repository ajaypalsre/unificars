@extends('admin.layout')

@section('content')

@push('live-auction')
<script src="{{ asset('admin/js/live-auction.js') }}"></script>
@endpush

<div class="row mb-3">
    <div class="col-12 text-center">
        <h4 class="card-title">OCB List</h4>
    </div>
</div>

<div class="row">

    @forelse($auction as $key => $listings)

    @php
    $image = $listings->inspectDetail?->images?->first()?->image ?? null;

    if (app()->environment('local')) {
    // NEVER hit cloud in local
    $imageUrl = $image
    ? asset('uploads/inpectedImages/' . basename($image))
    : asset('images/no-image.png');
    } else {
    // Production
    if ($image && str_contains($image, 'https')) {
    $imageUrl = $image;
    } elseif ($image) {
    $imageUrl = asset('uploads/inpectedImages/' . $image);
    } else {
    $imageUrl = asset('images/no-image.png');
    }
    }
    @endphp


    <div class="col-xxl-3 col-lg-4 col-md-6">
        <div class="card explore-box card-animate">
            <div class="rounded overflow-hidden p-2">

                <div class="position-relative">
                    <img src="{{ $imageUrl }}"
                        style="width:100%;height:400px;object-fit:contain"
                        loading="lazy">

                    @if(!empty($auctionData?->winner))
                    <img src="{{ asset('images/winner.png') }}"
                        style="position:absolute;top:25px;width:60%;left:18%">
                    @endif
                </div>

                @if(!empty($auctionData?->closure_amount))
                <div class="row mt-2">
                    <div class="col-12 text-center">
                        <b>Closure Amount:</b>
                        ₹{{ number_format($auctionData->closure_amount,2) }}/-
                    </div>
                </div>
                @endif

            </div>

            <div class="card-body">
                <h6 class="fs-16 mb-2">
                    <a href="{{ url('admin/live-auction/'.strtolower($auctionData->auction_id ?? 0)) }}">
                        {{ $listings->brand }} {{ $listings->model }}
                    </a>
                </h6>

                <div class="text-muted">
                    <span>{{ $listings->km_driven }}</span><br>
                    <span>{{ $listings->engine_type }} {{ $listings->colour }}</span><br>
                    <span>Lead ID: {{ $listings->unique_id }}</span>
                </div>
            </div>
        </div>
    </div>

    @empty
    <div class="col-12 text-center text-muted">
        No OCB auctions found.
    </div>
    @endforelse

</div>

{{-- Pagination --}}
<div class="mt-3">
    {{ $auction->links() }}
</div>

{{-- MODAL (unchanged functionality) --}}
<div class="modal fade zoomIn" id="openpopup" tabindex="-1" aria-hidden="true">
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
                        <button type="submit" class="btn btn-success">Send to OCB</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function changepopupvalue(id, name) {
        $('#ocbauction_id').val(id);
        $('#ocbauction_idname').text(name);
    }

    $(function() {
        $('#sendtoocb').on('submit', function(e) {
            e.preventDefault();

            $.ajax({
                url: "{{ url('admin/liveauction/sendtoocb') }}",
                type: "POST",
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res.status === true) {
                        setTimeout(() => location.reload(), 1000);
                    }
                }
            });
        });
    });
</script>

@endsection
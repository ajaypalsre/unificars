<style>
    .acitivity-item::before {
        content: "";
        position: absolute;
        border-left: 3px dashed gray;
        left: 16px;
        height: 100%;
        top: 5px;
        z-index: 0;
    }
</style>

<div class="offcanvas-header">
    <h5 id="offcanvasRightLabel">Customer Negotiation </h5>
    <button type="button" class="btn-close btn-primary text-reset m-3" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<div class="offcanvas-body">
    <div class="acitivity-timeline">
        @foreach($history as $historylist)
        <div class="acitivity-item py-3 d-flex">
            <div class="flex-shrink-0 avatar-xs acitivity-avatar">
                <div class="avatar-title bg-soft-success text-success rounded-circle">
                    {{ substr($historylist->user->name,0,1) ?? ''}}
                </div>
            </div>
            <div class="flex-grow-1 ms-3">
                <h6 class="mb-1"> {{ $historylist->user->name ?? ''}} ({{$historylist->status ?? '' }}) </h6>
                <p class="text-muted mb-2">{{ $historylist->customer_remark ??  $historylist->remark}}</p>
                <small class="mb-0 text-primary">{{ $historylist->customer_price?? ''}}</small><br>
                <small class="mb-0 text-success">{{ date('Y-M-d h:i:s a', strtotime($historylist->created_at))?? ''}}</small>
            </div>
        </div>
        @endforeach()
    </div>
</div>
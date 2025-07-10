<div class="acitivity-timeline">
    @if(!empty($remarks))
        @foreach($remarks as $key => $value)
        <div class="acitivity-item py-3 d-flex">
            <div class="flex-shrink-0 avatar-xs acitivity-avatar">
                <div class="avatar-title bg-soft-success text-success rounded-circle">
                    {{ $key+1 ?? ''}}
                </div>
            </div>
            <div class="flex-grow-1 ms-3">
                <h6 class="mb-1"> {{ $value->remarks ?? ''}} </h6>
                <p class="text-muted mb-2">Add By : {{ $value->name }}</p>
                {{-- <small class="mb-0 text-primary">{{ $historylist->customer_price?? ''}}</small><br> --}}
                <small class="mb-0 text-success">{{ date('Y-M-d h:i:s a', strtotime($value->created_at))?? ''}}</small>
            </div>
        </div>
        @endforeach()
    @else
    <div class="acitivity-item py-3 d-flex">
        <h6 class="mb-1"> No Data Found... </h6>
    </div>
    @endif
</div>
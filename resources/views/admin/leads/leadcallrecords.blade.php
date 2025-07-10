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
    <h5 id="offcanvasRightLabel">Lead Call Records</h5>
    <button type="button" class="btn-close btn-primary text-reset m-3" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<div class="offcanvas-body">
    <div class="acitivity-timeline">
        @if(!empty($recordshistory))
        @foreach($recordshistory as $value)
        <div class="acitivity-item py-3 d-flex">
            <div class="flex-shrink-0 avatar-xs acitivity-avatar">
                <div class="avatar-title bg-soft-success text-dark rounded-circle">
                    {{ substr($value['agentname'],0,1) ?? ''}}
                </div>
            </div>
            <div class="flex-grow-1 ms-3">
                <h6 class="mb-1"> {{ $value['agentname'] ?? ''}} {{ $value['agent_nubmer'] ?? ''}}</h6>
                <p class="text-muted mb-2">
                @if( $value['audionurl'] !='')
                    <audio controls>
                        <source src="{{ $value['audionurl']}}" type="audio/mpeg">
                    </audio>
                    @else
                        {{ $value['description']}}
                        @endif()


                </p>
                <small class="mb-0 text-info">{{ $value['direction']}}</small><br>
                <small class="mb-0 text-success">{{ date('Y-M-d', strtotime($value['date '] ?? '')) }} {{ $value['time'] ?? ''}} - {{ date('Y-M-d h:i:s', strtotime($value['end_stamp']))?? ''}}</small>
            </div>
        </div>

        @endforeach()
        @else()
            <p>No  Call Recordings!</p>
        @endif()
    </div>
</div>
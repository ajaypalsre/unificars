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
    <h5 id="offcanvasRightLabel">Total Bids</h5>
    <button type="button" class="btn-close btn-primary text-reset " data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<hr>
<div class="offcanvas-body">
    <div class="acitivity-timeline">
        <div class="acitivity-item d-flex">

            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Dealer code</th>
                        <th scope="col">Dealership Name</th>
                        <th scope="col">Dealer Name</th>
                        <th scope="col">Bid Amount</th>
                        <th scope="col">Bid Time</th>
                        <th scope="col">Call Now</th>
                    </tr>
                </thead>
                <tbody>

                    @if(!empty($auctionResult))
                    @foreach($auctionResult as $key=>$bidhist)
                    <tr>
                        <td> {{++$key}}</td>
                        <td>

                            @if($bidhist->name !='xxxxx')    
                            <a href="{{url('admin/dealers/profile/'.$bidhist->dealer_id)}}" class="fw-medium link-primary">{{$bidhist->dealer_code ?? ''}}</a>
                            @else
                                 {{$bidhist->dealer_code ?? ''}}
                            @endif()

                            
                            
                        </td>
                        <td>
                            {{$bidhist->name_of_dealership ?? ''}}
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0 me-2">
                                    <img src="{{asset('admin/images/users/avatar-1.jpg')}}" alt="" class="avatar-xs rounded-circle">
                                </div>
                               
                                    <div class="flex-grow-1 link-primary">{{$bidhist->name ?? ''}}</div>
                              
                            </div>
                        </td>
                        <td>
                            <span class="text-success">{{ number_format($bidhist->auction_amount) ?? ''}}</span>
                        </td>
                        <td>
                            <span class="text-dark">{{ date('Y m-d h-i-s a', strtotime($bidhist->bidtime)) ?? ''}}</span>
                        </td>
                        
                        <td>
                            @if($bidhist->name !='xxxxx')    
                        <button onclick="callnow('{{$bidhist->contact ?? 0}}' ,'{{$bidhist->id }}')" class="btn btn-primary btn-sm hstackloader{{$bidhist->id }}">Call Now</button><span id="error{{$bidhist->id}}"></span>

                        @endif()

                        </td>

                       

                    </tr>
                    @endforeach()
                    @endif()
                </tbody>
            </table>
        </div>
    </div>
</div>



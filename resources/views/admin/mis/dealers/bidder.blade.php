<table class="table table-striped">
    <thead>
        <tr>
            <th scope="col">S.no</th>
            <th scope="col">Dealer Name</th>
            <th scope="col">Bid Amount</th>
            <th scope="col">Delear Of</th>
        </tr>
    </thead>

    @if(!empty($biddeddealers))

    <tbody>
        @foreach($biddeddealers as $key=> $biddealer)

        <tr>
            <th scope="row">{{++$key}}</th>
            <td>{{$biddealer->name ?? ''}} / {{$biddealer->name_of_dealership ?? ''}}</td>
            <td>₹ {{$biddealer->auction_amount ?? ''}}
                </br>
                <span class="badge bg-info-subtle text-info badge-border">{{date('Y-m-d h:i:s a',strtotime($biddealer->bidtime))}}</span>



            </td>
            <td>
                @php 
                    $userof =  DB::table('assigndelear')->join('users','users.id','assigndelear.assigned_id')->where('delear_id',$biddealer->DID)->select('users.name','users.role')->first()


                @endphp 
                @if(!empty($userof))
                {{$userof->name ?? '' }} / {{$userof->role ?? '' }}

                @else
                    Not Assign Yet 


                @endif

                
        
        
        
        @endforeach()
      

    </tbody>

    @else 
            No bid place yet!

        @endif()
</table>
<table class="table table-striped">
    <thead>
        <tr>
            <th scope="col">S.no</th>
            <th scope="col">RA Name</th>
            <th scope="col">Remark</th>
            <th scope="col">Customer Price</th>
            <th scope="col">Created At</th>
        </tr>
    </thead>

    @if(!empty($raconversation))

    <tbody>
        @foreach($raconversation as $key=> $biddealer)

        <tr>
            <th scope="row">{{++$key}}</th>
            <td>{{$biddealer->user->name ?? ''}} </td>
            <td>{{$biddealer->customer_remark ?? ''}} </td>

            <td>{{$biddealer->customer_price ?? ''}}</td>
            <td>{{$biddealer->created_at  ?? ''}}</td>
        </tr>
            
            
                
        
        
        
        @endforeach()
      

    </tbody>

    @else 
            No Conversation Placed yet;

        @endif()
</table>
<div class="table-responsive table-card">
    <table class="table table-nowrap mb-0">
        <thead class="table-light">
            <tr>
              
                <th scope="col">Id</th>
                <th scope="col">State</th>
                <th scope="col">Violation</th>
                <th scope="col">Amount</th>
                <th scope="col">Status</th>
            </tr>
        </thead>
        <tbody>
            {{-- @if($jsonData) --}}
            @foreach($jsonData as $key => $challan)
            <tr>
                <td>
                  {{++$key}}
                </td>
                <td>{{ $challan['challanNumber']  }}</td>
                <td>{{ $challan['offenseDetails'] }}</td>
                <td>{{ $challan['amount'] }}</td>
                <td>
                        @if($challan['challanStatus'] =='Pending')
                        @php 
                            $color =  'danger';
                            @endphp
                        
                        @else
                        @php 
                            $color =  'success';
                            @endphp
                         

                        @endif()
                <span class="badge bg-{{$color}}">{{ $challan['challanStatus'] }}</span></td>
             
            </tr>
            @endforeach
            
        </tbody>
    </table>

</div>
<div class="row mt-4" style="text-align:right;">
    <div class="col-md-12">
        <form action="post" id="submitchallan">
            @csrf()            
            
            <input type="hidden" name="lead_id" value="{{ $lead_id }}">

            <input type="hidden" name="chassisno" value="{{$chassisno}}">
            <input type="hidden" name="challan_details" value="{{json_encode($jsonData)}}">
            <button type="submit" class="btn btn-secondary waves-effect waves-light mt-2" >Submit</button>
        </form>
    </div>
</div>
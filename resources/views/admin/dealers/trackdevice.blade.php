<table class="table table-striped">
  <thead>
    <tr>
      <th scope="col">Location</th>
      <th scope="col">Model</th>
      <th scope="col">Brand</th>
      <th scope="col">Version</th>
      <th scope="col">login Time</th>
      <th scope="col">Last Bid</th>
    </tr>
  </thead>
  <tbody>

  @if(!empty($dealer->brand))
   
    
            <tr>
                <td>{{$dealer->location ?? ''}}</td>
                <td>{{$dealer->model ?? ''}}</td>
                <td>{{$dealer->brand ?? ''}}</td>
                <td>{{$dealer->version ?? ''}}</td>
                <td>{{$dealer->logged_time ?? ''}}</td>
                <td>

                @php
                $lastbid = DB::table('bid_amounts')->where('dealer_id',$dealer->id)->orderby('id','desc')->first();


                @endphp

                @if(!empty($lastbid))
                <span class="badge bg-info-subtle text-info badge-border">

                    {{date('Y-m-d h:i:s a', strtotime($lastbid->bidtime))}}









                </span>

                @else
                <span class="badge bg-danger-subtle text-danger badge-border">
                    Not placed any bid yet </br>
                    <b> Onboarding Date : {{date('Y-m-d h:i:s a', strtotime($dealer->updated_at))}}</b>
                </span>

                @endif()

</br>

                @if(!empty($lastbid))

@php



// Convert the given date to a Unix timestamp
$timestampGiven = strtotime($lastbid->bidtime);

// Get the current timestamp
$currentTimestamp = time();

// Calculate the difference in seconds
$timeDiff = $currentTimestamp - $timestampGiven;

// Convert the difference to days
$daysDiff = floor($timeDiff / (60 * 60 * 24));


@endphp

{{$daysDiff ?? 0}} Days

@endif()






                </td>
            </tr>

        @else 

            <tr>
                <td colspan="5">No Device Record found!</td>
            </tr>
        @endif()

      
  </tbody>
</table>
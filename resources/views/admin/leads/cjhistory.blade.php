<h5 class="fs-15">

    {{$leaddata->unique_id ?? ''}}
   
</h5>
<table class="table">
@if(count($history) > 0)
    <thead>
        <tr>
            <th scope="col">S.No</th>
            <th scope="col">CJ NAME</th>
            <th scope="col">Date</th>
            <th scope="col">Start Time</th>
            <th scope="col">End time</th>
            <th scope="col">Check IN Address</th>
        </tr>
    </thead>
    <tbody>
       
        @foreach($history as $key=>$cjhistorylist)
        <tr>
            <th scope="row">{{ ++  $key }}</th>
            <td>{{ $cjhistorylist->user->name ?? '' }}</td>
            <td>{{ date('Y-M-d h:i:s a' ,strtotime($cjhistorylist->created_at)) ?? '' }}</td>
            <td>{{$cjhistorylist->start_time ?? ''}}</td>
            <td>{{$cjhistorylist->end_time ?? ''}}</td>
            <td>{{$cjhistorylist->checkin_location ?? ''}}</td>
        </tr>
        @endforeach()
        

    </tbody>
@else()
        
               <p>No  CJ History Found</p>

            
        @endif()
</table>
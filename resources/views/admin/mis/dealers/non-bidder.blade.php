<table class="table table-striped">
    @if(getlogindetail('role') =='admin')
    <a href="{{url('admin/auction/exportfilterdata/'.$exportid)}}" class="btn btn-primary btn-sm"  style="
    float: inline-end;
    margin: 12px;
">Export</a>
@endif()
    <thead>
        <tr>
            <th scope="col">S.no</th>
            <th scope="col">Dealer Name</th>
            <th scope="col">Dealer OF</th>
            <th scope="col">Last Bid</th>
            <th scope="col">In Days</th>
        </tr>
    </thead>
    <tbody>
        @if(!empty($nonbiddeddealers))

    <tbody>
        @foreach($nonbiddeddealers as $key=> $biddealer)

        <tr>
            <th scope="row">{{++$key}}</th>
            <td>{{$biddealer->name ?? ''}} / {{$biddealer->name_of_dealership ?? ''}}</td>

            <td>
                @php
                $userof = DB::table('assigndelear')->join('users','users.id','assigndelear.assigned_id')->where('delear_id',$biddealer->id)->select('users.name','users.role')->first()


                @endphp
                @if(!empty($userof))
                {{$userof->name ?? '' }} / {{$userof->role ?? '' }}

                @else
                Not Assign Yet


                @endif

            <td>
                @php
                $lastbid = DB::table('bid_amounts')->where('dealer_id',$biddealer->id)->orderby('id','desc')->first();


                @endphp

                @if(!empty($lastbid))
                <span class="badge bg-info-subtle text-info badge-border">

                    {{date('Y-m-d h:i:s a', strtotime($lastbid->bidtime))}}









                </span>

                @else
                <span class="badge bg-danger-subtle text-danger badge-border">
                    Not placed any bid yet </br>
                    <b> Onboarding Date : {{date('Y-m-d h:i:s a', strtotime($biddealer->updated_at))}}</b>
                </span>

                @endif()



                </span>




            </td>
            <td>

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





            @endforeach()


    </tbody>

    @else
    No bid place yet!

    @endif()
    </tbody>
</table>
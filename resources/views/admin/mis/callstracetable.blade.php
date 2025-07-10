<div class="row">
    <div class="col-md-4">
        <div class="alert alert-warning">

           <b> <p >TOTAL CALLS : {{$totalshow ?? 0}}</p></b>

        </div>
    </div>
    <div class="col-md-4">
        <div class="alert alert-info">

          <b>  <p>UNIQUE CALLS : {{$uniquecount ?? 0}}</p></b>

        </div>
    </div>
</div>

<table id="examplesss" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">

    <thead>

        <tr>

            <th data-ordering="false">S.no.</th>

            <th data-ordering="false">Caller Name with role</th>
            <th data-ordering="false">Lead Person</th>

            <th data-ordering="false">Call Date and time</th>

            <th data-ordering="false">Call Status</th>



        </tr>

    </thead>

    <tbody>
        @if(!empty($traking))

        @foreach($traking as $key=> $list)
        <tr>
            <td>{{++$key}}</td>
            <td>{{$list->name ?? ''}} ({{$list->role ?? ''}})</td>
            <td>
                <span class="text-bold text-info">
                @if($list->role =='Drm' || $list->role == 'Drm Manager' )
                    @php
                    $userinfo= DB::table('delears')->where('id',$list->lead_id)->select('id','dealer_code as unique_id','name_of_dealership as cli_name','contact as mobile')->first(); 
                    @endphp

                @else 

                    @php
                     $userinfo =    DB::table('leads')->where('id',$list->lead_id)->select('id','unique_id','cli_name','mobile')->first(); 
                    @endphp
                @endif()
                {{$userinfo->unique_id ?? ''}} /
                {{$userinfo->cli_name ?? ''}} / 
                {{$userinfo->brand ?? ''}}

                </span>
                @if(isset($userinfo->mobile))
                <a onclick="getcallhistory('{{$userinfo->mobile}}')" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight" class="btn btn-sm btn-info">Call Records</a>

                @endif()


                <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel"></div>

            

            </td>
            <td>{{$list->created_at }}</td>
            <td>{{$list->message ?? '' }}</td>


        </tr>

        @endforeach()
        @endif()



    </tbody>

</table>
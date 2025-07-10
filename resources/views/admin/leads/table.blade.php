<table id="examplessssss" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
    <thead>
        <tr>
            <th data-ordering="false">S.no.</th>
            <th data-ordering="false">Lead Code</th>
            <th data-ordering="false">Assign By</th>
            <!-- <th data-ordering="false">Assign To</th> -->
            <th data-ordering="false">Client Name</th>
            <th data-ordering="false">Mobile Number</th>
            <th data-ordering="false">Source</th>
            <th data-ordering="false">Request For </th>
            <th data-ordering="false">Status</th>
            <th data-ordering="false">Lead Assigned Date</th>
            <th data-ordering="false">Call Now</th>

         

        </tr>
    </thead>
    <tbody>
        @if(!empty($leads))
        @foreach($leads as $list)
        @php
        $lead = $list->lead ?? null;
        $assignedusername = 'admin';

        if ($lead && $lead->add_by != 0) {
        $assigned = DB::table('users')->where('id', $lead->add_by)->first(['id', 'name']);
        $assignedusername = $assigned->name ?? 'Unknown';
        }
        @endphp

        @if($lead)
        <tr>
            <td>{{$loop->index + 1}}</td>
            <td><a href="{{ url('admin/leads/details/'.$lead->id) }}">{{ $lead->unique_id }}</a></td>
            <td><a href="#!">{{ $assignedusername }}</a></td>
            <td>
                <a href="{{ url('admin/leads/details/'.$lead->id) }}">
                    {{ $lead->cli_name ?? 'N/A' }}
                </a>
                <a href="{{url('admin/chats/'.$lead->id)}}"><img src ="{{asset('WhatsApp_icon.png.webp')}}" style="width: 45px;"></a> 
            </td>
            <td>{{ maskingNumber($lead->mobile) }}</td>
            <td>{{ $lead->source ?? 'N/A' }}</td>
            <td>{{ $lead->request_for ?? 'N/A' }}</td>
            <td>
                <span class="badge @if($lead->status == 'pending') badge-gradient-warning @else badge-gradient-dark @endif">
                    {{ $lead->status ?? 'N/A' }}
                </span>
            </td>
            <td>{{ date('d M Y', strtotime($list->created_at)) }}</td>
            <td>
                <button onclick="callnow('{{ $lead->mobile }}', '{{ $lead->id }}')" class="btn btn-primary hstackloader{{$list->id}} btn-sm">Call Now</button>
                <span id="error{{$list->id}}"></span>
            </td>
          
        </tr>
        @endif
        @endforeach
        @else
        <tr>
            <td colspan="100" class="text-center">No Leads assigned yet</td>
        </tr>
        @endif


    </tbody>
</table>
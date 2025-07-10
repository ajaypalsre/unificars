<div class="card-body" id="showresult">
    <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
        <thead>
            <tr>

                <th data-ordering="false">SR No.</th>
                <th data-ordering="false">User Name</th>
                <th data-ordering="false">Total Leads</th>
            </tr>
        </thead>
        <tbody>
            @if(!empty($leads))
            @foreach($leads as $key=>$listing)
            <tr>

                <td>{{ ++ $key}}</td>
                <td>{{ $listing['name']}}</td>
                <td><a href="{{url('admin/mis/leads/'.$listing['id'])}}">{{ $listing['totalleads']}}</a></td>

            </tr>

            @endforeach()

            @endif()





        </tbody>
    </table>
</div>
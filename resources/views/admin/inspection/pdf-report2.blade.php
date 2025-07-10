<button id="printButton" onclick="printReport()" style="margin: 20px; padding: 10px 20px; background-color: #4CAF50; color: white; border: none; cursor: pointer;">Print Report</button>

<style>
    .container1 {
        width: 102%;
    }

    tr:nth-child(even) {
        background-color: #dddddd;
    }


    .container {
        width: 100%;
    }

    .row {
        --bs-gutter-x: 1.5rem;
        --bs-gutter-y: 0;
        display: flex;
        flex-wrap: wrap;
        margin-top: calc(var(--bs-gutter-y) * -1);
        margin-right: calc(var(--bs-gutter-x) * -.5);
        margin-left: calc(var(--bs-gutter-x) * -.5)
    }

    body {
        font-family: 'Open Sans', sans-serif;
        font-size: 12px !important;
    }

    .card-header {
        padding: 10px 15px 10px 15px;
    }

    .col-md-8 {
        width: 70%;
    }

    .col-md-4 {
        width: 30%;
    }

    .mt--20 {
        margin-top: -15px;
    }

    .p-2 {
        padding: 0px 5px 0px 5px;
    }

    .container_1 {
        width: 100%;
        margin-left: 12px;
        margin-right: 12px;
    }

    .container_2 {
        width: 100%;
        padding: 20px 20px 20px 20px;
    }

    .h4 {
        font-size: 20px;
    }

    .table {
        width: 100%;
    }

    .th_width {
        width: 40%;
        text-align: left;
    }

    .table_1 {
        width: 100%;

    }

    .th_color {
        background-color: #dd4329;
        padding: 10px 0px 10px 0px;
        color: #fff;
    }

    .td_color {
        padding: 5px 5px 5px 5px;
    }

    .h5 {
        font-size: 18px;
        text-align: center;
        margin-top: -3px;
    }

    .form_line_2 {
        line-height: 20px;
    }

    p {
        margin: 0px;
    }

    h4,
    h5 {
        margin: 5px 0px;
    }

    table {
        table-layout: fixed;
        width: 100%;
        text-align: "center";
    }
    .container1 {
        width: 102%;
    }

    tr:nth-child(even) {
        background-color: #dddddd;
    }

    .container {
        width: 100%;
    }

    .row {
        --bs-gutter-x: 1.5rem;
        --bs-gutter-y: 0;
        display: flex;
        flex-wrap: wrap;
        margin-top: calc(var(--bs-gutter-y) * -1);
        margin-right: calc(var(--bs-gutter-x) * -.5);
        margin-left: calc(var(--bs-gutter-x) * -.5)
    }

    body {
        font-family: 'Open Sans', sans-serif;
        font-size: 12px !important;
    }

    .card-header {
        padding: 10px 15px 10px 15px;
    }

    .col-md-8 {
        width: 70%;
    }

    .col-md-4 {
        width: 30%;
    }

    .mt--20 {
        margin-top: -15px;
    }

    .p-2 {
        padding: 0px 5px 0px 5px;
    }

    .container_1 {
        width: 100%;
        margin-left: 12px;
        margin-right: 12px;
    }

    .container_2 {
        width: 100%;
        padding: 20px 20px 20px 20px;
    }

    .h4 {
        font-size: 20px;
    }

    .table {
        width: 100%;
    }

    .th_width {
        width: 40%;
        text-align: left;
    }

    .table_1 {
        width: 100%;
    }

    .th_color {
        background-color: #dd4329;
        padding: 10px 0px 10px 0px;
        color: #fff;
    }

    .td_color {
        padding: 5px 5px 5px 5px;
    }

    .h5 {
        font-size: 18px;
        text-align: center;
        margin-top: -3px;
    }

    .form_line_2 {
        line-height: 20px;
    }

    p {
        margin: 0px;
    }

    h4,
    h5 {
        margin: 5px 0px;
    }

    table {
        table-layout: fixed;
        width: 100%;
    }

   

    @media print {
      
        tr, td {
            page-break-inside: avoid;
            page-break-after: auto;
        }
        .second{

        margin-top :20px;
        }
        #printButton {
            display: none;
        }

        img {
            max-width: 100%;
            height: auto;
        }
    }

</style>


<table style="width: 100%; background-color:#dd4329;margin: 26px 0px;">
    <tr>
        <td>
            <img src="data:image/png;base64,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" alt="" height="70" style="margin-top:-15px;">
        </td>


        <th class="fs-16 mb-1 " style="color:#fff;">INSPECTION REPORT<br>{{date('Y M d h:i:s',  strtotime($report[0]->created_at)) ?? ''}}</th>

        <th class="fs-13 mb-1 white" style="color:#fff;">

            {{$leadsdata->unique_id ?? ''}}

        </th>



    </tr>
</table>

<table style="width: 100%;">
    <tr>
        <td style="width: 50%;  ">
            @php
            $mainimage = DB::table('inspected_images')->where('inspect_detail_id',$report[0]->id)->where('title','Front Main')->get();
            if(count($mainimage) >0){

            if(strpos($mainimage[0]->image ,'https://customer-docs-unifi.s3.amazonaws.com')!== false ){

                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $mainimage[0]->image);
            }else{
            $url = public_path('uploads/inpectedImages/'.$mainimage[0]->image);
            }
            $image = $url;
            }
            @endphp
            @if(count($mainimage) >0)


            <img src="{{$url}}" alt="" style="width:100%;">
            @endif()
        </td>
        <td style="width: 50%; padding: 10px 20px;border:1">



            <h3 class="h4" style="color:#151529;"><b>{{strtoupper($cars->brand ?? '')}} {{ !empty($report[0]->varient ) ? $report[0]->varient :   ''}} {{strtoupper($cars->model ?? '')}} </b></h3>
            <table>

                <tr>
                    <th>Year Of Manufacturing : </th>
                    <th> {{ !empty($report[0]->manufacturing_date) ? $report[0]->manufacturing_date  : ''}} </th>

                </tr>
                <tr>
                    <th>Year Of Registration : </th>
                    <th>{{ $report[0]->registration_date ?? '' }} </th>
                </tr>
                <tr>
                    <th>No. Of Owner(S) : </th>
                    <td>{{$report[0]->ownership ?? ''}}</td>
                </tr>
                <tr>
                    <th>Kilometer Driven: </th>
                    <td>{{$report[0]->km_driven ?? ''}}</td>
                </tr>
                <tr>
                    <th>Fuel Type: </th>
                    <td>{{$leadsdata->engine_type ?? ''}}</td>
                </tr>
                <tr>
                    <th>RC Availability: </th>
                    <td>{{$report[0]->rc_availibility ?? ''}}</td>
                </tr>
                <tr>
                    <th>Mismatch In RC: </th>
                    <td>{{$report[0]->mismatched_in_rc ?? ''}}</td>
                </tr>
                <tr>
                    <th>RTO ?: </th>
                    <td>{{$report[0]->rto ?? ''}}</td>
                </tr>
                <tr>
                    <th>RTO NOC issued ?: </th>
                    <td>{{$report[0]->rto_noc_issued ?? ''}}</td>
                </tr>
                <tr>
                    <th>Insurance Availiblity: </th>
                    <td>{{$report[0]->insaurance_availibility ?? ''}}</td>
                </tr>
                <tr>
                    <th>Hyphothication: </th>
                    <td>{{$report[0]->hyphothication ?? ''}}</td>
                </tr>
                <tr>
                    <th>Road Tax : </th>
                    <td>{{$report[0]->road_tax_status ?? ''}}</td>
                </tr>
                <tr>
                    <th>Chasis number embossing: </th>
                    <td>{{$report[0]->chassis_number ?? ''}}</td>
                </tr>
                <tr>
                    <th>Duplicate Key: </th>
                    <td>{{$report[0]->duplicate_key ?? ''}}</td>
                </tr>

            </table>

        </td>
    </tr>
</table>

<div style="margin-top: 20px">
    <h4 class="h4">Exterior + Tyres</h4>
    <table class="table_1">
        <thead>
            <tr>
                <th class="th_color">Part</th>
                <th class="th_color"> Subpart Part</th>
                <th class="th_color">Status</th>
                <th class="th_color">Work Done / Current Condtion</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="td_color">Bumper</td>
                <td class="td_color">Front</td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->bumper_front_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->bumper_front_condition ?? ''}}</td>
            </tr>
            <tr class="bg-muted">
                <td class="td_color"></td>
                <td class="td_color">Rear</td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->bumper_rear_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->bumper_rear_condition ?? ''}}</td>
            </tr>
            </tr>
            <tr>
                <td class="td_color">Bonet</td>
                <td class="td_color">-</td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->boonet_subpart_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->boonet_subpart_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color">Roof</td>
                <td class="td_color">-</td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->roof_subpart_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->roof_subpart_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color">Fender</td>
                <td class="td_color">LHS</td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->fender_lhs_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->fender_lhs_condition ?? ''}}</td>
            </tr>
            <tr class="bg-muted">
                <td class="td_color"></td>
                <td class="td_color">RHS</td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->fender_rhs_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->fender_rhs_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color">Door</td>
                <td class="td_color">LHS Front </td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->door_lhs_front_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->door_lhs_front_condition ?? ''}}</td>
            </tr>
            <tr class="bg-muted">
                <td class="td_color"></td>
                <td class="td_color">LHS Rear</td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->door_rhs_rear_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->door_rhs_rear_condition ?? ''}}</td>
            </tr>
            <tr class="bg-muted">
                <td class="td_color"></td>
                <td class="td_color">RHS Front</td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->door_rhs_front_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->door_rhs_front_condition ?? ''}}</td>
            </tr>


            <tr class="bg-muted">
                <td class="td_color"></td>
                <td class="td_color">RHS Rear</td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->door_rhs_rear_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->door_rhs_rear_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color">Pillar</td>
                <td class="td_color">LHS A</td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->pillar_lhs_a_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->pillar_lhs_a_condition ?? ''}}</td>
            </tr>
            <tr class="bg-muted">
                <td class="td_color"></td>
                <td class="td_color">LHS B</td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->pillar_lhs_b_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->pillar_lhs_b_condition ?? ''}}</td>
            </tr>
            <tr class="bg-muted">
                <td class="td_color"></td>
                <td class="td_color">LHS C</td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->pillar_lhs_c_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->pillar_lhs_c_condition ?? ''}}</td>
            </tr>
            <tr class="bg-muted">
                <td class="td_color"></td>
                <td class="td_color">RHS A</td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->pillar_rhs_a_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->pillar_rhs_a_condition ?? ''}}</td>
            </tr>
            <tr class="bg-muted">
                <td class="td_color"></td>
                <td class="td_color">RHS B</td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->pillar_rhs_b_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->pillar_rhs_b_condition ?? ''}}</td>
            </tr>
            <tr class="bg-muted">
                <td class="td_color"></td>
                <td class="td_color">RHS C</td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->pillar_rhs_c_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->pillar_rhs_c_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color">Running Border </td>
                <td class="td_color">LHS </td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->running_border_lhs_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->running_border_lhs_condition ?? ''}}</td>
            </tr>
            <tr class="bg-muted">
                <td class="td_color"></td>
                <td class="td_color">RHS </td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->running_border_rhs_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->running_border_rhs_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color">Quarter Panel </td>
                <td class="td_color">LHS </td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->quarter_panel_lhs_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->quarter_panel_lhs_condition ?? ''}}</td>
            </tr>
            <tr class="bg-muted">
                <td class="td_color"> </td>
                <td class="td_color">RHS </td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->quarter_panel_rhs_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->quarter_panel_rhs_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color">Dicky Door / Boot Door </td>
                <td class="td_color"> </td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->dicky_boot_door_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->dicky_boot_door_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color">Boot Floor </td>
                <td class="td_color"> </td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->boot_floor_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->boot_floor_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color">Apron </td>
                <td class="td_color">LHS </td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->lhs_appron_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->lhs_appron_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color">Apron </td>
                <td class="td_color">RHS</td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->rhs_appron_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->rhs_appron_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color">Apron Leg </td>
                <td class="td_color"> LHS </td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->lhs_appron_leg_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->lhs_appron_leg_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color">Apron Leg </td>
                <td class="td_color"> RHS </td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->rhs_apron_leg_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->rhs_appron_leg_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color">Firewall </td>
                <td class="td_color"> </td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->firewall_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>

                <td class="td_color">{{$report[0]->firewall_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color">Cowl Top </td>
                <td class="td_color"> </td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->cowl_top_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->cowl_top_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color">Lower Cross Member </td>
                <td class="td_color"> </td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->lower_cross_member_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->lower_cross_member_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color">Upper Cross Member(Bonnet Patti) </td>
                <td class="td_color"> </td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->upper_cross_member_boonet_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->upper_cross_member_boonet_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Head Light Support </td>
                <td class="td_color"> </td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->head_light_support_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->head_light_support_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color">Radiator Support </td>
                <td class="td_color"> </td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->radiator_support_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->radiator_support_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color">Front Show </td>
                <td class="td_color"> </td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->front_show_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->front_show_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color">Windshield </td>
                <td class="td_color">Front </td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->windshield_front_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->windshield_front_condition ?? ''}}</td>
            </tr>
            <tr class="bg-muted">
                <td class="td_color"> </td>
                <td class="td_color">Rear </td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->windshield_rear_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->windshield_rear_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color">RHS ORVM - Manual / Electrical </td>
                <td class="td_color"> </td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->orvm_rhs_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->orvm_rhs_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color">LHS ORVM - Manual / Electrical </td>
                <td class="td_color"> </td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->orvm_lhs_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->orvm_lhs_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color">Light </td>
                <td class="td_color"> LHS Headlight</td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->light_lhs_headlight_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->light_lhs_headlight_condition ?? ''}}</td>
            </tr>
            <tr class="bg-muted">
                <td class="td_color"> </td>
                <td class="td_color"> LHS Tailligh</td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->light_lhs_taillight_stauts == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->light_lhs_taillight_condition ?? ''}}</td>
            </tr>
            <tr class="bg-muted">
                <td class="td_color"> </td>
                <td class="td_color"> RHS Headlightt</td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->light_rhs_headlight_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->light_rhs_headlight_condition ?? ''}}</td>
            </tr>
            <tr class="bg-muted">
                <td class="td_color"> </td>
                <td class="td_color"> RHS Taillight</td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->light_rhs_taillight_stauts == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->light_rhs_taillight_condition ?? ''}}</td>
            </tr>
            <tr class="bg-muted">
                <td class="td_color"> </td>
                <td class="td_color"> LHS Fog Light</td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->light_lhs_fog_light_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->light_lhs_fog_light_condition ?? ''}}</td>
            </tr>
            <tr class="bg-muted">
                <td class="td_color"> </td>
                <td class="td_color"> RHS Fog Light</td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->light_rhs_fog_light_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->light_rhs_fog_light_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color"> </td>
                <td class="td_color"> RHS Fog Light</td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->alloy_wheel_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->alloy_wheel_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color">LHS Front Tyre </td>
                <td class="td_color"> </td>
                <td class="td_color">{{$report[0]->tyre_lhs_front_status ?? ''  }}</td>
                <td class="td_color">{{$report[0]->tyre_lhs_front_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color">RHS Front Tyre </td>
                <td class="td_color"> </td>
                <td class="td_color">{{$report[0]->tyre_rhs_front_status ?? ''  }}</td>
                <td class="td_color">{{$report[0]->tyre_rhs_front_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color"> LHS REAR Tyre </td>
                <td class="td_color"> </td>
                <td class="td_color">{{$report[0]->tyre_lhs_rear_status ?? ''  }}</td>
                <td class="td_color">{{$report[0]->tyre_lhs_rear_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color"> RHS REAR Tyre </td>
                <td class="td_color"> </td>
                <td class="td_color">{{$report[0]->tyre_rhs_rear_status ?? ''  }}</td>
                <td class="td_color">{{$report[0]->tyre_rhs_rear_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color"> Spare Tyre </td>
                <td class="td_color"> </td>
                <td class="td_color">{{$report[0]->tyre_spare_status ?? ''  }}</td>
                <td class="td_color">{{$report[0]->tyre_spare_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color"> Grill </td>
                <td class="td_color"> </td>
                <td class="td_color">{{$report[0]->tyre_grill_status ?? ''  }}</td>
                <td class="td_color">{{$report[0]->tyre_grill_condition ?? ''}}</td>
            </tr>
        </tbody>
    </table>
</div>

<div style="margin-top: 20px">
    <h4 class="h4">Electricals + Interior</h4>
    <table class="table_1">
        <thead>
            <tr>
                <th class="th_color">Part</th>
                <th class="th_color"> Subpart Part</th>
                <th class="th_color">Status</th>
                <th class="th_color">Work Done / Current Condtion</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="td_color">Engine</td>
                <td class="td_color"></td>
                <td class="td_color">{{$report[0]->electrical_transmission_engine_status ?? '' }}
                </td>
                <td class="td_color">{{$report[0]->electrical_transmission_engine_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Battery</td>
                <td class="td_color"></td>
                <td class="td_color">{{$report[0]->electrical_transmission_batter_status ?? '' }}
                </td>
                <td class="td_color">{{$report[0]->electrical_transmission_batter_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Engine Oil Level Dipstik</td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">
                        {{$report[0]->electrical_transmission_engine_oil_level_dipstik_status == 'Not Ok'? '✕' : '✔' }}
                    </div>
                </td>
                <td class="td_color">{{$report[0]->electrical_transmission_engine_oil_level_dipstik_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Engine Oil</td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->electrical_transmission_engine_oil_status == 'Not Ok'? '✕' : '✔'}}</div>
                </td>
                <td class="td_color">{{$report[0]->electrical_transmission_engine_oil_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Coolant</td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->electrical_transmission_coolant_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->electrical_transmission_coolant_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Engine Mounting</td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">
                        {{$report[0]->electrical_transmission_engine_mounting_status == 'Not Ok'? '✕' : '✔' }}
                    </div>
                </td>
                <td class="td_color">{{$report[0]->electrical_transmission_engine_mounting_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Engine Sound </td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->electrical_transmission_engine_sound_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->electrical_transmission_engine_sound_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Exhaust Smoke</td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->electrical_transmission_exhaust_smoke_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->electrical_transmission_exhaust_smoke_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Engine Permissible Blow by(Back Compression)</td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">
                        {{$report[0]->electrical_transmission_engine_permissible_status == 'Not Ok'? '✕' : '✔' }}
                    </div>
                </td>
                <td class="td_color">{{$report[0]->electrical_transmission_engine_permissible_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Clutch </td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->electrical_transmission_clutch_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->electrical_transmission_clutch_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Gear Shifting </td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->electrical_transmission_gear_shifting_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->electrical_transmission_gear_shifting_condition ?? ''}}</td>
            </tr>
        </tbody>
    </table>
</div>

<div style="margin-top: 20px">
    <h4 class="h4">Electricals + Interior</h4>
    <table class="table_1">
        <thead>
            <tr>
                <th class="th_color">Part</th>
                <th class="th_color"> Subpart Part</th>
                <th class="th_color">Status</th>
                <th class="th_color">Work Done / Current Condtion</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="td_color">No. Of Power Window</td>
                <td class="td_color"></td>
                <td class="td_color">{{$report[0]->electrical_interior_no_power_window_status ?? '' }}
                </td>
                <td class="td_color">{{$report[0]->electrical_interior_no_power_window_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">No. Of Airbags</td>
                <td class="td_color"></td>
                <td class="td_color">{{$report[0]->electrical_interior_airbags_status ?? '' }}
                </td>
                <td class="td_color">{{$report[0]->electrical_interior_airbags_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Power Windows</td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->electrical_interior_power_window_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->electrical_interior_power_window_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Power Windows</td>
                <td class="td_color"></td>
                <td class="td_color">{{$report[0]->electrical_interior_power_window_status == 'Not Ok' ? '✕' : '✔' }}</td>
                <td class="td_color">{{$report[0]->electrical_interior_power_window_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color"></td>
                <td class="td_color">Front Right</td>
                <td class="td_color">@if(!empty($report[0]->electrical_interior_no_power_window_front_right)){{ ($report[0]->electrical_interior_no_power_window_front_right == 'Not Working') ? '✕' : '✔' }}@endif()</td>
                <td class="td_color">{{$report[0]->electrical_interior_no_power_window_front_right ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color"></td>
                <td class="td_color">Front Left</td>
                <td class="td_color">@if(!empty($report[0]->electrical_interior_no_power_window_front_left)){{($report[0]->electrical_interior_no_power_window_front_left == 'Not Working') ? '✕' : '✔' }}@endif()</td>
                <td class="td_color">{{$report[0]->electrical_interior_no_power_window_front_left ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color"></td>
                <td class="td_color">Rear Right</td>
                <td class="td_color">@if(!empty($report[0]->electrical_interior_no_power_window_rear_right)){{($report[0]->electrical_interior_no_power_window_rear_right == 'Not Working'  ) ? '✕' : '✔' }}@endif()</td>
                <td class="td_color">{{$report[0]->electrical_interior_no_power_window_rear_right ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color"></td>
                <td class="td_color">Rear Left</td>
                <td class="td_color">@if(!empty($report[0]->electrical_interior_no_power_window_rear_left)){{($report[0]->electrical_interior_no_power_window_rear_left == 'Not Working' )? '✕' : '✔' }}@endif()</td>
                <td class="td_color">{{$report[0]->electrical_interior_no_power_window_rear_left ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color">Electrical</td>
                <td class="td_color"></td>
                <td class="td_color">{{$report[0]->electrical_interior_electrical_status == 'Not Ok'? '✕' : '✔'}}
                </td>
                <td class="td_color">{{$report[0]->electrical_interior_electrical_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Interior</td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->electrical_interior_interior_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->electrical_interior_interior_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Airbag Feature</td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->electrical_interior_airbags_feature_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->electrical_interior_airbags_feature_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Music System </td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->electrical_interior_music_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->electrical_interior_music_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Leather Seat</td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->electrical_interior_leather_seat_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->electrical_interior_leather_seat_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Fabric Seat</td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->electrical_interior_fabric_seat_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->electrical_interior_fabric_seat_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Sunroof </td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->electrical_interior_sunroof_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->electrical_interior_sunroof_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Steering Mounted Audio Control</td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->electrical_interior_steering_mounted_audio_status == 'Not Ok'? '✕' : '✔' }}
                    </div>
                </td>
                <td class="td_color">{{$report[0]->electrical_interior_steering_mounted_audio_condition ?? ''}}
                </td>
            </tr>
            </tr>
            <tr>
                <td class="td_color">ABS</td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->electrical_interior_abs_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->electrical_interior_abs_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color">Rear Defogger</td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->electrical_interior_rear_deforgger_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->electrical_interior_rear_deforgger_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Reverse Camera</td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->electrical_interior_reverse_camera_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->electrical_interior_reverse_camera_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Parking Sensor</td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->electrical_interior_parking_sensor_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->electrical_interior_parking_sensor_condition ?? ''}}
                </td>
            </tr>
        </tbody>
    </table>
</div>

<div style="margin-top: 20px">
    <h4 class="h4">Engine + Transmission</h4>
    <table class="table_1">
        <thead>
            <tr>
                <th class="th_color">Part</th>
                <th class="th_color"> Subpart Part</th>
                <th class="th_color">Status</th>
                <th class="th_color">Work Done / Current Condtion</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="td_color">Engine</td>
                <td class="td_color"></td>
                <td class="td_color">{{$report[0]->electrical_transmission_engine_status ?? '' }}
                </td>
                <td class="td_color">{{$report[0]->electrical_transmission_engine_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Battery</td>
                <td class="td_color"></td>
                <td class="td_color">{{$report[0]->electrical_transmission_batter_status ?? '' }}
                </td>
                <td class="td_color">{{$report[0]->electrical_transmission_batter_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Engine Oil Level Dipstik</td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">
                        {{$report[0]->electrical_transmission_engine_oil_level_dipstik_status == 'Not Ok'? '✕' : '✔' }}
                    </div>
                </td>
                <td class="td_color">{{$report[0]->electrical_transmission_engine_oil_level_dipstik_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Engine Oil</td>
                <td class="td_color"></td>
                <td class="td_color">{{$report[0]->electrical_transmission_engine_oil_status == 'Not Ok'? '✕' : '✔'}}
                </td>
                <td class="td_color">{{$report[0]->electrical_transmission_engine_oil_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Coolant</td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->electrical_transmission_coolant_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->electrical_transmission_coolant_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Engine Mounting</td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">
                        {{$report[0]->electrical_transmission_engine_mounting_status == 'Not Ok'? '✕' : '✔' }}
                    </div>
                </td>
                <td class="td_color">{{$report[0]->electrical_transmission_engine_mounting_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Engine Sound </td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->electrical_transmission_engine_sound_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->electrical_transmission_engine_sound_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Exhaust Smoke</td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->electrical_transmission_exhaust_smoke_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->electrical_transmission_exhaust_smoke_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Engine Permissible Blow by(Back Compression)</td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">
                        {{$report[0]->electrical_transmission_engine_permissible_status == 'Not Ok'? '✕' : '✔' }}
                    </div>
                </td>
                <td class="td_color">{{$report[0]->electrical_transmission_engine_permissible_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Clutch </td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->electrical_transmission_clutch_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->electrical_transmission_clutch_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Gear Shifting </td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->electrical_transmission_gear_shifting_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->electrical_transmission_gear_shifting_condition ?? ''}}
                </td>
            </tr>
            </tr>
        </tbody>
    </table>
</div>

<div style="margin-top: 20px">
    <h4 class="h4">Steering/Suspension + Brakes</h4>
    <table class="table_1">
        <thead>
            <tr>
                <th class="th_color">Part</th>
                <th class="th_color"> Subpart Part</th>
                <th class="th_color">Status</th>
                <th class="th_color">Work Done / Current Condtion</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="td_color">Steering</td>
                <td class="td_color"></td>
                <td class="td_color">{{$report[0]->steering_suspension_brakes_steering_status ?? '' }}
                </td>
                <td class="td_color">{{$report[0]->steering_suspension_brakes_steering_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Suspension</td>
                <td class="td_color"></td>
                <td class="td_color">{{$report[0]->steering_suspension_brakes_suspension_status ?? '' }}
                </td>
                <td class="td_color">{{$report[0]->steering_suspension_brakes_suspension_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Brake</td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->steering_suspension_brakes_braks_status == 'Not Ok'? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->steering_suspension_brakes_braks_condition ?? ''}}
                </td>
            </tr>
        </tbody>
    </table>
</div>

<div style="margin-top: 20px">
    <h4 class="h4">Air Conditionings</h4>
    <table class="table_1">
        <thead>
            <tr>
                <th class="th_color">Part</th>
                <th class="th_color"> Subpart Part</th>
                <th class="th_color">Status</th>
                <th class="th_color">Work Done / Current Condtion</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="td_color">AC Cooling</td>
                <td class="td_color"></td>
                <td class="td_color">{{$report[0]->air_coditioning_ac_cooling_status ?? '' }}
                </td>
                <td class="td_color">{{$report[0]->air_coditioning_ac_cooling_condition ?? ''}}
                </td>
            </tr>
            <tr>
                <td class="td_color">Heater</td>
                <td class="td_color"></td>
                <td class="td_color">{{$report[0]->air_coditioning_heater_status ?? '' }}</td>
                <td class="td_color">{{$report[0]->air_coditioning_heater_condition ?? ''}}</td>
            </tr>
            <tr>
                <td class="td_color">Climate Control AC</td>
                <td class="td_color"></td>
                <td class="td_color">
                    <div style="font-family: DejaVu Sans, sans-serif;">{{$report[0]->air_coditioning_climate_control_ac_status == 'Not Ok' ? '✕' : '✔' }}</div>
                </td>
                <td class="td_color">{{$report[0]->air_coditioning_climate_control_ac_condition ?? ''}}
                </td>
            </tr>
        </tbody>
    </table>
</div>



<div style="margin-top: 20px">
    <h4 class="h4">Exterior + Tyres</h4>
    <table style="width: 100%">
        @php

        $whole = DB::table('inspected_images')
        ->where('inspect_detail_id', $report[0]->id)
        ->where('title', '!=', 'RC Image')
        ->where('title', '!=', 'Engine Video')
        ->where('title', '!=', 'Insurance')
        ->where('title', '!=', 'Chasis')
        ->groupBy('title')
        ->limit(15)
        ->get();
        @endphp

        @foreach($whole as $key => $imageeee)
        @php
        if (strpos($imageeee->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {
        $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $imageeee->image);
        } else {
        $url = url('uploads/inpectedImages/' . $imageeee->image);
        }

        $base64 = null;

        @endphp

        @if(($key + 1) % 2 == 1)
        <tr>
            @endif

            <td style="width:50%;text-align:center;border:2px solid black;margin:10px 0px;">


                <img src="{{$url}}" style="width: 800px; height: 600px; object-fit:contain;">


                <h5 class="h5 second">{{ $imageeee->title ?? '' }}</h5>
            </td>


            @if(($key + 1) % 2 == 0)
        </tr>
        @endif
        @endforeach

        @if(($whole->count() % 2) != 0)
        </tr>
        @endif
    </table>


    </table>
</div>

<script>
    function printReport() {
        window.print();
    }
</script>
@extends('admin.layout')
@section('title', 'Inquiry Users')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Inquiry Users</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Website Users</a></li>
                        <li class="breadcrumb-item active">Inquiry Users</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Car Leads / Inquiries</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle"
                            style="width:100%">
                            <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Name</th>
                                    <th>Mobile</th>
                                    <th>Offer Amount</th>
                                    <th>Car Details</th>
                                    <!-- <th>Verified</th> -->
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($leads as $lead)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $lead->name ?? 'N/A' }}</td>
                                        <td>{{ $lead->mobile ?? 'N/A' }}</td>
                                        <td>{{ $lead->make_your_offer ?? 'N/A' }}</td>
                                        <td>
                                            @if($lead->car)
                                                @php
                                                    $details = $lead->car->details ?? [];
                                                    $brand = $details['brand'] ?? $details['vehicleManufacturerName'] ?? $details['rc_data']['vehicleManufacturerName'] ?? '';
                                                    $model = $details['model'] ?? $details['rc_data']['model'] ?? '';
                                                    $regNo = $details['regNo'] ?? $details['reg_carno'] ?? $details['rc_data']['regNo'] ?? '';
                                                @endphp
                                                {{ $brand }} {{ $model }}
                                                ({{ $regNo }})
                                            @else
                                                N/A
                                                @if($lead->car_id) <small class="text-muted">(ID: {{ $lead->car_id }})</small>
                                                @endif
                                            @endif
                                        </td>
                                        <!-- <td>
                                            @if($lead->is_verify)
                                                <span class="badge bg-success">Yes</span>
                                            @else
                                                <span class="badge bg-danger">No</span>
                                            @endif
                                        </td> -->
                                        <td>{{ $lead->created_at ? $lead->created_at->format('d M, Y h:i A') : 'N/A' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
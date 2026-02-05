@extends('admin.layout')
@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Cropper.js CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Car Listings</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboards</a></li>
                        <li class="breadcrumb-item active">Car Listings</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <!-- Search Form -->
                    <form action="{{ route('admin.listings.index') }}" method="GET">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="search-box">
                                    <input type="text" name="search" class="form-control search"
                                        value="{{ request('search') }}"
                                        placeholder="Search by Reg No, Model, Customer Name...">
                                    <i class="ri-search-line search-icon"></i>
                                </div>
                            </div>
                            <div class="col-md-auto">
                                <button type="submit" class="btn btn-primary">Search</button>
                                <a href="{{ route('admin.listings.index') }}" class="btn btn-light">Reset</a>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    <div class="table-responsive">
                        @php
                            // Check if any car on the current page is sold to decide whether to show the column
                            $hasSoldCars = $cars->contains(function ($value, $key) {
                                return $value->is_sold == 1;
                            });
                        @endphp
                        <table class="table table-bordered table-striped align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Vehicle Details</th>
                                    <th>Customer Info</th>
                                    <th>Condition</th>
                                    <th>Status</th>
                                    @if($hasSoldCars)
                                        <th>Sale Status</th>
                                    @endif
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cars as $car)
                                    <tr>
                                        <td>{{ $car->id }}</td>
                                        <td>
                                            <h6 class="mb-1">{{ $car->details['rc_data']['model'] ?? 'N/A' }}</h6>
                                            <p class="text-muted mb-0">Reg No: {{ $car->details['rc_data']['regNo'] ?? 'N/A' }}
                                            </p>
                                            <small>Fuel: {{ $car->details['rc_data']['type'] ?? 'N/A' }} | Type:
                                                {{ $car->details['rc_data']['bodyType'] ?? 'N/A' }}</small>
                                        </td>
                                        <td>
                                            <h6 class="mb-1">{{ $car->customer->name ?? 'N/A' }}</h6>
                                            <p class="text-muted mb-0">{{ $car->customer->phone ?? 'N/A' }}</p>
                                            <small>{{ $car->customer->city ?? '' }}</small>
                                        </td>
                                        <td>
                                            <p class="mb-0">KM: {{ $car->details['user_data']['kmDriven'] ?? '0' }}</p>
                                        </td>
                                        <td>
                                            @if($car->status == 'approved')
                                                <span class="badge bg-success">Approved</span>
                                            @elseif($car->status == 'pending')
                                                <span class="badge bg-warning">Pending</span>
                                            @elseif($car->status == 'rejected')
                                                <span class="badge bg-danger">Rejected</span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($car->status) }}</span>
                                            @endif

                                            @if(isset($car->details['status_reason']))
                                                <br><small class="text-muted">{{ $car->details['status_reason'] }}</small>
                                            @endif
                                        </td>
                                        @if($hasSoldCars)
                                            <td>
                                                @if($car->is_sold)
                                                    <span class="text-success fw-bold">SOLD</span>
                                                    <br>
                                                    <small
                                                        class="text-muted">{{ $car->sold_at ? $car->sold_at->format('d M Y') : '' }}</small>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                        @endif
                                        <td>
                                            <div class="d-flex gap-2">
                                                <!-- Edit Button -->
                                                <button type="button" class="btn btn-sm btn-soft-info" title="Edit"
                                                    onclick='openEditModal({{ $car->id }}, @json(array_merge($car->details ?? [], ["images" => $car->images ?? []])), "{{ $car->customer->phone ?? "" }}")'>
                                                    <i class="ri-pencil-line"></i>
                                                </button>

                                                <!-- Delete Button -->
                                                <button type="button" class="btn btn-sm btn-soft-danger" title="Delete"
                                                    onclick="deleteCar({{ $car->id }})">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>

                                                <!-- Status Dropdown -->
                                                <select class="form-select form-select-sm" style="width: 120px;"
                                                    onchange="openStatusModal({{ $car->id }}, this.value, '{{ $car->status }}')">
                                                    <option value="">Change Status</option>
                                                    <option value="pending" {{ $car->status == 'pending' ? 'disabled' : '' }}>
                                                        Pending</option>
                                                    <option value="approved" {{ $car->status == 'approved' ? 'disabled' : '' }}>
                                                        Approved</option>
                                                    <option value="rejected" {{ $car->status == 'rejected' ? 'disabled' : '' }}>
                                                        Rejected</option>
                                                </select>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ $hasSoldCars ? 7 : 6 }}" class="text-center">No car listings found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $cars->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal - Enhanced with 80+ Fields -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen-lg-down modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title text-white" id="editModalLabel">
                        <i class="ri-edit-box-line align-middle me-1"></i> Edit Vehicle Details

                        <small class="d-flex justify-content-center align-items-center mt-1 text-white">
                            <i class="ri-information-line"></i>
                            <span class="ms-1">Edit fields as needed. Changes will be marked.</span>
                        </small>
                    </h5>

                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form id="editForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">

                        <ul class="nav nav-tabs nav-justified mb-3" id="carDetailsTabs" role="tablist"
                            style="flex-wrap: wrap;">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="basic-info-tab" data-bs-toggle="tab"
                                    data-bs-target="#basic-info" type="button">
                                    <i class="ri-car-line"></i> <span class="d-none d-md-inline">Basic Info</span>
                                </button>
                            </li>

                            <!-- <li class="nav-item" role="presentation">
                                                                            <button class="nav-link" id="registration-tab" data-bs-toggle="tab"
                                                                            data-bs-target="#registration" type="button">
                                                                            <i class="ri-file-list-3-line"></i> <span class="d-none d-md-inline">Registration</span>
                                                                            </button>
                                                                            </li> -->

                            <li class="nav-item" role="presentation">
                                <button class="nav-link d-flex align-items-center justify-content-center gap-2"
                                    id="registration-tab" data-bs-toggle="tab" data-bs-target="#registration" type="button">
                                    <i class="ri-file-list-3-line"></i>
                                    <span class="d-none d-md-inline">Registration</span>
                                </button>
                            </li>


                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="owner-tab" data-bs-toggle="tab" data-bs-target="#owner"
                                    type="button">
                                    <i class="ri-user-line"></i> <span class="d-none d-md-inline">Owner</span>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="insurance-tab" data-bs-toggle="tab" data-bs-target="#insurance"
                                    type="button">
                                    <i class="ri-shield-check-line"></i> <span class="d-none d-md-inline">Insurance</span>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="specs-tab" data-bs-toggle="tab" data-bs-target="#specs"
                                    type="button">
                                    <i class="ri-settings-3-line"></i> <span class="d-none d-md-inline">Specs</span>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="permits-tab" data-bs-toggle="tab" data-bs-target="#permits"
                                    type="button">
                                    <i class="ri-file-shield-line"></i> <span class="d-none d-md-inline">Permits</span>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="finance-tab" data-bs-toggle="tab" data-bs-target="#finance"
                                    type="button">
                                    <i class="ri-bank-line"></i> <span class="d-none d-md-inline">Finance</span>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="condition-tab" data-bs-toggle="tab" data-bs-target="#condition"
                                    type="button">
                                    <i class="ri-price-tag-3-line"></i> <span class="d-none d-md-inline">Condition</span>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="images-tab" data-bs-toggle="tab" data-bs-target="#images"
                                    type="button">
                                    <i class="ri-image-line"></i> <span class="d-none d-md-inline">Images</span>
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content border p-3 rounded" id="carDetailsTabContent">
                            <!-- TAB 1: Basic Vehicle Info -->
                            <div class="tab-pane fade show active" id="basic-info" role="tabpanel">
                                <h6 class="text-primary mb-3"><i class="ri-information-line"></i> Basic Vehicle Information
                                </h6>
                                <div class="row g-3">
                                    <!-- <div class="col-md-4">
                                                                                    <label class="form-label">RC Number</label>
                                                                                    <input type="text" name="details[rcNumber]" id="edit_rcNumber" class="form-control">
                                                                                    </div> -->
                                    <div class="col-md-4">
                                        <label class="form-label">Registration Number</label>
                                        <input type="text" name="details[regNo]" id="edit_regNo"
                                            class="form-control bg-light">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Manufacturer</label>
                                        <input type="text" name="details[vehicleManufacturerName]" id="edit_manufacturer"
                                            class="form-control bg-light">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Model</label>
                                        <input type="text" name="details[model]" id="edit_model"
                                            class="form-control bg-light">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Chassis Number</label>
                                        <input type="text" name="details[chassis]" id="edit_chassisNumber"
                                            class="form-control bg-light">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Engine Number</label>
                                        <input type="text" name="details[engine]" id="edit_engineNumber"
                                            class="form-control bg-light">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Color</label>
                                        <input type="text" name="details[vehicleColour]" id="edit_color"
                                            class="form-control bg-light">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Vehicle Class</label>
                                        <input type="text" name="details[class]" id="edit_vehicleClass"
                                            class="form-control bg-light" placeholder="e.g., Motor Car(LMV)">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Body Type</label>
                                        <input type="text" name="details[bodyType]" id="edit_bodyType"
                                            class="form-control bg-light">
                                    </div>
                                </div>
                            </div>

                            <!-- TAB 2: Registration & Status -->
                            <div class="tab-pane fade" id="registration" role="tabpanel">
                                <h6 class="text-primary mb-3"><i class="ri-file-list-3-line"></i> Registration Details</h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Manufacturing Date</label>
                                        <input type="text" name="details[vehicleManufacturingMonthYear]"
                                            id="edit_manufacturingDate" class="form-control bg-light" placeholder="MM/YYYY">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Registration Date</label>
                                        <input type="text" name="details[regDate]" id="edit_registrationDate"
                                            class="form-control bg-light" placeholder="DD-MMM-YYYY">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">RC Expiry Date</label>
                                        <input type="text" name="details[rcExpiryDate]" id="edit_rcExpiryDate"
                                            class="form-control bg-light" placeholder="DD-MMM-YYYY">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Status As On</label>
                                        <input type="text" name="details[statusAsOn]" id="edit_statusAsOn"
                                            class="form-control bg-light" placeholder="DD-MMM-YYYY">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Registration Authority</label>
                                        <input type="text" name="details[regAuthority]" id="edit_registrationAuthority"
                                            class="form-control bg-light">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">RC Status</label>
                                        <select name="details[status]" id="edit_rcStatus" class="form-select bg-light">
                                            <option value="">Select</option>
                                            <option value="ACTIVE">Active</option>
                                            <option value="INACTIVE">Inactive</option>
                                            <option value="SUSPENDED">Suspended</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Vehicle Category</label>
                                        <input type="text" name="details[vehicleCategory]" id="edit_vehicleCategory"
                                            class="form-control bg-light" placeholder="e.g., LMV">
                                    </div>

                                </div>
                            </div>


                            <!-- TAB 3: Owner Details -->
                            <div class="tab-pane fade" id="owner" role="tabpanel">
                                <h6 class="text-primary mb-3"><i class="ri-user-line"></i> Owner Information</h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Owner Count</label>
                                        <input type="text" name="details[ownerCount]" id="edit_ownerCount"
                                            class="form-control bg-light">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Owner Name</label>
                                        <input type="text" name="details[owner]" id="edit_owner"
                                            class="form-control bg-light">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Father's Name</label>
                                        <input type="text" name="details[ownerFatherName]" id="edit_ownerFatherName"
                                            class="form-control bg-light">
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Mobile Number</label>
                                        <input type="text" name="details[mobileNumber]" id="edit_mobileNumber"
                                            class="form-control bg-light">
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Present Address</label>
                                        <textarea name="details[presentAddress]" id="edit_presentAddress"
                                            class="form-control bg-light" rows="2"></textarea>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Permanent Address</label>
                                        <textarea name="details[permanentAddress]" id="edit_permanentAddress"
                                            class="form-control bg-light" rows="2"></textarea>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">City</label>
                                        <input type="text" name="details[city]" id="edit_city" class="form-control">
                                    </div>
                                </div>
                            </div>


                            <!-- TAB 4: Insurance & Tax -->
                            <div class="tab-pane fade" id="insurance" role="tabpanel">
                                <h6 class="text-primary mb-3"><i class="ri-shield-check-line"></i> Insurance & Tax
                                    Information</h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Insurance Company</label>
                                        <input type="text" name="details[vehicleInsuranceCompanyName]"
                                            id="edit_vehicleInsuranceCompanyName" class="form-control bg-light">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Insurance Valid Upto</label>
                                        <input type="text" name="details[vehicleInsuranceUpto]"
                                            id="edit_vehicleInsuranceUpto" class="form-control bg-light">
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Insurance Policy Number</label>
                                        <input type="text" name="details[vehicleInsurancePolicyNumber]"
                                            id="edit_vehicleInsurancePolicyNumber" class="form-control bg-light">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">PUC Number</label>
                                        <input type="text" name="details[puccNumber]" id="edit_puccNumber"
                                            class="form-control bg-light">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">PUC Valid Upto</label>
                                        <input type="text" name="details[puccUpto]" id="edit_puccUpto"
                                            class="form-control bg-light">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Tax Valid Upto</label>
                                        <input type="text" name="details[vehicleTaxUpto]" id="edit_vehicleTaxUpto"
                                            class="form-control bg-light">
                                    </div>
                                </div>
                            </div>

                            <!-- TAB 5: Technical Specifications -->
                            <div class="tab-pane fade" id="specs" role="tabpanel">
                                <h6 class="text-primary mb-3"><i class="ri-settings-3-line"></i> Technical Specifications
                                </h6>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label">Fuel Type</label>
                                        <select name="details[type]" id="edit_fuelType" class="form-select bg-light">
                                            <option value="">Select</option>
                                            <option value="PETROL">Petrol</option>
                                            <option value="DIESEL">Diesel</option>
                                            <option value="CNG">CNG</option>
                                            <option value="ELECTRIC">Electric</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Norms Type</label>
                                        <input type="text" name="details[normsType]" id="edit_normsType"
                                            class="form-control bg-light" placeholder="e.g., BS6">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Cubic Capacity</label>
                                        <input type="text" name="details[vehicleCubicCapacity]"
                                            id="edit_vehicleCubicCapacity" class="form-control bg-light" placeholder="CC">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Cylinders</label>
                                        <input type="text" name="details[vehicleCylindersNo]" id="edit_vehicleCylindersNo"
                                            class="form-control bg-light">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Seating Capacity</label>
                                        <input type="text" name="details[vehicleSeatCapacity]" id="edit_vehicleSeatCapacity"
                                            class="form-control bg-light">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Sleeper Capacity</label>
                                        <input type="text" name="details[vehicleSleeperCapacity]"
                                            id="edit_vehicleSleeperCapacity" class="form-control bg-light">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Standing Capacity</label>
                                        <input type="text" name="details[vehicleStandingCapacity]"
                                            id="edit_vehicleStandingCapacity" class="form-control bg-light">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Gross Weight (kg)</label>
                                        <input type="text" name="details[grossVehicleWeight]" id="edit_grossVehicleWeight"
                                            class="form-control bg-light">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Unladen Weight (kg)</label>
                                        <input type="text" name="details[unladenWeight]" id="edit_unladenWeight"
                                            class="form-control bg-light">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Wheelbase (mm)</label>
                                        <input type="text" name="details[wheelbase]" id="edit_wheelbase"
                                            class="form-control bg-light">
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">RC Standard Capacity</label>
                                        <input type="text" name="details[rcStandardCap]" id="edit_rcStandardCap"
                                            class="form-control bg-light">
                                    </div>
                                </div>
                            </div>

                            <!-- TAB 6: Permits & Compliance -->
                            <div class="tab-pane fade" id="permits" role="tabpanel">
                                <h6 class="text-primary mb-3"><i class="ri-file-shield-line"></i> Permits & Compliance</h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Permit Number</label>
                                        <input type="text" name="details[permitNumber]" id="edit_permitNumber"
                                            class="form-control bg-light">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Permit Type</label>
                                        <input type="text" name="details[permitType]" id="edit_permitType"
                                            class="form-control bg-light">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Permit Issue Date</label>
                                        <input type="text" name="details[permitIssueDate]" id="edit_permitIssueDate"
                                            class="form-control bg-light">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Permit Valid From</label>
                                        <input type="text" name="details[permitValidFrom]" id="edit_permitValidFrom"
                                            class="form-control bg-light">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Permit Valid Upto</label>
                                        <input type="text" name="details[permitValidUpto]" id="edit_permitValidUpto"
                                            class="form-control bg-light">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">National Permit No</label>
                                        <input type="text" name="details[nationalPermitNumber]"
                                            id="edit_nationalPermitNumber" class="form-control bg-light">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">National Permit Issued By</label>
                                        <input type="text" name="details[nationalPermitIssuedBy]"
                                            id="edit_nationalPermitIssuedBy" class="form-control bg-light">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">National Permit Upto</label>
                                        <input type="text" name="details[nationalPermitUpto]" id="edit_nationalPermitUpto"
                                            class="form-control bg-light">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Non-Use Status</label>
                                        <input type="text" name="details[nonUseStatus]" id="edit_nonUseStatus"
                                            class="form-control bg-light">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Non-Use From</label>
                                        <input type="text" name="details[nonUseFrom]" id="edit_nonUseFrom"
                                            class="form-control bg-light">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Non-Use To</label>
                                        <input type="text" name="details[nonUseTo]" id="edit_nonUseTo"
                                            class="form-control bg-light">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Is Commercial</label>
                                        <select name="details[isCommercial]" id="edit_isCommercial"
                                            class="form-select bg-light">
                                            <option value="">Select</option>
                                            <option value="0">No</option>
                                            <option value="1">Yes</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Black list Status</label>
                                        <select name="details[blacklistStatus]" id="edit_blacklistStatus"
                                            class="form-select bg-light">
                                            <option value="">Select</option>
                                            <option value="0">No</option>
                                            <option value="1">Yes</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- TAB 7: Finance & NOC -->
                            <!-- TAB 7: Finance & NOC -->
                            <div class="tab-pane fade" id="finance" role="tabpanel">
                                <h6 class="text-primary mb-3"><i class="ri-bank-line"></i> Finance & NOC Details</h6>
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label">RC Financer</label>
                                        <input type="text" name="details[rcFinancer]" id="edit_rcFinancer"
                                            class="form-control bg-light">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Financed</label>
                                        <select name="details[financed]" id="edit_financed" class="form-select bg-light">
                                            <option value="">Select</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">NOC Details</label>
                                        <textarea name="details[nocDetails]" id="edit_nocDetails"
                                            class="form-control bg-light" rows="3"></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- TAB 8: Condition & Pricing -->
                            <div class="tab-pane fade" id="condition" role="tabpanel">
                                <h6 class="text-primary mb-3"><i class="ri-price-tag-3-line"></i> Condition & Pricing
                                    Information</h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">KM Driven </label>
                                        <input type="number" name="details[kmDriven]" id="edit_kmDriven"
                                            class="form-control" placeholder="e.g., 15000">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Expected Price (₹) </label>
                                        <input type="number" name="details[expectedPrice]" id="edit_expectedPrice"
                                            class="form-control" placeholder="e.g., 560000">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Actual Price (₹) </label>
                                        <input type="number" name="details[price]" id="edit_price" class="form-control"
                                            placeholder="Final selling price">
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Condition Notes </label>
                                        <textarea name="details[conditionNotes]" id="edit_conditionNotes"
                                            class="form-control" rows="4"
                                            placeholder="Enter overall condition notes, defects, etc."></textarea>
                                    </div>
                                </div>
                            </div>
                            <!-- TAB 9: Images -->
                            <div class="tab-pane fade" id="images" role="tabpanel">
                                <h6 class="text-primary mb-3"><i class="ri-image-line"></i> Vehicle Images</h6>

                                <div class="mb-4">
                                    <label class="form-label d-block">Current Images <small class="text-muted">(Uncheck
                                            to delete)</small></label>
                                    <div id="currentImagesContainer" class="row g-2">
                                        <!-- Images populated by JS -->
                                        <div class="col-12 text-center text-muted p-3 bg-light rounded">
                                            No images available
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Upload New Images / Replace</label>
                                    <input type="file" name="images[]" id="newImages" class="form-control"
                                        accept="image/jpeg,image/png,image/gif" multiple>
                                    <small class="text-muted">Select multiple images to upload. Supported: JPG, PNG, GIF
                                        (Max 5MB)</small>
                                </div>


                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="ri-close-line"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-save-line align-middle me-1"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Status Change Modal -->
    <div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title" id="statusModalLabel">
                        <i class="ri-information-line align-middle me-1"></i> Change Status
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="statusForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="status" id="status_value">

                        <div class="alert alert-info" id="statusChangeInfo">
                            <strong>Status:</strong> <span id="newStatusText"></span>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Reason for Status Change</label>
                            <textarea name="reason" class="form-control" rows="4"
                                placeholder="Provide a reason for this status change..." required></textarea>
                            <small class="text-muted">This will be saved and visible to relevant
                                users.</small>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-check-line align-middle me-1"></i> Confirm Change
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        // Edit Modal Functions
                function openEditModal(carId, details, customerPhone) {
                    const form = document.getElementById('editForm');
                    form.action = '{{ url("admin/listings/update-details") }}/' + carId;

                    // Reset "edited" states
                    document.querySelectorAll('.is-edited').forEach(el => el.classList.remove('is-edited', 'border-warning'));
                    document.querySelectorAll('.edited-badge').forEach(el => el.remove());

                    // Helper function to safely set value

                                        function setValue(fieldId, value, isEdited = false) {
                                            const field = document.getElementById(fieldId);
                                            if (!field) return;

                                            if (field.tagName === 'SELECT') {
                                                const options = Array.from(field.options);
                                                const matchedOption = options.find(opt =>
                                                    opt.value.toLowerCase() === (value || '').toString().toLowerCase()
                                                );
                                                field.value = matchedOption ? matchedOption.value : '';
                                            } else {
                                                field.value = value || '';
                                            }

                                            if (isEdited) {
                                                field.classList.add('is-edited', 'border-warning');
                                                // Add badge if not exists
                                                const label = field.previousElementSibling;
                                                if (label && label.classList.contains('form-label')) {
                                                     if (!label.querySelector('.edited-badge')) {
                                                         const badge = document.createElement('span');
                                                         badge.className = 'badge bg-warning text-dark ms-2 edited-badge';
                                                         badge.innerText = 'Edited';
                                                         label.appendChild(badge);
                                                     }
                                                }
                                            }
                                        }

                                        // Extract nested data
                                        const rcData = details.rc_data || details;
                                        const userData = details.user_data || {};

                                        // Smart Setter: Checks top-level details for override (edit)
                                        function setValueSmart(fieldId, key, nestedObj, fallbackValue = null) {
                                            let val;
                                            let isEdited = false;

                                            // Determine Original Value
                                            let originalRaw = fallbackValue !== null ? fallbackValue : (nestedObj ? nestedObj[key] : '');
                                            let originalVal = (originalRaw === null || originalRaw === undefined) ? '' : String(originalRaw).trim();

                                            // Check if present in top-level details (override)
                                            if (details && details.hasOwnProperty(key) && details[key] !== null) {
                                                val = details[key];

                                                let newRaw = val;
                                                let newVal = (newRaw === null || newRaw === undefined) ? '' : String(newRaw).trim();

                                                // Compare: Mark as edited ONLY if distinct from original (case-insensitive for robustness)
                                                if (newVal.toLowerCase() !== originalVal.toLowerCase()) {
                                                    isEdited = true;
                                                }
                                            } else {
                                                val = originalRaw;
                                                isEdited = false;
                                            }
                                            setValue(fieldId, val, isEdited);
                                        }

                                        // TAB 1: Basic Vehicle Info (from rc_data)
                                        setValueSmart('edit_rcNumber', 'rcNumber', rcData);
                                        setValueSmart('edit_regNo', 'regNo', rcData);
                                        setValueSmart('edit_vehicleNumber', 'vehicleNumber', rcData);
                                        setValueSmart('edit_manufacturer', 'vehicleManufacturerName', rcData);
                                        setValueSmart('edit_model', 'model', rcData);
                                        setValueSmart('edit_chassisNumber', 'chassis', rcData);
                                        setValueSmart('edit_engineNumber', 'engine', rcData);
                                        setValueSmart('edit_color', 'vehicleColour', rcData);
                                        setValueSmart('edit_vehicleClass', 'class', rcData);
                                        setValueSmart('edit_bodyType', 'bodyType', rcData);

                                        // TAB 2: Registration & Status (from rc_data)
                                        setValueSmart('edit_manufacturingDate', 'vehicleManufacturingMonthYear', rcData);
                                        setValueSmart('edit_registrationDate', 'regDate', rcData);
                                        setValueSmart('edit_rcExpiryDate', 'rcExpiryDate', rcData);
                                        setValueSmart('edit_statusAsOn', 'statusAsOn', rcData);
                                        setValueSmart('edit_registrationAuthority', 'regAuthority', rcData);
                                        setValueSmart('edit_rcStatus', 'status', rcData);
                                        setValueSmart('edit_vehicleCategory', 'vehicleCategory', rcData);
                                        setValueSmart('edit_ownerCount', 'ownerCount', rcData);

                                        // TAB 3: Owner Details (from rc_data + top-level city)
                                        setValueSmart('edit_owner', 'owner', rcData);
                                        setValueSmart('edit_ownerFatherName', 'ownerFatherName', rcData);

                                        // Mobile Priority: details.mobileNumber > customerPhone > rcData.mobileNumber
                                        let mobileFallback = customerPhone || (rcData ? rcData.mobileNumber : '');
                                        setValueSmart('edit_mobileNumber', 'mobileNumber', rcData, mobileFallback);

                                        setValueSmart('edit_presentAddress', 'presentAddress', rcData);
                                        setValueSmart('edit_permanentAddress', 'permanentAddress', rcData);
                                        setValueSmart('edit_city', 'city', details); 

                                        // TAB 4: Insurance & Tax (from rc_data)
                                        setValueSmart('edit_vehicleInsuranceCompanyName', 'vehicleInsuranceCompanyName', rcData);
                                        setValueSmart('edit_vehicleInsuranceUpto', 'vehicleInsuranceUpto', rcData);
                                        setValueSmart('edit_vehicleInsurancePolicyNumber', 'vehicleInsurancePolicyNumber', rcData);
                                        setValueSmart('edit_puccNumber', 'puccNumber', rcData);
                                        setValueSmart('edit_puccUpto', 'puccUpto', rcData);
                                        setValueSmart('edit_vehicleTaxUpto', 'vehicleTaxUpto', rcData);

                                        // TAB 5: Technical Specifications (from rc_data)
                                        setValueSmart('edit_fuelType', 'type', rcData);
                                        setValueSmart('edit_normsType', 'normsType', rcData);
                                        setValueSmart('edit_vehicleCubicCapacity', 'vehicleCubicCapacity', rcData);
                                        setValueSmart('edit_vehicleCylindersNo', 'vehicleCylindersNo', rcData);
                                        setValueSmart('edit_vehicleSeatCapacity', 'vehicleSeatCapacity', rcData);
                                        setValueSmart('edit_vehicleSleeperCapacity', 'vehicleSleeperCapacity', rcData);
                                        setValueSmart('edit_vehicleStandingCapacity', 'vehicleStandingCapacity', rcData);
                                        setValueSmart('edit_grossVehicleWeight', 'grossVehicleWeight', rcData);
                                        setValueSmart('edit_unladenWeight', 'unladenWeight', rcData);
                                        setValueSmart('edit_wheelbase', 'wheelbase', rcData);
                                        setValueSmart('edit_rcStandardCap', 'rcStandardCap', rcData);

                                        // TAB 6: Permits & Compliance (from rc_data)
                                        setValueSmart('edit_permitNumber', 'permitNumber', rcData);
                                        setValueSmart('edit_permitType', 'permitType', rcData);
                                        setValueSmart('edit_permitIssueDate', 'permitIssueDate', rcData);
                                        setValueSmart('edit_permitValidFrom', 'permitValidFrom', rcData);
                                        setValueSmart('edit_permitValidUpto', 'permitValidUpto', rcData);
                                        setValueSmart('edit_nationalPermitNumber', 'nationalPermitNumber', rcData);
                                        setValueSmart('edit_nationalPermitIssuedBy', 'nationalPermitIssuedBy', rcData);
                                        setValueSmart('edit_nationalPermitUpto', 'nationalPermitUpto', rcData);
                                        setValueSmart('edit_nonUseStatus', 'nonUseStatus', rcData);
                                        setValueSmart('edit_nonUseFrom', 'nonUseFrom', rcData);
                                        setValueSmart('edit_nonUseTo', 'nonUseTo', rcData);
                                        setValueSmart('edit_isCommercial', 'isCommercial', rcData);
                                        setValueSmart('edit_blacklistStatus', 'blacklistStatus', rcData);

                                        // TAB 7: Finance & NOC (from rc_data)
                                        setValueSmart('edit_rcFinancer', 'rcFinancer', rcData);
                                        setValueSmart('edit_financed', 'financed', rcData);
                                        setValueSmart('edit_nocDetails', 'nocDetails', rcData);

                                        // TAB 8: Condition & Pricing (from user_data + top-level price)
                                        setValueSmart('edit_kmDriven', 'kmDriven', userData);
                                        setValueSmart('edit_expectedPrice', 'expectedPrice', userData);
                                        setValue('edit_price', details.price); // top level
                                        setValueSmart('edit_conditionNotes', 'conditionNotes', userData);

                                        // TAB 9: Images
                                        const imagesContainer = document.getElementById('currentImagesContainer');
                                        if (imagesContainer) {
                                            imagesContainer.innerHTML = '';

                                            if (details.images && details.images.length > 0) {
                                                details.images.forEach((img, index) => {
                                                    // img is object {path: "...", url: "tempUrl"}
                                                    const col = document.createElement('div');
                                                    col.className = 'col-md-3 col-sm-6 existing-image';
                                                    col.innerHTML = `
                                                                                                <div class="card h-100 border position-relative">
                                                                                                    <img src="${img.url}" class="card-img-top" style="height: 120px; object-fit: cover;" alt="Car Image" id="preview_img_${index}">
                                                                                                    <div class="card-body p-2 text-center bg-light">
                                                                                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                                                                                            <div class="form-check form-check-inline m-0">
                                                                                                                <input class="form-check-input" type="checkbox" name="keep_images[]"
                                                                                                                    value="${img.path}" id="img_keep_${index}" checked>
                                                                                                                <label class="form-check-label text-success fw-bold" for="img_keep_${index}" id="label_keep_${index}">
                                                                                                                    Keep
                                                                                                                </label>
                                                                                                            </div>
                                                                                                            <div class="d-flex gap-1">
                                                                                                                <button type="button" class="btn btn-sm btn-outline-warning" 
                                                                                                                    onclick="openImageEditor('preview_img_${index}', '${index}')" title="Edit (Snip/Crop)">
                                                                                                                    <i class="ri-pencil-line"></i>
                                                                                                                </button>
                                                                                                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="document.getElementById('replace_input_${index}').click()" title="Replace">
                                                                                                                    <i class="ri-refresh-line"></i>
                                                                                                                </button>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <input type="file" name="images[]" id="replace_input_${index}" class="d-none" 
                                                                                                            accept="image/jpeg,image/png,image/gif" 
                                                                                                            onchange="handleImageReplace(this, '${index}')">
                                                                                                        <span class="badge bg-warning text-dark d-none" id="replaced_badge_${index}">Replaced</span>
                                                                                                    </div>
                                                                                                </div>
                                                                                            `;
                                                    imagesContainer.appendChild(col);
                                                });
                                            } else {
                                                imagesContainer.innerHTML = '<div class="col-12 text-center text-muted p-3 bg-light rounded no-images-placeholder">No images available</div>';
                                            }
                                        }

                                        // Clear new images input
                                        const newImagesInput = document.getElementById('newImages');
                                        if (newImagesInput) newImagesInput.value = '';
                                        // No separate preview container to clear anymore

                                        // Show modal
                                        const modal = new bootstrap.Modal(document.getElementById('editModal'));
                                        modal.show();
                                    }

                                    // Handle individual image replacement
                                    function handleImageReplace(input, index) {
                                        if (input.files && input.files[0]) {
                                            const reader = new FileReader();
                                            reader.onload = function (e) {
                                                // Update preview
                                                document.getElementById(`preview_img_${index}`).src = e.target.result;

                                                // Uncheck "Keep" (so old one is deleted)
                                                const keepCheckbox = document.getElementById(`img_keep_${index}`);
                                                keepCheckbox.checked = false;
                                                keepCheckbox.style.display = 'none'; // Hide it

                                                document.getElementById(`label_keep_${index}`).style.display = 'none';

                                                // Show "Replaced" badge
                                                document.getElementById(`replaced_badge_${index}`).classList.remove('d-none');
                                            }
                                            reader.readAsDataURL(input.files[0]);
                                        }
                                    }

                                    // Preview newly selected images - merged into main grid
                                    document.getElementById('newImages')?.addEventListener('change', function (e) {
                                        const container = document.getElementById('currentImagesContainer');

                                        // Remove existing "New" previews
                                        const newPreviews = container.querySelectorAll('.new-image-preview');
                                        newPreviews.forEach(el => el.remove());

                                        // Remove "No images available" placeholder if it exists
                                        const placeholder = container.querySelector('.no-images-placeholder');
                                        if (placeholder) {
                                            placeholder.remove();
                                        }

                                        if (this.files && this.files.length > 0) {
                                            Array.from(this.files).forEach((file, index) => {
                                                const reader = new FileReader();
                                                reader.onload = function (e) {
                                                    const col = document.createElement('div');
                                                    col.className = 'col-md-3 col-sm-6 new-image-preview';
                                                    col.innerHTML = `
                                                                                                <div class="card h-100 border border-success">
                                                                                                    <img src="${e.target.result}" class="card-img-top" style="height: 120px; object-fit: cover;" alt="New Image">
                                                                                                    <div class="card-body p-1 text-center bg-success-subtle">
                                                                                                        <small class="text-success fw-bold">New</small>
                                                                                                    </div>
                                                                                                </div>
                                                                                            `;
                                                    container.appendChild(col);
                                                }
                                                reader.readAsDataURL(file);
                                            });
                                        } else {
                                            // If container became empty (and no existing images), show placeholder
                                            if (container.children.length === 0) {
                                                container.innerHTML = '<div class="col-12 text-center text-muted p-3 bg-light rounded no-images-placeholder">No images available</div>';
                                            }
                                        }
                                    });
                                    // Status Change Modal Functions
                                    function openStatusModal(carId, newStatus, currentStatus) {
                                        if (!newStatus) return;

                                        // Reset the dropdown
                                        event.target.value = '';

                                        // Set form action
                                        const form = document.getElementById('statusForm');
                                        form.action = '{{ url("admin/listings/update-status-reason") }}/' + carId;

                                        // Set status value
                                        document.getElementById('status_value').value = newStatus;

                                        // Update status text
                                        const statusTexts = {
                                            'pending': 'Pending',
                                            'approved': 'Approved',
                                            'rejected': 'Rejected'
                                        };
                                        document.getElementById('newStatusText').textContent = statusTexts[newStatus];

                                        // Change alert color based on status
                                        const alertBox = document.getElementById('statusChangeInfo');
                                        alertBox.className = 'alert';
                                        if (newStatus === 'approved') {
                                            alertBox.classList.add('alert-success');
                                        } else if (newStatus === 'rejected') {
                                            alertBox.classList.add('alert-danger');
                                        } else {
                                            alertBox.classList.add('alert-warning');
                                        }

                                        // Show modal
                                        const modal = new bootstrap.Modal(document.getElementById('statusModal'));
                                        modal.show();
                                    }
                                    // Delete Car Function
                                    function deleteCar(carId) {
                                        if (confirm('Are you sure you want to delete this car listing? This action cannot be undone.')) {
                                            fetch(`/admin/listings/${carId}`, {
                                                method: 'DELETE',
                                                headers: {
                                                    'Content-Type': 'application/json',
                                                    'Accept': 'application/json',
                                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                                }
                                            })
                                                .then(response => response.json())
                                                .then(data => {
                                                    if (data.message) {
                                                        alert(data.message);
                                                        window.location.reload();
                                                    }
                                                })
                                                .catch(error => {
                                                    console.error('Error:', error);
                                                    alert('Failed to delete the car listing. Please try again.');
                                                });
                                        }
                                    }

                                    // Reset forms when modals are closed
                                    document.getElementById('editModal').addEventListener('hidden.bs.modal', function () {
                                        document.getElementById('editForm').reset();
                                    });
                                    document.getElementById('statusModal').addEventListener('hidden.bs.modal', function () {
                                        document.getElementById('statusForm').reset();
                                    });
                                </script>

                                <!-- Cropper.js Script -->
                                <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

                                <!-- Image Editor Modal -->
                                <div class="modal fade" id="imageEditorModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
                                    <div class="modal-dialog modal-xl">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Image Editor (Snipping Mode)</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-center bg-dark p-0 position-relative" style="height: 70vh; overflow: hidden;">
                                                <div class="d-flex justify-content-center align-items-center h-100" id="editorContainer">
                                                    <!-- Image for Cropping -->
                                                    <img id="editorImage" src="" style="max-height: 100%; max-width: 100%; display: none;">
                                                    <!-- Canvas for Blurring -->
                                                    <canvas id="editorCanvas" style="max-height: 100%; max-width: 100%; cursor: crosshair;"></canvas>
                                                </div>
                                            </div>
                                            <div class="modal-footer justify-content-between bg-light">
                                                <div class="d-flex gap-2">
                                                    <div class="btn-group" role="group">
                                                        <input type="radio" class="btn-check" name="editorMode" id="modeBlur" autocomplete="off" checked
                                                            onchange="setEditorMode('blur')">
                                                        <label class="btn btn-outline-warning" for="modeBlur"><i class="ri-drop-line"></i> Blur
                                                            (Snip)</label>

                                                        <input type="radio" class="btn-check" name="editorMode" id="modeCrop" autocomplete="off"
                                                            onchange="setEditorMode('crop')">
                                                        <label class="btn btn-outline-success" for="modeCrop"><i class="ri-crop-line"></i> Crop</label>
                                                    </div>
                                                    <div class="input-group input-group-sm align-items-center" style="width: 130px;">
                                                        <span class="input-group-text">W</span>
                                                        <input type="number" id="editorResizeW" class="form-control" placeholder="Width">
                                                    </div>
                                                </div>
                                                <div class="d-flex gap-2">
                                                    <button type="button" class="btn btn-secondary" onclick="resetEditor()">Reset</button>
                                                    <button type="button" class="btn btn-primary" onclick="saveEditor()">Save Changes</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <script>
                                    let editorState = {
                                        targetIndex: null,
                                        originalSrc: null,
                                        cropper: null,
                                        mode: 'blur',
                                        canvas: null,
                                        ctx: null,
                                        image: null,
                                        isDrawing: false,
                                        startX: 0,
                                        startY: 0
                                    };

                                    function openImageEditor(imgElementId, index) {
                                        const imgElement = document.getElementById(imgElementId);
                                        if (!imgElement) return;

                                        editorState.targetIndex = index;
                                        editorState.originalSrc = imgElement.src;

                                        // Initialize Elements
                                        editorState.canvas = document.getElementById('editorCanvas');
                                        editorState.ctx = editorState.canvas.getContext('2d');
                                        editorState.image = document.getElementById('editorImage');

                                        // Load Image onto Canvas
                                        const img = new Image();
                                        img.crossOrigin = "Anonymous";
                                        img.onload = function () {
                                            // Set Canvas Dimensions
                                            editorState.canvas.width = img.width;
                                            editorState.canvas.height = img.height;
                                            editorState.ctx.drawImage(img, 0, 0);

                                            // Set Editor Image Source (for Cropper)
                                            editorState.image.src = editorState.originalSrc;

                                            // Set Initial Width
                                            document.getElementById('editorResizeW').value = img.width;

                                            const modal = new bootstrap.Modal(document.getElementById('imageEditorModal'));
                                            modal.show();

                                            // Default to Blur Mode
                                            document.getElementById('modeBlur').checked = true;
                                            setEditorMode('blur');
                                        };
                                        img.src = editorState.originalSrc;
                                    }

                                    function setEditorMode(mode) {
                                        editorState.mode = mode;
                                        const container = document.getElementById('editorContainer');

                                        if (mode === 'crop') {
                                            editorState.canvas.style.display = 'none';
                                            editorState.image.style.display = 'block';

                                            // Sync Image from Canvas (in case it was blurred)
                                            editorState.image.src = editorState.canvas.toDataURL();

                                            if (editorState.cropper) editorState.cropper.destroy();
                                            editorState.cropper = new Cropper(editorState.image, {
                                                viewMode: 1,
                                                autoCropArea: 0.8,
                                            });
                                        } else {
                                            // Blur Mode
                                            if (editorState.cropper) {
                                                // Sync Canvas from Cropper (if it was cropped)
                                                const croppedCanvas = editorState.cropper.getCroppedCanvas();
                                                editorState.canvas.width = croppedCanvas.width;
                                                editorState.canvas.height = croppedCanvas.height;
                                                editorState.ctx.drawImage(croppedCanvas, 0, 0);

                                                editorState.cropper.destroy();
                                                editorState.cropper = null;
                                            }

                                            editorState.image.style.display = 'none';
                                            editorState.canvas.style.display = 'block';
                                        }
                                    }

                                    // Blur Logic (Snipping)
                                    const canvas = document.getElementById('editorCanvas');
                                    canvas.addEventListener('mousedown', (e) => {
                                        if (editorState.mode !== 'blur') return;
                                        const rect = canvas.getBoundingClientRect();
                                        const scaleX = canvas.width / rect.width;
                                        const scaleY = canvas.height / rect.height;
                                        editorState.startX = (e.clientX - rect.left) * scaleX;
                                        editorState.startY = (e.clientY - rect.top) * scaleY;
                                        editorState.isDrawing = true;
                                    });

                                    canvas.addEventListener('mousemove', (e) => {
                                        if (!editorState.isDrawing || editorState.mode !== 'blur') return;
                                        // Optional: Draw visualization rectangle (requires overlay canvas or redraw)
                                    });

                                    canvas.addEventListener('mouseup', (e) => {
                                        if (!editorState.isDrawing || editorState.mode !== 'blur') return;
                                        const rect = canvas.getBoundingClientRect();
                                        const scaleX = canvas.width / rect.width;
                                        const scaleY = canvas.height / rect.height;
                                        const endX = (e.clientX - rect.left) * scaleX;
                                        const endY = (e.clientY - rect.top) * scaleY;

                                        const w = endX - editorState.startX;
                                        const h = endY - editorState.startY;

                                        // Apply Blur
                                        editorState.ctx.filter = 'blur(15px)';
                                        editorState.ctx.drawImage(editorState.canvas,
                                            editorState.startX, editorState.startY, w, h,
                                            editorState.startX, editorState.startY, w, h
                                        );
                                        editorState.ctx.filter = 'none'; // Reset
                                        editorState.isDrawing = false;
                                    });

                                    function resetEditor() {
                                        if (confirm('Discard changes and reset image?')) {
                                            const img = new Image();
                                            img.onload = function () {
                                                editorState.canvas.width = img.width;
                                                editorState.canvas.height = img.height;
                                                editorState.ctx.drawImage(img, 0, 0);
                                                if (editorState.mode === 'crop') {
                                                    setEditorMode('crop'); // Re-init
                                                }
                                            };
                                            img.src = editorState.originalSrc;
                                        }
                                    }

                                    function saveEditor() {
                                        let finalCanvas;

                                        if (editorState.mode === 'crop' && editorState.cropper) {
                                            finalCanvas = editorState.cropper.getCroppedCanvas();
                                        } else {
                                            finalCanvas = editorState.canvas;
                                        }

                                        // Handle Resize Request
                                        const targetW = parseInt(document.getElementById('editorResizeW').value);
                                        if (targetW && targetW !== finalCanvas.width) {
                                            const tempCanvas = document.createElement('canvas');
                                            const scale = targetW / finalCanvas.width;
                                            tempCanvas.width = targetW;
                                            tempCanvas.height = finalCanvas.height * scale;
                                            tempCanvas.getContext('2d').drawImage(finalCanvas, 0, 0, tempCanvas.width, tempCanvas.height);
                                            finalCanvas = tempCanvas;
                                        }

                                        // Convert to Blob and Save
                                        finalCanvas.toBlob((blob) => {
                                            // Use DataTransfer to simulate file input
                                            const file = new File([blob], "edited_image.jpg", { type: "image/jpeg" });
                                            const container = new DataTransfer();
                                            container.items.add(file);

                                            // Find and trigger the hidden replace input
                                            const replaceInput = document.getElementById('replace_input_' + editorState.targetIndex);
                                            if (replaceInput) {
                                                replaceInput.files = container.files;
                                                // Manually trigger the handler
                                                handleImageReplace(replaceInput, editorState.targetIndex);

                                                // Close Modal
                                                bootstrap.Modal.getInstance(document.getElementById('imageEditorModal')).hide();
                                            }
                                        }, 'image/jpeg', 0.9);
                                    }
                                    // Global listener for input changes in the Edit Modal
                                    const editModalEl = document.getElementById('editModal');
                                    if (editModalEl) {
                                        editModalEl.addEventListener('input', function (e) {
                                            if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA' || e.target.tagName === 'SELECT') {
                                                e.target.classList.add('is-edited', 'border-warning');

                                                // Optional: Add edited badge if not present
                                                const label = e.target.previousElementSibling;
                                                if (label && label.classList.contains('form-label')) {
                                                    if (!label.querySelector('.edited-badge')) {
                                                        const badge = document.createElement('span');
                                                        badge.className = 'badge bg-warning-subtle text-warning ms-1 edited-badge';
                                                        badge.innerText = 'Edited';
                                                        label.appendChild(badge);
                                                    }
                                                }
                                            }
                                        });
                                        // Handle select specifically for change events
                                        editModalEl.addEventListener('change', function (e) {
                                            if (e.target.tagName === 'SELECT') {
                                                // Logic is handled by 'input' event for modern browsers, but safety check:
                                                e.target.classList.add('is-edited', 'border-warning');
                                                const label = e.target.previousElementSibling;
                                                if (label && label.classList.contains('form-label')) {
                                                    if (!label.querySelector('.edited-badge')) {
                                                        const badge = document.createElement('span');
                                                        badge.className = 'badge bg-warning-subtle text-warning ms-1 edited-badge';
                                                        badge.innerText = 'Edited';
                                                        label.appendChild(badge);
                                                    }
                                                }
                                            }
                                        });
                                    }
                                </script>
@endsection
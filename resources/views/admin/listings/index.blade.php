@extends('admin.layout')
@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
                                                    onclick="openEditModal({{ $car->id }}, {{ json_encode($car->details) }})">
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
                            <span class="ms-1">Fields marked as [Govt] is read-only.</span>
                        </small>
                    </h5>

                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form id="editForm" method="POST">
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
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="registration-tab" data-bs-toggle="tab"
                                    data-bs-target="#registration" type="button">
                                    <i class="ri-file-list-3-line"></i> <span class="d-none d-md-inline">Registration</span>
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
                                        <label class="form-label">Registration Number <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_regNo" class="form-control bg-light" readonly>
                                    </div>
                                    <!-- <div class="col-md-4">
                                                            <label class="form-label">Vehicle Number <span
                                                            class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                                            <input type="text" id="edit_vehicleNumber" class="form-control bg-light" readonly>
                                                            </div> -->
                                    <div class="col-md-6">
                                        <label class="form-label">Manufacturer <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_manufacturer" class="form-control bg-light" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Model <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_model" class="form-control bg-light" readonly>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Chassis Number <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_chassisNumber" class="form-control bg-light" readonly>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Engine Number <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_engineNumber" class="form-control bg-light" readonly>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Color <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_color" class="form-control bg-light" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Vehicle Class <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_vehicleClass" class="form-control bg-light"
                                            placeholder="e.g., Motor Car(LMV)" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Body Type <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <select id="edit_bodyType" class="form-select bg-light" disabled>
                                            <option value="">Select</option>
                                            <option value="SALOON">Saloon</option>
                                            <option value="SEDAN">Sedan</option>
                                            <option value="SUV">SUV</option>
                                            <option value="HATCHBACK">Hatchback</option>
                                            <option value="MUV">MUV</option>
                                            <option value="COUPE">Coupe</option>
                                            <option value="CONVERTIBLE">Convertible</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- TAB 2: Registration & Status -->
                            <div class="tab-pane fade" id="registration" role="tabpanel">
                                <h6 class="text-primary mb-3"><i class="ri-file-list-3-line"></i> Registration Details</h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Manufacturing Date <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_manufacturingDate" class="form-control bg-light"
                                            placeholder="MM/YYYY" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Registration Date <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_registrationDate" class="form-control bg-light"
                                            placeholder="DD-MMM-YYYY" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">RC Expiry Date <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_rcExpiryDate" class="form-control bg-light"
                                            placeholder="DD-MMM-YYYY" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Status As On <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_statusAsOn" class="form-control bg-light"
                                            placeholder="DD-MMM-YYYY" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Registration Authority <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_registrationAuthority" class="form-control bg-light"
                                            readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">RC Status <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <select id="edit_rcStatus" class="form-select bg-light" disabled>
                                            <option value="">Select</option>
                                            <option value="ACTIVE">Active</option>
                                            <option value="INACTIVE">Inactive</option>
                                            <option value="SUSPENDED">Suspended</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Vehicle Category <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_vehicleCategory" class="form-control bg-light"
                                            placeholder="e.g., LMV" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Owner Count <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_ownerCount" class="form-control bg-light" readonly>
                                    </div>
                                </div>
                            </div>


                            <!-- TAB 3: Owner Details -->
                            <div class="tab-pane fade" id="owner" role="tabpanel">
                                <h6 class="text-primary mb-3"><i class="ri-user-line"></i> Owner Information</h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Owner Name <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_owner" class="form-control bg-light" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Father's Name <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_ownerFatherName" class="form-control bg-light" readonly>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Mobile Number <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_mobileNumber" class="form-control bg-light" readonly>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Present Address <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <textarea id="edit_presentAddress" class="form-control bg-light" rows="2"
                                            readonly></textarea>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Permanent Address <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <textarea id="edit_permanentAddress" class="form-control bg-light" rows="2"
                                            readonly></textarea>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">City <span
                                                class="badge bg-success-subtle text-success">Editable</span></label>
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
                                        <label class="form-label">Insurance Company <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_vehicleInsuranceCompanyName"
                                            class="form-control bg-light" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Insurance Valid Upto <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_vehicleInsuranceUpto" class="form-control bg-light"
                                            readonly>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Insurance Policy Number <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_vehicleInsurancePolicyNumber"
                                            class="form-control bg-light" readonly>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">PUC Number <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_puccNumber" class="form-control bg-light" readonly>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">PUC Valid Upto <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_puccUpto" class="form-control bg-light" readonly>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Tax Valid Upto <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_vehicleTaxUpto" class="form-control bg-light" readonly>
                                    </div>
                                </div>
                            </div>

                            <!-- TAB 5: Technical Specifications -->
                            <div class="tab-pane fade" id="specs" role="tabpanel">
                                <h6 class="text-primary mb-3"><i class="ri-settings-3-line"></i> Technical Specifications
                                </h6>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label">Fuel Type <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <select id="edit_fuelType" class="form-select bg-light" disabled>
                                            <option value="">Select</option>
                                            <option value="PETROL">Petrol</option>
                                            <option value="DIESEL">Diesel</option>
                                            <option value="CNG">CNG</option>
                                            <option value="ELECTRIC">Electric</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Norms Type <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_normsType" class="form-control bg-light"
                                            placeholder="e.g., BS6" readonly>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Cubic Capacity <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_vehicleCubicCapacity" class="form-control bg-light"
                                            placeholder="CC" readonly>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Cylinders <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_vehicleCylindersNo" class="form-control bg-light"
                                            readonly>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Seating Capacity <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_vehicleSeatCapacity" class="form-control bg-light"
                                            readonly>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Sleeper Capacity <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_vehicleSleeperCapacity" class="form-control bg-light"
                                            readonly>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Standing Capacity <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_vehicleStandingCapacity" class="form-control bg-light"
                                            readonly>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Gross Weight (kg) <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_grossVehicleWeight" class="form-control bg-light"
                                            readonly>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Unladen Weight (kg) <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_unladenWeight" class="form-control bg-light" readonly>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Wheelbase (mm) <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_wheelbase" class="form-control bg-light" readonly>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">RC Standard Capacity <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_rcStandardCap" class="form-control bg-light" readonly>
                                    </div>
                                </div>
                            </div>

                            <!-- TAB 6: Permits & Compliance -->
                            <div class="tab-pane fade" id="permits" role="tabpanel">
                                <h6 class="text-primary mb-3"><i class="ri-file-shield-line"></i> Permits & Compliance</h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Permit Number <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_permitNumber" class="form-control bg-light" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Permit Type <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_permitType" class="form-control bg-light" readonly>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Permit Issue Date <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_permitIssueDate" class="form-control bg-light" readonly>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Permit Valid From <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_permitValidFrom" class="form-control bg-light" readonly>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Permit Valid Upto <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_permitValidUpto" class="form-control bg-light" readonly>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">National Permit No <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_nationalPermitNumber" class="form-control bg-light"
                                            readonly>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">National Permit Issued By <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_nationalPermitIssuedBy" class="form-control bg-light"
                                            readonly>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">National Permit Upto <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_nationalPermitUpto" class="form-control bg-light"
                                            readonly>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Non-Use Status <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_nonUseStatus" class="form-control bg-light" readonly>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Non-Use From <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_nonUseFrom" class="form-control bg-light" readonly>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Non-Use To <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_nonUseTo" class="form-control bg-light" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Is Commercial <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <select id="edit_isCommercial" class="form-select bg-light" disabled>
                                            <option value="">Select</option>
                                            <option value="0">No</option>
                                            <option value="1">Yes</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Black list Status <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <select id="edit_blacklistStatus" class="form-select bg-light" disabled>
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
                                        <label class="form-label">RC Financer <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <input type="text" id="edit_rcFinancer" class="form-control bg-light" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Financed <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <select id="edit_financed" class="form-select bg-light" disabled>
                                            <option value="">Select</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">NOC Details <span
                                                class="badge bg-secondary-subtle text-secondary">Govt</span></label>
                                        <textarea id="edit_nocDetails" class="form-control bg-light" rows="3"
                                            readonly></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- TAB 8: Condition & Pricing -->
                            <div class="tab-pane fade" id="condition" role="tabpanel">
                                <h6 class="text-primary mb-3"><i class="ri-price-tag-3-line"></i> Condition & Pricing
                                    Information</h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">KM Driven <span
                                                class="badge bg-success-subtle text-success">Editable</span></label>
                                        <input type="number" name="details[kmDriven]" id="edit_kmDriven"
                                            class="form-control" placeholder="e.g., 15000">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Expected Price (₹) <span
                                                class="badge bg-success-subtle text-success">Editable</span></label>
                                        <input type="number" name="details[expectedPrice]" id="edit_expectedPrice"
                                            class="form-control" placeholder="e.g., 560000">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Actual Price (₹) <span
                                                class="badge bg-success-subtle text-success">Editable</span></label>
                                        <input type="number" name="details[price]" id="edit_price" class="form-control"
                                            placeholder="Final selling price">
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Condition Notes <span
                                                class="badge bg-success-subtle text-success">Editable</span></label>
                                        <textarea name="details[conditionNotes]" id="edit_conditionNotes"
                                            class="form-control" rows="4"
                                            placeholder="Enter overall condition notes, defects, etc."></textarea>
                                    </div>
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
        function openEditModal(carId, details) {
            const form = document.getElementById('editForm');
            form.action = '{{ url("admin/listings/update-details") }}/' + carId;

            // Helper function to safely set value
            function setValue(fieldId, value) {
                const field = document.getElementById(fieldId);
                if (!field) return;

                // Handle select dropdowns - case insensitive matching
                if (field.tagName === 'SELECT') {
                    const options = Array.from(field.options);
                    const matchedOption = options.find(opt =>
                        opt.value.toLowerCase() === (value || '').toLowerCase()
                    );
                    if (matchedOption) {
                        field.value = matchedOption.value;
                    } else {
                        field.value = '';
                    }
                } else {
                    // Handle input and textarea
                    field.value = value || '';
                }
            }

            // Extract nested data - handle both old flat structure and new nested structure
            const rcData = details.rc_data || details;
            const userData = details.user_data || {};

            // TAB 1: Basic Vehicle Info (from rc_data)
            setValue('edit_rcNumber', details.rcNumber || rcData.rcNumber);
            setValue('edit_regNo', rcData.regNo);
            setValue('edit_vehicleNumber', rcData.vehicleNumber);
            setValue('edit_manufacturer', rcData.vehicleManufacturerName);
            setValue('edit_model', rcData.model);
            setValue('edit_chassisNumber', rcData.chassis);
            setValue('edit_engineNumber', rcData.engine);
            setValue('edit_color', rcData.vehicleColour);
            setValue('edit_vehicleClass', rcData.class);
            setValue('edit_bodyType', rcData.bodyType);

            // TAB 2: Registration & Status (from rc_data)
            setValue('edit_manufacturingDate', rcData.vehicleManufacturingMonthYear);
            setValue('edit_registrationDate', rcData.regDate);
            setValue('edit_rcExpiryDate', rcData.rcExpiryDate);
            setValue('edit_statusAsOn', rcData.statusAsOn);
            setValue('edit_registrationAuthority', rcData.regAuthority);
            setValue('edit_rcStatus', rcData.status);
            setValue('edit_vehicleCategory', rcData.vehicleCategory);
            setValue('edit_ownerCount', rcData.ownerCount);

            // TAB 3: Owner Details (from rc_data + top-level city)
            setValue('edit_owner', rcData.owner);
            setValue('edit_ownerFatherName', rcData.ownerFatherName);
            setValue('edit_mobileNumber', rcData.mobileNumber);
            setValue('edit_presentAddress', rcData.presentAddress);
            setValue('edit_permanentAddress', rcData.permanentAddress);
            setValue('edit_city', details.city);

            // TAB 4: Insurance & Tax (from rc_data)
            setValue('edit_vehicleInsuranceCompanyName', rcData.vehicleInsuranceCompanyName);
            setValue('edit_vehicleInsuranceUpto', rcData.vehicleInsuranceUpto);
            setValue('edit_vehicleInsurancePolicyNumber', rcData.vehicleInsurancePolicyNumber);
            setValue('edit_puccNumber', rcData.puccNumber);
            setValue('edit_puccUpto', rcData.puccUpto);
            setValue('edit_vehicleTaxUpto', rcData.vehicleTaxUpto);

            // TAB 5: Technical Specifications (from rc_data)
            setValue('edit_fuelType', rcData.type);
            setValue('edit_normsType', rcData.normsType);
            setValue('edit_vehicleCubicCapacity', rcData.vehicleCubicCapacity);
            setValue('edit_vehicleCylindersNo', rcData.vehicleCylindersNo);
            setValue('edit_vehicleSeatCapacity', rcData.vehicleSeatCapacity);
            setValue('edit_vehicleSleeperCapacity', rcData.vehicleSleeperCapacity);
            setValue('edit_vehicleStandingCapacity', rcData.vehicleStandingCapacity);
            setValue('edit_grossVehicleWeight', rcData.grossVehicleWeight);
            setValue('edit_unladenWeight', rcData.unladenWeight);
            setValue('edit_wheelbase', rcData.wheelbase);
            setValue('edit_rcStandardCap', rcData.rcStandardCap);

            // TAB 6: Permits & Compliance (from rc_data)
            setValue('edit_permitNumber', rcData.permitNumber);
            setValue('edit_permitType', rcData.permitType);
            setValue('edit_permitIssueDate', rcData.permitIssueDate);
            setValue('edit_permitValidFrom', rcData.permitValidFrom);
            setValue('edit_permitValidUpto', rcData.permitValidUpto);
            setValue('edit_nationalPermitNumber', rcData.nationalPermitNumber);
            setValue('edit_nationalPermitIssuedBy', rcData.nationalPermitIssuedBy);
            setValue('edit_nationalPermitUpto', rcData.nationalPermitUpto);
            setValue('edit_nonUseStatus', rcData.nonUseStatus);
            setValue('edit_nonUseFrom', rcData.nonUseFrom);
            setValue('edit_nonUseTo', rcData.nonUseTo);
            setValue('edit_isCommercial', rcData.isCommercial);
            setValue('edit_blacklistStatus', rcData.blacklistStatus);

            // TAB 7: Finance & NOC (from rc_data)
            setValue('edit_rcFinancer', rcData.rcFinancer);
            setValue('edit_financed', rcData.financed);
            setValue('edit_nocDetails', rcData.nocDetails);

            // TAB 8: Condition & Pricing (from user_data + top-level price)
            setValue('edit_kmDriven', userData.kmDriven);




            setValue('edit_expectedPrice', userData.expectedPrice);
            setValue('edit_price', details.price);
            setValue('edit_conditionNotes', details.conditionNotes || userData.conditionNotes);

            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('editModal'));
            modal.show();
        }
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
@endsection
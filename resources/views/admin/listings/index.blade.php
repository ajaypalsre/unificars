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
                        <table class="table table-bordered table-striped align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Vehicle Details</th>
                                    <th>Customer Info</th>
                                    <th>Condition</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cars as $car)
                                    <tr>
                                        <td>{{ $car->id }}</td>
                                        <td>
                                            <h6 class="mb-1">{{ $car->details['model'] ?? 'N/A' }}</h6>
                                            <p class="text-muted mb-0">Reg No: {{ $car->details['regNo'] ?? 'N/A' }}</p>
                                            <small>Fuel: {{ $car->details['fuelType'] ?? 'N/A' }} | Type:
                                                {{ $car->details['bodyType'] ?? 'N/A' }}</small>
                                        </td>
                                        <td>
                                            <h6 class="mb-1">{{ $car->customer->name ?? 'N/A' }}</h6>
                                            <p class="text-muted mb-0">{{ $car->customer->phone ?? 'N/A' }}</p>
                                            <small>{{ $car->customer->city ?? '' }}</small>
                                        </td>
                                        <td>
                                            <p class="mb-1">KM: {{ $car->details['kmDriven'] ?? '0' }}</p>
                                            <small class="text-muted">History:
                                                {{ $car->details['accidentHistory'] ?? 'N/A' }}</small>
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
                                        <td>
                                            <div class="d-flex gap-2">
                                                <!-- Edit Button -->
                                                <button type="button" class="btn btn-sm btn-soft-info"
                                                    onclick="openEditModal({{ $car->id }}, {{ json_encode($car->details) }})">
                                                            <i class="ri-pencil-line"></i> Edit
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
                                            <td colspan="6" class="text-center">No car listings found.</td>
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
        <!-- Edit Modal -->
        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title" id="editModalLabel">
                            <i class="ri-edit-box-line align-middle me-1"></i> Edit Car Details
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="editForm" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Model</label>
                                    <input type="text" name="details[model]" id="edit_model" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Registration Number</label>
                                    <input type="text" name="details[regNo]" id="edit_regNo" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Fuel Type</label>
                                    <select name="details[fuelType]" id="edit_fuelType" class="form-select">
                                        <option value="">Select</option>
                                        <option value="Petrol">Petrol</option>
                                        <option value="Diesel">Diesel</option>
                                        <option value="CNG">CNG</option>
                                        <option value="Electric">Electric</option>
                                        <option value="Hybrid">Hybrid</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Body Type</label>
                                    <select name="details[bodyType]" id="edit_bodyType" class="form-select">
                                        <option value="">Select</option>
                                        <option value="Sedan">Sedan</option>
                                        <option value="SUV">SUV</option>
                                        <option value="Hatchback">Hatchback</option>
                                        <option value="MUV">MUV</option>
                                        <option value="Coupe">Coupe</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">KM Driven</label>
                                    <input type="number" name="details[kmDriven]" id="edit_kmDriven" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Accident History</label>
                                    <select name="details[accidentHistory]" id="edit_accidentHistory" class="form-select">
                                        <option value="No">No</option>
                                        <option value="Minor">Minor</option>
                                        <option value="Major">Major</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Year</label>
                                    <input type="number" name="details[year]" id="edit_year" class="form-control"
                                        placeholder="2020">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Color</label>
                                    <input type="text" name="details[color]" id="edit_color" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Additional Notes</label>
                                    <textarea name="details[notes]" id="edit_notes" class="form-control" rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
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
                                <small class="text-muted">This will be saved and visible to relevant users.</small>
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
                // Set form action
                const form = document.getElementById('editForm');
                form.action = '{{ url("admin/listings/update-details") }}/' + carId;

                // Populate form fields
                document.getElementById('edit_model').value = details.model || '';
                document.getElementById('edit_regNo').value = details.regNo || '';
                document.getElementById('edit_fuelType').value = details.fuelType || '';
                document.getElementById('edit_bodyType').value = details.bodyType || '';
                document.getElementById('edit_kmDriven').value = details.kmDriven || '';
                document.getElementById('edit_accidentHistory').value = details.accidentHistory || 'No';
                document.getElementById('edit_year').value = details.year || '';
                document.getElementById('edit_color').value = details.color || '';
                document.getElementById('edit_notes').value = details.notes || '';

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
            // Reset forms when modals are closed
            document.getElementById('editModal').addEventListener('hidden.bs.modal', function () {
                document.getElementById('editForm').reset();
            });
            document.getElementById('statusModal').addEventListener('hidden.bs.modal', function () {
                document.getElementById('statusForm').reset();
            });
        </script>
@endsection
@extends('admin.layout')
@section('content')

    <!-- Page Title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Car Statistics</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Car Stats</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Search Form -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.car_stats') }}#results-section" method="GET">
                        <div class="row g-3 align-items-end">

                            <!-- Search Text -->
                            <div class="col-xxl-4 col-md-4">
                                <div class="search-box">
                                    <input type="text" class="form-control" name="search"
                                        placeholder="Search by Reg. Number, Customer Name, Car Model..."
                                        value="{{ request('search') }}">
                                    <i class="ri-search-line search-icon"></i>
                                </div>
                            </div>

                            <!-- Start Date -->
                            <div class="col-xxl-3 col-md-3">
                                <input type="date" class="form-control" name="start_date"
                                    value="{{ request('start_date') }}">
                            </div>

                            <!-- End Date -->
                            <div class="col-xxl-3 col-md-3">
                                <input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}">
                            </div>

                            <!-- Buttons -->
                            <div class="col-xxl-2 col-md-2">
                                <div class="d-flex gap-2">

                                    <!-- Search Button -->
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="ri-search-line me-1"></i> Search
                                    </button>

                                    <!-- Reset Button -->
                                    @if(request()->filled('search') || request()->filled('start_date') || request()->filled('end_date'))
                                        <a href="{{ route('admin.car_stats') }}" class="btn btn-secondary w-100">
                                            <i class="ri-refresh-line me-1"></i> Reset
                                        </a>
                                    @endif

                                </div>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <!-- Row 1: Primary Status Cards -->
    <div class="row">
        <!-- Active Cars -->
        <div class="col-xl-3 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Active</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value"
                                    data-target="{{ $active_cars }}">{{ $active_cars }}</span></h4>
                            <a href="{{ url('admin/listings') }}" class="text-decoration-underline text-success">View
                                Active</a>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-soft-success rounded fs-3">
                                <i class="ri-checkbox-circle-line text-success"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Cars -->
        <div class="col-xl-3 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Pending</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value"
                                    data-target="{{ $pending_cars }}">{{ $pending_cars }}</span></h4>
                            <a href="{{ url('admin/listings') }}" class="text-decoration-underline text-warning">View
                                Pending</a>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-soft-warning rounded fs-3">
                                <i class="ri-time-line text-warning"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rejected Cars -->
        <div class="col-xl-3 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Rejected</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value"
                                    data-target="{{ $rejected_cars }}">{{ $rejected_cars }}</span></h4>
                            <a href="{{ url('admin/listings') }}" class="text-decoration-underline text-danger">View
                                Rejected</a>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-soft-danger rounded fs-3">
                                <i class="ri-close-circle-line text-danger"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Cars -->
        <div class="col-xl-3 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Total</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value"
                                    data-target="{{ $total_cars }}">{{ $total_cars }}</span></h4>
                            <a href="{{ url('admin/listings') }}" class="text-decoration-underline text-primary">View
                                All</a>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-soft-primary rounded fs-3">
                                <i class="ri-car-fill text-primary"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 2: Secondary Stats -->
    <div class="row">
        <!-- Sold Cars -->
        <div class="col-xl-4 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Sold</p>
                        </div>
                        <div class="flex-shrink-0">
                            <h5 class="text-success fs-14 mb-0">
                                <i class="ri-arrow-right-up-line fs-13 align-middle"></i> +{{ $sold_cars }}
                            </h5>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value"
                                    data-target="{{ $sold_cars }}">{{ $sold_cars }}</span></h4>
                            <a href="{{ url('admin/listings') }}" class="text-decoration-underline">View
                                Sold</a>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-soft-secondary rounded fs-3">
                                <i class="ri-shopping-cart-2-line text-secondary"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Leads -->
        <div class="col-xl-4 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Total Leads</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value"
                                    data-target="{{ $total_leads }}">{{ $total_leads }}</span></h4>
                            <a href="{{ url('admin/lead-analytics') }}" class="text-decoration-underline">View Leads</a>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-soft-info rounded fs-3">
                                <i class="ri-user-follow-line text-info"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Wishlists -->
        <div class="col-xl-4 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Total Wishlisted</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value"
                                    data-target="{{ $total_wishlists }}">{{ $total_wishlists }}</span></h4>
                            <p class="text-muted mb-0">Customer Interest</p>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-soft-danger rounded fs-3">
                                <i class="ri-heart-line text-danger"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 3: Charts and Customer Stats -->
    <div class="row">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header border-0 align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Stats({{ date('Y') }})</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <h5 class="text-muted fs-13 mb-2">Sold Cars</h5>
                            <div style="height: 200px;">
                                <canvas id="soldChart"></canvas>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h5 class="text-muted fs-13 mb-2">Active Cars</h5>
                            <div style="height: 200px;">
                                <canvas id="activeChart"></canvas>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h5 class="text-muted fs-13 mb-2">Pending Cars</h5>
                            <div style="height: 200px;">
                                <canvas id="pendingChart"></canvas>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h5 class="text-muted fs-13 mb-2">Rejected Cars</h5>
                            <div style="height: 200px;">
                                <canvas id="rejectedChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <!-- Recurring Customers Summary -->
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Recurring Customers</p>
                            <p class="text-muted text-truncate mb-0">(More than 1 car)</p>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-soft-primary rounded fs-3">
                                    <i class="ri-group-line text-primary"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <h4 class="fs-22 fw-semibold ff-secondary mb-0"><span class="counter-value"
                                data-target="{{ $recurring_customers }}">{{ $recurring_customers }}</span></h4>
                    </div>
                </div>
            </div>

            <!-- Loyal Customers List -->
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Top Loyal Customers</h4>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @forelse($loyal_customers as $customer)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-2">
                                        <div class="avatar-xs">
                                            <span class="avatar-title rounded-circle bg-soft-primary text-primary">
                                                {{ substr($customer->name, 0, 1) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="fs-13 mb-0">{{ $customer->name }}</h6>
                                        <small class="text-muted">{{ $customer->phone }}</small>
                                    </div>
                                </div>
                                <span class="badge bg-light text-dark">{{ $customer->cars_count }} Cars</span>
                            </li>
                        @empty
                            <li class="list-group-item text-muted text-center">No customers found.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 4: Recent Cars -->
    <div class="row" id="results-section">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Recently Added Cars</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive table-card">
                        <table class="table table-borderless table-centered align-middle table-nowrap mb-0">
                            <thead class="text-muted table-light">
                                <tr>
                                    <th scope="col">Car Title</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Added Date</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recent_cars as $car)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0 me-2">
                                                    @php
                                                        $image = 'admin/images/users/avatar-1.jpg'; // default
                                                        if (isset($car->images) && is_array($car->images) && count($car->images) > 0) {
                                                            $image = $car->images[0];
                                                        }
                                                    @endphp
                                                    <div class="avatar-sm bg-light rounded p-1">
                                                        <img src="{{ Str::startsWith($image, 'http') ? $image : asset('storage/' . $image) }}"
                                                            alt="" class="img-fluid d-block"
                                                            onerror="this.src='{{ asset('admin/images/users/avatar-1.jpg') }}'">
                                                    </div>
                                                </div>
                                                <div>
                                                    <h5 class="fs-14 my-1"><a href="{{ route('admin.listings.index') }}"
                                                            class="text-reset">
                                                            {{ $car->details['rc_data']['vehicleManufacturerName'] ?? '' }}
                                                            {{ $car->details['rc_data']['model'] ?? 'N/A' }}
                                                        </a></h5>
                                                    <small class="text-muted">
                                                        {{ $car->details['rc_data']['type'] ?? '' }}
                                                        @if(isset($car->details['rc_data']['bodyType']))
                                                            | {{ $car->details['rc_data']['bodyType'] }}
                                                        @endif
                                                    </small>
                                                </div>
                                            </div>
                                        <td>
                                            <h5 class="fs-14 my-1 fw-normal">₹ {{ number_format($car->details['price'] ?? 0) }}
                                            </h5>
                                        </td>
                                        <td>
                                            @if($car->is_sold == 1)
                                                <span class="badge badge-soft-danger">Sold</span>
                                            @elseif($car->status == 'approved')
                                                <span class="badge badge-soft-success">Active</span>
                                            @elseif($car->status == 'pending')
                                                <span class="badge badge-soft-warning">Pending</span>
                                            @elseif($car->status == 'rejected')
                                                <span class="badge badge-soft-danger">Rejected</span>
                                            @else
                                                <span class="badge badge-soft-secondary">{{ ucfirst($car->status) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <h5 class="fs-14 my-1 fw-normal">{{ $car->created_at->format('d M, Y') }}</h5>
                                            <small class="text-muted">{{ $car->created_at->diffForHumans() }}</small>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.listings.index') }}"
                                                class="btn btn-sm btn-soft-secondary">View Details</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        {{ $recent_cars->appends(request()->input())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const commonOptions = {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            precision: 0
                        },
                        grid: { borderDash: [2, 2], color: '#E0E0E0' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            };

            // Sold Chart
            new Chart(document.getElementById('soldChart').getContext('2d'), {
                type: 'line',
                data: {
                    labels: @json($months),
                    datasets: [{
                        label: 'Sold',
                        data: @json($dataSold),
                        borderColor: '#f06548',
                        backgroundColor: 'rgba(240, 101, 72, 0.1)',
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#f06548',
                        pointRadius: 4
                    }]
                },
                options: commonOptions
            });

            // Active Chart
            new Chart(document.getElementById('activeChart').getContext('2d'), {
                type: 'line',
                data: {
                    labels: @json($months),
                    datasets: [{
                        label: 'Active',
                        data: @json($dataActive),
                        borderColor: '#0ab39c',
                        backgroundColor: 'rgba(10, 179, 156, 0.1)',
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#0ab39c',
                        pointRadius: 4
                    }]
                },
                options: commonOptions
            });

            // Pending Chart
            new Chart(document.getElementById('pendingChart').getContext('2d'), {
                type: 'line',
                data: {
                    labels: @json($months),
                    datasets: [{
                        label: 'Pending',
                        data: @json($dataPending),
                        borderColor: '#f7b84b',
                        backgroundColor: 'rgba(247, 184, 75, 0.1)',
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#f7b84b',
                        pointRadius: 4
                    }]
                },
                options: commonOptions
            });

            // Rejected Chart
            new Chart(document.getElementById('rejectedChart').getContext('2d'), {
                type: 'line',
                data: {
                    labels: @json($months),
                    datasets: [{
                        label: 'Rejected',
                        data: @json($dataRejected),
                        borderColor: '#3577f1',
                        backgroundColor: 'rgba(53, 119, 241, 0.1)',
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#3577f1',
                        pointRadius: 4
                    }]
                },
                options: commonOptions
            });
        });
    </script>

@endsection
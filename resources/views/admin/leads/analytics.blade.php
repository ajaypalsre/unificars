<!-- resources/views/admin/leads/analytics.blade.php -->

@extends('admin.layout')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Lead Analytics</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Lead Analytics</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Overview Cards -->
    <div class="row">
        <div class="col-xl-6 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Total Listings</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value"
                                    data-target="{{ $totalListings }}">{{ $totalListings }}</span></h4>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-soft-success rounded fs-3">
                                <i class="ri-car-line text-success"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Total Enquiries (Leads)</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value"
                                    data-target="{{ $totalEnquiries }}">{{ $totalEnquiries }}</span></h4>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-soft-info rounded fs-3">
                                <i class="ri-discuss-line text-info"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Graphs -->
    <div class="row">
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Listings Overview (Last 30 Days)</h4>
                </div>
                <div class="card-body">
                    <canvas id="listingsChart" class="chartjs-chart" data-colors='["#0ab39c"]'></canvas>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Enquiries Overview (Last 30 Days)</h4>
                </div>
                <div class="card-body">
                    <canvas id="enquiriesChart" class="chartjs-chart" data-colors='["#405189"]'></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Analysis Tables -->
    <div class="row">
        <!-- Listings Analysis -->
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Top Customers by Listings</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive table-card">
                        <table class="table table-hover table-centered align-middle table-nowrap mb-0">
                            <thead class="text-muted table-light">
                                <tr>
                                    <th scope="col">Customer</th>
                                    <th scope="col">Mobile</th>
                                    <th scope="col" class="text-end">Cars Listed</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($listingStats as $stat)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">{{ $stat->customer->name ?? 'Unknown' }}</div>
                                            </div>
                                        </td>
                                        <td>{{ $stat->customer->phone ?? 'N/A' }}</td>
                                        <td class="text-end"><span
                                                class="badge bg-success-subtle text-success">{{ $stat->total_cars }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enquiry Analysis -->
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Top Enquirers</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive table-card">
                        <table class="table table-hover table-centered align-middle table-nowrap mb-0">
                            <thead class="text-muted table-light">
                                <tr>
                                    <th scope="col">Name</th>
                                    <th scope="col">Mobile</th>
                                    <th scope="col" class="text-end">Enquiries Made</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($enquiryStats as $stat)
                                    <tr>
                                        <td>{{ $stat->name ?? 'Guest' }}</td>
                                        <td>{{ $stat->mobile }}</td>
                                        <td class="text-end"><span
                                                class="badge bg-info-subtle text-info">{{ $stat->total_enquiries }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const listingsData = @json($listingsGraphData);
            const enquiriesData = @json($enquiriesGraphData);

            const listingLabels = listingsData.map(d => d.date);
            const listingCounts = listingsData.map(d => d.count);

            const enquiryLabels = enquiriesData.map(d => d.date);
            const enquiryCounts = enquiriesData.map(d => d.count);

            // Listings Chart
            new Chart(document.getElementById('listingsChart'), {
                type: 'line',
                data: {
                    labels: listingLabels,
                    datasets: [{
                        label: 'New Listings',
                        data: listingCounts,
                        borderColor: '#0ab39c',
                        backgroundColor: 'rgba(10, 179, 156, 0.1)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0,   // removes decimals
                                stepSize: 1     // optional but recommended
                            }
                        }
                    }
                }
            });

            // Enquiries Chart
            new Chart(document.getElementById('enquiriesChart'), {
                type: 'bar',
                data: {
                    labels: enquiryLabels,
                    datasets: [{
                        label: 'Enquiries',
                        data: enquiryCounts,
                        backgroundColor: '#405189'
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0,
                                stepSize: 1
                            }
                        }
                    }
                }
            });

        });
    </script>
@endsection
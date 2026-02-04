@extends('admin.layout')
@section('title', 'Admin Analysis Dashboard')

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Analysis Dashboard</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Analysis</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Admin Wallet Summary -->
        <div class="col-xl-4 col-md-6">
            <div class="card card-animate border-primary border-start border-3">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Surepass Balance</p>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="badge bg-soft-primary text-primary fs-11">
                                Main Wallet
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4">₹ <span class="counter-value"
                                    data-target="{{ $adminWallet->balance ?? 0 }}">{{ number_format($adminWallet->balance ?? 0, 2) }}</span>
                            </h4>
                            <a href="#" class="text-decoration-underline text-muted">View Details</a>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-soft-primary rounded fs-3">
                                <i class="ri-secure-payment-line text-primary"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- User Wallets Summary -->
        <div class="col-xl-4 col-md-6">
            <div class="card card-animate border-success border-start border-3">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Total User Holdings</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4">₹ <span class="counter-value"
                                    data-target="{{ $totalUserBalance }}">{{ number_format($totalUserBalance, 2) }}</span>
                            </h4>
                            <a href="{{ route('admin.analysis.customers') }}"
                                class="text-decoration-underline text-muted">View All Customers</a>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-soft-success rounded fs-3">
                                <i class="ri-user-smile-line text-success"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Admin Spent Summary -->
        <div class="col-xl-4 col-md-6">
            <div class="card card-animate border-danger border-start border-3">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Total Admin Spent</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4">₹ <span class="counter-value"
                                    data-target="{{ $adminWallet->total_spent ?? 0 }}">{{ number_format($adminWallet->total_spent ?? 0, 2) }}</span>
                            </h4>
                            <a href="#" class="text-decoration-underline text-muted">Lifetime</a>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-soft-danger rounded fs-3">
                                <i class="ri-arrow-up-circle-line text-danger"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Chart Section -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header border-0 align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Daily API Consumption Cost</h4>
                </div>
                <div class="card-body p-0 pb-2">
                    <div class="w-100">
                        <div id="usage_chart" data-colors='["--vz-primary"]' class="apex-charts" dir="ltr"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Recent Admin Hits</h4>
                </div>
                <div class="card-body p-0">
                    <div data-simplebar style="max-height: 390px;">
                        <ul class="list-group list-group-flush border-dashed">
                            @forelse($adminTransactions as $tx)
                                <li class="list-group-item d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <h6 class="fs-13 mb-1">{{ Str::limit($tx->api_endpoint, 30) }}</h6>
                                        <p class="mb-0 text-muted fs-11">{{ $tx->created_at->diffForHumans() }}</p>
                                    </div>
                                    <div class="flex-shrink-0 text-end">
                                        <h6 class="fs-13 mb-1 text-danger">-₹{{ number_format($tx->amount, 2) }}</h6>
                                        <p class="mb-0 text-muted fs-11">{{ $tx->status }}</p>
                                    </div>
                                </li>
                            @empty
                                <li class="list-group-item text-center text-muted">No recent transactions</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ApexCharts Script -->
    <script src="{{ asset('admin/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var dailyUsage = @json($dailyUsage);

            var dates = dailyUsage.map(function (item) { return item.date; });
            var costs = dailyUsage.map(function (item) { return parseFloat(item.cost); });

            var options = {
                series: [{
                    name: 'API Cost',
                    data: costs
                }],
                chart: {
                    height: 350,
                    type: 'area',
                    toolbar: {
                        show: false
                    }
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    curve: 'smooth'
                },
                xaxis: {
                    categories: dates,
                    type: 'datetime'
                },
                colors: ['#405189'],
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        inverseColors: false,
                        opacityFrom: 0.5,
                        opacityTo: 0,
                        stops: [0, 90, 100]
                    },
                },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return "₹" + val
                        }
                    }
                }
            };

            var chart = new ApexCharts(document.querySelector("#usage_chart"), options);
            chart.render();
        });
    </script>

@endsection
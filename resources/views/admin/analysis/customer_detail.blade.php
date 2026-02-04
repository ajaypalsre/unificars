@extends('admin.layout')
@section('title', 'Customer Analysis | ' . ($customer->name ?? $customer->phone))

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Customer Analysis: {{ $customer->name }}</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.analysis.customers') }}">Customers</a></li>
                        <li class="breadcrumb-item active">Detail</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Balance Card -->
        <div class="col-lg-4">
            <div class="card card-animate border-success border-start border-3">
                <div class="card-body">
                    <h6 class="text-uppercase text-muted">Current Balance</h6>
                    <h2 class="fw-bold text-success">₹{{ number_format($customer->wallet->balance ?? 0, 2) }}</h2>
                </div>
            </div>
        </div>
        <!-- Total Spent Card -->
        <div class="col-lg-4">
            <div class="card card-animate border-danger border-start border-3">
                <div class="card-body">
                    <h6 class="text-uppercase text-muted">Total Spent</h6>
                    <h2 class="fw-bold text-danger">₹{{ number_format($totalDebit, 2) }}</h2>
                </div>
            </div>
        </div>
        <!-- Total Deposited Card -->
        <div class="col-lg-4">
            <div class="card card-animate border-primary border-start border-3">
                <div class="card-body">
                    <h6 class="text-uppercase text-muted">Total Recharged</h6>
                    <h2 class="fw-bold text-primary">₹{{ number_format($totalCredit, 2) }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Graphs -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Daily Spending (Last 30 Days)</h4>
                </div>
                <div class="card-body">
                    <div id="daily_spend_chart" class="apex-charts" dir="ltr"></div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Credit vs Debit</h4>
                </div>
                <div class="card-body">
                    <div id="credit_debit_chart" class="apex-charts" dir="ltr"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Detailed Transaction History</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>Date/Time</th>
                                    <th>Transaction Type</th>
                                    <th>API / Purpose</th>
                                    <th class="text-end">Amount</th>
                                    <th class="text-end">Balance After</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $tx)
                                    <tr>
                                        <td>
                                            {{ $tx->created_at->format('d M Y, h:i A') }}<br>
                                            <small class="text-muted">{{ $tx->created_at->diffForHumans() }}</small>
                                        </td>
                                        <td>
                                            @if(in_array($tx->transaction_type, ['recharge', 'credit', 'deposit']))
                                                <span class="badge bg-success text-uppercase">{{ $tx->transaction_type }}</span>
                                            @else
                                                <span class="badge bg-danger text-uppercase">{{ $tx->transaction_type }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($tx->api_endpoint)
                                                <code>{{ $tx->api_endpoint }}</code>
                                            @elseif($tx->description)
                                                {{ $tx->description }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td
                                            class="text-end fw-bold {{ in_array($tx->transaction_type, ['recharge', 'credit']) ? 'text-success' : 'text-danger' }}">
                                            {{ in_array($tx->transaction_type, ['recharge', 'credit']) ? '+' : '-' }}₹{{ number_format($tx->amount, 2) }}
                                        </td>
                                        <td class="text-end">₹{{ number_format($tx->balance_after, 2) }}</td>
                                        <td>
                                            <span class="badge bg-soft-info text-info">{{ $tx->status }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No transactions found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Daily Spend Chart
            var dailySpend = @json($dailySpend);
            var dates = dailySpend.map(function (item) { return item.date; });
            var totals = dailySpend.map(function (item) { return parseFloat(item.total); });

            var options1 = {
                series: [{ name: 'Spent', data: totals }],
                chart: { type: 'bar', height: 350, toolbar: { show: false } },
                colors: ['#f06548'],
                xaxis: { categories: dates },
                dataLabels: { enabled: false },
                tooltip: { y: { formatter: function (val) { return "₹" + val } } }
            };
            new ApexCharts(document.querySelector("#daily_spend_chart"), options1).render();

            // Credit vs Debit Chart
            var credit = {{ $totalCredit }};
            var debit = {{ $totalDebit }};

            var options2 = {
                series: [credit, debit],
                chart: { type: 'donut', height: 350 },
                labels: ['Total Credit', 'Total Debit'],
                colors: ['#0ab39c', '#f06548'],
                dataLabels: { enabled: true },
                legend: { position: 'bottom' }
            };
            new ApexCharts(document.querySelector("#credit_debit_chart"), options2).render();
        });
    </script>

@endsection
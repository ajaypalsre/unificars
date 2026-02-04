@extends('admin.layout')
@section('title', 'All Customers | Invincible Analysis')

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">All Customers</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.analysis.dashboard') }}">Analysis Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active">Customers</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Customer Wallets</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered dt-responsive nowrap table-striped align-middle"
                            style="width:100%">
                            <thead>
                                <tr>
                                    <th>Customer ID</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Wallet Balance</th>
                                    <th>Total Spent</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($customers as $customer)
                                    <tr>
                                        <td>#{{ $customer->id }}</td>
                                        <td>
                                            <h6 class="mb-0">{{ $customer->name ?? 'N/A' }}</h6>
                                            <small class="text-muted">{{ $customer->email ?? '' }}</small>
                                        </td>
                                        <td>{{ $customer->phone }}</td>
                                        <td class="text-success fw-bold">
                                            ₹{{ number_format($customer->wallet->balance ?? 0, 2) }}</td>
                                        <td class="text-danger">₹{{ number_format($customer->wallet->total_spent ?? 0, 2) }}
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.analysis.customer_detail', $customer->id) }}"
                                                class="btn btn-sm btn-primary">
                                                View Details <i class="ri-arrow-right-line ms-1"></i>
                                            </a>
                                        </td>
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
@extends('admin.layout')

@section('users','active')

@section('content')

<!-- Page Title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">All Users</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item">Users</li>
                    <li class="breadcrumb-item active">All Users</li>
                </ol>
            </div>
        </div>
    </div>
</div>
<!-- End Page Title -->

<div class="row">
    <div class="col-lg-12">
        <div class="card">

            <div class="card-header">
                <h5 class="card-title mb-0">Users List</h5>
            </div>

            <div class="card-body">

                <div class="table-responsive">
                    <table id="example22" class="table table-bordered table-striped align-middle w-100">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Profile</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Gender</th>
                                <th>Move To</th>
                                <th>Created On</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($users as $list)
                                @php
                                    $buyTotal = $buyCounts[$list->phone] ?? 0;
                                    $sellTotal = $sellCounts[$list->phone] ?? 0;
                                    $chrTotal = $chrCounts[$list->phone] ?? 0;
                                    $challanTotal = $challanCounts[$list->phone] ?? 0;

                                    $profileUrl = null;

                                    if (!empty($list->profilepic)) {
                                        $profileUrl = strpos($list->profilepic, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false
                                            ? str_replace(
                                                'https://customer-docs-unifi.s3.amazonaws.com/',
                                                'https://d3b8ag7jj1mzle.cloudfront.net/',
                                                $list->profilepic
                                            )
                                            : 'https://crm.unificars.com/uploads/inpectedImages/' . $list->profilepic;
                                    }
                                @endphp

                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        @if($profileUrl)
                                            <a href="{{ $profileUrl }}" target="_blank">
                                                <img src="{{ $profileUrl }}" width="50" height="50" class="rounded">
                                            </a>
                                        @endif
                                    </td>

                                    <td>{{ $list->name ?? '-' }}</td>
                                    <td>{{ $list->email ?? '-' }}</td>
                                    <td>{{ $list->phone ?? '-' }}</td>
                                    <td>{{ $list->gender ?? '-' }}</td>

                                    <td class="text-nowrap">

                                        <a href="{{ url('admin/users/buy/'.$list->id) }}" class="btn btn-sm btn-primary">
                                            Buy
                                            @if($buyTotal > 0)
                                                <span class="badge bg-danger">{{ $buyTotal }}</span>
                                            @endif
                                        </a>

                                        <a href="{{ url('admin/users/sell/'.$list->id) }}" class="btn btn-sm btn-warning">
                                            Sell
                                            @if($sellTotal > 0)
                                                <span class="badge bg-danger">{{ $sellTotal }}</span>
                                            @endif
                                        </a>

                                        <a href="{{ url('admin/users/chr/'.$list->id) }}" class="btn btn-sm btn-info">
                                            CHR
                                            @if($chrTotal > 0)
                                                <span class="badge bg-danger">{{ $chrTotal }}</span>
                                            @endif
                                        </a>

                                        <a href="{{ url('admin/users/challan/'.$list->id) }}" class="btn btn-sm btn-secondary">
                                            Challan
                                            @if($challanTotal > 0)
                                                <span class="badge bg-danger">{{ $challanTotal }}</span>
                                            @endif
                                        </a>

                                    </td>

                                    <td>{{ \Carbon\Carbon::parse($list->created_at)->format('d M Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>
</div>


<!-- DataTables Init -->
<script>
$(document).ready(function () {
    $('#example22').DataTable({
        pageLength: 10,
        responsive: true,
        ordering: true
    });
});
</script>

@endsection

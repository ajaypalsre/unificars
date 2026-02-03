@extends('admin.layout')
@section('dashboard')
    active
@endsection
@section('content')

    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Inspection Requests</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{url('admin/dashboard')}}">Dashboard</a></li>
                                <li class="breadcrumb-item active">Inspection Requests</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Manage Requests</h4>
                        </div><!-- end card header -->

                        <div class="card-body">
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            @if (session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    {{ session('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="table-responsive">
                                <table class="table table-bordered dt-responsive nowrap table-striped align-middle"
                                    style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Date</th>
                                            <th>Customer</th>
                                            <th>Reg No</th>
                                            <th>Status</th>
                                            <th>Report</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($requests as $request)
                                            <tr>
                                                <td>{{ $request->id }}</td>
                                                <td>{{ $request->created_at->format('d M, Y h:i A') }}</td>
                                                <td>
                                                    @if($request->customer)
                                                        {{ $request->customer->name }} <br>
                                                        <small class="text-muted">{{ $request->customer->phone }}</small>
                                                    @else
                                                        N/A
                                                    @endif
                                                </td>
                                                <td>{{ $request->reg_no }}</td>
                                                <td>
                                                    @if($request->status == 'pending')
                                                        <span class="badge bg-warning">Pending</span>
                                                    @elseif($request->status == 'completed')
                                                        <span class="badge bg-success">Completed</span>
                                                    @else
                                                        <span class="badge bg-secondary">{{ $request->status }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($request->report_file)
                                                        <a href="{{ $request->report_file }}" target="_blank"
                                                            class="btn btn-sm btn-soft-primary">
                                                            <i class="ri-file-pdf-line"></i> View PDF
                                                        </a>
                                                    @else
                                                        <span class="text-muted">No Report</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                                        data-bs-target="#uploadModal{{$request->id}}">
                                                        <i class="ri-upload-cloud-line"></i> Upload Report
                                                    </button>

                                                    <!-- Modal -->
                                                    <div class="modal fade" id="uploadModal{{$request->id}}" tabindex="-1"
                                                        aria-labelledby="uploadModalLabel{{$request->id}}" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title"
                                                                        id="uploadModalLabel{{$request->id}}">Upload Report for
                                                                        {{ $request->reg_no }}</h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <form
                                                                    action="{{ route('admin.inspection-requests.upload', $request->id) }}"
                                                                    method="POST" enctype="multipart/form-data">
                                                                    @csrf
                                                                    <div class="modal-body">
                                                                        <div class="mb-3">
                                                                            <label for="report_file" class="form-label">Select
                                                                                PDF Report</label>
                                                                            <input class="form-control" type="file"
                                                                                id="report_file" name="report_file"
                                                                                accept="application/pdf" required>
                                                                            <div class="form-text">Accepted format: .pdf only.
                                                                                Max size: 10MB.</div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-light"
                                                                            data-bs-dismiss="modal">Close</button>
                                                                        <button type="submit"
                                                                            class="btn btn-primary">Upload</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center">No inspection requests found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection
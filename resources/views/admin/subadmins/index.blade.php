@extends('admin.layout')

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Manage Users</h4>
                <div class="page-title-right">
                    <a href="{{ route('admin.subadmins.create') }}" class="btn btn-primary">Create New User</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Search Filter -->
    <div class="row mb-3">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.subadmins.index') }}" method="GET" class="row g-3 align-items-center">
                        <div class="col-auto">
                            <label for="roleFilter" class="col-form-label">Filter by Role:</label>
                        </div>
                        <div class="col-auto">
                            <select name="role" id="roleFilter" class="form-select">
                                <option value="">All Roles</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role }}" {{ request('role') == $role ? 'selected' : '' }}>{{ $role }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-primary">Search</button>
                            <a href="{{ route('admin.subadmins.index') }}" class="btn btn-secondary">Reset</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <table id="subadminTable" class="table table-bordered dt-responsive nowrap table-striped align-middle"
                        style="width:100%">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->phone }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td><span class="badge bg-info">{{ $user->role }}</span></td>
                                    <td>
                                        <!-- Edit -->
                                        <a href="{{ route('admin.subadmins.edit', $user->id) }}"
                                            class="btn btn-sm btn-info">Edit</a>

                                        <!-- Delete -->
                                        <form action="{{ route('admin.subadmins.destroy', $user->id) }}" method="POST"
                                            style="display:inline-block;"
                                            onsubmit="return confirm('Are you sure you want to delete this user?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Script same as before -->
    <script>
        $(document).ready(function () {
            $('#subadminTable').DataTable();

            // Auto-dismiss success alert after 5 seconds
            setTimeout(function () {
                $('.alert').fadeOut('slow');
            }, 5000);
        });
    </script>

@endsection
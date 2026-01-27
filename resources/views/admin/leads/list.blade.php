@extends('admin.layout')

@section('leads','active')

@section('content')

@php
$userRole = getlogindetail('role');
@endphp

<meta name="csrf-token" content="{{ csrf_token() }}" />

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.2/bootstrap3-typeahead.min.js"></script>

<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">All Leads</h4>
        </div>
    </div>
</div>

<div class="row">
<div class="col-lg-12">
<div class="card">

<div class="card-header">
<div class="row g-2">

<div class="col-sm-6">
<form action="{{url('admin/getlist')}}" method="post" style="display:flex;gap:5px;">
@csrf
<input type="date" value="{{$date ?? ''}}" name="lead_date" class="form-control">
<select class="form-control" name="type">
<option value="All">All</option>
<option value="Buy">Buy</option>
<option value="Sell">Sell</option>
</select>
<button class="btn btn-success btn-sm">Submit</button>
</form>
</div>

<div class="col-sm-6 text-end">
<a href="{{ url('admin/leads') }}" class="btn btn-primary btn-sm">All Leads</a>
@if($userRole === 'admin' || $userRole === 'Customer Executive')
<a href="{{ url('admin/leads/create') }}" class="btn btn-success btn-sm">Create Lead</a>
@endif
</div>

</div>
</div>

<div class="card-body">

<table class="table table-bordered table-striped align-middle">
<thead>
<tr>
<th>#</th>
<th>Lead Code</th>
<th>Vehicle</th>
<th>Date</th>
<th>Assigned To</th>
<th>Client</th>
<th>Mobile</th>
<th>Request</th>
<th>Status</th>
<th>Source</th>
<th>Action</th>
<th>Assign</th>
</tr>
</thead>

<tbody>
@foreach($leads as $list)

@php
$assign = $list->Assign->first();
$assignedUser = $assign?->user?->name ?? '';
$inspect = $list->inspectDetail;
$success = in_array($list->status, ['Precured','Sold'], true);
@endphp

<tr class="{{ $success ? 'table-success' : '' }}">

<td>{{ $loop->iteration }}</td>

<td>
<a href="{{ url('admin/leads/details/'.$list->id) }}">{{ $list->unique_id }}</a>
@if($inspect)
<br>
<span class="badge {{ $inspect->final_submission ? 'bg-success' : 'bg-warning' }}">
{{ $inspect->final_submission ? 'Inspection Done' : 'Inspection Started' }}
</span>
@endif
</td>

<td>{{ $list->brand }} {{ $list->model }}</td>

<td>{{ $list->created_at?->format('d M Y') }}</td>

<td>{{ $assignedUser }}</td>

<td>
<a href="{{ url('admin/leads/details/'.$list->id) }}">{{ $list->cli_name }}</a>
</td>

<td>
@if($userRole === 'admin')
{{ $list->mobile }}
@else
{{ maskingNumber($list->mobile) }}
@endif
</td>

<td>{{ $list->request_for }}</td>

<td>
@if($list->status)
<span class="badge bg-info">{{ $list->status }}</span>
@endif
</td>

<td>{{ $list->source }}</td>

<td>
@if($userRole === 'admin')
<a href="{{ route('leads.edit',$list->id) }}" class="btn btn-sm btn-secondary">Edit</a>
@endif
</td>

<td>
<button class="btn btn-sm btn-outline-primary" onclick="openAssignModal({{ $list->id }})">
Assign
</button>
</td>

</tr>
@endforeach
</tbody>
</table>

<div class="d-flex justify-content-end">
{{ $leads->links() }}
</div>

</div>
</div>
</div>
</div>

<div class="modal fade" id="assignModal">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title">Assign Lead</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body" id="assignModalBody">
<div class="text-center">
<span class="spinner-border"></span>
</div>
</div>
</div>
</div>
</div>

@push('scripts')
<script>
function openAssignModal(leadId) {
    $('#assignModal').modal('show');
    $('#assignModalBody').html('<div class="text-center"><span class="spinner-border"></span></div>');
    $.get("{{ url('admin/leads/assign-view') }}/" + leadId, function(html) {
        $('#assignModalBody').html(html);
    });
}
$('.search').typeahead({minLength:3,delay:400});
</script>
@endpush

@include('admin.deactivate')

@endsection

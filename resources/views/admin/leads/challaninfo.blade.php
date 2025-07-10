@extends('admin.layout')
<style> 
/* General Styles */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
.invoice-wrapper {
    background: #ffffff;
    border-radius: 6px; /* Reduced border radius for a sleek look */
    padding: 15px; /* Reduced padding for a compact design */
    box-shadow: 0 4px 8px rgba(0,0,0,0.1); /* Subtle shadow */
    border: 1px solid #e0e0e0;
}
.invoice-header {
    border-bottom: 2px solid #007bff; /* Thinner border */
    padding-bottom: 10px; /* Reduced padding */
    margin-bottom: 15px; /* Reduced margin */
}
.invoice-title {
    font-size: 1.875rem; /* Smaller title font size */
    color: #333;
    margin-bottom: 0;
}
.invoice-body .table {
    margin-bottom: 0;
    border-collapse: collapse; /* Clean look */
}
.invoice-body .table th, .invoice-body .table td {
    padding: 4px 6px; /* Further reduced padding */
    vertical-align: middle;
    border: 1px solid #ddd; /* Light border */
    font-size: 0.875rem; /* Smaller font size for compactness */
    line-height: 1.3; /* Tighter line height */
}
.invoice-body .table thead th {
    background-color: #343a40;
    color: #ffffff;
    font-weight: bold;
    text-align: center;
    font-size: 0.75rem; /* Smaller font size for header */
}
.invoice-body .table tbody tr:nth-child(even) {
    background-color: wheat; /* Light background for alternating rows */
}
.invoice-body .table tbody tr:hover {
    background-color: wheat; /* Subtle hover effect */
}
.invoice-footer {
    border-top: 1px solid #e0e0e0;
    padding-top: 5px; /* Reduced padding */
    font-size: 0.875rem; /* Consistent font size */
    color: #333;
}
.btn-outline-primary {
    border-color: #007bff;
    color: #007bff;
}
.btn-outline-primary:hover {
    background-color: #007bff;
    color: #fff;
}
.btn-success {
    background-color: #28a745;
    border-color: #28a745;
}
.btn-success:hover {
    background-color: #218838;
    border-color: #1e7e34;
}

/* Modal Styles */
.modal-content {
    border-radius: 6px; /* Reduced border radius */
}
.modal-header {
    background-color: #007bff;
    color: #fff;
}
.modal-title {
    font-weight: bold;
    font-size: 1rem; /* Consistent font size */
}
.form-group label {
    font-weight: bold;
}
.form-control {
    border-radius: 4px; /* Slightly smaller border radius */
}
</style>
@section('content')
<div class="container mt-5">
    <div class="invoice-wrapper">
        <!-- Header -->
        <div class="invoice-header mb-5">
            <div class="row">
                <div class="col-md-6">
                    <h1 class="invoice-title">Challan Details</h1>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="lead">Vehicle Number: <strong>{{ $datashow->vehilce_number }}</strong></p>
                </div>
            </div>
        </div>
        
        <!-- Body -->
        <div class="invoice-body">
            @php
                $challans = json_decode($datashow->challan_info);

                // Filter the challans to only include those that are pending
                $pendingChallans = array_filter($challans, function($challan) {
                    return $challan->challanStatus == 'Pending';
                });

            @endphp


            @if(count($challans) > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Challan Number</th>
                                <th>Offense Details</th>
                                <th>Challan Date</th>
                                <th>State</th>
                                <th>Amount (₹)</th>
                                <th>Vahan Status</th>
                                <th>Unifi Payment Status</th>
                                <th>Customer Paid /Not</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($challans as $challan)
                                <tr>
                                    <td>{{ $challan->challanNumber }}</td>
                                    <td>{{ $challan->offenseDetails }}</td>
                                    <td>{{ \Carbon\Carbon::parse($challan->challanDate)->format('d M Y, h:i A') }}</td>
                                    <td>{{ $challan->state }}</td>
                                    <td class="font-weight-bold">{{ number_format($challan->amount, 2) }}</td>
                                    <td class="{{ $challan->challanStatus == 'Pending' ? 'text-warning font-weight-bold' : 'text-success' }}"><b>{{ $challan->challanStatus }}</b></td>
                                    <td>

                                    @if($challan->unifi_paid ==1)
                                       <b><span class="text-success font-weight-bold">Paid  </span></b> </br>
            <hr>
                                       <b><span class="text-success font-weight-bold">₹ {{$challan->settlement_amount ?? ''}} /  </span></b> </br> <hr>
                                       <b><span class="text-success font-weight-bold">{{$challan->settlement_date ?? ''}}/ </span></b> </br> <hr>
                                       <b><span class="text-success font-weight-bold"> Type : {{$challan->settlement_type ?? ''}}/ </span></b> </br>
                                       <b><span class="text-success font-weight-bold">
                                        @if(!empty($challan->settlement_files))
                                        @foreach($challan->settlement_files as $showlisting)
                                            <a href="{{$showlisting->url}}" target="__blank">View</a></br>
                                        @endforeach()

                                        @endif()
                                        
                                       
                                       </span></b> </br>


                                       
                                        

                                    @else 

                                        Pending

                                    @endif()
                                        
                                        
                                        
                                        
                                        
                                        
                                        </td>


                                    




                                  
                                    <td>{{ $challan->customer_paid == 0  ?  'Pending' :  'Paid' }} </br>
                                   <b> {{ $challan->transaction_id ?? '' }}</b> </br>
                                    {{ $challan->customer_paid_date ?? '' }} </br>
                                    Paid Number : {{ $challan->paidbymobilenumber ?? '' }}

                                    </td>

                                    <td>
                                        @if($challan->challanStatus == 'Pending'  )
                                        @if($challan->unifi_paid == 1)
                                        <button type="button" class="btn btn-success btn-sm" >Already Disposed</button>

                                        @else 
                                        <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#settlementModal" data-challan-id="{{ $challan->challanNumber }}">Settle</button>

                                        @endif()
                                        @else 

                                        <button type="button" class="btn btn-success btn-sm" >Already Disposed</button>
                                        @endif()
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if(count($pendingChallans) > 0)
        <div class="text-center mt-4">
            <!-- Settle All Button only includes pending challans -->
            <button type="button" class="btn btn-success btn-lg" data-bs-toggle="modal" data-bs-target="#settlementModal" data-challan-id="all" data-amount="{{ array_sum(array_column($pendingChallans, 'amount')) }}">Settle All</button>
        </div>
    @endif
            @else
                <p class="text-center text-muted">No challan information available.</p>
            @endif
        </div>
        
        <!-- Footer -->
        <div class="invoice-footer mt-4">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Mobile Number:</strong> {{ $datashow->mobile }}</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p><strong>Generated On:</strong> {{ \Carbon\Carbon::now()->format('d M Y, h:i A') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Settlement Modal -->
<div class="modal fade" id="settlementModal" tabindex="-1" aria-labelledby="settlementModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="settlementModalLabel">Settlement Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form  id="settlementForm" action="{{ route('settlement.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="challan_id" id="challanId">
                    <input type="hidden" name="leadid"  value="{{ $datashow->id }}">
                    <input type="hidden" name="settlement_type" id="settlementType"> <!-- Hidden input for type (all/individual) -->

                    <div class="form-group">
                        <label for="settlementAmount">Settlement Amount (₹)</label>
                        <input type="number" name="settlement_amount" class="form-control" id="settlementAmount" placeholder="Enter amount" required>
                    </div>
                    <div class="form-group mt-3">
                        <label for="settlementDate">Settlement Date</label>
                        <input type="date" name="settlement_date" class="form-control" id="settlementDate" required>
                    </div>
                    <div class="form-group mt-3">
                        <label for="settlementFiles">Upload Files</label>
                        <input type="file" name="settlement_files[]" class="form-control" id="settlementFiles" multiple required>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary" id="submitbyinspection">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>

@push('styles')
<style>
    /* General Styles */
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .invoice-wrapper {
        background: #ffffff;
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        border: 1px solid #e0e0e0;
    }
    .invoice-header {
        border-bottom: 3px solid #007bff;
        padding-bottom: 20px;
        margin-bottom: 20px;
    }
    .invoice-title {
        font-size: 2.5rem;
        color: #333;
        margin-bottom: 0;
    }
    .invoice-body .table {
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
    }
    .invoice-body .table th, .invoice-body .table td {
        padding: 15px;
        vertical-align: middle;
        border: 1px solid #e0e0e0;
    }
    .invoice-body .table thead th {
        background-color: #343a40;
        color: #ffffff;
        font-weight: bold;
        text-align: center;
    }
    .invoice-body .table tbody tr:nth-child(even) {
        background-color: #f9f9f9;
    }
    .invoice-body .table tbody tr:hover {
        background-color: #f1f1f1;
    }
    .invoice-footer {
        border-top: 1px solid #e0e0e0;
        padding-top: 10px;
        font-size: 1rem;
        color: #333;
    }
    .btn-outline-primary {
        border-color: #007bff;
        color: #007bff;
    }
    .btn-outline-primary:hover {
        background-color: #007bff;
        color: #fff;
    }
    .btn-success {
        background-color: #28a745;
        border-color: #28a745;
    }
    .btn-success:hover {
        background-color: #218838;
        border-color: #1e7e34;
    }

    /* Modal Styles */
    .modal-content {
        border-radius: 10px;
    }
    .modal-header {
        background-color: #007bff;
        color: #fff;
    }
    .modal-title {
        font-weight: bold;
    }
    .form-group label {
        font-weight: bold;
    }
    .form-control {
        border-radius: 5px;
    }
</style>
@endpush

<script>
    $(document).ready(function() {
    // Handle form submission
    $('#settlementForm').on('submit', function(event) {
        $('#submitbyinspection').html('Please Wait....');
        event.preventDefault(); // Prevent default form submission

        var formData = new FormData(this); // Create FormData object from the form

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                $('#submitbyinspection').html('Submit');

                // Handle successful response
                $('#settlementModal').modal('hide');
                // Optionally, refresh the table or show a success message
                alert('Settlement completed successfully!');
            },
            error: function(xhr) {
                // Handle errors
                alert('Something went wrong. Please try again.');
            }
        });
    });

    // Ensure the correct challan ID, amount, and type are passed to the modal form
    $('#settlementModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var challanId = button.data('challan-id');
        var amount = button.data('amount') || '';
        var type = challanId === 'all' ? 'all' : 'individual';
        var modal = $(this);
        modal.find('.modal-body #challanId').val(challanId);
        modal.find('.modal-body #settlementAmount').val(amount);
        modal.find('.modal-body #settlementType').val(type); // Set the type (all/individual)
    });
});
</script>

<!-- Bootstrap CSS & JS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js"></script>

@endsection

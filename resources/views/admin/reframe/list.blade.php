@extends('admin.layout')
@section('request','active')

@section('content')

<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">



<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Request</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">CMS</a></li>
                    <li class="breadcrumb-item active">Request</li>
                </ol>

            </div>

        </div>
    </div>
</div>
<!-- end page title -->

<div class="row">

    @if(count($reframe) > 0)
        @foreach($reframe as $newlisting)

        @php
        $vahaan = json_decode($newlisting->details); $detail = $vahaan->result ?? '';
        @endphp
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <div class="row g-2">
                        <div class="col-sm-6">
                            <h3 class="card-title mb-0 text-primary">Price Reframing Request for {{ $detail->model ?? ''}}</h3>

                        </div>

                        <div class="col-sm-auto ms-auto">
                            <div class="list-grid-nav gap-1">

                                @if(!empty($newlisting->approved_at))

                                @if($newlisting->rejectornot ==1)
                                @php

                                $messagenew = 'Approved';
                                $colorss = "success";

                                @endphp

                                @elseif($newlisting->rejectornot ==2)
                                @php $messagenew = 'Rejected';
                                $colorss = "danger";
                                @endphp

                                @endif()
                                <span class="badge badge-label bg-{{ $colorss ?? ''}} float-end p-2 "><i class="mdi mdi-circle-medium"></i>

                                    {{$messagenew ?? ''}}: {{date('Y-M-d h:i:s:a' ,strtotime($newlisting->approved_at) )}}</span>
                                @endif()
                                @if(!empty($newlisting->approved_at) && ($newlisting->rejectornot ==2) )

                                <a class="btn btn-success btn-sm" data-bs-target="#deletepopup" data-bs-toggle="modal" onclick="deletepopup({{ $newlisting->id }},'reframereason','approve')">
                                    <i class="ri-check-fill me-1 align-bottom"></i>Approve
                                </a>
                                @elseif(!empty($newlisting->approved_at) && ($newlisting->rejectornot ==1) )
                                <a class="btn btn-danger btn-sm" data-bs-target="#deletepopup" data-bs-toggle="modal" onclick="deletepopup({{ $newlisting->id }},'reframereason','reject')">
                                    <i class="ri-close-fill me-1 align-bottom"></i>Reject
                                </a>

                                @else
                                <a class="btn btn-success btn-sm" data-bs-target="#deletepopup" data-bs-toggle="modal" onclick="deletepopup({{ $newlisting->id }},'reframereason','approve')">
                                    <i class="ri-check-fill me-1 align-bottom"></i>Approve
                                </a>
                                <a class="btn btn-danger btn-sm" data-bs-target="#deletepopup" data-bs-toggle="modal" onclick="deletepopup({{ $newlisting->id }},'reframereason','reject')">
                                    <i class="ri-close-fill me-1 align-bottom"></i>Reject
                                </a>
                                @endif



                            </div>
                        </div>
                    </div>
                </div>
                <div class="custom-card card-body" style="display:flex; flex-flow:row; justify-content: space-between;">
                    <div>
                        <h5>Reason For Reframing Price</h5>
                        <p> <b>{{ $newlisting->reason ?? ''}}</b></p>
                    </div>


                    <div class="test3" style="display:flex;  flex-flow:column; align-items: end;">
                        <span class="btn btn-primary p-1  my-1"><i class="mdi mdi-circle-medium"></i>
                            By : {{ $newlisting->name }} ( {{ $newlisting->role ?? ''  }} )</span>

                        <span class="btn btn-dark p-1  my-1"><i class="mdi mdi-circle-medium"></i>
                            Request Date: {{date('Y-M-d h:i:s:a' ,strtotime($newlisting->created_at) )}}</span>
                    </div>


                </div>




            </div>
        </div>
        @endforeach
    @else 
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <div class="row g-2">
                    <div class="col-sm-6">
                        <h3 class="card-title mb-0 text-primary">No Reframe Price Request Yet!</h3>

                    </div>

                    
                </div>
            </div>
           



        </div>
    </div>
    


    @endif()
    <!--end col-->
</div>
<!--end row-->

@include('admin.deactivate')



<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>

<script src="{{ asset('admin/js/pages/datatables.init.js') }}"></script>

@endsection()
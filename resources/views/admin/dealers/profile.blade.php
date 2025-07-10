@extends('admin.layout')

@section('content')

<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">



<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Dealer  Details</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Dealer </a></li>
                    <li class="breadcrumb-item active">Dealer  Details</li>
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
                <h4 class="card-title mb-0">Dealer  Code  {{$profile->dealer_code ?? ''}} </h4>
            </div><!-- end card header -->

            <div class="card-body">
                <div class="row">
                    <!-- <div class="col-5 text-center">
                      
                    </div> -->
                    <div class="col-12">
                        <table class="table table-bordered mt-3" style="border: 1px solid #80808038;">
                            <tr>
                                <th>Dealer Name</th>
                                <td> {{$profile->name ?? ''}}</td>
                            </tr>

                            @if(getlogindetail('role') =='admin' || getlogindetail('role')=='subadmin')
                            <tr>
                                <th>Phone</th>
                                <td>{{$profile->contact ?? ''}}</td>
                            </tr>
                            <tr>
                                <th>Alternate Phone</th>
                                <td>{{$profile->aleternate_mobile ?? ''}}</td>
                            </tr>
                            @endif()

                            <tr>
                                <th>Email</th>
                                <td>{{$profile->email ?? ''}}</td>
                            </tr>
                            <tr>
                                <th>Address</th>
                                <td>{{$profile->dealership_city ?? ''}} , {{$profile->dealership_state ?? ''}} , {{$profile->permanent_address ?? ''}}</td>
                            </tr>
                           
                        </table>
                    </div>
                </div>
            </div><!-- end card -->
        </div>
        <!-- end col -->
    </div>
    <!-- end col -->
</div>
<!-- end row -->

</div>
<!-- container-fluid -->
</div>
<!-- End Page-content -->

@endsection()
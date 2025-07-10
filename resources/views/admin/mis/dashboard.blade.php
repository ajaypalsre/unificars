@extends('admin.layout')
@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">


<div class="dashhead">
    <div class="row">

        @if(count($role) > 0)
        @foreach($role as $listing)
        <div class="col-md-3">
            <a href="{{url('admin/mis/particular/'.Str::slug($listing->role))}}">
                <div class="card">

                    <div class="card-body" style="height:100px;">
                        <div class="d-flex align-items-center">


                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-light text-danger rounded-circle fs-3">
                                    <i class="fa fa-user" aria-hidden="true"></i>
                                </span>
                            </div>

                            <div class="flex-grow-1 ms-3">
                                <p class="text-uppercase fw-bold fs-13 text-muted mb-1">{{$listing->role ?? ''}}</p>
                                <h4 class="mb-0"><span class="counter-value" data-target="{{$listing->counts ?? ''}}">{{$listing->counts ?? ''}}</span></h4>
                                <a href="{{url('admin/mis/particular/'.Str::slug($listing->role))}}" class="text-decoration-underline">View </a>

                            </div>


                        </div>
                    </div>

                </div>
            </a>
        </div>
        @endforeach
        @else()
        <div class="col-md-3">
            <a href="#">
                <div class="card">

                    <div class="card-body" style="height:100px;">
                        <div class="d-flex align-items-center">


                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-light text-danger rounded-circle fs-3">
                                    <i class="fa fa-user" aria-hidden="true"></i>
                                </span>
                            </div>

                            <div class="flex-grow-1 ms-3">
                                <p class="text-uppercase fw-bold fs-13 text-muted mb-1">No User Found </p>

                            </div>


                        </div>
                    </div>

                </div>
            </a>
        </div>

        @endif

    </div>
    @if(!empty($dealersonboading))

    <!-- new row start -->
    <div class="row mt-4">

        <div class="col-12">

            <div class="page-title-box d-sm-flex align-items-center justify-content-center text-center">

                <h4 class="mb-sm-0">Dealer Onboarding</h4>
            </div>

        </div>

        @foreach($dealersonboading as $newlisting)
        <div class="col-md-3">
            <a href="#">
                <div class="card">

                    <div class="card-body" style="height:100px;">
                        <div class="d-flex align-items-center">


                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-light text-danger rounded-circle fs-3">
                                    <i class="fa fa-user" aria-hidden="true"></i>
                                </span>
                            </div>

                            <div class="flex-grow-1 ms-3">
                                <p class="text-uppercase fw-bold fs-13 text-muted mb-1">{{$newlisting->name ?? ''}}</p>
                                <h4 class="mb-0"><span class="counter-value" data-target="{{$newlisting->perhead ?? ''}}">{{$newlisting->perhead ?? ''}}</span></h4>
                                <a href="{{url('admin/mis/dealers/'.Str::slug($newlisting->id))}}" class="text-decoration-underline">View </a>

                            </div>



                        </div>
                    </div>

                </div>
            </a>
        </div>

        @endforeach()

        @endif()

        @if(!empty($customervissit))

        <div class="row mt-4">

<div class="col-12">

    <div class="page-title-box d-sm-flex align-items-center justify-content-center text-center">

        <h4 class="mb-sm-0">Customer Visits</h4>
    </div>

</div> 

        @foreach($customervissit as $newlisting)
        <div class="col-md-3">
            <a href="#">
                <div class="card">

                    <div class="card-body" style="height:100px;">


                        <div class="d-flex align-items-center">


                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-light text-danger rounded-circle fs-3">
                                    <i class="fa fa-user" aria-hidden="true"></i>
                                </span>
                            </div>

                            <div class="flex-grow-1 ms-3">
                                <p class="text-uppercase fw-bold fs-13 text-muted mb-1">{{$newlisting->name ?? ''}}</p>
                                <h4 class="mb-0"><span class="counter-value" data-target="{{$newlisting->perhead ?? ''}}">{{$newlisting->perhead ?? ''}}</span></h4>
                                <a href="{{url('admin/mis/customervisits/'.Str::slug($newlisting->id))}}" class="text-decoration-underline">View </a>

                            </div>



                        </div>



                    </div>

                </div>
            </a>
        </div>

        @endforeach()

    </div>


    @endif()


</div>

@endsection()
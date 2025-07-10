@extends('admin.layout')
@section('dashboard','models')

@section('content')

<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
<script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>

<style>
    .choices[data-type*=select-multiple] .choices__list--dropdown,
    .choices[data-type*=text] .choices__list--dropdown {
        padding: 20px;

    }
</style>

<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Model</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">CMS</a></li>
                    <li class="breadcrumb-item active">Model</li>
                </ol>
            </div>

        </div>
    </div>
</div>
<!-- end page title -->


<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Add Model</h4>
                <div class="flex-shrink-0">
                    <div class="form-check form-switch form-switch-right form-switch-md">
                        <a href="{{url('admin/models')}}" class="btn btn-success btn-sm">Back</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="live-preview">
                    <form action="{{route('models.store')}}" method="post">
                        @csrf()
                        <div class="row">
                            <div class="col-xxl-3 col-md-5">
                                <label for="model" class="form-label">Select Brand </label>
                                <select class="form-control" name="brand_id" placeholder="Dealer">
                                <option value=""> Select Brand Name </span>

                                    @foreach($brands as $list)
                                    <option value="{{$list->id}}"> {{$list->brand_name}} </span>
                                        @endforeach()
                                </select>
                                @error('brand_id')
                                    <div class="text-danger">{{$message}}</div>
                                    @enderror()
                            </div>
                                <div class="col-xxl-3 col-md-5">
                                    <label for="model" class="form-label">Model Name</label>
                                    <input type="text" name="model_name" placeholder="Enter Model Name" class="form-control" id="model">
                                    @error('model_name')
                                    <div class="text-danger">{{$message}}</div>
                                    @enderror()
                                </div>

                                <div class="col-xxl-3 col-md-2 mt-4 ">
        
                                    <input type="submit" value="submit" class="btn btn-primary btn-sm">
        
                                </div>
                        </div>

                            <!--end col-->


                            <!--end col-->
                        </div>
                    </form>
                    <!--end row-->
                </div>

            </div>
        </div>
    </div>
    <!--end col-->
</div>
<!--end row-->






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
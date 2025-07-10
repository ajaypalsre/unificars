@extends('admin.layout')
@section('cars','active')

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
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Add New Request</h4>
                <div class="flex-shrink-0">
                    <div class="form-check form-switch form-switch-right form-switch-md">
                        <a href="{{url('admin/cars')}}" class="btn btn-success btn-sm">Back</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="live-preview">
                    <form action="{{route('request.store')}}" enctype="multipart/form-data" method="post">
                        @csrf()
                        <div class="row">
                            <div class="col-xxl-2 col-md-2">
                                <label for="model" class="form-label">Account </label>
                                <select class="form-control" name="brand_id" placeholder="Dealer">
                                    <option value=""> Select Account </span>


                                </select>
                                @error('brand_id')
                                <div class="text-danger">{{$message}}</div>
                                @enderror()
                            </div>
                            <div class="col-xxl-2 col-md-2">
                                <label for="model" class="form-label">Mobile </label>
                                <input type="number" name="mobile" placeholder="Enter Mobile " class="form-control" id="model">
                                @error('mobile')
                                <div class="text-danger">{{$message}}</div>
                                @enderror()
                            </div>
                            <div class="col-xxl-2 col-md-2">
                                <label for="model" class="form-label">Alter Mobile </label>
                                <input type="text" name="alternate_mobile" placeholder="Enter Alter Mobile " class="form-control" id="model">
                                @error('alternate_mobile')
                                <div class="text-danger">{{$message}}</div>
                                @enderror()
                            </div>
                            <div class="col-xxl-2 col-md-2">
                                <label for="model" class="form-label">Ownership </label>
                                <select class="form-control" name="tranmission" placeholder="Dealer">
                                    <option value=""> Select Transmission </span>
                                    <option value="1st Owner"> 1st Owner </option>
                                    <option value="2nd Owner"> 2nd Owner </option>

                                </select>
                                @error('tranmission')
                                <div class="text-danger">{{$message}}</div>
                                @enderror()
                            </div>
                             <div class="col-xxl-2 col-md-2">
                                <label for="year" class="form-label">Pincode</label>
                                <input type="number" name="pincode" placeholder="Enter Pincode Number" class="form-control" id="year">
                                @error('pincode')
                                <div class="text-danger">{{$message}}</div>
                                @enderror()
                            </div>
                              <div class="col-xxl-2 col-md-2">
                                <label for="year" class="form-label">Call Type</label>
                                <input type="number" name="call_type" placeholder="Enter Call Type " class="form-control" id="year">
                                @error('call_type')
                                <div class="text-danger">{{$message}}</div>
                                @enderror()
                            </div>

                        </div>
                        <div class="row mt-3">



                           
                          
                            <div class="col-xxl-2 col-md-2">
                                <label for="year" class="form-label">Assign Date </label>
                                <input type="date" name="registration_in" placeholder="Enter Registration In" class="form-control" id="year">
                                @error('registration_in')
                                <div class="text-danger">{{$message}}</div>
                                @enderror()
                            </div>
                            <div class="col-xxl-2 col-md-2">
                                <label for="last" class="form-label">Appointment Date</label>
                                <input type="date" name="last_service" placeholder="Enter Registration In" class="form-control" id="last">
                                @error('last_service')
                                <div class="text-danger">{{$message}}</div>
                                @enderror()
                            </div>
                            <div class="col-xxl-2 col-md-2">
                                <label for="year" class="form-label">TCR</label>
                                <input type="number" name="TCR" placeholder="Enter TCR " class="form-control" id="year">
                                @error('TCR')
                                <div class="text-danger">{{$message}}</div>
                                @enderror()
                            </div>
                            <div class="col-xxl-2 col-md-2">
                                <label for="year" class="form-label">TCR Date </label>
                                <input type="date" name="registration_in" placeholder="Enter Registration In" class="form-control" id="year">
                                @error('registration_in')
                                <div class="text-danger">{{$message}}</div>
                                @enderror()
                            </div>
                             <div class="col-xxl-2 col-md-2">
                                <label for="year" class="form-label">Open Date </label>
                                <input type="date" name="registration_in" placeholder="Enter Registration In" class="form-control" id="year">
                                @error('registration_in')
                                <div class="text-danger">{{$message}}</div>
                                @enderror()
                            </div>
                            <div class="col-xxl-2 col-md-2">
                                <label for="model" class="form-label">Product Category </label>
                                <select class="form-control" name="model" placeholder="Dealer">
                                    <option value=""> Select Product Category </span>
                                    <option value="MODEL"> test </option>


                                </select>
                                @error('model')
                                <div class="text-danger">{{$message}}</div>
                                @enderror()
                            </div>




                        </div>

                           


                            <div class="row mt-3">

                              <div class="col-xxl-2 col-md-2">
                                    <label for="year" class="form-label">Fee Amount</label>
                                    <input type="text" name="price" placeholder="Enter Fee Amount" class="form-control" id="year">

                                </div>
                                <div class="col-xxl-2 col-md-2">
                                    <label for="model" class="form-label">Model </label>
                                    <select class="form-control" name="model" placeholder="Dealer">
                                        <option value=""> Select Model </span>
                                        <option value="MODEL"> MTY2 </option>


                                    </select>
                                    @error('model')
                                    <div class="text-danger">{{$message}}</div>
                                    @enderror()
                                </div>
                                <div class="col-xxl-2 col-md-2">
                                    <label for="year" class="form-label">Serial </label>
                                    <input type="text" name="" placeholder="Enter Serial " class="form-control" id="year">

                                </div>
                                <div class="col-xxl-2 col-md-2">
                                    <label for="year" class="form-label">Serial (Split) </label>
                                    <input type="text" name="" placeholder="Enter Serial (Split)	 " class="form-control" id="year">

                                </div>
                                   
                                        <div class="col-xxl-2 col-md-2">
                                            <label for="model" class="form-label">State </label>
                                            <select class="form-control" name="state" placeholder="Dealer">
                                                <option value=""> Select State </span>
                                                <option value="New Delhi"> New Delhi </option>


                                            </select>

                                        </div>
                                        <div class="col-xxl-2 col-md-2">
                                    <label for="year" class="form-label">Email Address</label>
                                    <input type="email" name="driven" placeholder="Enter Email Address" class="form-control" id="year">

                                </div>
                               
                                </div>
                            <div class="row mt-3">
                                <div class="col-xxl-2 col-md-2">
                                    <label for="year" class="form-label">Closed Date</label>
                                    <input type="date" name="driven" placeholder="Enter Closed Date" class="form-control" id="year">
                                
                                </div>
                                <div class="col-xxl-2 col-md-2 ">
                                    <label for="year" class="form-label">VIP</label>
                                    <input type="text" placeholder="Enter VIP" class="form-control" id="year">
                                
                                </div>
                                <div class="col-xxl-2 col-md-2">
                                    <label for="year" class="form-label">Closure Date</label>
                                    <input type="date" name="driven" placeholder="Enter Closure Date" class="form-control" id="year">
                                
                                </div>
                                <div class="col-xxl-2 col-md-2 ">
                                    <label for="year" class="form-label">Brand Identifier</label>
                                
                                    <select id="choices-multiple-remove-button" name="safty_features[]" placeholder="Safety Features" multiple>
                                
                                        <option value="Active head restraints"> Active head restraints</option>
                                        <option value="Adaptive headlights"> Adaptive headlights</option>
                                        <option value="Backup Camera"> Backup Camera</option>
                                        <option value="Blind-spot warning"> Blind-spot warning</option>
                                        <option value="Brake assist"> Brake assist</option>
                                        <option value="Forward-collision warning"> Forward-collision warning</option>
                                
                                    </select>
                                </div>
                                <div class="col-xxl-2 col-md-2">
                                    <label for="model" class="form-label">City </label>
                                    <select class="form-control" name="model" placeholder="Dealer">
                                        <option value=""> Select City </span>
                                        <option value="MODEL"> test </option>
                                
                                
                                    </select>
                                
                                </div>
                                 <div class="col-xxl-2 col-md-2">
                                    <label for="year" class="form-label">Age</label>
                                    <input type="number" name="age" placeholder="Enter Age " class="form-control" id="year">

                                </div>
        
                          
        
         
                              
                                
                                
                                    <div class="row  mt-3">
                                          <div class="col-xxl-2 col-md-2">
                                            <label for="year" class="form-label">Address</label>
                                            <input type="text" name="age" placeholder="Enter Address " class="form-control" id="year">
        
                                        </div>
                                        <div class="col-xxl-2 col-md-2">
                                            <label for="year" class="form-label">Area</label>
                                            <input type="text" name="area" placeholder="Enter Area " class="form-control" id="year">
        
                                        </div>
                                        <div class="col-xxl-2 col-md-2">
                                            <label for="year" class="form-label"> Purchased Fees</label>
                                            <input type="text" name="area" placeholder="Enter Purchased Fees " class="form-control" id="year">
        
                                        </div>
                                        <div class="col-xxl-2 col-md-2">
                                        <label for="year" class="form-label">Description</label>
        
                                            <textarea ></textarea>
                                        </div>
                                        
                                          <div class="col-xxl-2 col-md-2">
                                        <label for="year" class="form-label">Cancel reason</label>
        
                                            <textarea ></textarea>
                                        </div>
                                             
                                            </div>

                             



                            </div>
                            <div class="row mt-4">
                                
                              
                            </div>

                            <!-- end row -->



                        </div>

                        <div class="col-xxl-3 col-md-2 mt-4 ">

                            <input type="submit" value="submit" class="btn btn-success btn-sm">

                        </div>
                    </form>
                </div>

                <!--end col-->


                <!--end col-->
            </div>
            <!--end row-->
        </div>

    </div>
</div>
</div>
<!--end col-->
</div>
<!--end row-->



<script src="https://cdn.ckeditor.com/4.19.0/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('editor4');
    CKEDITOR.replace('editor');
</script>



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
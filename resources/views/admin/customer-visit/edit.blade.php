@extends('admin.layout')
@section('content')


<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Update Customer Visit</h4>
                <!-- <button type="submit" class="btn btn-success btn-sm">Create Lead</button> -->
            </div><!-- end card header -->

            <div class="card-body">
                <div class="live-preview">
                    <form action="{{url('admin/customer-visits/update',$customer->id)}}" method="post" enctype="multipart/form-data">
                        @csrf()
                        <div class="row">
                            <div class="col-md-6">
                                <input type="hidden" name="id" value="{{$customer->id}}">

                                <div class="mb-3">
                                    <label for="firstNameinput" class="form-label">Customer Name</label>
                                    <input type="text" value="{{$customer->customer_name  ?? ''}}" class="form-control" name="customer_name" placeholder="Enter Customer name" id="firstNameinput">
                                </div>
                            </div>
                            <!--end col-->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="lastNameinput" class="form-label">Mobile No.</label>
                                    <input type="number" value="{{$customer->customer_mobile  ?? ''}}" class="form-control" name="mobile" placeholder="Enter your mobile no." id="lastNameinput">
                                </div>
                            </div>
                            <!--end col-->
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="compnayNameinput" class="form-label">Address</label>
                                    <input type="text" class="form-control" value="{{$customer->address  ?? ''}}" name="address" placeholder="Enter address" id="compnayNameinput">
                                </div>
                            </div>
                            <!--end col-->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="compnayNameinput" class="form-label">Requirment</label>
                                    <select class="form-select mb-3" name="requirment" aria-label=".form-select-lg example">
                                        <option value="">Your Requirment</option>
                                        <option value="Sale" {{$customer->requirement == 'Sale' ? 'selected' : ''}}>Sale</option>
                                        <option value="Purchase" {{$customer->requirement == 'Purchase' ? 'selected' : ''}}>Purchase</option>
                                    </select>
                                </div>
                            </div>
                            <!--end col-->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="emailidInput" class="form-label">Car Name</label>
                                    <input type="text" class="form-control" value="{{$customer->car_name ?? ''}}" name="car_name" placeholder="Car Name" id="carInput">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="compnayNameinput" class="form-label">Source</label>
                                    <select class="form-select mb-3" name="source" aria-label=".form-select-lg example">
                                        <option value="">Source</option>
                                        <option value="Just Dial" {{$customer->source == 'Just Dial' ? 'selected' : ''}}>Just Dial</option>
                                        <option value="Facebook" {{$customer->source == 'Facebook' ? 'selected' : ''}}>Facebook</option>
                                        <option value="Web enquiries" {{$customer->source == 'Web enquiries' ? 'selected' : ''}}>Web enquiries</option>
                                        <option value="Others" {{$customer->source == 'Others' ? 'selected' : ''}}>Others</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="compnayNameinput" class="form-label">Visit Photo (Optional)</label>
                                    <input type="file" class="form-control" name="photo" accept="image/png, image/gif, image/jpeg" />

                                </div>
                                @if(!empty($customer->photo))

                                <a href="{{asset('uploads/customervisits/'.$customer->photo)}}" target="_blank">
                                    <img src="{{asset('uploads/customervisits/'.$customer->photo)}}" style="width: 100px;">
                                </a>

                                @endif()
                            </div>

                            <!--end col-->

                            <!--end col-->
                            <div class="col-lg-12">
                                <div class="text-end">
                                    <button type="submit" class="btn btn-success">Submit</button>
                                </div>
                            </div>
                            <!--end col-->
                        </div>
                        <!--end row-->
                    </form>
                </div>

            </div>
        </div>
    </div> <!-- end col -->

    <div class="col-xl-6">

        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Follow Ups</h4>

            </div><!-- end card header -->

            <div class="card-body">
                <div class="live-preview">
                    <form action="{{url('admin/customer-visits/followups',$customer->id)}}" method="post" enctype="multipart/form-data">
                        <div class="row">

                            @csrf()

                            <!--end col-->
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="VertimeassageInput" class="form-label">Feedback</label>
                                    <textarea class="form-control" name="followup" id="VertimeassageInput" rows="3" placeholder="Enter your message">{{$lastfollowups->followup ?? ''}}</textarea>
                                </div>
                            </div>
                            <!--end col-->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="compnayNameinput" class="form-label">Status</label>
                                    <select class="form-select mb-3" name="status" aria-label=".form-select-lg example">
                                        <option value="">Status</option>
                                        <option value="In Negotiation" {{$lastfollowups->status == 'In Negotiation' ? 'selected': ''}}>In Negotiation</option>
                                        <option value="Followup" {{$lastfollowups->status == 'Followup' ? 'selected': ''}}>Followup</option>
                                        <option value="Sold" {{$lastfollowups->status == 'Sold' ? 'selected': ''}}>Sold</option>
                                        <option value="Lost" {{$lastfollowups->status == 'Lost' ? 'selected': ''}}>Lost</option>
                                    </select>
                                </div>
                            </div>
                            <input type="hidden" name="id" value="{{$customer->id}}">
                            <!--end col-->
                            <div class="col-md-6">
                                <div class="mt-3 pt-1">
                                    <button type="submit" class="btn btn-success">Submit</button>
                                </div>
                            </div>
                            <!--end col-->

                            <!--end col-->
                            <!-- <div class="col-lg-12">
                                                    <div class="text-end">
                                                        <button type="submit" class="btn btn-primary">Submit</button>
                                                    </div>
                                                </div> -->
                            <!--end col-->
                        </div>
                        <!--end row-->
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>



<div class="col-lg-12">

    <div class="card">

        <div class="card-header">

            <div class="row g-2">

                <h5> All Follow Ups</h5>
            </div>

            <div class="card-body">

                <table id="examplesss" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">

                    <thead>

                        <tr>

                            <th data-ordering="false">S.no.</th>

                            <th data-ordering="false">Date</th>
                            <th data-ordering="false">Status</th>
                            <th data-ordering="false">Feedback</th>

                        </tr>

                    </thead>

                    @if(!empty($followups))
                    @foreach($followups as $key=>$newlisting)
                    <tr>
                        <td>{{ ++ $key}}</td>
                        <td>{{ date('Y, M-d h:i:s :a' , strtotime($newlisting->created_at)) ?? ''}}</td>
                        <td>{{$newlisting->status ?? ''}}</td>
                        <td>{{$newlisting->followup ?? ''}}</td>

                    </tr>
                    @endforeach
                    @endif()


                    <tbody>





                    </tbody>

                </table>
                <div class=" d-flex justify-content-end">

                </div>

            </div>

        </div>

    </div>

    <!--end col-->

</div>

</div>




@endsection()
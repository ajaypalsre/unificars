@extends('admin.layout')
@section('leads','active')
@section('content')


<div class="row justify-content-center">
    <div class="col-xxl-9">
        <div class="card">
            <div class="card-body border-bottom border-bottom-dashed p-4">
                <div class="row">
                    <div class=" col-lg-4">
                        <h2 class="shadow bg-light p-3"><span class="text-success">Vehicle in Inventory </span>: {{dateDiffInDays(date('Y-m-d'),$pddate)}}</h2>


                    </div>
                    <div class="col-lg-4">
                        <div class="profile-user mx-auto  mb-3">
                            <input id="profile-img-file-input" type="file" class="profile-img-file-input" />
                            <label for="profile-img-file-input" class="d-block" tabindex="0">
                                <img src="{{asset('admin/images/b_logo.png')}}" width="200" alt="">
                            </label>
                        </div>

                    </div>
                    <!--end col-->

                    <div class="col-lg-4 ms-auto text-center">
                        <div class="mb-2">
                            <h4>{{$leads[0]->unique_id ?? ''}}</h4>
                            <input type="text" class="form-control bg-light border-0" id="registrationNumber" maxlength="12" placeholder="Client Name" value="{{$leads[0]->unique_id ?? ''}}" readonly />

                        </div>
                        <div class="mb-2">
                            <input type="email" class="form-control bg-light border-0" id="companyEmail" value="{{$leads[0]->cli_name ?? ''}}" placeholder="Client Name" readonly />

                        </div>
                        <div class="mb-2">
                            <input type="text" class="form-control bg-light border-0" id="companyWebsite" value="{{$leads[0]->email ?? ''}}" placeholder="Email" readonly />

                        </div>
                        <div>
                            <input type="text" class="form-control bg-light border-0" data-plugin="cleave-phone" value="{{$leads[0]->address ?? ''}}" id="compnayContactno" placeholder="Address" readonly />

                        </div>
                    </div>
                </div>
                <!--end row-->
            </div>
            <div class="col-md-12 container">
                <div class="card">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card card-animate" style="height: 350px;">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <p class="fw-medium text-muted mb-0">Vehicle Information</p>
                                            <!-- <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value" data-target="28.05">28.05</span>k</h2> -->
                                        </div>

                                    </div>
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th scope="col">Brand</th>
                                                <th scope="col">{{$leads[0]->brand ?? ''}}</th>

                                            </tr>
                                            <tr>
                                                <th scope="col">Model</th>
                                                <th scope="col">{{$leads[0]->model ?? ''}}</th>

                                            </tr>
                                            <tr>
                                                <th scope="col">Ownership</th>
                                                <th scope="col">{{$leads[0]->ownership ?? ''}}</th>

                                            </tr>
                                            <tr>
                                                <th scope="col">Kilometer Driven</th>
                                                <th scope="col">{{$leads[0]->km_driven ?? ''}}</th>

                                            </tr>
                                            <tr>
                                                <th scope="col">Colour</th>
                                                <th scope="col">{{$leads[0]->colour ?? ''}}</th>

                                            </tr>

                                            <form action="{{route('inventory.manage')}}" id="inventoryform" method="POST">
                                                @csrf()
                                                <div class="container">
                                                    <div class="row">
                                                        <div class="col-lg-8">
                                                            <th scope="col">Owned Price</th>

                                                        </div>
                                                        <div class="col-lg-4">
                                                            <td class="text-start">

                                                                <div class="mb-2">
                                                                    <input type="number" class="form-control bg-light border-0" id="ownedprice" onkeyup="calculation()" value="{{$inventory[0]->owned_price ?? ''}}" name="owned_price" placeholder="Owned Price" required />

                                                                </div>
                                                            </td>
                                                        </div>
                                                    </div>
                                                </div>

                                        </thead>

                                    </table>
                                </div><!-- end card body -->
                            </div>

                        </div>
                        <div class="col-md-6" style="margin-top:50px;">

                            <img src="https://unificars.com/front/img/slider/slider-1.webp" alt="" width="500" class="fullwidth">
                            <div class="hstack gap-2 justify-content-end d-print-none mt-4">
                                <div class="hstack gap-2 justify-content-end d-print-none mt-4">
                                    <a href="{{url('admin/inspections/report/'.$leads[0]->id)}}" type="submit" class="btn btn-success"><i class="ri-printer-line align-bottom me-1"></i> View Report</a>
                                    <a href="{{url('admin/downloadPDF/inspection-report/'.$leads[0]->id)}}" class="btn btn-primary"><i class="ri-download-2-line align-bottom me-1"></i>Report</a>
                                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                        <i class="ri-car-line align-bottom me-1"></i> Sell
                                    </button>

                                    <div class="newbtnsec d-flex justify-content-center flex-column">
                                        <a href="{{url('admin/download/rfc/'.$leads[0]->id)}}" class="btn btn-primary"><i class="ri-download-2-line align-bottom me-1"></i>RFC</a>

                                        <a href="{{url('admin/download/delivery/'.$leads[0]->id)}}" class="btn btn-primary my-3"><i class="ri-download-2-line align-bottom me-1"></i>Deliverynote</a>
                                    </div>


                                </div>
                            </div>
                        </div>



                    </div>
                    <!-- <h3>Car Information</h3> -->


                </div>
            </div>


            <!-- <div class="container">
                    <div class="row">
                        <div class="col-lg-8"></div>
                        <div class="col-lg-4">
                            <td class="text-start">

                                <div class="mb-2">
                                    <input type="number" class="form-control bg-light border-0" id="ownedprice" onkeyup="calculation()" value="{{$inventory[0]->owned_price ?? ''}}" name="owned_price" placeholder="Owned Price" required />

                                </div>
                            </td>
                        </div>
                    </div>
                </div> -->

            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="invoice-table table table-borderless table-nowrap mb-0">
                        <thead class="align-middle">
                            <tr class="table-active">
                                <th scope="col" style="width: 50px;">#</th>
                                <th scope="col">
                                    Refurbishment Cost
                                </th>
                                <th scope="col" style="width: 120px;">
                                    <div class="d-flex currency-select input-light align-items-center">
                                        Amount

                                    </div>
                                </th>

                                <th scope="col" class="text-end" style="width: 105px;"></th>
                            </tr>
                        </thead>
                        <tbody id="newlink">
                            @if(count($inventory)> 0)
                            @php
                            $count = $inventory[0]->material;
                            @endphp




                            @endif()
                            @if(!empty($count) )
                            @php
                            $jsondecoededmaterial =json_decode($inventory[0]->material);
                            $jsondecoededrate =json_decode($inventory[0]->cost);
                            @endphp
                            @foreach($jsondecoededmaterial as $key=>$material)


                            <tr id="currentRow{{$key}}" class="product">
                                <th scope="row" class="product-id">{{$loop->iteration}}</th>
                                <td class="text-start">
                                    <div class="mb-2">
                                        <input type="text" name="material[]" class="form-control bg-light border-0" id="productName-1" value="{{$material}}" placeholder="Refurbishment Material" required />

                                    </div>
                                </td>
                                <input type="hidden" name="lead_id" value="{{$leads[0]->id ??''}}">

                                <td>
                                    <input type="number" class="form-control product-price bg-light border-0" id="productRate-1" name="quantity[]" onkeyup="calculation()" value="{{ $jsondecoededrate[$key]}}" placeholder="0000" required />

                                </td>


                                <td class="product-removal">
                                    <a href="javascript:void(0)" onclick="deleteRow('{{$key}}')" class="btn btn-success">Delete</a>
                                </td>
                            </tr>
                            @endforeach
                            @else
                            <tr id="1" class="product">
                                <th scope="row" class="product-id">1</th>
                                <td class="text-start">
                                    <div class="mb-2">
                                        <input type="text" name="material[]" class="form-control bg-light border-0" id="productName-1" placeholder="Refurbishment Material" required />

                                    </div>
                                </td>
                                <input type="hidden" name="lead_id" value="{{$leads[0]->id ??''}}">

                                <td>
                                    <input type="number" class="form-control product-price bg-light border-0" id="productRate-1" name="quantity[]" onkeyup="calculation()" placeholder="0000" required />

                                </td>


                                <td class="product-removal">
                                    <!-- <a href="javascript:void(0)" class="btn btn-success">Delete</a> -->
                                </td>
                            </tr>

                            @endif()
                            <div style="display:none;"><input type="number" id="showIdCount" value="1"></div>
                        </tbody>
                        <tr>
                            <td colspan="9">
                                <a href="javascript:void(0)" onclick="addNewRow()" id="add-item" class="btn btn-soft-secondary fw-medium"><i class="ri-add-fill me-1 align-bottom"></i> Add Item</a>
                            </td>
                        </tr>
                        @if(!empty($count) )
                        @endif()
                        <tr class="border-top border-top-dashed mt-2">
                            <td colspan="2"></td>
                            <td colspan="3" class="p-0">
                                <table class="table table-borderless table-sm table-nowrap align-middle mb-0">
                                    <tbody>
                                        <tr>
                                            <th scope="row">RFC Total</th>
                                            <td style="width:150px;">
                                                <input type="text" class="form-control bg-light border-0" id="rfc-subtotal" value="{{$inventory[0]->rfctotal ?? ''}}" name="rfctotal" placeholder="0000" readonly />
                                            </td>
                                        </tr>
                                        <tr>
                                            <th scope="row">Sub Total</th>
                                            <td style="width:150px;">
                                                <input type="text" class="form-control bg-light border-0" id="cart-subtotal" value="{{$inventory[0]->subtotal ?? ''}}" name="subtotal" placeholder="0000" readonly />
                                            </td>
                                        </tr>

                                        @php
                                        $color = 'white !important';
                                        $checkSoldCustomerExistence= DB::table('sold_car_customer_infos')->where('lead_id',$leads[0]->id)->first();
                                        @endphp
                                        <tr>
                                            <th scope="row">Sale Amount</th>
                                            <td style="width:150px;">
                                                <input type="text" class="form-control bg-light border-0" id="cart-subtotal" value="{{$checkSoldCustomerExistence->sellamount ?? ''}}" placeholder="0000" readonly />
                                            </td>
                                        </tr>


                                        @if(!empty($checkSoldCustomerExistence->sellamount ) && !empty( $inventory[0]->subtotal ))
                                        @php $revenue =$checkSoldCustomerExistence->sellamount
                                        - $inventory[0]->subtotal ; @endphp


                                        @else
                                        @php $revenue = 0; @endphp
                                        @endif()




                                        @if ($revenue < 0 ) @php $bgcolor="red !important" ; @endphp @else @php $bgcolor="green !important" ; @endphp @endif() <tr>
                                            <th scope="row">Total Revenue </th>
                                            <td style="width:150px;">
                                                <input type="text" style="background-color: {{$bgcolor}} ; color: {{$color}}" class="form-control bg-light border-0" id="cart-subtotal" value="{{ $revenue}}" placeholder="0000" readonly />
                                            </td>
                        </tr>



                        </tbody>
                    </table>
                    <!--end table-->
                    </td>
                    </tr>
                    </table>
                    <!--end table-->
                </div>
                <div class="d-flex justify-content-end py-3">

                    <input type="submit" class="btn btn-primary">
                </div>



            </div>
            </form>
            <h1 class="text-info text-center">SOLD CAR</h1>
            <hr>

            @if(!empty($checkSoldCustomerExistence))
            <div class="table-card p-4">
                <table class="table mb-0">
                    <tbody>
                        <tr>
                            <td class="fw-medium">Customer Name</td>
                            <td>{{$checkSoldCustomerExistence->customer_name ?? ''}}</td>
                        </tr>
                        <tr>
                            <td class="fw-medium">Phone</td>
                            <td>{{$checkSoldCustomerExistence->phone ?? ''}}</td>
                        </tr>
                        <tr>
                            <td class="fw-medium">Address</td>
                            <td>{{$checkSoldCustomerExistence->address ?? ''}}</td>
                        </tr>
                        <tr>
                            <td class="fw-medium">Payment Criteria</td>
                            <td>{{$checkSoldCustomerExistence->payement_description ?? ''}}</span></td>
                        </tr>
                        <tr>
                            <td class="fw-medium">Sell Date</td>
                            <td><span class="badge badge-soft-secondary">{{$checkSoldCustomerExistence->selldate ?? ''}}</span></td>
                        </tr>
                        <tr>
                            <td class="fw-medium">Sell Amount</td>
                            <td>{{$checkSoldCustomerExistence->sellamount ?? ''}}</td>
                        </tr>
                        <tr>
                            <td class="fw-medium">Document</td>
                            <td>
                                @if(!empty($checkSoldCustomerExistence) &&!empty($checkSoldCustomerExistence->adharcard) )
                                <a href="{{url('uploads/customerdocs/'.$checkSoldCustomerExistence->adharcard)}}" target="__blank" class="btn btn-success btn-sm">Adharcard </a>

                                @else
                                <span class="text-info">No Adharcard Uploaded</span>

                                @endif() |
                                @if(!empty($checkSoldCustomerExistence) &&!empty($checkSoldCustomerExistence->invoice) )
                                <a href="{{url('uploads/customerdocs/'.$checkSoldCustomerExistence->invoice)}}" target="__blank" class="btn btn-success btn-sm">Invoice </a>

                                @else
                                <span class="text-info">No invoice Uploaded</span>

                                @endif() |
                                @if(!empty($checkSoldCustomerExistence) &&!empty($checkSoldCustomerExistence->pancard) )
                                <a href="{{url('uploads/customerdocs/'.$checkSoldCustomerExistence->pancard)}}" target="__blank" class="btn btn-success btn-sm">Pancard </a>

                                @else
                                <span class="text-info">No Pancard Uploaded</span>

                                @endif()|
                                @if(!empty($checkSoldCustomerExistence) &&!empty($checkSoldCustomerExistence->rc) )
                                <a href="{{url('uploads/customerdocs/'.$checkSoldCustomerExistence->rc)}}" target="__blank" class="btn btn-success btn-sm">Rc </a>

                                @else
                                <span class="text-info">No Rc Uploaded</span>

                                @endif()
                            </td>



                        </tr>
                    </tbody>
                </table>
                <!--end table-->
            </div>

            <div>
                <form id="updataFormStatus" method="post" action="{{route('updaterctransferstatus')}}">

                    @csrf()
                    <div class="row p-3">
                        <div class="col-md-3">
                                <label>Select Rc Transfer Status</label>
                                <select class="form-control" required name="rc_transfer_status">
                                    <option value="0" @if(!empty($checkSoldCustomerExistence)) @if($checkSoldCustomerExistence->rc_transfer_status == 0) {{'selected'}}  @endif() @endif()>Not Transfered</option>
                                    <option value="1" @if(!empty($checkSoldCustomerExistence)) @if($checkSoldCustomerExistence->rc_transfer_status == 1) {{'selected'}}  @endif() @endif()> Transfered</option>

                                </select>
                        </div>

                            <div class="col-md-3">
                            <label>Select Rc Transfer Date</label>

                                <input type="date" class="form-control" name="transferdate" value="{{$checkSoldCustomerExistence->transferdate ?? ''}}" required>
                                <input type="hidden" value="{{$checkSoldCustomerExistence->lead_id ?? ''}}" name="lead_id"  class="form-control" required>
                            </div>




                        <div class="col-md-6 mt-4">
                            <button class="btn btn-primary btn-sm" type="submit">Update Status</button>

                        </div>
                    </div>

            </div>

            </form>
            @endif()
        </div>
    </div>

    <!--end col-->
</div>
<!--end row-->
<script src="https://code.jquery.com/jquery-3.6.3.js" integrity="sha256-nQLuAZGRRcILA+6dMBOvcRh5Pe310sBpanc6+QBmyVM=" crossorigin="anonymous"></script>
<script>
    function addNewRow() {
        // get the row count

        var rowcount = Number($('#showIdCount').val());
        $('#showIdCount').val(rowcount + 1);
        var counted = Number($('#showIdCount').val());

        var html = '<tr id="currentRow' + counted + '"> <th scope="row" class="product-id">' + counted + '</th><td class="text-start"><div class="mb-2"><input type="text" name="material[]" class="form-control bg-light border-0" id="productName-1" placeholder="Refurbishment Material" required />    </div></td><td>    <input type="number" class="form-control product-price bg-light border-0" id="productRate-1" name="quantity[]" onkeyup="calculation()" placeholder="000" required />    </td><td class="product-removal">    <a href="javascript:void(0)" class="btn btn-success" onclick="deleteRow(' + counted + ')">Delete</a></td></tr>';


        $('#newlink').append(html);
    }

    function deleteRow(countedRow) {
        $('#currentRow' + countedRow).html('');
        calculation();
    }

    calculation = () => {
        const $elements = $('input[name="quantity[]"]');
        let sum = Number($('#ownedprice').val()) ?? 0;
        let rfc = 0;
        for (let i = 0; i < $elements.length; i++) {
            var inp = $elements[i];
            sum += Number(inp.value);
            rfc += Number(inp.value);

        }
        $('#cart-subtotal').val(sum);
        $('#rfc-subtotal').val(rfc);

        // $('#total').html(sum);
    }
    $(document).on('submit', '#inventoryform', function(ev) {
        $('.error').html('');

        ev.preventDefault(); // Prevent browers default submit.
        var formData = new FormData(this);
        var error = false;
        _url = $(this).attr('action');
        let material = [];
        let quantity = [];

        $('#newlink [name^= "material"]').each(function() {
            if (jQuery(this).val() !== '') {

                material.push(jQuery(this).val());
            }
        });
        $('#newlink [name^= "quantity"]').each(function() {
            if (jQuery(this).val() !== '') {

                quantity.push(jQuery(this).val());
            }
        });

        // console.log(material);
        // console.log(quantity);
        formData.append('materialss', material);
        formData.append('quantityss', quantity);




        if (error == false) {
            $.ajax({
                url: _url,
                type: 'post',
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $(".hstackloader").html('<lord-icon src="https://cdn.lordicon.com/dpinvufc.json" trigger="loop" colors="primary:#4bb543,secondary:#4bb543" style="width:50px;"> </lord-icon>');
                    $(".hstack").css('display', 'none');
                    $(".error").text('');
                },
                success: function(result) {
                    if (result.code == 200) {
                        $(".hstackloader").html('');
                        swal(result.message, ' ', 'success');
                        setTimeout(function() {
                            window.location.href = window.location.href;
                        }, 2000);

                    } else {
                        $.each(result.message, function(prefix, val) {
                            $('#' + prefix + '_error').text(val[0]);
                        });
                    }


                },
                error: function(show) {
                    $(".hstack").css('display', 'flex');


                },
                complete: function() {
                    $(".hstack").css('display', 'flex');
                    $(".hstackloader").text('');
                },
            })
        }
    })
</script>


<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Sell Car</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="sellthiscar" method="post" action="{{url('admin/sellthiscar')}}">
                @csrf()

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="formFile" class="form-label">Customer name</label>
                            <input type="text" name="customer_name" required class="form-control" placeholder="Customer name" aria-label="First name">
                        </div>
                        <input type="hidden" name="lead_id" value="{{$leads[0]->id ?? ''}}">
                        <div class="col-md-6">
                            <label for="formFile" class="form-label">Phone No.</label>
                            <input type="text" name="phone" class="form-control" required placeholder="Phone No." aria-label="Last name">
                        </div>

                    </div>



                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label for="formFile" class="form-label">Permanent Address</label>
                            <input type="text" class="form-control" required name="address" placeholder="Permanent Address" aria-label="First name">
                        </div>
                        <div class="col-md-6">
                            <label for="formFile" class="form-label">Aadhar Card</label>
                            <input type="file" id="formFile" name="adharcard" accept="image/*" class="form-control" placeholder="Aadhar Card">
                        </div>
                        <div class="col-md-6">
                            <label for="formFile" class="form-label">Upload Rc</label>
                            <input type="file" id="formFile" name="rc" accept="image/*" class="form-control" placeholder="rc">
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label for="formFile" class="form-label">Pan Card</label>
                            <input type="file" id="formFile" name="pancard" accept="image/*" class="form-control" placeholder="PanCard">
                        </div>
                        <div class="col-md-6">
                            <label for="formFile" class="form-label">Invoice Upload</label>
                            <input type="file" id="formFile" name="invoice" accept="image/*" class="form-control" placeholder="Bill Upload">
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label for="formFile" class="form-label">Sell Date</label>
                            <input type="date" id="date" required name="selldate" class="form-control" placeholder="Sale Date">
                        </div>
                        <div class="col-md-6">
                            <label for="formFile" class="form-label">Sell Amount</label>
                            <input type="number" id="date" required name="sellamount" class="form-control" placeholder="sellamount">
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <label for="formFile" class="form-label">Payment Description</label>
                            <textarea type="text" required name="payement_description" class="form-control" placeholder="Payment Designation"></textarea>
                        </div>
                        <div class="col">

                        </div>
                    </div>


                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    $(document).on('submit', '#sellthiscar', function(ev) {
        $('.error').html('');

        ev.preventDefault(); // Prevent browers default submit.
        // alert("show");
        var formData = new FormData(this);

        _url = $(this).attr('action');


        $.ajax({
            url: _url,
            type: 'post',
            data: formData,
            cache: false,
            contentType: false,
            processData: false,

            success: function(result) {
                if (result.code == 200) {
                    swal(result.status, ' ', 'success');
                    setTimeout(function() {
                        window.location.href = window.location.href;
                    }, 2000);

                } else {
                    $.each(result.message, function(prefix, val) {
                        $('#' + prefix + '_error').text(val[0]);
                    });
                }


            },
            error: function(show) {
                $(".hstack").css('display', 'flex');


            },
            complete: function() {
                $(".hstack").css('display', 'flex');
                $(".hstackloader").text('');
            },
        })

    });
</script>



@include('admin.deactivate')

@endsection()
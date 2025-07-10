<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>RFC REPORT</title>
    <style>
        .mainsection {
            display: flex;
            flex-direction: column;

        }

        .innercontent1 {
            width: 40%;
            padding-left: 10px;
            border-right: 2px solid black;
        }

        .header {
            border: 1px solid black;
            display: flex;
            flex-direction: row;
            justify-content: space-between;
        }

        .content {
            border: 1px solid black;
            display: flex;
            flex-direction: row;
            padding-left: 10px;
        }



        .header .headerborder {
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }

        .header .headerborder h1 {
            border-left: 2px solid black;
            border-top: 2px solid black;
            border-right: 2px solid black;
            margin: 0px;
            padding: 0px 109px;
        }



        .innercontent {
            border-right: 2px solid black;
            width: 10%;
            padding-left: 10px;
        }

        .headeraddress p {
            margin: 5px;
        }

        .main {
            width: 100%;
            display: flex;
            flex-direction: row;
            justify-content: center;
        }

        .main h3 {
            border: 2px solid black;
            padding: 10px;
            justify-content: flex-start;
            align-items: flex-start;
            margin: 0px;
        }

        p {
            margin: 10px 0px;
            font-size: 12px;
            font-weight: 800;
        }

        table {
            border-collapse: collapse;
            font-weight: 800;
        }

        td {
            border: 1px solid black;
            padding: 0px 5px;
            font-weight: 800;
        }

        .table td {
            border: 0px solid black;
            font-weight: 800;
        }

        .bordleft {
            border-left: 1px solid black !important;
            border-top: 1px solid black !important;
        }

        .bordright {
            border-right: 1px solid black !important;
            border-top: 1px solid black !important;
        }

        .hr {
            border-bottom: 1px solid black;
            width: 70%;
            margin-left: 10%;
        }

        h2 {
            font-size: 18px;
        }
    </style>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
</head>

<body>
    <div class="container" style="width: 210mm; height: 297mm">
        <table style="width: 100%; ">
            <tr>
                <table class="table" style="width: 100%;">
                    <tr>
                        <td class="headerimg bordleft" style="width: 40%; padding-left: 10px">
                            <img src="{{asset('images/b_logo-min.png')}}" width="150">
                        </td>
                        <td style="width: 20%; border-top: 1px solid black; text-align: center">
                            <h2 style="margin: 0px;">{{$leads->unique_id ?? ''}}</h2>
                        </td>
                        <td class="headeraddress bordright" style="width: 40%; text-align: right">
                            <!-- <p style="font-size: 15px; font-weight: 900; font-family: sans-serif;"><b><i>Daikin Authorized Service Partner</i></b></p> -->
                            <p style="font-size: 16px; font-weight: 900; font-family: sans-serif;"><i>UNIFI CARS</i></p>
                            <p>Email: info@unificars.com</p>
                            <p>9911771977</p>
                        </td>
                    </tr>
                </table>
            </tr>
            <tr>
                <table style="width: 100%;">
                    <tr>

                        <td style="width: 12%">
                            <p style="margin-top: 40px;">Brand:</p>
                            <p>Model:</p>
                            <p>Ownership:</p>
                            <p>Kms Driven:</p>
                            <p>Owned Price :</p>
                        </td>
                        <td style="width: 38%">
                            <h4 style="margin: 2px;text-align:center">Car Details</h4>
                            <p>{{$leads->brand ?? '' }}</p>
                            <p>{{$leads->model ?? '' }}</p>
                            <p>{{$leads->ownership ?? $inspected_info->ownership ?? '' }}</p>
                            <p>{{$inspected_info->km_driven ?? $leads->km_driven}}</p>
                            <p>₹ {{$inventory->owned_price ?? ''}}</p>
                        </td>
                        <td style="width: 12%">
                            <p style="margin-top: 30px;">Name: </p>
                            <p>Phone: </p>
                            <p>Email: </p>
                            <p>Address: </p>
                        </td>
                        <td style="width: 38%">
                            <h4 style="margin: 2px;text-align:center">Buy Details</h4>
                            <p><b>{{$leads->cli_name ?? '' }}</b></p>
                            <p>+91-{{$leads->mobile ?? '' }}</p>
                            <p>{{$leads->email ?? '' }}</p>
                            <p>{{$leads->address ?? 'No address added' }}</p>
                        </td>
                    </tr>
                    <!-- <tr>
                    <td style="width: 12%">
                        
                        <p>Symptoms:</p>
                        <p>Remarks: </p>
                        <p></p>
                    </td>
                    <td style="width: 38%">
                        
                        <p>Installation Splt</p>
                        <p>INSTALLATION DONE BY AHAN</p>
                        <p></p>
                    </td>
                    <td style="width: 12%">
                        
                        <p>Contact: </p>
                        <p>Phone: </p>
                    </td>
                    <td style="width: 38%">
                        
                        <p>Rahul</p>
                        <p>+91-9971424742</p>
                    </td>
                </tr> -->
                </table>
            </tr>
            @if(!empty($sell))
            <tr>
                <table class="table" style="width: 100%; border: 1px solid black;">
                    <tr>
                        <td colspan="4" style="text-align:center">
                            <h4 style="margin: 2px;text-align:center">Sell Details</h4>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 15%;">
                            <div style="display: flex;">
                                <p>Name: </p>
                                </p>
                            </div>
                            <div style="display: flex;">
                                <p>Phone No:</p>
                                </p>
                            </div>
                        </td>
                        <td style="width: 35%;">
                            <div style="display: flex;">
                                <p class="hr">{{$sell->customer_name ?? ''}}</p>
                            </div>
                            <div style="display: flex;">
                                <p class="hr"> ₹ {{$sell->phone ?? ''}}</p>
                            </div>

                        </td>
                        <td style="width: 15%;">
                            <div style="display: flex;">
                                <p>Sell Amount.: </p>
                            </div>
                            <div style="display: flex;">
                                <p>Address: </p>
                            </div>
                        </td>
                        <td style="width: 35%;">
                            <div style="display: flex;">
                                <p class="hr"> ₹ {{$sell->sellamount ?? ''}}</p>
                            </div>
                            <div style="display: flex;">
                                <p class="hr"> {{$sell->address ?? ''}}</p>
                            </div>
                        </td>
                    </tr>
                </table>
            </tr>

            @endif()

            <tr>
                <table class="table" style="width: 100%; border: 1px solid black;">
                    <tr>
                        <td style="width: 50%; padding:0px 15px 0px 15px;;">
                            <table class="table" style="width: 100%; border: 1px solid black; margin-top:10px">
                                <!-- <h2>RFC</h2>     -->
                                <tr>
                                    <td style="text-align:center"><b>Refurbishment Cost</b></td>
                                </tr>
                            </table>
                            <table class="table" style="width: 100%; margin:5px 0px; border: 1px solid black;">
                                <tr>
                                    <td style="border: 1px solid black; width: 30%;"><b>S. No.</b></td>
                                    <td style="border: 1px solid black"><b>Refurbishment Material</b></td>
                                    <td style="border: 1px solid black"><b>Amount</b></td>
                                </tr>

                                @if(!empty($inventory))

                                @php 
                                $jsondecoededmaterial =json_decode($inventory->material);
                                $jsondecoededrate =json_decode($inventory->cost);
                                @endphp
                                @foreach($jsondecoededmaterial as $key=>$material)




                                <tr>
                                    <td style="border: 1px solid black;font-size: 12px; width: 30%;">{{$loop->iteration}}</td>
                                    <td style="border: 1px solid black">{{$material}}</td>
                                    <td style="border: 1px solid black">₹ {{ $jsondecoededrate[$key]}}</td>
                                </tr>


                                @endforeach()
                                @endif()


                                

                            </table>
                            @if(!empty($sell->sellamount ) && !empty( $inventory->subtotal ))
                                        @php $revenue =$sell->sellamount
                                        - $inventory->subtotal ; @endphp


                                        @else
                                        @php $revenue = 0; @endphp
                                        @endif()

                            <table width="100%">
                                <td style="width: 70%;"></td>
                                <td style="width: 19%;">
                                    <h4 style="margin-top: 12px; margin-bottom: 0px;">Buy Details</h4>
                                    <p>RFC Total: </p>
                                    <p>SUB Total: </p>
                                    <p>Sale Amount: </p>
                                    <p>Total Revenue: </p>
                                </td>
                                <td style="width: 38%">
                                    <p style="margin-top: 40px;">₹ {{$inventory->rfctotal ?? 0}} <b></b></p>
                                    <p>₹ {{$inventory->subtotal ?? 0}}</p>
                                    <p>₹  {{$sell->sellamount ?? 0}}</p>
                                    <p>₹  {{$revenue ?? 0}}</p>
                                </td>
                            </table>

                        </td>

                    </tr>
                </table>
            </tr>

            <tr>
                <table class="table" style="width: 100%; border: 1px solid black;">
                    <tr>
                        <td style="text-align:center">
                            <p>For any Queries, Please call at our Helpline no. 9911771977</p>
                        </td>
                    </tr>
                </table>
            </tr>
        </table>


        <div class="row">
            <div class="col-md-12" style="text-align:center">
                <a href="#" class="printMe">Print</a>
            </div>
        </div>


    </div>
</body>

<script>
    $('.printMe').click(function() {
        window.print();
    });
</script>


</html>
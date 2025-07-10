<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Deliverynote</title>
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
            font-family: Arial, sans-serif;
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

        .container {
            background-image: url("{{asset('images/image.png')}}")  !important;
            background-position: center;
            background-repeat: no-repeat;
        }

       


        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                /*Chrome, Safari */
                color-adjust: exact !important;
                /*Firefox*/
            }
        }
    </style>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>

</head>

<body>
    <div class="container" style="width: 210mm; height: 297mm;">
        <table style="width: 100%; ">
            <tr>
                <table class="table" style="width: 100%;">
                    <tr>
                        <div>
                            <img src="{{asset('images/letterheader2.jpg')}}" width="100%" height="120px">
                        </div>
                    </tr>
                </table>
            </tr>

            <div class="deliverycontent">
                <h1 style="text-align:center; font-size:18px;font-family: Arial, sans-serif;">CAR UNDERTAKING DELIVERY NOTE</h1>
                <div class="deliverycontentpara" style="padding:0 4rem;">
                    <p style="margin-top:3rem; line-height:1.8; font-weight:500;">I <b> UNIFI CARS </b>S/O <b> Shri NA </b> with Address <b> Building No.1A, Top Floor, DLF, Moti Nagar, New Delhi- 110015 </b> Have this day <b> {{$data['renderdate']}} </b> taken delivery of Car  <b>{{$data['make']}} </b>, Model  <b>{{$data['model']}} </b>, Color  <b>{{$data['color']}} </b>  bearing  <b>{{$data['reg_no']}} </b> driven  <b>{{$data['km_driven']}}</b> from <b> {{$data['seller_name']}}</b>. {{$data['soneof']}}  <b> {{$data['parent_name']}}</b> with address <b>{{$data['seller_address']}} </b>as registered Owner of Vehicle.
                    </p>
                    <br>
                    <p style="line-height:1.8; font-weight:500;">I Confirm to be in possession of DOCUMENTS: - ORIGINAL RC, BANK NOC, OWNER ID AND ADDRESS PROOF AS PER
                        RC, SIGNED RTO TRANSFER FORMS from the Owner of vehicle. I Also acknowledge that Car Original Keys {{$data['keys']}} are handed over to me.
                    </p>
                    <br>
                    <p style="line-height:1.8; font-weight:500;">From  {{$data['delivery_date']}} Unifi Cars is completely responsible for any Offences or Fines or disputes or Traffic Challan, Maintenance, Insurance of the Vehicle.</p>
                    <br>
                    <p style="line-height:1.8; font-weight:500;">I undertake to ensure that the Transfer Forms will be submitted in RTO in less than 120-180 Days and Acknowledgement receipt of same will be provided to the First Owner of vehicle for his records. Also –when the Transfer RC will be received – the copy of same will also be handed over to buyer.</p>
                    <br>
                    <p style="line-height:1.8; font-weight:500;">In case of Scrap Cars, Chassis Plate and Scrap Letter/ Affidavit will be provide to seller in 15 Days.</p>
                </div>

            </div>

            <!-- end -->

            <!-- start -->

            <div class="deliveryclient" style="padding:0.5rem 2.3rem;">
                <h2 style="padding:0 1.5rem;">Below are details of Car</h2>

                <ol>
                    <li>Make & Model : <span style="text-decoration:underline;">  {{$data['make']}}-  {{$data['model']}}</span> </li>
                    <li>Registration Number : <span style="text-decoration:underline;">  {{$data['reg_no']}}</span> </li>
                    <li>Chassis Number: <span style="text-decoration:underline;">  {{$data['chasis_number']}} </span> </li>
                    <li>Kms Driven : <span style="text-decoration:underline;">  {{$data['km_driven']}}</span> </li>
                </ol>
            </div>

            <div class="signsec" style="display:flex; flex-flow:row; justify-content:space-between; 
     align-items:flex-end; padding:0 3.3rem;">
                <div class="date">
                    <p><strong>Date and Time: </strong> {{$data['renderdate']}} / IST 19:00</p>
                </div>
                <div class="sign">
                    <img src="{{asset('images/signunifi2.png')}}" alt="" width="200px">
                </div>
            </div>

            <tr>
                <table class="table" style="width: 100%;">
                    <tr>
                        <!-- <td class="headerimg bordleft" style="width: 40%; padding-left: 10px">
                                                <img src="{{asset('images/b_logo-min.png')}}" width="150">
                                            </td>
                    <td style="width: 20%; border-top: 1px solid black; text-align: center">
                        <h2 style="margin: 0px;">test-11899</h2>
                    </td>
                    <td class="headeraddress bordright" style="width: 40%; text-align: right">
                        <p style="font-size: 16px; font-weight: 900; font-family: sans-serif;"><i>UNIFI CARS</i></p>
                        <p>Email: info@unificars.com</p>
                        <p>9911771977</p>
                    </td> -->
                        <div>
                            <img src="{{asset('images/letterfooter2.jpg')}}" width="100%">
                        </div>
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
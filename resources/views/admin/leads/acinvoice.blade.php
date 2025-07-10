<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grid</title>
    <style>
        .mainsection {
            display: flex;
            flex-direction: column;

        }

        .innercontent1 {
            width: 40%;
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
            text-align: center;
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
        }

        .headeraddress p {
            margin: 5px;
        }
        .main{
            width: 100%;
            display: flex;
            flex-direction: row;
            justify-content: center;
        }
        .main h3{
            border: 2px solid black;
            padding: 10px;
            justify-content:flex-start ;
            align-items:flex-start ;
            margin: 0px;
        }
    </style>
</head>

<body>
    <section>
        <div class="mainsection">
            <div class="header">
                <div class="headerimg">
                    <img src="https://unificars.com/front/img/logo/b_logo.png" width="150">
                </div>
                <div class="headerborder">
                    <h1>sasa</h1>

                </div>
                <div class="headeraddress">
                    <p>Voltas Authorized Service Partner</p>
                    <p>DURGA AIR CONDITIONER</p>
                    <p>8448417336,9953111105</p>


                </div>
            </div>
        </div>
        <div class="content">
            <div class="innercontent">
                <h3>Name</h3>
                <h3>Name</h3>
                <h3>Name</h3>
                <h3>Name</h3>

            </div>
            <div class="innercontent1">
                <h3>Vardhaman Electronics</h3>
                <h3>KH No 53 / 33, 34 Ground
                    Floor,Village Nangli
                    Poona, </h3>
                <h3>110036</h3>
                <h3>110036</h3>

            </div>
            <div class="innercontent">
                <h3>Name</h3>
                <h3>Name</h3>
                <h3>Name</h3>

            </div>
            <div class="innercontent1">
                <h3>Vardhaman Electronics</h3>
                <h3>KH No 53 / 33, 34 Ground
                    Floor,Village Nangli
                    Poona, </h3>
                <h3>110036</h3>

            </div>



        </div>
        <div class="content">
            <div class="innercontent">
                <h3>Name</h3>
                <h3>Name</h3>


            </div>
            <div class="innercontent1">
                <h3>Vardhaman Electronics</h3>
                <h3>KH No 53 / 33, 34 Ground
                    Floor,Village Nangli
                    Poona, </h3>


            </div>
            <div class="innercontent">
                <h3>Name</h3>
                <h3>Name</h3>

            </div>
            <div class="innercontent1">
                <h3>Vardhaman Electronics</h3>
                <h3>KH No 53 / 33, 34 Ground
                    Floor,Village Nangli
                    Poona, </h3>

            </div>



        </div>
        <div class="content">
            <div class="main">
                <h3>Technical Details</h3>

            </div>
          



        </div>
    </section>

</body>

</html>
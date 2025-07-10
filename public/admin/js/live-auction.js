function TimeStamp(keys ,STARTTIME, ENDTIME) {
    var countDownDate = new Date(STARTTIME).getTime();
    // Update the count down every 1 second
    var x = setInterval(function() {

        // Get today's date and time
        var now = new Date().getTime();

        // Find the distance between now and the count down date
        var distance = countDownDate - now;
        // console.log(distance);

        // Time calculations for days, hours, minutes and seconds
        var days = Math.floor(distance / (1000 * 60 * 60 * 24));
        var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        var seconds = Math.floor((distance % (1000 * 60)) / 1000);

        // Display the result in the element with id="demo"
        $('#showdays'+keys).html(days + " d");
        $('#showhours'+keys).html(hours + " h");
        $('#showminutes'+keys).html(minutes + " m");
        $('#showseconds'+keys).html(seconds + " s");


        // If the count down is finished, write some text
        if (distance < 0) {
            clearInterval(x);
            $('#changestatus'+keys).html('<b>Auction Started<b>');
            var auctionstarted = new Date(ENDTIME).getTime();
            // Update the count down every 1 second

            var y = setInterval(function() {
                // Get today's date and time
                var endtime = new Date().getTime();
                // Find the distance between now and the count down date
                var started = auctionstarted - endtime;
                // console.log(started);

                // Time calculations for days, hours, minutes and seconds
                var dayss = Math.floor(started / (1000 * 60 * 60 * 24));
                var hourss = Math.floor((started % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                var minutess = Math.floor((started % (1000 * 60 * 60)) / (1000 * 60));
                var secondss = Math.floor((started % (1000 * 60)) / 1000);

                // Display the result in the element with id="demo"
                $('#showdays'+keys).html(dayss + " d");
                $('#showhours'+keys).html(hourss + " h");
                $('#showminutes'+keys).html(minutess + " m");
                $('#showseconds'+keys).html(secondss + " s");

                // If the count down is finished, write some text
                if (started < 0) {
                    $('#changestatus'+keys).html('<b>Auction Expired</b>');
                    $('.showstatus'+keys).html("<h3 style='color:red;'>Auction Stop</h3>");
                    clearInterval(y);
                }
            }, 1000);



        }
    }, 1000);

}
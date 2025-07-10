import Echo from 'laravel-echo';
window.Echo = new Echo({
    broadcaster: 'pusher',
    key: process.env.MIX_PUSHER_APP_KEY,
    cluster: process.env.MIX_PUSHER_APP_CLUSTER,
    encrypted: true,
});
window.Echo.channel('auctions')
    .listen('.App\\Events\\LatestAuctionBid', (bid) => {
        // Display the bid data in an alert

        // You can also log it to the console for debugging purposes
        console.log(window.json);
        // You can also log it to the console for debugging purposes

        // Further handling of the bid data
        // For example, updating the UI to display the latest bid
    });      
    
    

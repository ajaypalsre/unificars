<p><strong>All Auction: </strong>{{ $allauction ?? 0 }}</p>
<p><strong>Total Bids: </strong>{{ $totalbids ?? 0 }}</p>

<table border="1" style="border-collapse: collapse; width: 100%;">
    <thead>
        <tr>
            <th>Brand</th>
            <th>Model</th>
            <th>Auction ID</th>
            <th>UNC</th>
            <th>Created At</th>
            <th>Total Bids</th>
            <th>Max Bid Amount</th> <!-- Added column for max bid amount -->
            <th>TP</th> <!-- Added column for max bid amount -->
        </tr>
    </thead>
    <tbody>
        @foreach($results as $listing)
            <tr>
                <td>{{ $listing->brand ?? '' }}</td>
                <td>{{ $listing->model ?? '' }}</td>
                <td>{{ $listing->auction_id ?? '' }}</td>
                <td>{{ $listing->unique_id ?? '' }}</td>
                <td>{{ date('d-m-Y h:i:s', strtotime($listing->created_at)) }}</td>
                <td>{{ $listing->total_bids ?? 0 }}</td>
                <td>{{ $listing->max_bid_amount ?? 0 }}</td> <!-- Display max bid amount -->
                <td>{{ $listing->fmv_amount ?? 0 }}</td>
            </tr>
        @endforeach
    </tbody>
</table>


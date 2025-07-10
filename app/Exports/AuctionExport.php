<?php 


namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class AuctionExport implements FromView
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function view(): View
    {
        return view('exports.auctions', [
            'results' => $this->data['results'],
            'allauction' => $this->data['allauction'],
            'totalbids' => $this->data['totalbids']
        ]);
    }

}


?>
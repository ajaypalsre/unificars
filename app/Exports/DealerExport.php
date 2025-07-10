<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;

class DealerExport implements FromCollection, WithHeadings, WithColumnWidths
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20,
            'B' => 20,
            'C' => 20,
            'D' => 20,
            'E' => 20,
            'F' => 20,
        ];
    }

    public function headings(): array
    {
        return [
            'Sno',
            'Dealership Name',
            'Dealer Of',
            'Last bid Date',
            'Last Bid in Days',
            'Contact info',
        ];
    }

    public function collection()
    {
        $request = $this->request;

        $dealers = DB::table('delears')
            ->leftJoin('bid_amounts', function ($join) use ($request) {
                $join->on('delears.id', '=', 'bid_amounts.dealer_id')
                    ->where('bid_amounts.auction_id', '=', $request);
            })
            ->whereNull('bid_amounts.auction_id')
            ->where('delears.is_active', 1)
            ->where('delears.status', 1)
            ->select('delears.*')
            ->get();

        return $dealers->map(function ($biddealer, $key) {
            $userof = DB::table('assigndelear')
                ->join('users', 'users.id', 'assigndelear.assigned_id')
                ->where('delear_id', $biddealer->id)
                ->select('users.name', 'users.role')
                ->first();

            $lastbid = DB::table('bid_amounts')
                ->where('dealer_id', $biddealer->id)
                ->orderBy('id', 'desc')
                ->first();

            $lastBidTime = !empty($lastbid) ? date('Y-m-d h:i:s a', strtotime($lastbid->bidtime)) : 'Not Place any bid yet!';
            $daysDiff = 0;
            $contact = $biddealer->contact ?? '';

            if (!empty($lastbid)) {
                $timestampGiven = strtotime($lastbid->bidtime);
                $currentTimestamp = time();
                $timeDiff = $currentTimestamp - $timestampGiven;
                $daysDiff = floor($timeDiff / (60 * 60 * 24)) .' days';
            } 

            return [
                ++$key,
                $biddealer->name ?? '',
                !empty($userof) ? "$userof->name / $userof->role" : 'Not Assign Yet',
                $lastBidTime,
                $daysDiff,
                $contact,
            ];
        });
    }
}

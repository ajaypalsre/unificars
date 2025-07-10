<?php

namespace App\Exports;

use App\Models\Lead;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;

class LeadExport implements FromCollection,WithHeadings,WithColumnWidths
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function columnWidths(): array
    {
        return [
            'A' => 20,
            'B' => 20,            
            'C' => 20,            
            'D' => 20,            
            'E' => 20,            
            'F' => 70,            
        ];
    }
    public function headings(): array
    {
        return [
            'lead code',
            'Customer Name',
            'Request For',
            'Lead Generated',
            'Lead Status',
            'Lead Reamark',
            
        ];
    }

    public function __construct($request)
    {
        $this->request = $request;
    }
    public function collection()
    {
         $request = $this->request;

        return Lead::getExport( $request);
    }

    
}

<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AssignLeadToCJ;
use App\Models\User;
use App\Models\Lead;
use App\Models\InspectDetail;
use Illuminate\Support\Facades\DB;
// use Barryvdh\DomPDF\PDF;
// use Barryvdh\DomPDF\Facade as PDF;
// use PDF;
use Barryvdh\DomPDF\Facade\Pdf;




class PdfController extends Controller
{
    public  function download(Request $request)
    {
        $assignleads = AssignLeadToCJ::where('lead_id', $request->id)->get();
        $data['inspector'] = User::where('id', $assignleads[0]->cj_id ?? 0)->get();
        $leads = Lead::where('id', $request->id)->get();
        $data['report'] = InspectDetail::where('lead_id', $request->id)->get();
        $data['staff'] =  DB::table('supervisions')
            ->leftJoin('users', 'users.id', '=', 'supervisions.subordinate_id')
            ->where('supervisions.supervisor_id', getlogindetail('id'))
            ->where('users.role', 'Price Discovery')
            ->get();
          $data['cars'] = $leads ;
          
         
        //   return    base64_encode(file_get_contents(asset('uploads/inpectedImages/'.$mainimage[0]->image)));

            // return base64_encode(file_get_contents('http://127.0.0.1:8000/admin/images/Taca-logo.png'));
        // return $logo = base64_encode(file_get_contents('http://127.0.0.1:3000/admin/images/Taca-logo.png'));
        // first get the unique id 
        

         $pdf = Pdf::loadView('admin.inspection.pdf-report', $data);
        return $pdf->download($leads[0]->unique_id.'.pdf');


        return view('admin.inspection.pdf-report', $data);
        // return $pdf->download('disney.pdf');
    }
    
}

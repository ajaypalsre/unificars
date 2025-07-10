<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\InspectDetail;
use App\Models\Lead;
use App\Models\vahanVerify;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;



class PrRequestController extends Controller
{
    public function qcprrequest(Request $request)
    {
        if (getlogindetail('role') == 'Retail Associate') {
            $data['request'] = DB::table('pr_docs')->join('leads', 'leads.id', 'pr_docs.lead_id')->select('leads.*', 'pr_docs.id as PRID', 'pr_docs.qc_approval')->where('pr_docs.add_by', getlogindetail('id'))->where('leads.branch_id', getlogindetail('branch_id'))->paginate(20);
        } else {
            $data['request'] = DB::table('pr_docs')->join('leads', 'leads.id', 'pr_docs.lead_id')->select('leads.*', 'pr_docs.id as PRID', 'pr_docs.qc_approval')->where('leads.branch_id', getlogindetail('branch_id'))->paginate(20);
        }
        return  view('admin.pr.qclist', $data);
    }
    public function qcapproval(Request $request)
    {
        $data['request'] = $code =  DB::table('pr_docs')->where('id', $request->pr_id)->first();
        $data['lead'] =  Lead::where('id', $code->lead_id)->first();

        $data['pdrfc'] = $checkVahanRecord = vahanVerify::where('lead_id', $code->lead_id)->select('id', 'details', 'pd_tcp')->first();
        $data['cjdata'] = InspectDetail::where('lead_id', $code->lead_id)->first();


        if (!empty($checkVahanRecord)) {
            $data['checkVahanRecord'] = $checkVahanRecord;
        }
        return  view('admin.pr.pr', $data);
    }
    public function qcacceptence(Request $request)
    {

        if (getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin') {
            $data['approvaldate'] =  DB::table('pr_docs')->where('id', $request->prid)->update(['admin_approval' => $request->post('admin_approval'), 'admin_approval_date' => now(), 'admin_reason' => $request->post('admin_reason') ?? '' ,'pr_date'=>$request->post('prdate'),'description'=>$request->post('description')]);

            // update the lead status

            if ($request->hasFile('utr')) {
                $allowedfileExtension = ['pdf', 'jpg', 'png', 'docx'];
                //  return $files = $request->file('utr[]');
                 foreach($request->file('utr') as $file)
                 {
                     $name = time().rand(1,50).'.'.$file->extension();
                     $file->move(public_path('files'), $name);  
                     DB::table('pr_images')->insert([
                        'pr_id' => $request->prid,
                        'image' => $name,
                        'created_at' => now(),
                    ]);
                 }

               
            }




            Lead::where('id', $request->post('lead_id'))->update(['status' => 'Precured']);
        } else {

            $data['approvaldate'] =  DB::table('pr_docs')->where('id', $request->prid)->update(['qc_approval' => $request->post('acceptence'), 'qc_approval_date' => now(), 'reason' => $request->post('reason') ?? '']);
        }


        if (getlogindetail('role') == 'admin' ||getlogindetail('role') == 'subadmin') {

            if ($request->post('admin_approval') == 1) {
                 $message = ['success' => 'Approved'];
            } else {
                $message = ['error' => 'Rejected'];
            }
        } else {
            if ($request->post('acceptence') == 1) {
                $message = ['success' => 'Approved'];
            } else {
                $message = ['error' => 'Rejected'];
            }
        }

    

        return back()->with('message', $message);
    }
}

<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\BuyLead;
use Maatwebsite\Excel\Facades\Excel;



class AdvertisementController extends Controller
{
    public function buy(Request $request){
        if (getlogindetail('role') == 'Drm') {
            $data['buyadd'] = DB::table('customerrequestshistory')->join('leads','leads.id','customerrequestshistory.lead_id')->select('customerrequestshistory.*','leads.brand','leads.model','leads.unique_id')->where('assign_to', getlogindetail('id'))->orderby('id','desc')->get();
        }else{
            $data['buyadd'] = DB::table('customerrequestshistory')->join('leads','leads.id','customerrequestshistory.lead_id')->select('customerrequestshistory.*','leads.brand','leads.model','leads.unique_id')->orderby('id','desc')->get();
        }
    
        $data['customerexc'] = DB::table("users")->where('role', '=', 'Drm')->where('is_active', '=', '1')->get();
        // $data['buyadd'] = DB::table('buycaradvertisement')->orderby('created_at','desc')->get();
        return view('admin.advertisement.buy',$data);
    }
    public function blogenquiries(Request $request){
         $data['blogsenquiry'] = DB::table('blogsenquiry')->orderby('id','desc')->get();
        // $data['buyadd'] = DB::table('buycaradvertisement')->orderby('created_at','desc')->get();
       return view('admin.advertisement.blogs',$data);
   }
    public function reportdownload(Request $request){
          $data['reportdownload'] = DB::table('customerrequest')->join('leads','leads.id','customerrequest.lead_id')->select('customerrequest.*','leads.brand','leads.model','leads.unique_id')->orderby('customerrequest.id','desc')->get();
        // $data['buyadd'] = DB::table('buycaradvertisement')->orderby('created_at','desc')->get();
       return view('admin.advertisement.report',$data);
   }

   public function ContactUs(Request $request){
     $data['enqury'] = DB::table('contactus')->orderby('id','desc')->get();

    return view('admin.advertisement.enquiries',$data);

   }

   public function edit($id)
    {
        // $data['dealer'] = Delear::where('id', $id)->get();
        if (getlogindetail('role') == 'Drm') {
            $data['buyedit'] = DB::table('customerrequestshistory')->join('leads','leads.id','customerrequestshistory.lead_id')->select('customerrequestshistory.*','leads.brand','leads.model','leads.unique_id')->where('assign_to', getlogindetail('id'))->where('customerrequestshistory.id',$id)->orderby('id','desc')->first();
        }else{
            $data['buyedit'] = DB::table('customerrequestshistory')->join('leads','leads.id','customerrequestshistory.lead_id')->select('customerrequestshistory.*','leads.brand','leads.model','leads.unique_id')->where('customerrequestshistory.id',$id)->orderby('id','desc')->first();
        }
        return view('admin.advertisement.edit', $data);
    }

    public function update(Request $request)
    {
        // $data['dealer'] = Delear::where('id', $id)->get();
        $data['name'] = $request->post('name');
        $data['email'] = $request->post('email');
        $data['phone'] = $request->post('phone');

        if (getlogindetail('role') == 'Drm') {
            $response = DB::table('customerrequestshistory')->where('assign_to', getlogindetail('id'))->where('id',$request->post('editid'))->orderby('id','desc')->update($data);
        }else{
            $response= DB::table('customerrequestshistory')->where('id',$request->post('editid'))->update($data);
        }

        if ($response) {
            return response()->json(['code' => 200, 'message' =>  'Enquiries updated successfully']);
        } else {
            return response()->json(['code' => 500, 'message' =>  'An error occurred while updating the Dealer'], 500);
        }
    }
   public function exportexcel()
    {
        $arr = array();
        $export_list = DB::table('customerrequestshistory')->join('leads','leads.id','customerrequestshistory.lead_id')->select('customerrequestshistory.*','leads.brand','leads.model','leads.unique_id')->orderby('id','desc')->get();
        
        array_push($arr, array(
            'S.no.',
            'Lead UNC',
            'Name',
            'Phone',
            'Email',
            'Brand',
            'Model',
            'Created At',
        ));

        if (!empty($export_list)) {
            foreach ($export_list as $key => $value) {
                
                // print_r($title);exit;
                
                array_push($arr, array(
                    'S.no.' => $key + 1,
                    'Lead UNC' => $value->unique_id ?? '',
                    'Name' => $value->name ?? '',
                    'Phone' => $value->phone ?? '',
                    'Email' => $value->email ?? '',
                    'Brand' => $value->brand ?? '',
                    'Model' => $value->model ?? '',
                    'Created At' => $value->created_at ?? ''
                ));
            }
        }

        return Excel::download(new BuyLead($arr), 'buyleads.xlsx');
    }

    public function assigntodrm(Request $request)
    {
        if (!empty($request->assignid)) {
            $data['assign_to'] = $request->assignid;
            $data['assign_by'] = getlogindetail('id') ?? '';
            $query = DB::table("customerrequestshistory")->where('id', $request->listid)->update($data);

            if ($query) {
                return response()->json(['code' => 200, 'message' => 'Assigning successfully']);
            } else {
                return response()->json(['code' => 400, 'message' => 'Something went wrong']);
            }
        } else {
            return response()->json(['code' => 400, 'message' => 'Something went wrong']);
        }
    }
    public function assigntoca(Request $request)
    {
        $data['lead_id'] = $request->listid;
        $data['ca_id'] = $request->assignid;
        $data['assigned_by'] = getlogindetail('id') ?? '';
        $data['status'] = 'pending';

        $checkid = DB::table('assign_lead_to_ca')->where('lead_id', $request->listid)->first();
        if (empty($checkid)) {
            $data['created_at'] = now();

            $query = DB::table('assign_lead_to_ca')->insert($data);
            if ($query) {
                return response()->json(['code' => '200', 'message' => 'Assigned Successfully ']);
            } else {
                return response()->json(['code' => '400', 'message' => 'Something went wrong']);
            }
        } else {
            $data['updated_at'] = now();

            $query = DB::table('assign_lead_to_ca')->where('lead_id', $request->listid)->update($data);
            if ($query) {
                return response()->json(['code' => '200', 'message' => 'Assigned Successfully ']);
            } else {
                return response()->json(['code' => '400', 'message' => 'Something went wrong']);
            }
        }
    }

    public function assignto_fbca(Request $request)
    {
        $data['lead_id'] = $request->listid;
        $data['ca_id'] = $request->assignid;
        $data['assigned_by'] = getlogindetail('id') ?? '';
        $data['status'] = 'pending';

        $checkid = DB::table('assign_lead_to_fbca')->where('lead_id', $request->listid)->first();
        if (empty($checkid)) {
            $data['created_at'] = now();

            $query = DB::table('assign_lead_to_fbca')->insert($data);
            if ($query) {
                return response()->json(['code' => '200', 'message' => 'Assigned Successfully ']);
            } else {
                return response()->json(['code' => '400', 'message' => 'Something went wrong']);
            }
        } else {
            $data['updated_at'] = now();

            $query = DB::table('assign_lead_to_fbca')->where('lead_id', $request->listid)->update($data);
            if ($query) {
                return response()->json(['code' => '200', 'message' => 'Assigned Successfully ']);
            } else {
                return response()->json(['code' => '400', 'message' => 'Something went wrong']);
            }
        }
    }
}

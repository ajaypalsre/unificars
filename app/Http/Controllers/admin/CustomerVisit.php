<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CustomerVisit extends Controller
{


    public function create()
    {
        return view('admin.customer-visit.add');
    }
    public function index()
    {
        if(getlogindetail('role') =='admin'){
            $data['vistis']=DB::table('customervisits')->join('users','users.id','customervisits.add_by')->where('users.branch_id',getlogindetail('branch_id'))->select('customervisits.*','users.name')->paginate(35);

        }else{
            $data['vistis']=DB::table('customervisits')->join('users','users.id','customervisits.add_by')->where('add_by',getlogindetail('id'))->where('users.branch_id',getlogindetail('branch_id'))->select('customervisits.*','users.name')->paginate(35);

        }
        return view('admin.customer-visit.list',$data);
    }
    public function store(Request $request)
    {


        $validate = Validator::make($request->all(), [
            'customer_name' => 'required',
            'requirment' => 'required',
            'customer_mobile' => 'required|numeric|digits:10|unique:customervisits',
            'car_name' => 'required',
        ],[
            'customer_mobile.required'=>'Customer mobile has already be taken or  visited  for another PA'
        ]);
        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {
            // 


            $getlastid  =  DB::table('customervisits')->orderBy('id', 'desc')->select('id', 'unique_id')->first();
            if (!empty($getlastid->unique_id)) {
                $unique_id = str_replace("UNCV-", "", $getlastid->unique_id);
                $data['unique_id'] = "UNCV-" . ($unique_id + 1);
            } else {
                $data['unique_id'] = "UNCV-100";
            }
            $data['customer_name'] = $request->post('customer_name');
            $data['address'] = $request->post('address') ?? '';
            $data['requirement'] = $request->post('requirment');
            $data['customer_mobile'] = $request->post('customer_mobile');
            $data['car_name'] = $request->post('car_name');
            $data['source'] = $request->post('source');

            $data['add_by'] = getlogindetail('id');
            $data['created_at'] = date('Y-m-d h:i:s');
            $data['final_status'] = $request->post('final_status');

            if ($request->has("photo")) {
                $file = $request->file('photo');
    
                $banknoc = $data['photo'] = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('uploads/customervisits'), $banknoc);
            }
    

             $insert =  DB::table('customervisits')->insertGetId($data);

            if ($request->has('feedback')) {
               DB::table('customervisitfollowups')->insert(

                    ['visitor_id' => $insert, 'followup' => $request->post('feedback'), 'status' => $request->status ,'created_at'=> date('Y-m-d h:i:s')]
                );
            }

            if ($insert) {
                return response()->json(['code' => '200', 'message' => 'Customer Visit Added Successfully']);
            }
        }
    }


    public   function edit(Request $request){

        if(getlogindetail('role')=='admin' ||getlogindetail('role')=='Senior Manager'){
            $data['customer'] =DB::table('customervisits')->where('id',$request->id)
            ->first();  
        }else{
            $data['customer'] =DB::table('customervisits')->where('add_by',getlogindetail('id'))->where('id',$request->id)
            ->first();

        }
        $data['lastfollowups'] =DB::table('customervisitfollowups')->where('visitor_id',$request->id)->orderby('id','desc')->first();

        $data['followups'] = DB::table('customervisitfollowups')->where('visitor_id',$request->id)->orderby('id','desc')->get();
        return view('admin.customer-visit.edit',$data);

    }
    public   function update(Request $request){
        
        $data['customer_name'] = $request->post('customer_name');
        $data['address'] = $request->post('address');
        $data['requirement'] = $request->post('requirment');
        $data['customer_mobile'] = $request->post('mobile');
        $data['car_name'] = $request->post('car_name');
        $data['add_by'] = getlogindetail('id');
        $data['updated_at'] = date('Y-m-d h:i:s');
        $data['source'] = $request->post('source');

        if ($request->has("photo")) {
            $file = $request->file('photo');

            $banknoc = $data['photo'] = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/customervisits'), $banknoc);
        }


         $insert =  DB::table('customervisits')->where('id',$request->id)->update($data);
         if($insert){
            $message = ["Customer Visit Updated Successfully!"];
            return back()->with('message',$message);
         }else{
            $message = ["Something Went Wrong!"];
            return back()->with('error',$message);
         }

    }
    public   function followups(Request $request){
        
        $data['status'] = $request->post('status');
        $data['followup'] = $request->post('followup');
        $data['visitor_id'] = $request->post('id');
        $data['created_at'] =date('Y-m-d h:i:s');
      



         $insert =  DB::table('customervisitfollowups')->insert($data);
         if($insert){
            $message = ["Customer Visit follow up Added Successfully!"];
            return back()->with('message',$message);
         }else{
            $message = ["Something Went Wrong!"];
            return back()->with('error',$message);
         }

    }
}

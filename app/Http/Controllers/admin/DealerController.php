<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\DataTrait;
use Illuminate\Http\Request;
use App\Models\Delear;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;






class DealerController extends Controller
{
    use DataTrait;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        // $updateStatusdelear =  Delear::where('status', 0)->whereDate('expiry_date', '<=', now())->orderby('id', 'desc')->get();
        // if (!empty($updateStatusdelear)) {
        //     foreach ($updateStatusdelear as $listing) {
        //         // logout 
        //         Delear::where('id', $listing->id)->update(['device_id' => '', 'is_active' => 0]);
        //     }
        // }

        if ((getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin' ||  getlogindetail('role') == 'Bdm') && getlogindetail('branch_id') == 1 ||  getlogindetail('role') == 'Operation Manager' ||  getlogindetail('role') == 'Drm' || getlogindetail('role') == 'Manager' || getlogindetail('role') == 'Admin Support' || getlogindetail('role') == 'Drm Manager') {
            $data['dealers'] = $this->getData(new Delear);
        } else {
            $data['dealers'] = Delear::where('add_by', getlogindetail('id'))->where('branch_id', getlogindetail('branch_id'))->get();
        }
        $data['showstatus'] = 'all-dealers';


        if (getlogindetail('role') == 'Operation Manager' || getlogindetail('role') == 'Manager' || getlogindetail('role') == 'Admin Support' ||  getlogindetail('role') == 'Drm Manager') {
            $data['staff'] = DB::table('users')->where('role', 'Drm')->get();
            return view('admin.dealers.assign', $data);
        }

        if (getlogindetail('role') == 'Retail Manager') {
            $data['dealers'] = Delear::join('assigndelear', 'assigndelear.delear_id', '=', 'delears.id')
                ->where('assigndelear.assigned_id', getlogindetail('id'))
                ->where('delears.branch_id', getlogindetail('branch_id'))
                ->get();


            return view('admin.dealers.list', $data);
        }



        return view('admin.dealers.list', $data);
    }

    public function wallet(Request $request){
        return view('admin.dealers.wallet');
        // return $request->id;
    }
    public function assignadmin()
    {

        $updateStatusdelear =  Delear::where('status', 0)->whereDate('expiry_date', '<=', now())->orderby('id', 'desc')->get();
        if (!empty($updateStatusdelear)) {
            foreach ($updateStatusdelear as $listing) {
                // logout 
                Delear::where('id', $listing->id)->update(['device_id' => '', 'is_active' => 0]);
            }
        }

        if ((getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin' ||  getlogindetail('role') == 'Bdm') && getlogindetail('branch_id') == 1 ||  getlogindetail('role') == 'Operation Manager' ||  getlogindetail('role') == 'Drm' || getlogindetail('role') == 'Manager' || getlogindetail('role') == 'Admin Support' || getlogindetail('role') == 'Drm Manager') {
            $data['dealers'] = $this->getData(new Delear);
        } else {
            $data['dealers'] = Delear::where('add_by', getlogindetail('id'))->where('branch_id', getlogindetail('branch_id'))->get();
        }
        $data['showstatus'] = 'all-dealers';


        if (getlogindetail('role') == 'Operation Manager' || getlogindetail('role') == 'Manager' || getlogindetail('role') == 'Admin Support' ||  getlogindetail('role') == 'Drm Manager' || getlogindetail('role') == 'admin') {
            $data['staff'] = DB::table('users')->where('role', 'Drm')->get();
            return view('admin.dealers.assign', $data);
        }

        if (getlogindetail('role') == 'Retail Manager') {
            $data['dealers'] = Delear::join('assigndelear', 'assigndelear.delear_id', '=', 'delears.id')
                ->where('assigndelear.assigned_id', getlogindetail('id'))
                ->where('delears.branch_id', getlogindetail('branch_id'))
                ->get();


            return view('admin.dealers.list', $data);
        }



        return view('admin.dealers.list', $data);
    }


    public function assigndealer(Request $request)
    {
        $team_ids =  getteamId($request->flag);
        $matchThese = ['delear_id' => $request->id,];
        $query = DB::table('assigndelear')->updateOrInsert($matchThese, ['assigned_id' =>   $request->flag, 'delear_id' =>  $request->id, 'add_by' => getlogindetail('id')]);
        if ($query) {

            return response()->json(['code' => '200', 'message' => '<span style="color:green">Assigned Successfully <span>']);
        } else {
            return response()->json(['code' => '400', 'message' => '<span style="color:red">Something went wrong<span>']);
        }
    }

    public function deleteitem(Request $request)
    {

        $itemsToDelete = $request->input('items_to_delete');

        if ($itemsToDelete) {
            foreach ($itemsToDelete as $itemId) {
                Delear::where('id', $itemId)->delete();
            }
            return response()->json(['message' => 'Dealers deleted successfully', 'code' => 200]);
        } else {
            return response()->json(['error' => 'No items selected for deletion'], 422);
        }
    }
    public function status(Request $request)
    {

        // $updateStatusdelear =  Delear::where('status', 0)->whereDate('expiry_date', '<=', now())->orderby('id', 'desc')->get();
        // if (!empty($updateStatusdelear)) {
        //     foreach ($updateStatusdelear as $listing) {
        //         // logout 
        //         Delear::where('id', $listing->id)->update(['device_id' => '', 'is_active' => 0]);
        //     }
        // }




        $where = 'status';
        if ($request->status == 'pending') {
            $condition = 0;
        }
        if ($request->status == 'refund') {
            $condition = 2;
        }
        if ($request->status == 'paid') {
            $condition = 1;
        }
        if ($request->status == 'active') {
            $where = 'is_active';
            $condition = 1;
        }
        if ($request->status == 'non-active') {
            $where = 'is_active';

            $condition = 0;
        }
        if ($request->status == 'expired') {
            $condition = 0;

            $data['dealers'] =  Delear::where($where, $condition)->whereDate('expiry_date', '<=', now())->orderby('id', 'desc')->get();

            return view('admin.dealers.list', $data);
        }
        if ((getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin' || getlogindetail('role') == 'Bdm' || getlogindetail('role') == 'subadmin' || getlogindetail('role') == 'Admin Support') && getlogindetail('branch_id') == 1) {
            $data['dealers'] = Delear::where($where, $condition)->orderby('id', 'desc')->get();
        } else {
            $data['dealers'] = Delear::where($where, $condition)->where('add_by', getlogindetail('id'))->where('branch_id', getlogindetail('branch_id'))->orderby('id', 'desc')->get();
        }

        if (getlogindetail('role') == 'Drm') {

            $data['dealers'] = Delear::join('assigndelear', 'assigndelear.delear_id', '=', 'delears.id')
                ->where('assigndelear.assigned_id', getlogindetail('id'))
                ->where('delears.branch_id', getlogindetail('branch_id'))
                ->where('delears.' . $where, $condition)
                ->where('dealers.id', 'desc')
                ->get();



            return view('admin.dealers.list', $data);
        }
        return view('admin.dealers.list', $data);
    }
    public function profile(Request $request)
    {
        $data['profile'] =  Delear::where('id', $request->id)->firstOrFail();
        return view('admin.dealers.profile', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.dealers.add');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            '*' => 'required',
        ]);
        $request->validate(['email' => 'required|email|unique:delears']);
        $getlastid = Delear::orderBy('id', 'desc')->select('id', 'dealer_code')->first();

        if (!empty($getlastid->dealer_code)) {

            $unique_id = str_replace("UCD-", "", $getlastid->dealer_code);

            $code = "UCD-" . ($unique_id + 1);
        } else {

            $code = "UCD-100";
        }

        $adharcardphoto = $pancardphoto = $checque = $photo = '';
        if ($request->has("adharcardphoto")) {
            $file = $request->file('adharcardphoto');

            $adharcardphoto = $data['adharcardphoto'] = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/dealerdocs'), $adharcardphoto);
        }
        if ($request->has("paymentproof")) {
            $file = $request->file('paymentproof');

            $paymentproof = $data['paymentproof'] = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/paymentproof'), $paymentproof);
        }
        if ($request->has("pancardphoto")) {
            $file = $request->file('pancardphoto');

            $pancardphoto = $data['pancardphoto'] = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/dealerdocs'), $pancardphoto);
        }
        // Check if the status is 0 and set the expiry date
        $expiry_date = null;
        if ($request->status == 0) {
            $expiry_date = now()->addHours(72);
        }
        if ($request->has("checque")) {
            $file = $request->file('checque');

            $checque = $data['checque'] = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/dealerdocs'), $checque);
        }
        if ($request->has("photo")) {
            $file = $request->file('photo');

            $photo = $data['photo'] = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/dealerdocs'), $photo);
        }

        $data = array_merge($request->except('_token', 'password', '_method', 'photo', 'adharcardphoto', 'pancardphoto', 'checque', 'paymentproof'), [
            'password' => Hash::make($request->password),
            'dealer_code' => $code,
            'add_by' => getlogindetail('id'),
            'photo' => $photo,
            'adharcardphoto' => $adharcardphoto,
            'checque' => $checque,
            'pancardphoto' => $pancardphoto,
            'paymentproof' => $paymentproof,
            'expiry_date' => $expiry_date,
            'created_at' => now(),
        ]);

        if (Delear::insert($data)) {
            return response()->json(['code' => 200, 'message' => 'Dealer added successfully']);
        }

        // if (Delear::insert(array_merge($request->except('_token', 'password', '_method', 'photo', 'adharcardphoto', 'pancardphoto', 'checque', 'paymentproof'), ['password' => Hash::make($request->password), 'dealer_code' => $code, 'add_by' => getlogindetail('id'), 'photo' => $photo, 'adharcardphoto' => $adharcardphoto, 'checque' => $checque, 'pancardphoto' => $pancardphoto, 'paymentproof' => $paymentproof]))) {
        //     return response()->json(['code' => 200, 'message' =>  'Dealer added succusssfully']);
        // }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $data['dealer'] = Delear::where('id', $id)->get();
        return view('admin.dealers.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            '*' => 'required',
        ]);


        $dealer = Delear::find($id);

        if (!$dealer) {
            return response()->json(['code' => 404, 'message' => 'Dealer not found'], 404);
        }
        $docs = [];

        if ($request->hasFile("paymentproof")) {
            $file = $request->file('paymentproof');
            $paymentproof = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/paymentproof'), $paymentproof);
            $docs['paymentproof'] = $paymentproof;

            $dealer->paymentproof = $paymentproof;
        }


        if ($request->has("adharcardphoto")) {
            $file = $request->file('adharcardphoto');

            $adharcardphoto =  date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/dealerdocs'), $adharcardphoto);
            $docs['adharcardphoto'] = $adharcardphoto;
            $dealer->adharcardphoto = $adharcardphoto;
        }

        if ($request->has("pancardphoto")) {
            $file = $request->file('pancardphoto');

            $pancardphoto =  date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/dealerdocs'), $pancardphoto);
            $docs['pancardphoto'] = $pancardphoto;


            $dealer->pancardphoto = $pancardphoto;
        }
        if ($request->has("checque")) {
            $file = $request->file('checque');

            $checque = $data['checque'] = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/dealerdocs'), $checque);
            $docs['checque'] = $checque;

            $dealer->checque = $checque;
        }
        if ($request->has("photo")) {
            $file = $request->file('photo');

            $photo = $data['photo'] = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/dealerdocs'), $photo);
            $docs['photo'] = $photo;

            $dealer->photo = $photo;
        }
        $requestData = array_merge($request->except('_token', '_method'), $docs); // Merge $requestData with $docs

        //  $requestData = $request->except('_token', '_method');

        // Check if the status is not equal to 0 and set expiry_date to an empty string
        if ($request->status != 0) {
            $requestData['expiry_date'] = '';
        }



        if ($dealer->where('contact', $dealer->contact)->update($requestData)) {
            return response()->json(['code' => 200, 'message' =>  'Dealer updated successfully']);
        } else {
            return response()->json(['code' => 500, 'message' =>  'An error occurred while updating the Dealer'], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function assigned()
    {

        if (getlogindetail('role') == 'Drm') {
            $data['dealers'] = Delear::join('assigndelear', 'assigndelear.delear_id', '=', 'delears.id')
                ->where('assigndelear.assigned_id', getlogindetail('id'))
                ->where('delears.branch_id', getlogindetail('branch_id'))
                ->get();


            return view('admin.dealers.list', $data);
        }
    }
    public function assignedstatus(Request $request)
    {



        if (getlogindetail('role') == 'Drm') {

            if ($request->status == 'active') {
                $data['dealers'] = Delear::join('assigndelear', 'assigndelear.delear_id', '=', 'delears.id')
                    ->where('assigndelear.assigned_id', getlogindetail('id'))
                    ->where('delears.branch_id', getlogindetail('branch_id'))
                    ->where('delears.is_active', 1)
                    ->get();
            }

            if ($request->status == 'paid') {
                $data['dealers'] = Delear::join('assigndelear', 'assigndelear.delear_id', '=', 'delears.id')
                    ->where('assigndelear.assigned_id', getlogindetail('id'))
                    ->where('delears.branch_id', getlogindetail('branch_id'))
                    ->where('delears.status', 1)
                    ->get();
            }

            if ($request->status == 'pending') {
                $data['dealers'] = Delear::join('assigndelear', 'assigndelear.delear_id', '=', 'delears.id')
                    ->where('assigndelear.assigned_id', getlogindetail('id'))
                    ->where('delears.branch_id', getlogindetail('branch_id'))
                    ->where('delears.status', 0)
                    ->get();
            }
            if ($request->status == 'deactivated') {
                $data['dealers'] = Delear::join('assigndelear', 'assigndelear.delear_id', '=', 'delears.id')
                    ->where('assigndelear.assigned_id', getlogindetail('id'))
                    ->where('delears.branch_id', getlogindetail('branch_id'))
                    ->where('delears.is_active', 0)
                    ->get();
            }






            return view('admin.dealers.list', $data);
        }
    }


    public function trackdealer(Request $request)
    {
        $data['dealer'] =  Delear::where('id', $request->id)->first();
        return view('admin.dealers.trackdevice', $data);
    }
}

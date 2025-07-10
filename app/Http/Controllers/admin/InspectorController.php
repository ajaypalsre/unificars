<?php

namespace App\Http\Controllers\admin;

use App\Http\Requests\inspector as Validate;

use App\Http\Controllers\Controller;
use App\Models\assignDealer;
use App\Models\InspectDetail;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\vahanVerify;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;


class InspectorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['inspectors'] = User::where('role', 'inspector')->get();
        return view('admin.inspectors.list', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['dealers'] = User::where('role', 'dealer')->get();
        return view('admin.inspectors.add', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Validate $validate)
    {
        if ($id = User::insertGetId(array_merge($validate->except('_token', '_method', 'password', 'assign_dealer'), ['role' => 'inspector', 'password' => Hash::make($validate->input('password'))]))) {
            if (!empty($validate->assign_dealer)) {
                for ($i = 0; $i < count($validate->assign_dealer); $i++) {
                    if (!empty($validate->assign_dealer[$i])) {

                        assignDealer::insert(['inspection_id' => $id, 'dealer_id' => $validate->assign_dealer[$i], 'created_at' => now()]);
                    }
                }
                return response()->json(['code' => '200', 'message' => 'Process Added Successfully']);
            }
            return response()->json(['code' => 200, 'message' => 'Inspector added succusssfully']);
        } else {
            return response()->json(['code' => 400, 'message' => 'Something went wrong']);
        }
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
    public function sent(Request $request){
       if( vahanVerify::where('id',$request->post('report-id'))->update(['sentToB2b'=>1])){
        $message = ['message' => 'Sent to B2B Department Successfully'];
        return back()->with('message', $message);

    }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request)
    {
        $data['users'] = User::find($request->inspector);
        $data['dealers'] = User::where('role', 'dealer')->get();
        $alreadyassign = assignDealer::where('inspection_id', $request->inspector)->get();
        $arr = [];
        foreach ($alreadyassign as $assign) {
            $arr[]= $assign->dealer_id;
        }
        $data['assigned'] =$arr;
        return view('admin.inspectors.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Validate $validate)
    {


        if (User::where('id', $validate->inspector)->update($validate->except('_token', '_method','assign_dealer'))) {
            assignDealer::where('inspection_id', $validate->inspector)->delete();
            if (!empty($validate->assign_dealer)) {
                for ($i = 0; $i < count($validate->assign_dealer); $i++) {
                    if (!empty($validate->assign_dealer[$i])) {

                        assignDealer::insert(['inspection_id'=>$validate->inspector,'dealer_id' => $validate->assign_dealer[$i]]);
                    }
                }
            }

            return response()->json(['code' => 200, 'message' => 'Inspector Updated succusssfully']);
        } else {
            return response()->json(['code' => 400, 'message' => 'Something went wrong']);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
    public static function changepassworddiv(Request $request)
    {
        $data['id'] = $request->id;
        $data['table'] = $request->table;
        return view('admin/inspectors/change_password', $data);
    }



    public static function updatepassword(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'rowid' => 'required',
            'table' => 'required',
            'new_password' => 'required|min:6',
            'confirm_password' => 'required|min:6',
        ]);

        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {

            if ($request->new_password == $request->confirm_password) {

                $savedata['password'] = Hash::make($request->new_password);
                $query = DB::table($request->table)->where('id', $request->rowid)->update($savedata);

                if ($query) {
                    return response()->json(['code' => 200, 'message' => 'Password Changed Successfully']);
                } else {
                    return response()->json(['code' => 400, 'message' => 'Something went wrong']);
                }
            } else {
                return response()->json(['code' => 400, 'message' => 'Password & Confirm Password must be same']);
            }
        }
    }
}

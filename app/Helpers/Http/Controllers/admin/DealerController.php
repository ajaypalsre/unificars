<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\DataTrait;
use Illuminate\Http\Request;
use App\Models\Delear;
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
        if (getlogindetail('role') == 'admin') {
            $data['dealers'] = $this->getData(new Delear);
        } else {
            $data['dealers'] = Delear::where('add_by', getlogindetail('id'))->get();
        }
        $data['showstatus'] = 'all-dealers';
        return view('admin.dealers.list', $data);
    }
    public function status(Request $request)
    {
        if ($request->status == 'pending') {
            $condition = 0;
        }
        if ($request->status == 'refund') {
            $condition = 2;
        }
        if ($request->status == 'paid') {
            $condition = 1;
        }
        if (getlogindetail('role') == 'admin') {
            $data['dealers'] = Delear::where('status', $condition)->get();
        } else {
            $data['dealers'] = Delear::where('status', $condition)->where('add_by', getlogindetail('id'))->get();
        }
        return view('admin.dealers.list', $data);
    }
    public function profile(Request $request){
       $data['profile'] =  Delear::where('id',$request->id)->firstOrFail() ;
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
        if (Delear::insert(array_merge($request->except('_token', 'password', '_method'), ['password' => Hash::make($request->password), 'dealer_code' => $code, 'add_by' => getlogindetail('id')]))) {
            return response()->json(['code' => 200, 'message' =>  '  Dealer added succusssfully']);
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

        if (Delear::where('id', $id)->update($request->except('_token', '_method'))) {
            return response()->json(['code' => 200, 'message' =>  '  Dealer Updated succusssfully']);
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
}

<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\assignDealer;
use Illuminate\Http\Request;

class AssignDealerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['dealers']= assignDealer::join('users','users.id','=','assign_dealers.dealer_id')->where('assign_dealers.inspection_id',getlogindetail('id'))->get(['users.name','assign_dealers.created_at']);
            return view('admin.assign-dealers.list',$data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\assignDealer  $assignDealer
     * @return \Illuminate\Http\Response
     */
    public function show(assignDealer $assignDealer)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\assignDealer  $assignDealer
     * @return \Illuminate\Http\Response
     */
    public function edit(assignDealer $assignDealer)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\assignDealer  $assignDealer
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, assignDealer $assignDealer)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\assignDealer  $assignDealer
     * @return \Illuminate\Http\Response
     */
    public function destroy(assignDealer $assignDealer)
    {
        //
    }
}

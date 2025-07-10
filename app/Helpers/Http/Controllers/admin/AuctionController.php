<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Auction;
use App\Models\vahanVerify;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AuctionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function setauction(Request $request)
    {
        // first get the  report id and  lead id and store it 

        $data['report'] = vahanVerify::where('lead_id', $request->lead_id)->get();
        $data['lead_id'] = $request->lead_id;
        $data['auction'] = Auction::where('lead_id', $request->lead_id)->first();

        return view('admin.auction.setauction', $data);
    }
    public function live(){
        return view('admin.auction.live-auction');
    }
    public function index()
    {
        //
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

        $validate = Validator::make($request->all(), [
            'fmv_amount' => 'required',
            'ancherpercentage' => 'required',
            'ancheramount' => 'required',
        ], [
            'fmv_amount.required' => 'FMV Amount is required is required',
            'ancherpercentage.required' => ' Anchor Percentage is required',
            'ancheramount.required' => ' Anchor Percentage is required',
        ]);
        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {
            $unique_id = '';
            // first check the existence of the lead fmv if exist then update else insert
            $count =  Auction::where('lead_id', $request->post('lead_id'))->count();
            if ($count === 0) {
                $getlastid = Auction::orderBy('id', 'desc')->select('id', 'auction_id')->first();
                if (!empty($getlastid->auction_id)) {
                    $unique_id = str_replace("UNCAUC-", "", $getlastid->auction_id);
                    $code = "UNCAUC-" . ($unique_id + 1);
                } else {
                    $code = "UNCAUC-100";
                }

                $query = Auction::insert(['auction_id' => $code, 'fmv_amount' => $request->post('fmv_amount'), 'ancherpercentage' => $request->post('ancherpercentage'), 'ancheramount' => $request->post('ancheramount'), 'lead_id' => $request->post('lead_id'),'created_at'=>now()]);
                if ($query) {
                    return response()->json(['code' => '200', 'message' => 'Auction Amount Set successfully ']);
                } else {
                    return response()->json(['code' => '400', 'message' => 'Something went wrong']);
                }
            } else {


                $query = Auction::where('lead_id', $request->post('lead_id'))->update(['fmv_amount' => $request->post('fmv_amount'), 'ancherpercentage' => $request->post('ancherpercentage'), 'ancheramount' => $request->post('ancheramount')]);
                if ($query) {
                    return response()->json(['code' => '200', 'message' => 'Auction Amount Update successfully  ']);
                } else {
                    return response()->json(['code' => '400', 'message' => 'Something went wrong']);
                }
            }
        }
    }

    public function auctiondate(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'start_date' => 'required',
            'start_time' => 'required',
            'end_time' => 'required',
            'step_price' => 'required',
        ], [
            'start_date.required' => 'Start Date Amount is required ',
            'start_time.required' => ' Start Time is required',
            'end_time.required' => ' End Time is required',
            'step_price.required' => 'Step Price is required',
        ]);
        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {
                if(Auction::where('lead_id', $request->post('lead_id'))->update(['start_date'=>$request->post('start_date'),'start_time'=>$request->post('start_time'),'end_time'=>$request->post('end_time'),'step_price'=>$request->post('step_price')])){
                    return response()->json(['code' => '200', 'message' => 'Auction set successfully  ']);

                }else{
                    return response()->json(['code' => '400', 'message' => 'Something went wrong']);

                }

        }
    }
    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Auction  $auction
     * @return \Illuminate\Http\Response
     */
    public function show(Auction $auction)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Auction  $auction
     * @return \Illuminate\Http\Response
     */
    public function edit(Auction $auction)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Auction  $auction
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Auction $auction)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Auction  $auction
     * @return \Illuminate\Http\Response
     */
    public function destroy(Auction $auction)
    {
        //
    }
}

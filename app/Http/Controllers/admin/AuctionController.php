<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Auction;
use App\Models\vahanVerify;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Lead;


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

    public function getauctionbids(Request $request)
    {
        if (getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin' || getlogindetail('role') == 'Manager' || getlogindetail('role') == 'Operation Manager'|| getlogindetail('role') == 'Drm Manager') {
            $data['auctionResult'] = DB::table('bid_amounts')->join('delears', 'delears.id', '=', 'bid_amounts.dealer_id')->where('auction_id', $request->id)->orderby('bid_amounts.id', 'desc')->get();
        } else {
            $data['auctionResult'] = DB::table('bid_amounts')
                ->join('delears', 'delears.id', '=', 'bid_amounts.dealer_id')
                ->leftJoin('assigndelear', function ($join) {
                    $join->on('assigndelear.delear_id', '=', 'delears.id')
                        ->where('assigndelear.assigned_id', '=', getlogindetail('id')); // Replace $your_assigned_dealer_id with the ID of your assigned dealer
                })
                ->select(
                    'bid_amounts.*',
                    'delears.name',
                    'delears.contact',
                    DB::raw("CASE WHEN assigndelear.assigned_id IS NOT NULL THEN delears.dealer_code ELSE 'xxxxx' END AS dealer_code"),
                    DB::raw("CASE WHEN assigndelear.assigned_id IS NOT NULL THEN delears.email ELSE 'xxxxx' END AS email"),
                    DB::raw("CASE WHEN assigndelear.assigned_id IS NOT NULL THEN delears.name ELSE 'xxxxx' END AS name"),
                    DB::raw("CASE WHEN assigndelear.assigned_id IS NOT NULL THEN delears.name_of_dealership ELSE 'xxxxx' END AS name_of_dealership")

                )
                ->where('auction_id', $request->id)
                ->orderBy('bid_amounts.id', 'desc')
                ->get();
        }
        return   view('admin/auction/leadcanvas', $data);
    }
    public function statuswiseauction(Request $request)
    {

        $tenMinutesAgo = now()->subMinutes(10);

        if ($request->status == 'ending-soon') {
            $data['ending'] = 2;
            $data['auction'] = Lead::with(['Auction', 'Vahan'])
                ->whereHas('auction', function ($query) {
                    $query->where('ocb', '0')
                        ->whereTime('end_time', '>=', now()->format('H:i:s'))
                        ->whereTime('end_time', '<=', now()->addMinutes(10)->format('H:i:s'));
                })
                ->where('status', 'Auction')
                ->orderBy('id', 'desc')
                ->paginate(30);
            return view('admin.auction.live-auction', $data);
        }
        if ($request->status == 'recent-bids') {
            $data['ending'] = 3;


            $data['auction'] = $auctionsss = DB::table('auctions')
                ->join('bid_amounts', function ($join) {
                    $join->on('bid_amounts.auction_id', '=', 'auctions.id')
                        ->where('bid_amounts.auction_amount', '=', DB::raw('(SELECT MAX(bid_amounts.auction_amount) FROM bid_amounts WHERE bid_amounts.auction_id = auctions.id)'));
                })
                ->join('delears', 'delears.id', '=', 'bid_amounts.dealer_id')
                ->join('leads', 'leads.id', '=', 'auctions.lead_id')
                ->join('vahaan_details', 'vahaan_details.lead_id', '=', 'leads.id')
                ->where('auctions.start_date', '>=', date('Y-m-d'))
                ->select('auctions.*', 'bid_amounts.auction_amount', 'bid_amounts.id as bid', 'leads.engine_type', 'leads.colour', 'leads.unique_id', 'leads.km_driven', 'leads.brand', 'leads.model', 'vahaan_details.pd_tcp')
                ->groupBy('auctions.id')
                ->orderBy('bid_amounts.id', 'desc') // Assuming bid_amounts table has a created_at column
                ->paginate(20);

            return view('admin.auction.leaddetail', $data);


            //    return view('')
            //    return count($auctionsss);

            return   $data['auction'] = Lead::with(['Auction', 'Vahan'])
                ->join('auctions', 'leads.id', '=', 'auctions.lead_id')

                ->whereHas('auction', function ($query) {
                    $query->where('ocb', '0')
                        ->where('start_date', '>=', date('Y-m-d'));
                })
                ->where('leads.status', 'Auction')
                ->orderBy('leads.id', 'desc')
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('bid_amounts')
                        // Adjust 'auctions.id' to the actual column name for the foreign key in 'bid_amounts' that references the 'auctions' table
                        ->whereRaw('bid_amounts.auction_id = auctions.id');
                })
                ->select('leads.*', 'auctions.*')
                ->get();
            return view('admin.auction.live-auction', $data);
        }

        if ($request->status == 'ended-auctions') {
            $data['ending'] = 4;
            $data['auction'] = Lead::with(['Auction', 'Vahan'])
                ->whereHas('auction', function ($query) {
                    $query->where('ocb', '0')
                        ->whereTime('end_time', '<=', now()->format('H:i:s'));
                })
                ->where('status', 'Auction')
                ->orderBy('id', 'desc')
                ->paginate(30);
            return view('admin.auction.live-auction', $data);
        }


        if ($request->status == 'today-auction') {
            $data['ending'] = 6;
            $data['auction'] = Lead::with(['Auction', 'Vahan'])
                ->whereHas('auction', function ($query) {
                    $query->where('ocb', '0')
                        ->whereDate('start_date', now());
                })
                ->where('status', 'Auction')
                ->orderBy('id', 'desc')
                ->paginate(30);
            return view('admin.auction.live-auction', $data);
        }


        if ($request->status == 'my-dealers-bids') {
            $data['ending']  = 5;
            $data['auction'] = $auctionsss = DB::table('auctions')
                ->join('bid_amounts', function ($join) {
                    $join->on('bid_amounts.auction_id', '=', 'auctions.id')
                        ->where('bid_amounts.auction_amount', '=', DB::raw('(SELECT MAX(bid_amounts.auction_amount) FROM bid_amounts WHERE bid_amounts.auction_id = auctions.id)'));
                })
                ->join('delears', 'delears.id', '=', 'bid_amounts.dealer_id')
                ->join('leads', 'leads.id', '=', 'auctions.lead_id')
                ->join('vahaan_details', 'vahaan_details.lead_id', '=', 'leads.id')
                ->join('assigndelear', function ($join) {
                    $join->on('assigndelear.delear_id', '=', 'delears.id')
                        ->where('assigndelear.assigned_id', '=', getlogindetail('id')); // Replace $your_assigned_dealer_id with the ID of your assigned dealer
                })
                ->where('auctions.start_date', '>=', date('Y-m-d'))
                ->select('auctions.*', 'bid_amounts.auction_amount', 'bid_amounts.id as bid', 'leads.engine_type', 'leads.colour', 'leads.unique_id', 'leads.km_driven', 'leads.brand', 'leads.model', 'vahaan_details.pd_tcp')
                ->groupBy('auctions.id')
                ->orderBy('bid_amounts.id', 'desc')
                ->paginate(10);




            return view('admin.auction.leaddetail', $data);
        }
    }
    public function reauction(Request $request)
    {

        // first get the  report id and  lead id and store it 
        $data['report'] = vahanVerify::where('lead_id', $request->lead_id)->get();
        $data['lead_id'] = $request->lead_id;
        $data['auction'] = Auction::where('lead_id', $request->lead_id)->first();

        Auction::where('lead_id', $request->lead_id)->update(['winner' => 0, 'readed' => 0,'winner_amount'=>'', 'status' => '', 'ocb' => 0,'token_amount'=>0]);

        return view('admin.auction.setauction', $data);
    }


    public function gethighestcurrentvalue(Request $request)
    {
        $highestbid = DB::select("SELECT MAX(auction_amount) as auction_amount,dealer_id,id FROM `bid_amounts` WHERE auction_id=$request->auctionid ");

        $dealer_id  = DB::table('bid_amounts')->where('auction_amount', $highestbid[0]->auction_amount)->first();



        // $highestbid = DB::select('SELECT * FROM bid_amounts where auction_id=' . $request->auctionid . ' and auction_amount=(SELECT   MAX(auction_amount) FROM `bid_amounts`)');
        if (!empty($highestbid)) {

            $higeshtbidonthiscarr = $highestbid[0]->auction_amount;
            // calculate the margin on this deal
            if ($higeshtbidonthiscarr > 0 && $higeshtbidonthiscarr <= 100000) {
                $marginamount = 10000;
            }
            if ($higeshtbidonthiscarr > 100000 && $higeshtbidonthiscarr <= 300000) {
                $marginamount = 25000;
            }
            if ($higeshtbidonthiscarr > 300000 && $higeshtbidonthiscarr <= 500000) {
                $marginamount = 35000;
            }
            if ($higeshtbidonthiscarr > 500000 && $higeshtbidonthiscarr <= 1000000) {
                $marginamount = 45000;
            }
            if ($higeshtbidonthiscarr > 1000000) {
                $marginamount = 1000000;
            }
            // check if the margin is already set \
            $checkmarhin  = DB::table('auctions')->where('id', $request->auctionid)->first();
            if ($checkmarhin->magin != 0) {
                $marginamount = $checkmarhin->magin;
            }
            $customerprice = $higeshtbidonthiscarr - $marginamount;

            return response()->json(['code' => 200, 'href' => url("admin/dealers/profile/" . $dealer_id->dealer_id), 'currentbid' => $highestbid[0]->auction_amount, 'margin' => $marginamount, 'customerprice' => $customerprice]);
        } else {
            return response()->json(['code' => 200, 'href' => '#', 'currentbid' => 0, 'margin' => 0, 'customerprice' => 'No Bid Placed Yet!']);
        }
    }
    public function live()
    {
        return view('admin.auction.live-auction');
    }
    public function searchauction(Request $request)
    {
        $search  =  $request->value;
        $data['auction'] = Lead::with(['Auction' => function ($q) use ($search) {
            $q->whereDate('start_date', '=', date('Y-m-d'));
        }])->with('Vahan')
            ->whereHas('auction', function ($query) {
                $query->where('ocb', '0');
            })
            ->where('status', 'Auction')->where(function ($query) use ($search) {
                $query
                    ->where('unique_id', 'like', '%' . $search . '%')
                    ->orWhere('brand', 'like', '%' .  $search . '%')
                    ->orWhere('model', 'like', '%' .  $search . '%');
            })
            ->orderBy('id', 'desc')
            ->paginate(10);





        return view('admin.auction.searchauction', $data);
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

                $query = Auction::insert(['auction_id' => $code, 'fmv_amount' => $request->post('fmv_amount'), 'ancherpercentage' => $request->post('ancherpercentage'), 'ancheramount' => $request->post('ancheramount'), 'lead_id' => $request->post('lead_id'), 'created_at' => now()]);
                if ($query) {
                    return response()->json(['code' => '200', 'message' => 'Auction Amount Set successfully']);
                } else {
                    return response()->json(['code' => '400', 'message' => 'Something went wrong']);
                }
            } else {

                $query = Auction::where('lead_id', $request->post('lead_id'))->update(['fmv_amount' => $request->post('fmv_amount'), 'ancherpercentage' => $request->post('ancherpercentage'), 'ancheramount' => $request->post('ancheramount')]);
                if ($query) {
                    return response()->json(['code' => '200', 'message' => 'Auction Amount Update successfully']);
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
        ]);
        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {

            $auction = DB::table('auctions')->where('lead_id', $request->post('lead_id'))->first();
            $inspect = DB::table('inspect_details')->where('lead_id', $request->post('lead_id'))->first();
            $inspect_image = DB::table('inspected_images')->where('inspect_detail_id', $inspect->id)->where('title', 'Front Main')->first();

            $setauction = Auction::where('lead_id', $request->post('lead_id'))->update(['start_date' => $request->post('start_date'), 'start_time' => $request->post('start_time'), 'end_time' => $request->post('end_time'), 'step_price' => $request->post('step_price'), 'updated_at' => now()]);
            if (!empty($inspect_image)) {
                $image = 'https://crm.unificars.com/uploads/inpectedImages/' . $inspect_image->image;
            } else {
                $image = "https://crm.unificars.com/admin/images/Taca-logo.png";
            }
            $cars = DB::table('leads')->where('id', $request->lead_id)->get();


            // get the delear detal 
            $gettoken  =  DB::table('delears')->where('token', '!=', '')->select(['id', 'token','contact'])->get();
            $tokenarray = [];
            $msg = array(
                'body' =>  $cars[0]->brand . ' ' . $inspect->varient  . ' ' . $cars[0]->model,
                'title' => "New Auction Live-ID".$auction->id,
                'style' => 'picture',
                'image' => $image,
                // 'click_action' => "auction_detail",
                // 'vibrate' => 1,
                'sound' => "notificationsound.wav"
            );
            foreach ($gettoken  as $tokenlist) {

                $tokenarray = array(
                    'to' => $tokenlist->token,
                    'notification' => $msg,
                    'data' => array(
                        'auction_id' => $auction->id // Include auction ID in data payload
                    )
                );


                $curl = curl_init();


                curl_setopt_array($curl, array(
                    CURLOPT_URL => 'https://fcm.googleapis.com/fcm/send',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS => json_encode($tokenarray),


                    CURLOPT_HTTPHEADER => array(
                        'Content-Type: application/json',
                        'Authorization: key=AAAAnJypePA:APA91bFlebv6Wg-M-RdR5F9EcLOQrvXqpwEtzA3VWSDMi9l0oMBNOkvmh4QWoylPHTOjHMKCAkL3SjZe5wVmAbSRe7cnWX6aLQVJnVOBjrooeUct5mPxRaeUMbhWyTK-86F8hVrf829I'
                    ),
                ));

                $response = curl_exec($curl);

                curl_close($curl);
            }




            
            $data_string=  $this->thatcreateWati( $auction->id ,$cars , $inspect);



            $savedata['title'] = "New Auction Added";
            $savedata['description'] = "Auction ID - " . $auction->auction_id . " is going to be live now";
            $savedata['dealer_id'] = "all";
            $savedata['click_action'] = "auction_detail";
            $savedata['extra_id'] = $auction->id;

            DB::table('auction_notification')->insert($savedata);
            if ($setauction) {
                return response()->json(['code' => '200', 'message' => 'Auction set successfully']);
            } else {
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


    public function thatcreateWati($auctionid,$cars ,$inspect){

    

        // return $cars[0]->brand . ' ' . $inspect->varient  . ' ' . $cars[0]->model;
        $accessToken = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJqdGkiOiJlNzIxMGNjNC0zYWUyLTQxMWUtYjY3NC1kODNmNmVhM2E2NTQiLCJ1bmlxdWVfbmFtZSI6ImFtaXQuZ3VwdGFAdW5pZmljYXJzLmNvbSIsIm5hbWVpZCI6ImFtaXQuZ3VwdGFAdW5pZmljYXJzLmNvbSIsImVtYWlsIjoiYW1pdC5ndXB0YUB1bmlmaWNhcnMuY29tIiwiYXV0aF90aW1lIjoiMDMvMjYvMjAyNCAwNzowODozOSIsImRiX25hbWUiOiJtdC1wcm9kLVRlbmFudHMiLCJ0ZW5hbnRfaWQiOiIzMDE0MjIiLCJodHRwOi8vc2NoZW1hcy5taWNyb3NvZnQuY29tL3dzLzIwMDgvMDYvaWRlbnRpdHkvY2xhaW1zL3JvbGUiOiJBRE1JTklTVFJBVE9SIiwiZXhwIjoyNTM0MDIzMDA4MDAsImlzcyI6IkNsYXJlX0FJIiwiYXVkIjoiQ2xhcmVfQUkifQ.ZVFl1LvTc3uPMqwwXP6uADjZmeufBQpMdwAqQtyV5Uk';

        // $number = ['8595529873','8979669612','9889988909','9953400404'];

      $break =  explode('-',$cars[0]->unique_id) ;

        $dealersinfo = DB::table('delears')->where('is_active',1)->select(['name','contact'])->get();
        foreach($dealersinfo as $key=>$shootmessage){
            $data = [
                "template_name" => "notify_dealers",
                "broadcast_name" => "Untitled_260320241435",
                "parameters" => [
                    [
                        "name" => "name",
                        "value" => $shootmessage->name  ?? '',
                    ],
                    [
                        "name" => "product_details",
                        "value" =>  $cars[0]->brand . ' ' . $inspect->varient  . ' ' . $cars[0]->model,
                    ],
                    [
                        "name" => "tracking_number",
                        "value" => $break[1],
                    ],
                    [
                        "name" => "tracking_url",
                        "value" => "https://unificars.com/auction-app-redirection/".$auctionid
                    ],
                ]
            ];
    
            $data_string = json_encode($data);
    
            $url = 'https://live-mt-server.wati.io/301422/api/v1/sendTemplateMessage?whatsappNumber=' . $shootmessage->contact;
    
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt(
                $ch,
                CURLOPT_HTTPHEADER,
                array(
                    'Authorization: Bearer ' . $accessToken,
                    'Content-Type: application/json',
                    'Content-Length: ' . strlen($data_string)
                )
            );
    
            $result = curl_exec($ch);
             curl_close($ch);


        }

        

       
        
    }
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
    public function multpleauction()
    {
        return view('admin.auction.multipleauction');
    }
    public function multiplesection(Request $request)
    {
        $arr = explode(',', trim($request->post('multplesection')));

        $auctionIdsWithoutNewline = array_map(function ($auctionId) {
            return str_replace("\r\n", '', $auctionId);
        }, $arr);

        $query =   DB::table('auctions')
            ->whereIn('auction_id', $auctionIdsWithoutNewline)
            ->update([
                'start_date' => $request->post('start_date'),
                'start_time' => $request->post('start_time'),
                'end_time' => $request->post('end_time'),
                'status' => '0',
                'winner' => '0',
                'token_amount' => '',
                'readed' => '0',
                'updated_at' => now(),
            ]);

        if ($query) {
            return response()->json(['code' => 200, 'message' => 'Auction Set Succussfully!']);
        } else {
            return response()->json(['code' => 400, 'message' => 'Something Went wrong!']);
        }
    }

    public function settlementamount(Request $request)
    {
        $updatequery =  DB::table('auctions')->where('id', $request->auction_id)->update(['magin' => $request->post('magin')]);
        if ($updatequery) {
            return response()->json(['code' => 200, 'message' => 'Margin has been set succussfully!']);
        } else {
            return response()->json(['code' => 400, 'message' => 'Please change the  current settlement amount!']);
        }
    }
    // account section 
    public function raisedtokenrequest(Request $request)
    {

        if ($request->has("receiptimage")) {
            $file = $request->file('receiptimage');

            $chllanproof = $data['receiptimage'] = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/prdocx'), $chllanproof);
        }
        $data['tokenamount'] = $request->post('tokenamount');
        $data['delearname'] = $request->post('delearname');
        $data['10percentamount'] = $request->post('10percentamount');
        $data['raisedby'] = getlogindetail('id');
        $data['totalamountfromdealer'] = $request->post('totalamount');
        $data['lead_id'] = $request->post('lead_id');
        $data['afterlegalhecamount'] = $request->post('amountafterlegalcheck');
        $data['created_at'] = now();
        $query = DB::table('tokenconfirmation')->insert($data);
        if ($query) {
            return response()->json(['code' => 200, 'message' => 'Token confirmation request has been initiated!']);
        } else {
            return response()->json(['code' => 400, 'message' => 'Something went wrong!']);
        }

        return $request->all();
    }
}

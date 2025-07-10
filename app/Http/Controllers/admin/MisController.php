<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Delear;
use App\Models\User;
use App\Models\CustomerNegotition;
use App\Exports\DealerExport;

use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AuctionExport;

class MisController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $data['role'] = DB::select(DB::raw("SELECT role , COUNT(*) as counts FROM users where is_active =1 and role !='admin' and role !='subadmin' and users.branch_id =" . getlogindetail('branch_id') . " and  role !='Senior Manager' GROUP BY role;"));


        //    return $data['dealers'] =DB::table('delears')->join('users','users.id','delears.add_by')->groupBy('add_by')->select(Db::raw('count(delears.*)','users.name'))->get();


        $data['dealersonboading'] = DB::select(DB::raw("SELECT users.name , COUNT(delears.add_by) as perhead,users.id FROM delears join users on users.id =delears.add_by  and users.branch_id =" . getlogindetail('branch_id') . " where users.role !='admin' and role !='subadmin' GROUP BY delears.add_by"));

        $data['customervissit'] = DB::select(DB::raw("SELECT users.name , COUNT(customervisits.add_by) as perhead,users.id FROM  customervisits join users on users.id =customervisits.add_by where users.role !='admin' and role !='subadmin' and users.branch_id =" . getlogindetail('branch_id') . " GROUP BY customervisits.add_by"));


        // $data['role'] = DB::select(DB::raw("SELECT role , COUNT(*) as counts FROM users where is_active =1 and role !='admin' and branch_id =".getlogindetail('branch_id')." GROUP BY role;"));

        //  $data['customervissit'] = DB::select(DB::raw("SELECT users.name , COUNT(customervisits.add_by) as perhead,users.id FROM  customervisits join users on users.id =customervisits.add_by where users.role !='admin' GROUP BY customervisits.add_by"));


        //  $data['dealersonboading'] = DB::select(DB::raw("SELECT users.name , COUNT(delears.add_by) as perhead,users.id FROM delears join users on users.id =delears.add_by where users.role !='admin' GROUP BY delears.add_by"));
        return view('admin.mis.dashboard', $data);
    }

    public function leads(Request $request)
    {
        $user = User::where('id', $request->id)->first();
        if ($user->role == 'Bdm') {
            $table = 'assign_to_b2_b_s';
            $where = 'user_id';
        }
        if ($user->role == 'Car Jockey') {
            $table = 'assign_lead_to_c_j_s';
            $where = 'CJ_ID';
        }
        if ($user->role == 'Customer Executive') {
            $table = 'c_e_s';
            $where = 'assigned_user';
        }
        if ($user->role == 'Manager') {
            $table = 'assign_leads';
            $where = 'user_id';
        }
        if ($user->role == 'Price Discovery') {
            $table = 'vahaan_details';
            $where = 'pd_id';
        }
        if ($user->role == 'Procurement Associate') {
            $table = 'assign_to_precurements';
            $where = 'user_id';
        }
        if ($user->role == 'Quality Check') {
            $table = 'lead_assign_to_qcs';
            $where = 'qc_id';
        }
        if ($user->role == 'Retail Associate') {
            $table = 'further_assigneds';
            $where = 'assigned_user';
        }
        if ($user->role == 'Senior Retail Associate') {
            $table = 'sra_assigns';
            $where = 'assigned_user';
        }


        $data['leads'] = DB::table($table)->join('leads', 'leads.id', $table . '.lead_id')->where($table . '.' . $where, $request->id)->paginate(25);

        return view('admin.mis.leads.list', $data);
        //
    }



    public function particular(Request $request)
    {
        // get the  role wise data 
        if ($request->role == 'retail-associate') {
            $role = "'Retail Associate'";
            $data['role'] = "Retail Associate";
            // FurtherAssigned table
            $data['leads'] = DB::select(DB::raw("SELECT COUNT(further_assigneds.lead_id) as totalleads,users.name,users.id  FROM further_assigneds join users on users.id =further_assigneds.assigned_user where users.role =" . $role . "  GROUP by users.id"));
            //  DB::select(DB:raw("SELECT COUNT(further_assigneds.*),users.name FROM further_assigneds  join users on users.id =further_assigneds.assigned_user where users.role =".$role." GROUP BY  users.id"));

            // DB::table('users')->where('role',$role)->join('further_assigneds','further_assigneds.assigned_user','users.id')->get();
        }
        if ($request->role == 'car-jockey') {
            $role = "'Car Jockey'";
            $data['role'] = "Car Jockey";
            // FurtherAssigned table
            $data['leads'] = DB::select(DB::raw("SELECT COUNT(assign_lead_to_c_j_s.lead_id) as totalleads,users.name,users.id  FROM assign_lead_to_c_j_s join users on users.id =assign_lead_to_c_j_s.CJ_ID where users.role =" . $role . "  GROUP by users.id"));
        }
        if ($request->role == 'bdm') {
            $role = "'bdm'";
            $data['role'] = "Bdm";
            // FurtherAssigned table
            $data['leads'] = DB::select(DB::raw("SELECT COUNT(assign_to_b2_b_s.lead_id) as totalleads,users.name,users.id  FROM assign_to_b2_b_s join users on users.id =assign_to_b2_b_s.user_id where users.role =" . $role . "  GROUP by users.id"));
        }
        if ($request->role == 'customer-executive') {
            $role = "'Customer Executive'";
            $data['role'] = "Customer Executive";

            // FurtherAssigned table
            $data['leads'] = DB::select(DB::raw("SELECT COUNT(c_e_s.lead_id) as totalleads,users.name,users.id  FROM c_e_s join users on users.id =c_e_s.assigned_user where users.role =" . $role . " GROUP by users.id"));
        }
        if ($request->role == 'manager') {
            $role = "'Manager'";
            $data['role'] = "Manager";

            // FurtherAssigned table
            $data['leads'] = DB::select(DB::raw("SELECT COUNT(assign_leads.lead_id) as totalleads,users.name,users.id  FROM assign_leads join users on users.id =assign_leads.user_id where users.role =" . $role . " GROUP by users.id"));
        }
        if ($request->role == 'price-discovery') {
            $role = "'Price Discovery'";
            $data['role'] = "Price Discovery";

            // FurtherAssigned table
            $data['leads'] = DB::select(DB::raw("SELECT COUNT(vahaan_details.lead_id) as totalleads,users.name,users.id  FROM vahaan_details join users on users.id =vahaan_details.pd_id where users.role =" . $role . " GROUP by users.id"));
        }
        if ($request->role == 'procurement-associate') {
            $role = "'Procurement Associate'";
            $data['role'] = "Procurement Associate";

            // FurtherAssigned table
            $data['leads'] = DB::select(DB::raw("SELECT COUNT( assign_to_precurements.lead_id) as totalleads,users.name,users.id  FROM  assign_to_precurements join users on users.id = assign_to_precurements.user_id where users.role =" . $role . " GROUP by users.id"));
        }
        if ($request->role == 'quality-check') {
            $role = "'Quality Check'";
            $data['role'] = "Quality Check";

            // FurtherAssigned table
            $data['leads'] = DB::select(DB::raw("SELECT COUNT( lead_assign_to_qcs.lead_id) as totalleads,users.name,users.id  FROM  lead_assign_to_qcs join users on users.id = lead_assign_to_qcs.qc_id where users.role =" . $role . " GROUP by users.id"));
        }
        if ($request->role == 'senior-retail-associate') {
            $role = "'Senior Retail Associate'";
            $data['role'] = "Senior Retail Associate";

            // FurtherAssigned table
            $data['leads'] = DB::select(DB::raw("SELECT COUNT( sra_assigns.lead_id) as totalleads,users.name,users.id  FROM  sra_assigns join users on users.id = sra_assigns.assigned_user where users.role =" . $role . " GROUP by users.id"));
        }


        return view('admin.mis.particular', $data);
    }

    public function explodemonth($value)
    {
        $montharray =  explode('-', $value);
        return $montharray[1];
    }

    public function filter(Request $request)
    {
        $date = $request->post('datevalue');

        if ($request->role == 'Bdm') {
            $role = "'bdm'";
            $data['role'] = "Bdm";
            // FurtherAssigned table

            if (!empty($request->post('datevalue'))) {
                $leads = DB::select(DB::raw("SELECT COUNT(assign_to_b2_b_s.lead_id) as totalleads,users.name,users.id  FROM assign_to_b2_b_s right join users on users.id =assign_to_b2_b_s.user_id where users.role =" . $role . " and DATE(assign_to_b2_b_s.created_at)=" . "'$date'" . " GROUP by users.id"));
            } else {
                $month = $this->explodemonth($request->post('month'));
                $leads = DB::select(DB::raw("SELECT COUNT(assign_to_b2_b_s.lead_id) as totalleads,users.name,users.id  FROM assign_to_b2_b_s right join users on users.id =assign_to_b2_b_s.user_id where users.role =" . $role . " and MONTH(assign_to_b2_b_s.created_at)=" . "$month" . " GROUP by users.id"));
            }
        }

        if ($request->role == 'Car Jockey') {
            $role = "'Car Jockey'";
            // FurtherAssigned table
            if (!empty($request->post('datevalue'))) {

                $leads  = DB::select(DB::raw("SELECT COUNT(assign_lead_to_c_j_s.lead_id) as totalleads,users.name,users.id  FROM assign_lead_to_c_j_s join users on users.id =assign_lead_to_c_j_s.CJ_ID where users.role =" . $role . " and DATE(assign_lead_to_c_j_s.created_at)=" . "'$date'" . "  GROUP by users.id"));
            } else {
                $month = $this->explodemonth($request->post('month'));

                $leads  = DB::select(DB::raw("SELECT COUNT(assign_lead_to_c_j_s.lead_id) as totalleads,users.name,users.id  FROM assign_lead_to_c_j_s join users on users.id =assign_lead_to_c_j_s.CJ_ID where users.role =" . $role . " and MONTH(assign_lead_to_c_j_s.created_at)=" . "'$month'" . "  GROUP by users.id"));
            }
        }

        if ($request->role == 'Customer Executive') {
            $role = "'Customer Executive'";
            $data['role'] = "Customer Executive";
            if (!empty($request->post('datevalue'))) {
                $leads = DB::select(DB::raw("SELECT COUNT(c_e_s.lead_id) as totalleads,users.name,users.id  FROM c_e_s join users on users.id =c_e_s.assigned_user where users.role =" . $role . " and DATE(c_e_s.created_at)=" . "'$date'" . "  GROUP by users.id"));
            } else {
                $month = $this->explodemonth($request->post('month'));

                $leads = DB::select(DB::raw("SELECT COUNT(c_e_s.lead_id) as totalleads,users.name,users.id  FROM c_e_s join users on users.id =c_e_s.assigned_user where users.role =" . $role . " and MONTH(c_e_s.created_at)=" . "'$month '" . "  GROUP by users.id"));
            }
            // FurtherAssigned table

        }

        if ($request->role == 'Manager') {
            $role = "'Manager'";
            $data['role'] = "Manager";
            if (!empty($request->post('datevalue'))) {
                // FurtherAssigned table
                $leads = DB::select(DB::raw("SELECT COUNT(assign_leads.lead_id) as totalleads,users.name,users.id  FROM assign_leads join users on users.id =assign_leads.user_id where users.role =" . $role . " and DATE(assign_leads.created_at)=" . "'$date'" . " GROUP by users.id"));
            } else {
                $month = $this->explodemonth($request->post('month'));

                // FurtherAssigned table
                $leads = DB::select(DB::raw("SELECT COUNT(assign_leads.lead_id) as totalleads,users.name,users.id  FROM assign_leads join users on users.id =assign_leads.user_id where users.role =" . $role . " and MONTH(assign_leads.created_at)=" . "'$month'" . " GROUP by users.id"));
            }
        }

        if ($request->role == 'Price Discovery') {
            $role = "'Price Discovery'";
            $data['role'] = "Price Discovery";
            if (!empty($request->post('datevalue'))) {

                // FurtherAssigned table
                $leads = DB::select(DB::raw("SELECT COUNT(vahaan_details.lead_id) as totalleads,users.name,users.id  FROM vahaan_details join users on users.id =vahaan_details.pd_id where users.role =" . $role . "  and DATE(vahaan_details.pd_assign_date)=" . "'$date'" . "  GROUP by users.id"));
            } else {
                $month = $this->explodemonth($request->post('month'));
                $leads = DB::select(DB::raw("SELECT COUNT(vahaan_details.lead_id) as totalleads,users.name,users.id  FROM vahaan_details join users on users.id =vahaan_details.pd_id where users.role =" . $role . "  and MONTH(vahaan_details.pd_assign_date)=" . "'$month'" . "  GROUP by users.id"));
            }
        }

        if ($request->role == 'Procurement Associate') {
            $role = "'Procurement Associate'";
            $data['role'] = "Procurement Associate";
            if (!empty($request->post('datevalue'))) {
                // FurtherAssigned table
                $leads = DB::select(DB::raw("SELECT COUNT( assign_to_precurements.lead_id) as totalleads,users.name,users.id  FROM  assign_to_precurements join users on users.id = assign_to_precurements.user_id where users.role =" . $role . "  and DATE(assign_to_precurements.created_at)=" . "'$date'" . " GROUP by users.id"));
            } else {
                $month = $this->explodemonth($request->post('month'));
                $leads = DB::select(DB::raw("SELECT COUNT( assign_to_precurements.lead_id) as totalleads,users.name,users.id  FROM  assign_to_precurements join users on users.id = assign_to_precurements.user_id where users.role =" . $role . "  and MONTH(assign_to_precurements.created_at)=" . "'$month'" . " GROUP by users.id"));
            }
        }


        if ($request->role == 'Quality Check') {
            $role = "'Quality Check'";
            $data['role'] = "Quality Check";

            // FurtherAssigned table
            if (!empty($request->post('datevalue'))) {

                $leads =  DB::select(DB::raw("SELECT COUNT( lead_assign_to_qcs.lead_id) as totalleads,users.name,users.id  FROM  lead_assign_to_qcs join users on users.id = lead_assign_to_qcs.qc_id where users.role =" . $role . "  and DATE(lead_assign_to_qcs.created_at)=" . "'$date'" . " GROUP by users.id"));
            } else {
                $month = $this->explodemonth($request->post('month'));

                $leads =  DB::select(DB::raw("SELECT COUNT( lead_assign_to_qcs.lead_id) as totalleads,users.name,users.id  FROM  lead_assign_to_qcs join users on users.id = lead_assign_to_qcs.qc_id where users.role =" . $role . "  and MONTH(lead_assign_to_qcs.created_at)=" . "'$month'" . " GROUP by users.id"));
            }
        }


        if ($request->role == 'Senior Retail Associate') {
            $role = "'Senior Retail Associate'";
            $data['role'] = "Senior Retail Associate";
            if (!empty($request->post('datevalue'))) {

                // FurtherAssigned table
                $leads = DB::select(DB::raw("SELECT COUNT( sra_assigns.lead_id) as totalleads,users.name,users.id  FROM  sra_assigns join users on users.id = sra_assigns.assigned_user where users.role =" . $role . " and DATE(sra_assigns.created_at)=" . "'$date'" . " GROUP by users.id"));
            } else {
                $month = $this->explodemonth($request->post('month'));

                // FurtherAssigned table
                $leads = DB::select(DB::raw("SELECT COUNT( sra_assigns.lead_id) as totalleads,users.name,users.id  FROM  sra_assigns join users on users.id = sra_assigns.assigned_user where users.role =" . $role . " and MONTH(sra_assigns.created_at)=" . "'$month'" . " GROUP by users.id"));
            }
        }


        // get the users of the role 
        $userdata =   User::where('role', $request->role)->get();
        $arr = [];
        foreach ($userdata as $key => $newlisiting) {
            $new['id'] = $newlisiting->id;
            $new['totalleads'] = !empty($leads[$key]->totalleads) ? $leads[$key]->totalleads :  0;
            $new['name'] = $newlisiting->name;

            array_push($arr, $new);

            $data['leads'] = $arr;
        }
        return view('admin.mis.leads.table', $data);
        return $request->all();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function dealer(Request $request)
    {

        $data['dealers'] = Delear::where('add_by', $request->id)->get();
        return view('admin.mis.dealers.list', $data);
    }

    public function dealer_reporting()
    {
         $data['drm'] = User::where('role','Drm')->where('is_active',1)->get();
        return view('admin.mis.reporting.list');
    }

    public function sendfilterdata(Request $request)
    {

        $from = $request->post('from') ?? '';
        $to = $request->post('to') ?? '';

        $query = DB::table('auctions')->join('leads', 'leads.id', '=', 'auctions.lead_id');

        if ($from !== '' && $to == '') {
            $query->where(function ($query) use ($from) {
                $query->whereDate('auctions.start_date', '=', $from)
                    ->orWhereDate('auctions.created_at', '>=', $from)
                    ->orWhereDate('auctions.updated_at', '>=', $from);
            });
        }

        if ($from !== '' && $to !== '') {
            $query->where(function ($query) use ($from, $to) {
                $query->whereBetween('auctions.created_at', [$from, $to])
                    ->orWhereBetween('auctions.updated_at', [$from, $to]);
            });
        }

        $data['results'] = $result = $query->select('leads.brand', 'leads.model',  'auctions.id', 'auctions.created_at', 'auctions.lead_id')->orderby('created_at', 'desc')->get();
        $data['allauction'] = count($result);
        $data['todayauctionlive'] = DB::table('auctions')->join('leads', 'leads.id', '=', 'auctions.lead_id')->whereDate('auctions.created_at', '=', $from)
            ->count();
        return view('admin.mis.dealers.vehicleli', $data);






        // if ($query) {
        //     return response()->json(['code' => '200', 'message' => '<span style="color:green">Assigned Successfully <span>']);
        // } else {
        //     return response()->json(['code' => '400', 'message' => '<span style="color:red">Something went wrong<span>']);
        // }
    }

    public   function fiterdealers(Request $request)
    {

        // get the total  bids  on the behalf of the dealers
        $gettotalbids =  DB::table('bid_amounts')->where('auction_id', $request->id)->count();

        //    get delers who took participate in the auction 


        $data['biddeddealers'] = DB::table('bid_amounts')->join('delears', 'delears.id', 'bid_amounts.dealer_id')->where('bid_amounts.auction_id', $request->id)->select('bid_amounts.*', 'delears.name_of_dealership', 'delears.name','delears.id as DID')->orderby('bid_amounts.auction_amount','desc')->get();


        $data['exportid'] =   $request->id;

         $data['nonbiddeddealers'] = DB::table('delears')
            ->leftJoin('bid_amounts', function ($join) use ($request) {
                $join->on('delears.id', '=', 'bid_amounts.dealer_id')
                    ->where('bid_amounts.auction_id', '=', $request->id);
            })
            ->whereNull('bid_amounts.auction_id') // Filter out dealers who are part of the auction
            ->where('delears.is_active', 1)
            ->where('delears.status', 1)
            ->select('delears.*')
            ->get();


        


        $bidder =  view('admin.mis.dealers.bidder',$data)->render();
        $nonbidder =  view('admin.mis.dealers.non-bidder',$data)->render();

        return response()->json(['code'=>200,'bidder'=>$bidder,'nonbidder'=>$nonbidder,'totalbids'=>$gettotalbids]);
        
    }

    public function exportdealer(Request $request){
        return Excel::download(new DealerExport($request->id), 'non-bidders.xlsx');
    }

    public function exportdataauction(Request $request){
        $from = $request->post('from') ?? '';
        $to = $request->post('to') ?? '';
    
        $query = DB::table('auctions')
            ->join('leads', 'leads.id', '=', 'auctions.lead_id')
            ->leftJoin('bid_amounts', 'bid_amounts.auction_id', '=', 'auctions.id')
            ->select(
                'leads.brand',
                'leads.model',
                'auctions.id',
                'leads.unique_id',
                'auctions.auction_id',
                'auctions.fmv_amount',
                'auctions.created_at',
                DB::raw('COUNT(bid_amounts.id) as total_bids'),
                DB::raw('MAX(bid_amounts.auction_amount) as max_bid_amount') // Calculate the maximum bid amount
            )
            ->groupBy('auctions.id', 'leads.brand', 'leads.model', 'auctions.created_at')
            ->having('total_bids', '>', 0)
            ->orderby('auctions.created_at', 'desc');
    
        if ($from !== '' && $to == '') {
            $query->where(function ($query) use ($from) {
                $query->whereDate('auctions.start_date', '=', $from)
                    ->orWhereDate('auctions.created_at', '>=', $from)
                    ->orWhereDate('auctions.updated_at', '>=', $from);
            });
        }
    
        if ($from !== '' && $to !== '') {
            $query->where(function ($query) use ($from, $to) {
                $query->whereBetween('auctions.created_at', [$from, $to])
                    ->orWhereBetween('auctions.updated_at', [$from, $to]);
            });
        }
    
        $result = $query->get();
    
        // Calculate total auctions and total bids
        $allauction = $result->count();
        $totalbids = $result->sum('total_bids');
    
        // Prepare data to pass to the export class
        $data = [
            'results' => $result,
            'allauction' => $allauction,
            'totalbids' => $totalbids,
        ];
    
        // Export data to Excel
        return Excel::download(new AuctionExport($data), 'auctions_data.xlsx');
    
    }

    public function customervisits(Request $request)
    {
        $data['vistis'] = DB::table('customervisits')->where('add_by', $request->id)->paginate(25);
        return view('admin.mis.visits.list', $data);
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


    public function getraconversation(Request $request)
    {

          $getleadid =   DB::table('auctions')->where('id',$request->id)->first();
         $data['raconversation'] =CustomerNegotition::with('User')->where('lead_id', $getleadid->lead_id)->orderby('id', 'desc')->get();
        return view('admin.mis.dealers.raconversation', $data);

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
    public function edit($id)
    {
        //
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
        //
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

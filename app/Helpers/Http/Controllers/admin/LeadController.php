<?php

namespace App\Http\Controllers\admin;

use Illuminate\Support\Facades\Notification;
use App\Http\Controllers\Controller;
use App\Http\Requests\LeadValidated;
use App\Http\Requests\User;
use App\Http\Traits\DataTrait;
use App\Models\Assign_lead;
use App\Models\AssignLeadToCJ;
use App\Models\AssignToB2B;
use App\Models\Auction;
use App\Models\Source;
use App\Models\Status;
use Illuminate\Support\Facades\DB;
use App\Models\Team;
use App\Models\leadStatus;
use App\Models\LeadAssignToQc;
use Illuminate\Support\Facades\Validator;
use App\Models\Lead;
use App\Models\User as U;
use App\Models\FurtherAssigned;
use App\Models\SraAssign;
use App\Models\Supervision;
use App\Models\vahanVerify;
use App\Notifications\AssignedLead;
use App\Exports\LeadExport;
use App\Models\CE;
use App\Models\Make;
use App\Models\makemodel;
use App\Models\modelVariant;
use App\Models\modelVarient;;

use Maatwebsite\Excel\Facades\Excel;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeadController extends Controller
{
    use DataTrait;
    public  function storeInventory(Request $request)
    {
        $request->validate([
            'owned_price' => 'required',
            'material' => 'required',
            'subtotal' => 'required',
        ]);
        $data = ['material' => json_encode($request->post('material')), 'cost' => json_encode($request->post('quantity')), 'owned_price' => $request->post('owned_price'), 'lead_id' => $request->post('lead_id'), 'subtotal' => $request->post('subtotal')];

        // check if the data is already added or not
        $count = DB::table('inventory_manage')->where('lead_id', $request->post('lead_id'))->count();


        if ($count == 0) {
            $message = ['message' => 'Inventory  Added Succesfully'];

            $query = DB::table('inventory_manage')->insert($data);
        } else {
            $message = ['message' => 'Inventory  Updated Succesfully'];

            $query = DB::table('inventory_manage')->where('lead_id', $request->post('lead_id'))->update($data);
        }
        if ($query) {
            return back()->with('message', $message);
        } else {
            return  back()->with('error', 'Something Went Wrong');
        }
    }

    
    public   function fectechedleadsrecored(Request $request)
    {
        // get the record on the behalf  of the selected date 
        $data[] = DB::table('leads')->select('id')->whereDate('created_at', $request->post('datevalue'))->count();
        $data[] = DB::table('leads')->select('id')->whereDate('created_at', $request->post('datevalue'))->where('status', 'inspection')->count();
        $data[] = DB::table('leads')->select('id')->whereDate('created_at', $request->post('datevalue'))->where('status', 'inspected')->count();
        $data[] = DB::table('vahaan_details')->select('id')->whereDate('pdrealseddate', $request->post('datevalue'))->where('status', 'inspected')->count();

        $output = '<div class="row">';
        $name =  $status = '';
        foreach ($data as $key => $list) {
            if ($key == 0) {
                $name = 'Total Leads';
                $status = 'today';
            }
            if ($key == 1) {
                $name = 'Inspection';
                $status = 'inspection';
            }
            if ($key == 2) {
                $name = 'Completed Inspection';
                $status = 'inspected';
            }
            if ($key == 3) {
                $name = 'Pd Realeased Price';
                $status = 'inspected';
            }




            $output .= '<div class="col-xl-3 col-md-6">

            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0"> ' . $name . '</p>
                        </div>

                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value" data-target="' . $list . '">' . $list . '</span></h4>';

            if ($key != 3) {
                $output .= ' <a href="' . url('admin/leads/dashboard/' . $status . '/' . $request->post('datevalue')) . '" class="text-decoration-underline">View </a>';
            } else {
                $output .= '<a href="#" class="text-decoration-underline">#</a>';
            }
            $output .= '</div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-soft-success rounded fs-3">
                                <i class="bx bx-dollar-circle text-success"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>';
        }
        $output .= ' </div>';
        echo   $output;
    }
    public static function sentowebsite($id, $table)
    {
        $data['id'] = $id;
        $data['table'] = $table;
        // first get the lead data 
        $leaddata =  Lead::where('id', $id)->select('id', 'website_price')->first();
        $data['website'] =  $leaddata->website_price ?? '';
        return view('admin/leads/senttowebsite', $data);
    }
    public static function sentWebsite(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'rowid' => 'required',
            'table' => 'required',
            'website_price' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {
            $data['website_price'] = $request->post('website_price');
            $data['website_sent_date'] = now();
            $data['website_sent_status'] = 1;


            $query = DB::table($request->table)->where('id', $request->rowid)->update($data);

            if ($query) {
                return response()->json(['code' => 200, 'message' => 'Sent To website successfully']);
            } else {
                return response()->json(['code' => 400, 'message' => 'Something went wrong']);
            }
        }
    }


    public function webenquiries(Request $request)
    {
        $data['enquires'] = DB::table("user_webisterequestforsellcars")->orderby('id', 'desc')->get();
        return view('admin.webenquiries.list', $data);
    }

    public function insertOrUpdate()
    {



        $data = [];
        // return $data;
        modelVarient::insert($data);
    }









    public function ac()
    {
        return view('admin.leads.acinvoice');
    }
    public function index(Request $request)
    {
        // optimised
        $data['leads'] = Lead::with(['Assign' => function ($query) {
            $query->select('id', 'team_id', 'user_id');
        }])->when(getlogindetail('role') == 'Customer Executive', function ($querys) use ($request) {
            $querys->where('add_by', getlogindetail('id'));
        })->orderBy('lead_date', 'desc')->select('id', 'lead_date', 'unique_id', 'cli_name', 'request_for', 'source', 'mobile', 'status')->paginate(20);
        // optimised end


        // optimised
        $data['uncode'] = Lead::select('id', 'unique_id', 'mobile')
            ->when(getlogindetail('role') == 'Customer Executive', function ($query) use ($request) {
                $query->where('add_by', getlogindetail('id'));
            })

            ->get();
        // optimised end


        if ($request->has('lead_id')) {
            $data['leads'] = Lead::with(['Assign' => function ($query) {
                $query->select('id', 'team_id', 'user_id');
            }])->where('id', $request->post('lead_id'))->orderBy('lead_date', 'desc')->select('id', 'lead_date', 'unique_id', 'cli_name', 'request_for', 'source', 'mobile', 'status')->paginate(20);
        }



        return view('admin.leads.list', $data);
    }
    public function dashboardstatus(Request $request)
    {

        $data['leads'] = Lead::with(['Assign' => function ($query) {
            $query->select('id', 'team_id', 'user_id');
        }])
            ->when($request->status  == 'inspection' || $request->status  == 'inspected', function ($querys) use ($request) {
                $querys->where('status', $request->status);
            })
            ->whereDate('created_at', $request->date  ?? now())
            ->select('id', 'lead_date', 'unique_id', 'cli_name', 'request_for', 'source', 'mobile', 'status')->paginate(20);

        return view('admin.leads.list', $data);
    }

    public function inventoryManage(Request $request)
    {
        $data['leads'] = Lead::where('id', $request->id)->get();

        //  first get inventory details
        $data['inventory'] = DB::table('inventory_manage')->where('lead_id', $request->id)->get()->toArray();
        return view('admin.leads.status.inventory-manage', $data);
    }

    public function live()
    {
        $data['auction'] = Lead::with(['Auction' => function ($q) {
            return  $q->where('start_date', date('Y-m-d'))->get();
        }, 'Vahan'])->where('status', 'Auction')->orderby('id', 'desc')->get();


        // $data['report'] = InspectDetail::where('lead_id', $request->id)->get();

        return view('admin.auction.live-auction', $data);
    }
    public function detail(Request $request)
    {
        $auction = Auction::where('auction_id', $request->auction_id)->firstOrFail();
        $getinspectedid = DB::table('inspect_details')->where('lead_id', $auction->lead_id)->select('id')->first();
        $data['carimages'] = (!empty($getinspectedid)) ?
            DB::table('inspected_images')->where('inspect_detail_id', $getinspectedid->id)->get() : '';



        $data['info'] = $auction;
        $data['lead'] = Lead::where('id', $auction->lead_id)->first();
        return view('admin.auction.auction-detail', $data);
    }



    public function viz()
    {
        $data['leads'] = Lead::where('status', 'Auction')->orderBy('lead_date', 'desc')->get();
        return view('admin.leads.list', $data);
    }
    function status(Request $request)
    {

        if ($request->status == 'all') {
            $data['leads'] = Lead::with('Assign')->orderBy('lead_date', 'desc')->paginate(20);
        }
        if ($request->status == 'inspection') {
            $data['leads'] = Lead::with('Assign')->where('status', 'inspection')->orderBy('lead_date', 'desc')->paginate(20);
        }
        if ($request->status == 'inspected') {
            $data['leads'] = Lead::with('Assign')->where('status', 'inspected')->orwhere('status', 'Auction')->orwhere('status', 'Inventory')->orderBy('lead_date', 'desc')->paginate(20);
        }
        if ($request->status == 'declined') {
            $data['leads'] = Lead::with('Assign')->where('status', 'declined')->orderBy('lead_date', 'desc')->paginate(20);
        }
        if ($request->status == 'not-action') {
            $data['leads'] = Lead::with('Assign')->where('status', '')->orderBy('lead_date', 'desc')->paginate(20);
        }
        return view('admin.leads.list', $data);
    }
    public function assignleads(Request $request)
    {
        $team_ids = getteamId(getlogindetail('id'));
        $second = '0';
        if ($request->status == 'buy') {
            $requestFor = 'Buy';
            $second = '1';
        }
        if ($request->status == 'sell') {
            $requestFor = 'Sell';
            $second = '1';
        }
        if ($request->status == 'scrap') {
            $requestFor = 'Scrap';

            $second = '1';
        }
        $data['uncode'] = Lead::select('id', 'unique_id', 'mobile')->get();
        if ($second == '0') {
            if (getlogindetail('role') == 'Manager' || getlogindetail('role') == 'Bdm') {
                if ($team_ids->team_id == 1 || $team_ids->team_id == 3) {
                    $data['leads'] = Assign_lead::with('lead')->orderby('id', 'desc')->paginate(20);
                    $team = getteamId(getlogindetail('id'));
                } else {
                    $data['leads'] = AssignToB2B::with('lead')->where('user_id', getlogindetail('id'))->orderby('id', 'desc')->paginate(20);
                    $team = getteamId(getlogindetail('id'));
                }
                  $qcdatahere = U::where('id', '!=', getlogindetail('id'))
                ->where('role', 'Car Jockey')
                ->orderBy('id', 'desc')->get()->toarray();
                $sr = U::where('id', '!=', getlogindetail('id'))
                    ->where('role', 'Senior Retail Associate')
                    ->orderBy('id', 'desc')->get()->toarray();

                $data['staff']  = array_merge($sr,$qcdatahere) ;
                $data['staff1'] = U::where('id', '!=', getlogindetail('id'))
                    ->where('role', 'Customer Executive')
                    ->orderBy('id', 'desc')->get();
            }

            if (getlogindetail('role') == 'Senior Retail Associate' || getlogindetail('role') == 'Customer Executive') {

                // optimised
                $data['uncode'] = Lead::select('id', 'unique_id', 'mobile')
                    ->when(getlogindetail('role') == 'Customer Executive', function ($query) use ($request) {
                        $query->where('add_by', getlogindetail('id'));
                    })

                    ->get();
                // optimised end
                if (getlogindetail('role') == 'Customer Executive') {
                    $data['leads'] = CE::with('lead')->where('assigned_user', getlogindetail('id'))->orderby('id', 'desc')->paginate(20);
                } else {

                    $data['leads'] = SraAssign::with('lead')->where('assigned_user', getlogindetail('id'))->orderby('id', 'desc')->paginate(20);
                    if ($request->has('lead_id')) {
                          $data['leads'] = SraAssign::with(['lead' => function ($query){
                          
                        }])->where('lead_id',$request->lead_id)->where('assigned_user', getlogindetail('id'))->orderby('id', 'desc')->paginate(20);
                    }
            
                }
                $team = getteamId(getlogindetail('id'));

                $ourstaff = U::where('team_id', $team->team_id)->where('id', '!=', getlogindetail('id'))->where('role', 'Retail Associate')->orwhere('role', 'Quality Check')->orderBy('id', 'desc')->get()->toArray();
                // but sra can also assign to the 2nd department manager
                // $anotherstaff =    U::where('role', 'Manager')->where('team_id', '!=', $team_ids->team_id)->where('role', '')->get()->toArray();
                $data['staff'] = $ourstaff;
                $data['staff1'] = U::where('id', '!=', getlogindetail('id'))
                    ->orwhere('role', 'Customer Executive')
                    ->orderBy('id', 'desc')->get();
                return view('admin.leads.srassigned', $data);
            }
            if ($request->has('lead_id')) {

                if (getlogindetail('role') == 'Manager' || getlogindetail('role') == 'Bdm') {
                    if ($team_ids->team_id == 1) {
                        $data['leads'] = Assign_lead::with('lead')->where('team_id', $team_ids->team_id)->where('lead_id', $request->post('lead_id'))->orderby('id', 'desc')->paginate(20);
                        $team = getteamId(getlogindetail('id'));
                    } else {
                        $data['leads'] = AssignToB2B::with('lead')->where('user_id', getlogindetail('id'))->where('lead_id', $request->post('lead_id'))->orderby('id', 'desc')->paginate(20);
                        $team = getteamId(getlogindetail('id'));
                    }
                    $data['staff'] = U::where('team_id', $team->team_id)->where('id', '!=', getlogindetail('id'))->where('role', 'Senior Retail Associate')->orderBy('id', 'desc')->get();
                }

                if (getlogindetail('role') == 'Senior Retail Associate') {
                    $data['leads'] = SraAssign::with('lead')->where('assigned_user', getlogindetail('id'))->where('lead_id', $request->post('lead_id'))->orderby('id', 'desc')->paginate(20);
                    $team = getteamId(getlogindetail('id'));

                    $ourstaff = U::where('team_id', $team->team_id)->where('id', '!=', getlogindetail('id'))->where('role', 'Retail Associate')->orderBy('id', 'desc')->get()->toArray();
                    // but sra can also assign to the 2nd department manager
                    $anotherstaff =    U::where('role', 'Manager')->where('team_id', '!=', $team_ids->team_id)->get()->toArray();
                    $data['staff'] = array_merge($ourstaff, $anotherstaff);
                    return view('admin.leads.srassigned', $data);
                }
            }
        } else {
            if (getlogindetail('role') == 'Manager') {
                $data['leads'] =  Assign_lead::with(['lead' => function ($q) use ($requestFor) {
                    return $q->where('request_for', $requestFor)->get();
                }])->where('team_id', $team_ids->team_id)->orderby('id', 'desc')->paginate(20);
                $team = getteamId(getlogindetail('id'));

                // $data['staff'] = U::where('team_id', $team->team_id)->where('id', '!=', getlogindetail('id'))->where('role', 'Senior Retail Associate')->orderBy('id', 'desc')->get();

                $data['staff'] = U::where('id', '!=', getlogindetail('id'))
                    ->where('role', 'Senior Retail Associate')
                    ->orderBy('id', 'desc')->get();
                $data['staff1'] = U::where('id', '!=', getlogindetail('id'))
                    ->where('role', 'Customer Executive')
                    ->orderBy('id', 'desc')->get();
            }

            if (getlogindetail('role') == 'Senior Retail Associate') {
                $data['leads'] = SraAssign::with('lead')->where('assigned_user', getlogindetail('id'))->where('request_for', $requestFor)->orderby('id', 'desc')->paginate(20);
                $team = getteamId(getlogindetail('id'));

                $data['staff'] =  U::where('team_id', $team->team_id)->where('id', '!=', getlogindetail('id'))->where('role', 'Retail Associate')->orderBy('id', 'desc')->get();


                return view('admin.leads.srassigned', $data);
            }

            if ($request->has('lead_id')) {

                if (getlogindetail('role') == 'Manager') {
                    $data['leads'] =  Assign_lead::with(['lead' => function ($q) use ($requestFor) {
                        return $q->where('request_for', $requestFor)->get();
                    }])->where('team_id', $team_ids->team_id)->Where('lead_id', $request->post('lead_id'))->orderby('id', 'desc')->paginate(20);
                    $team = getteamId(getlogindetail('id'));

                    $data['staff'] = U::where('team_id', $team->team_id)->where('id', '!=', getlogindetail('id'))->where('role', 'Senior Retail Associate')->orderBy('id', 'desc')->get();
                }

                if (getlogindetail('role') == 'Senior Retail Associate') {
                    $data['leads'] = SraAssign::with('lead')->where('assigned_user', getlogindetail('id'))->where('request_for', $requestFor)->Where('lead_id', $request->post('lead_id'))->orderby('id', 'desc')->paginate(20);
                    $team = getteamId(getlogindetail('id'));

                    $data['staff'] =  U::where('team_id', $team->team_id)->where('id', '!=', getlogindetail('id'))->where('role', 'Retail Associate')->orderBy('id', 'desc')->get();


                    return view('admin.leads.srassigned', $data);
                }
            }
        }

        // else {
        //     $data['leads'] = FurtherAssigned::with('lead')->where('assigned_user', getlogindetail('id'))->get();
        // }
        //    return $data['leads'] = Assign_lead::with(['Assign'=>function($query){
        //         $query->where('team_id',);
        //     }])->get();

        return view('admin.leads.assigned', $data);
    }
    public function userLeads()
    {
        $data['leads'] = FurtherAssigned::with('lead')->where('assigned_user', getlogindetail('id'))->get();
        $data['staff'] =  Supervision::with('Users')->where('supervisor_id', getlogindetail('id'))->get();
        return view('admin.leads.userleads', $data);
    }
    public function today(Request $request)
    {

        if (getlogindetail('role') == 'admin' || getlogindetail('role') == 'Bdm') {
            if ($request->status == 'inspection') {
                $data['leads'] =   $this->inspectionchecked2('inspection');
                return view('admin.leads.status.manager_inspection', $data);
            }
            if ($request->status == 'inspected') {

                $data['leads'] =   $this->inspectionchecked5('inspected');
                $data['staff'] =  U::where('role', 'Manager')->where('team_id', '!=', '1')->get();
                return view('admin.leads.status.manager_inspection', $data);
            }
            if ($request->status == 'auction') {

                $data['leads'] =   $this->inspectionchecked2('auction');
                $data['staff'] =  U::where('role', 'Manager')->where('team_id', '!=', '1')->get();
                return view('admin.leads.status.manager_auction', $data);
            }
            if ($request->status == 'inventory') {

                $data['leads'] =   $this->inspectionchecked2222('inventory');
                $data['staff'] =  U::where('role', 'Manager')->where('team_id', '!=', '1')->get();
                return view('admin.leads.status.inventory', $data);
            }
        }
        if (getlogindetail('role') == 'Manager') {
            $team_ids = getteamId(getlogindetail('id'));
            $teamiddd = $team_ids->team_id;

            if ($teamiddd > 1) {
                if ($request->status == 'today-contacted') {
                    $data['leads'] = AssignToB2B::with('lead')->where('user_id', getlogindetail('id'))->orderby('id', 'desc')->whereDate('created_at', date('Y-m-d'))->get();
                    return view('admin.leads.status.todaymanager', $data);
                }
            } else {

                if ($request->status == 'today-contacted') {
                    $data['leads'] = Assign_lead::with('lead')->where('user_id', getlogindetail('id'))->orderby('id', 'desc')->whereDate('created_at', date('Y-m-d'))->get();
                    return view('admin.leads.status.todaymanager', $data);
                }
                if ($request->status == 'pending') {
                    $data['leads'] = Lead::with(['User' => function ($q) use ($teamiddd) {
                        return $q->where('team_id', $teamiddd);
                    }])->where('status', 'pending')->orderby('id', 'desc')->get();
                }
            }


            if ($request->status == 'declined') {
                $data['leads'] = Lead::with(['User' => function ($q) use ($teamiddd) {
                    return $q->where('team_id', $teamiddd);
                }])->where('status', 'declined')->orderby('id', 'desc')->get();
            }
            if ($request->status == 'materialised') {
                $data['leads'] = Lead::with(['User' => function ($q) use ($teamiddd) {
                    return $q->where('team_id', $teamiddd);
                }])->where('status', 'materialised')->orderby('id', 'desc')->get();
            }
            if ($request->status == 'inspection') {
                $data['leads'] =   $this->inspectionchecked(getlogindetail('id'), 'inspection', 'assign_leads', 'user_id');
                return view('admin.leads.status.manager_inspection', $data);
            }
            if ($request->status == 'inspected') {
                $data['leads'] =   $this->inspectionchecked21(getlogindetail('id'), 'assign_leads', 'user_id');
                $data['staff'] =  U::where('role', 'Manager')->where('team_id', '!=', '1')->get();
                return view('admin.leads.status.manager_inspection', $data);
            }
            if ($request->status == 'auction') {
                $data['leads'] =   $this->inspectionchecked(getlogindetail('id'), 'auction', 'assign_leads', 'user_id');
                $data['staff'] =  U::where('role', 'Manager')->where('team_id', '!=', '1')->get();
                return view('admin.leads.status.manager_auction', $data);
            }
            return view('admin.leads.status.status', $data);
        }
        if (getlogindetail('role') == 'Senior Retail Associate') {
            $team = getteamId(getlogindetail('id'));
            // $data['staff'] = U::where('team_id', $team->team_id)->where('id', '!=', getlogindetail('id'))->where('role', 'Retail Associate')->orderBy('id', 'desc')->get();

            // $ourstaff = U::where('team_id', $team->team_id)->where('id', '!=', getlogindetail('id'))->where('role', 'Quality Check')->orwhere('role', 'Quality Check')->orderBy('id', 'desc')->get()->toArray();
            // but sra can also assign to the 2nd department manager
            // $anotherstaff =    U::where('role', 'Manager')->where('team_id', '!=', $team->team_id)->get()->toArray();

            $ourstaff = U::where('team_id', $team->team_id)->where('id', '!=', getlogindetail('id'))->where('role', 'Quality Check')->orwhere('role', 'Retail Associate')->orderBy('id', 'desc')->get()->toArray();


            $data['staff'] = $ourstaff;


            if ($request->status == 'today-contacted') {
                $data['leads'] = SraAssign::with('lead')->where('assigned_user', getlogindetail('id'))->orderby('id', 'desc')->where('status', null)->whereDate('created_at', date('Y-m-d'))->get();
            }
            if ($request->status == 'pending') {
                $data['leads'] =   $this->leadsAssigned(new SraAssign, 'pending');
            }
            if ($request->status == 'declined') {
                $data['leads'] =   $this->leadsAssigned(new SraAssign, 'declined');
            }
            if ($request->status == 'materialised') {
                $data['leads'] =   $this->leadsAssigned(new SraAssign, 'materialised');
            }
            if ($request->status == 'inspection') {
                $data['leads'] =   $this->inspectionchecked(getlogindetail('id'), 'inspection', 'sra_assigns', 'assigned_user');
                return view('admin.leads.status.manager_inspection', $data);
            }
            if ($request->status == 'inspect') {
                $data['leads'] =   $this->inspectionchecked21(getlogindetail('id'), 'sra_assigns', 'assigned_user');
                return view('admin.leads.status.manager_inspection', $data);
            }
            if ($request->status == 'all') {
                $data['leads'] = SraAssign::with('lead')->where('assigned_user', getlogindetail('id'))->orderby('id', 'desc')->get();
            }
            return view('admin.leads.status.srastatus', $data);
        }
        if (getlogindetail('role') == 'Retail Associate') {
            if ($request->status == 'today-contacted') {
                $data['leads'] = FurtherAssigned::with('lead')->where('assigned_user', getlogindetail('id'))->orderby('id', 'desc')->where('status', null)->whereDate('created_at', date('Y-m-d'))->get();
            }
            if ($request->status == 'pending') {
                $data['leads'] =   $this->leadsAssigned(new FurtherAssigned, 'pending');
            }
            if ($request->status == 'declined') {
                $data['leads'] =   $this->leadsAssigned(new FurtherAssigned, 'declined');
            }
            if ($request->status == 'materialised') {
                $data['leads'] =   $this->leadsAssigned(new FurtherAssigned, 'materialised');
            }
            if ($request->status == 'inspection') {
                $data['leads'] =   $this->inspectionchecked(getlogindetail('id'), 'inspection', 'further_assigneds', 'assigned_user');
                return view('admin.leads.status.manager_inspection', $data);
            }
            if ($request->status == 'inspect') {
                $data['leads'] =   $this->inspectionchecked21(getlogindetail('id'), 'further_assigneds', 'assigned_user');
                return view('admin.leads.status.manager_inspection', $data);
            }
            if ($request->status == 'all') {
                $data['leads'] = FurtherAssigned::with('lead')->where('assigned_user', getlogindetail('id'))->orderby('id', 'desc')->get();
            }
            return view('admin.leads.status.rastatus', $data);
        }
        if (getlogindetail('role') == 'Quality Check') {
            if ($request->status == 'today-contacted') {
                $data['leads'] = LeadAssignToQc::with('lead')->where('qc_id', getlogindetail('id'))->orderby('id', 'desc')->where('status', null)->whereDate('created_at', date('Y-m-d'))->get();
            }
            if ($request->status == 'pending') {
                $data['leads'] =   $this->leadsAssigned1(new LeadAssignToQc, 'pending', 'qc_id');
            }
            if ($request->status == 'declined') {
                $data['leads'] =   $this->leadsAssigned(new LeadAssignToQc, 'declined', 'qc_id');
            }
            if ($request->status == 'materialised') {
                $data['leads'] =   $this->leadsAssigned(new LeadAssignToQc, 'materialised', 'qc_id');
            }
            if ($request->status == 'inspection') {
                $data['leads'] =   $this->inspectionchecked2(getlogindetail('id'), 'inspection', 'lead_assign_to_qcs', 'qc_id');
                // $data['leads'] =   $this->inspectionchecked(getlogindetail('id'), 'inspection', 'lead_assign_to_qcs', 'qc_id');
                return view('admin.leads.status.manager_inspection', $data);
            }
            if ($request->status == 'inspect') {
                $data['leads'] =   $this->inspectionchecked5(getlogindetail('id'), 'lead_assign_to_qcs', 'qc_id');
                return view('admin.leads.status.manager_inspection', $data);
            }
            if ($request->status == 'all') {
                $data['leads'] = FurtherAssigned::with('lead')->where('assigned_user', getlogindetail('id'))->orderby('id', 'desc')->get();
            }
            return view('admin.leads.status.rastatus', $data);
        }
        if (getlogindetail('role') == 'Price Discovery') {
            if ($request->status == 'today') {
                $data['leads'] = $this->pdreport();
                //   return     $data['leads'] =   vahanVerify::with('lead')->where('pd_id',getlogindetail('id'))->get();
            }
            if ($request->status == 'inspected') {

                $data['leads'] =   $this->inspectionchecked5('inspected');
                $data['staff'] =  U::where('role', 'Manager')->where('team_id', '!=', '1')->get();
                return view('admin.leads.status.manager_inspection', $data);
            }

            return view('admin.leads.status.pdstatus', $data);
        }
    }
    public function qctoday(Request $request)
    {
        $data['staff'] =  Supervision::with('Users')->where('supervisor_id', getlogindetail('id'))->get();
        if ($request->status == 'today-contacted') {
            $data['leads'] = LeadAssignToQc::with('lead')
                ->where('qc_id', getlogindetail('id'))
                ->orderby('id', 'desc')
                ->where('assigned_date', date('Y-m-d'))
                ->where('status', null)
                ->orwhere('status', 'pending')
                ->get();
        }
        // if ($request->status == 'declined' || $request->status == 'inspection'|| $request->status == 'pending') {
        //     $data['leads'] = FurtherAssigned::with('lead')->where('assigned_user', getlogindetail('id'))->orderby('id','desc')->where('status',$request->status)->get();
        // }
        // if ($request->status == 'all') {
        //     $data['leads'] = FurtherAssigned::with('lead')->where('assigned_user', getlogindetail('id'))->orderby('id','desc')->get();
        // }
        // if($request->status == 'pending'){
        //     $data['leads'] = leadStatus::with('lead')->where('add_by', getlogindetail('id'))->where('status','Not Interested')->get();
        // }
        //  $data['leads'] = leadStatus::with('lead')->where('add_by', getlogindetail('id'))->get();
        return view('admin.leads.qcleads', $data);
    }
    public function qcleads()
    {
        $data['leads'] = LeadAssignToQc::with('lead')->where('qc_id', getlogindetail('id'))->get();
        $data['staff'] =  Supervision::with('Users')->where('supervisor_id', getlogindetail('id'))->get();
        return view('admin.leads.qcleads', $data);
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['users'] = U::where('role', 'Manager')->where('team_id', 1)->get();
        $data['teams'] = Team::all();
        $data['source'] = Source::all();
        $data['status'] = Status::all();
        return view('admin.leads.add', $data);
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(LeadValidated $leadValidated)
    {
        // return $leadValidated->all();
        // if(empty($leadValidated->assignedid)){
        //     $error = ['error' => 'Please assign this lead through the popup that  will be open after selecting the dropdown of assign user!'];
        //     return back()->with('error', $error);
        // }
        $getlastid = Lead::orderBy('id', 'desc')->select('id', 'unique_id', 'mobile')->first();
        if (!empty($getlastid->unique_id)) {
            $unique_id = str_replace("UNC-", "", $getlastid->unique_id);
            $code = "UNC-" . ($unique_id + 1);
        } else {
            $code = "UNC-100";
        }
        $team_ids =  getteamId($leadValidated->user_id);
        if ($leadid =  Lead::insertGetId(array_merge($leadValidated->except('_token', '_method'), ['created_at' => now(), 'unique_id' => $code, 'add_by' => getlogindetail('id')]))) {
            Assign_lead::insert(['lead_id' => $leadid, 'user_id' => $leadValidated->user_id, 'team_id' => $team_ids->team_id, 'created_at' => now(), 'asigned_by' => getlogindetail('id')]);
            // notification and user info
            $userInfo = U::where('id', $leadValidated->user_id)->first();
            $userSchema = ['lead_id' => $leadid, 'message' => $userInfo->name . ' you have assigned a new Lead'];
            $use = U::where('id', $leadValidated->user_id)->get();
            Notification::send($use, new AssignedLead($userSchema));
            $message = ['message' => 'Lead Added Succesfully'];
        } else {
            $message = ['message' => 'Something Went Wrong'];
        }
        if (getlogindetail('role') == 'admin') {
            return redirect('admin/leads')->with('message', $message);
        } else {
            return back()->with('message', $message);
        }
    }
    public function edit(Request $request)
    {
        // get the team and user id from asssign lead table
        $assigneduserdetail = Assign_lead::where('lead_id', $request->lead)->first();
        $data['assignedid'] = $assigneduserdetail['user_id'];
        $data['assigned_team_id'] = $assigneduserdetail['team_id'];
        $data['lead'] = Lead::find($request->lead);
        $data['users'] = U::where('role', 'Manager')->where('team_id', 1)->get();
        $data['teams'] = Team::all();
        $data['source'] = Source::all();
        $data['status'] = Status::all();
        $data['assign'] = Assign_lead::all();
        return view('admin.leads.edit', $data);
    }
    public function update(LeadValidated $leadValidated)
    {
        // return $leadValidated->all();
        $team_ids =  getteamId($leadValidated->user_id);
        if (Lead::where('id', $leadValidated->lead)->update(array_merge($leadValidated->except('_token', '_method', 'lead_id', 'assignedid', 'assigned_team_id'), ['updated_at' => now()]))) {
            $matchThese = ['lead_id' => $leadValidated->lead,];
            Assign_lead::updateOrCreate($matchThese, ['user_id' => $leadValidated->user_id, 'team_id' =>  $team_ids->team_id]);
            $message = ['message' => 'Lead Updated Succesfully'];
        } else {
            $message = ['message' => 'Something Went Wrong'];
        }
        if (getlogindetail('role') == 'admin') {
            return redirect('admin/leads')->with('message', $message);
        } else {
            return back()->with('message', $message);
        }
    }
    public function assignedsra(Request $request)
    {
        $matchThese = ['lead_id' => $request->id,];
        // GET THE ROLE FIRST 
        $userrole = U::where('id',  $request->flag)->select('id', 'role')->first();
        if ($userrole->role == 'Senior Retail Associate') {
            $query = SraAssign::updateOrCreate($matchThese, ['assigned_user' =>   $request->flag, 'lead_id' =>  $request->id, 'assigned_by' => getlogindetail('id'), 'created_at' => date('Y-m-d H:i:s')]);
        }
        if ($userrole->role == 'Customer Executive') {
            $query = CE::updateOrCreate($matchThese, ['assigned_user' =>   $request->flag, 'lead_id' =>  $request->id, 'assigned_by' => getlogindetail('id'), 'created_at' => date('Y-m-d H:i:s')]);
        }
        if ($userrole->role == 'Car Jockey') {
            $query = AssignLeadToCJ::updateOrCreate($matchThese, ['cj_id' =>   $request->flag, 'lead_id' =>  $request->id, 'assigned_by' => getlogindetail('id')]);

        }
        if ($query) {
            // notification and user info
            $userInfo = U::where('id', $request->flag)->first();
            $userSchema = ['lead_id' => $request->id, 'message' => $userInfo->name . ' you have assigned a new Lead'];
            $use = U::where('id', $request->flag)->get();
            Notification::send($use, new AssignedLead($userSchema));
            return response()->json(['code' => '200', 'message' => 'Assigned Successfully']);
        } else {
            return response()->json(['code' => '400', 'message' => 'Something went wrong']);
        }
    }
    public function assignedFurther(Request $request)
    {
        $matchThese = ['lead_id' => $request->id,];






        // first get the role  on the behalg of the role assign lead to the differenct table
        $checkteam = U::where('id', $request->flag)->first();
        if ($checkteam->role == 'Retail Associate') {
            $query = FurtherAssigned::updateOrCreate($matchThese, ['assigned_user' =>   $request->flag, 'lead_id' =>  $request->id, 'assigned_by' => getlogindetail('id'), 'created_at' => date('Y-m-d H:i:s')]);
        }
        if ($checkteam->role == 'Manager') {
            $query = AssignToB2B::updateOrCreate($matchThese, ['user_id' =>   $request->flag, 'lead_id' =>  $request->id, 'assigned_by' => getlogindetail('id'), 'created_at' => date('Y-m-d H:i:s'), 'team_id' => $checkteam->team_id]);
        }
        if ($checkteam->role == 'Quality Check') {
            $query =  LeadAssignToQc::updateOrCreate(
                $matchThese,
                [
                    'qc_id' =>   $request->flag,
                    'lead_id' =>  $request->id,
                    'assigned_by' => getlogindetail('id')
                ]
            );
        }
        if ($query) {
            // notification and user info
            $userInfo = U::where('id', $request->flag)->first();
            $userSchema = ['lead_id' => $request->id, 'message' => $userInfo->name . ' you have assigned a new Lead'];
            $use = U::where('id', $request->flag)->get();
            Notification::send($use, new AssignedLead($userSchema));
            return response()->json(['code' => '200', 'message' => '<span style="color:green">Assigned Successfully <span>']);
        } else {
            return response()->json(['code' => '400', 'message' => '<span style="color:red">Something went wrong<span>']);
        }
    }
    public function assignedFurtherQC(Request $request)
    {
        $matchThese = ['lead_id' => $request->id,];
        $query = LeadAssignToQc::updateOrCreate($matchThese, ['qc_id' =>   $request->flag, 'lead_id' =>  $request->id, 'assigned_by' => getlogindetail('id')]);
        if ($query) {
            // notification and user info
            $userInfo = U::where('id', $request->flag)->first();
            $userSchema = ['lead_id' => $request->id, 'message' => $userInfo->name . ' you have assigned a new Lead'];
            $use = U::where('id', $request->flag)->get();
            Notification::send($use, new AssignedLead($userSchema));
            return response()->json(['code' => '200', 'message' => '<span style="color:green">Assigned Successfully <span>']);
        } else {
            return response()->json(['code' => '400', 'message' => '<span style="color:red">Something went wrong<span>']);
        }
    }
    public function assignedFurtherCJ(Request $request)
    {
        $matchThese = ['lead_id' => $request->id,];
        $query = AssignLeadToCJ::updateOrCreate($matchThese, ['cj_id' =>   $request->flag, 'lead_id' =>  $request->id, 'assigned_by' => getlogindetail('id')]);
        if ($query) {
            // update the  status of  the  qc table leads
            LeadAssignToQc::where('lead_id', $request->id)->update(['status' => 'inspection']);
            // notification and user info
            $userInfo = U::where('id', $request->flag)->first();
            $userSchema = ['lead_id' => $request->id, 'message' => $userInfo->name . ' you have assigned a new Lead'];
            $use = U::where('id', $request->flag)->get();
            Notification::send($use, new AssignedLead($userSchema));
            return response()->json(['code' => '200', 'message' => '<span style="color:green">Assigned Successfully <span>']);
        } else {
            return response()->json(['code' => '400', 'message' => '<span style="color:red">Something went wrong<span>']);
        }
    }
    public function assignedFurtherCJ1(Request $request)
    {
        $matchThese = ['lead_id' => $request->id,];
        $query = AssignLeadToCJ::updateOrCreate($matchThese, ['cj_id' =>   $request->flag, 'status' => 'inspection', 'lead_id' =>  $request->id, 'assigned_by' => getlogindetail('id')]);
        if ($query) {
            LeadAssignToQc::where('lead_id', $request->id)->update(['status' => 'inspection']);
            // notification and user info
            $userInfo = U::where('id', $request->flag)->first();
            $userSchema = ['lead_id' => $request->id, 'message' => $userInfo->name . ' you have assigned a new Lead'];
            $use = U::where('id', $request->flag)->get();
            Notification::send($use, new AssignedLead($userSchema));
            return response()->json(['code' => '200', 'message' => '<span style="color:green">Assigned Successfully <span>']);
        } else {
            return response()->json(['code' => '400', 'message' => '<span style="color:red">Something went wrong<span>']);
        }
    }
    public function assignedFurtherDepartment(Request $request)
    {
        $team_ids =  getteamId($request->flag);
        $matchThese = ['lead_id' => $request->id,];
        $query = AssignToB2B::updateOrCreate($matchThese, ['user_id' =>   $request->flag, 'lead_id' =>  $request->id, 'assigned_by' => getlogindetail('id'), 'team_id' => $team_ids->team_id]);
        if ($query) {
            // LeadAssignToQc::where('lead_id', $request->id)->update(['status' => 'sendtoB2B']);
            // notification and user info
            $userInfo = U::where('id', $request->flag)->first();
            $userSchema = ['lead_id' => $request->id, 'message' => $userInfo->name . ' you have assigned a new Lead'];
            $use = U::where('id', $request->flag)->get();
            Notification::send($use, new AssignedLead($userSchema));
            return response()->json(['code' => '200', 'message' => '<span style="color:green">Assigned Successfully <span>']);
        } else {
            return response()->json(['code' => '400', 'message' => '<span style="color:red">Something went wrong<span>']);
        }
    }
    public function details(Request $request)
    {
        // get the team and user id from asssign lead table
        $assigneduserdetail = Assign_lead::where('lead_id', $request->id)->first();
        $data['assignedid'] = $assigneduserdetail['user_id'];
        $data['assigned_team_id'] = $assigneduserdetail['team_id'];
         $data['lead'] = Lead::find($request->id);
        $data['users'] = U::where('role', 'Manager')->get();
        $data['teams'] = Team::all();
        $data['source'] = Source::all();
        $data['status'] = Status::all();
        $data['assign'] = Assign_lead::all();
        if (getlogindetail('role') == 'admin'  || getlogindetail('role') == 'Manager'   || getlogindetail('role') == 'Retail Associate' || getlogindetail('role') == 'Customer Executive') {
            $data['disabled'] = '';
        } else {
            $data['disabled'] = 'disabled';
        }
        $data['staff'] =  Supervision::with('Users')->where('supervisor_id', getlogindetail('id'))->get();

        return view('admin.leads.detail', $data);
    }
    public function history(Request $request)
    {
        return view('admin.leads.history-status');
    }
    public function verify(Request $request)
    {
        // get the team and user id from asssign lead table
        $assigneduserdetail = Assign_lead::where('lead_id', $request->id)->first();
        $data['assignedid'] = $assigneduserdetail['user_id'];
        $data['assigned_team_id'] = $assigneduserdetail['team_id'];
        $data['lead'] = Lead::find($request->id);
        $data['vahaan_details'] = vahanVerify::where('lead_id', $request->id)->get();
        $data['users'] = U::where('role', 'Manager')->get();
        $data['teams'] = Team::all();
        $data['source'] = Source::all();
        $data['status'] = Status::all();
        $data['assign'] = Assign_lead::all();
        if (getlogindetail('role') == 'admin'  || getlogindetail('role') == 'Manager'   || getlogindetail('role') == 'Quality Check') {
            $data['disabled'] = '';
        } else {
            $data['disabled'] = 'disabled';
        }
        // $data['staff'] =  Supervision::with('Users')->where('supervisor_id', getlogindetail('id'))->get();
        // $data['detail'] = Lead::where('id', $request->id)->first();
        // $data['status'] = Status::all();
        // $data['remarks'] = leadStatus::with('User')->where('lead_id', $request->id)->get();
        $data['staff'] =  DB::table('supervisions')
            ->leftJoin('users', 'users.id', '=', 'supervisions.subordinate_id')
            ->where('supervisions.supervisor_id', getlogindetail('id'))
            ->where('users.role', 'Price Discovery')
            ->get();
        return view('admin.leads.vahaan.verify', $data);
    }
    public function updatestatus(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'lead_id' => 'required',
            'status' => 'required',
        ]);
        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {
            if ($request->status == 'vahaan_verify') {
                $msg = "Vahaan Verified";
                $savedata['vahaan_verify_by'] = getlogindetail('id');
            } else if ($request->status == 'kyc_verify') {
                $msg = 'KYC Verified';
                $savekyc['account_number'] = $request->account_number;
                $savekyc['bank_name'] = $request->bank_name;
                $savekyc['ifsc_code'] = $request->ifsc_code;
                $savekyc['branch'] = $request->branch;
                $savedata['kyc_verify_by'] = getlogindetail('id');
                $savedata['kyc'] = json_encode($savekyc);
                if (empty($request->account_number)) {
                    return response()->json(['code' => 400, 'msg' => 'Please Enter Details']);
                }
            } else if ($request->status == 'payment_added') {
                $msg = 'Payment Done';
                $savedata['repair_amount'] = $request->repair_amount;
                $savedata['pd_id'] = $request->pd_id;
                $savedata['pd_assign_date'] = now();
                // here payment verified by means RFC amount given by QC
                $savedata['payment_verify_by'] = getlogindetail('id');
                if (empty($request->repair_amount)) {
                    return response()->json(['code' => 400, 'msg' => 'Please Enter Details']);
                }
            } else if ($request->status == 'confirmed') {
                $msg = 'Confirmation Done';
                $savedata['confirmed_by'] = getlogindetail('id');
            } else if ($request->status == 'final') {
                $msg = 'Finalize';
                $savedata['final_amount_by'] = getlogindetail('id');
                $savedata['final_amount'] = $request->final_amount;
            }
            $savedata['status'] = $request->status;
            $query = vahanVerify::where('lead_id', $request->lead_id)->update($savedata);
            if (!empty($query)) {
                return response()->json(['code' => 200, 'msg' => $msg]);
            } else {
                return response()->json(['code' => 400, 'msg' => 'Something went wrong']);
            }
        }
    }
    public function updatepdstatus(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'lead_id' => 'required',
            'pd_rfc' => 'required',
            'pd_tcp' => 'required',
            'lead_status' => 'required',
        ], [
            'pd_rfc.required' => 'Enter Your RFC Amount',
            'pd_tcp.required' => 'Enter Your TCP Amount',
            'lead_status.required' => 'Status Required '
        ]);
        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {
            $data['pd_rfc'] = $request->pd_rfc;
            $data['pd_tcp'] = $request->pd_tcp;
            $data['pdrealseddate'] = now();
            Lead::where('id', $request->lead_id)->update(['status' => $request->lead_status]);
            $query = vahanVerify::where('lead_id', $request->lead_id)->update($data);
            if (!empty($query)) {
                return response()->json(['code' => 200, 'msg' => 'Final Price Has  been send successfully']);
            } else {
                return response()->json(['code' => 400, 'msg' => 'Something went wrong']);
            }
        }
    }


    public function export(Request $request)
    {
        return Excel::download(new LeadExport($request->status), 'leads.xlsx');
    }
}

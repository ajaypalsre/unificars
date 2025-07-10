<?php

namespace App\Http\Controllers\admin;

use Illuminate\Support\Facades\Notification;
use App\Http\Controllers\Controller;
use App\Http\Requests\LeadValidated;
use App\Http\Requests\User;
use App\Http\Traits\DataTrait;
use App\Models\Assign_lead;
use App\Models\AssignLeadToCJ;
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
use Illuminate\Http\Request;

class LeadController extends Controller
{
    use DataTrait;
    public function index()
    {
        $data['leads'] = Lead::with('Assign')->orderBy('lead_date', 'desc')->get();
        return view('admin.leads.list', $data);
    }

    public function live()
    {
        $data['auction'] = Lead::with(['Auction' => function ($q) {
            return  $q->where('start_date', date('Y-m-d'))->get();
        }, 'Vahan'])->where('status', 'Auction')->orderby('updated_at', 'desc')->get();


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
         $data['lead']= Lead::where('id',$auction->lead_id)->first();
        return view('admin.auction.auction-detail',$data);
    }



    public function viz()
    {
        $data['leads'] = Lead::where('status', 'Auction')->orderBy('lead_date', 'desc')->get();
        return view('admin.leads.list', $data);
    }
    function status(Request $request)
    {
        if ($request->status == 'all') {
            $data['leads'] = Lead::with('Assign')->orderBy('lead_date', 'desc')->get();
        }
        if ($request->status == 'inspection') {
            $data['leads'] = Lead::with('Assign')->where('status', 'inspection')->orderBy('lead_date', 'desc')->get();
        }
        if ($request->status == 'inspected') {
            $data['leads'] = Lead::with('Assign')->where('status', 'inspected')->orderBy('lead_date', 'desc')->get();
        }
        if ($request->status == 'declined') {
            $data['leads'] = Lead::with('Assign')->where('status', 'declined')->orderBy('lead_date', 'desc')->get();
        }
        if ($request->status == 'not-action') {
            $data['leads'] = Lead::with('Assign')->where('status', '')->orderBy('lead_date', 'desc')->get();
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

        if ($second == '0') {
            if (getlogindetail('role') == 'Manager') {
                $data['leads'] = Assign_lead::with('lead')->where('team_id', $team_ids->team_id)->orderby('id', 'desc')->get();
                $team = getteamId(getlogindetail('id'));
                $data['staff'] = U::where('team_id', $team->team_id)->where('id', '!=', getlogindetail('id'))->where('role', 'Senior Retail Associate')->orderBy('id', 'desc')->get();
            }

            if (getlogindetail('role') == 'Senior Retail Associate') {
                $data['leads'] = SraAssign::with('lead')->where('assigned_user', getlogindetail('id'))->orderby('id', 'desc')->get();
                $team = getteamId(getlogindetail('id'));

                $data['staff'] = U::where('team_id', $team->team_id)->where('id', '!=', getlogindetail('id'))->where('role', 'Retail Associate')->orderBy('id', 'desc')->get();
                return view('admin.leads.srassigned', $data);
            }
        } else {
            if (getlogindetail('role') == 'Manager') {
                $data['leads'] =  Assign_lead::with(['lead' => function ($q) use ($requestFor) {
                    return $q->where('request_for', $requestFor)->get();
                }])->where('team_id', $team_ids->team_id)->orderby('id', 'desc')->get();
                $team = getteamId(getlogindetail('id'));

                $data['staff'] = U::where('team_id', $team->team_id)->where('id', '!=', getlogindetail('id'))->where('role', 'Senior Retail Associate')->orderBy('id', 'desc')->get();
            }

            if (getlogindetail('role') == 'Senior Retail Associate') {
                $data['leads'] = SraAssign::with('lead')->where('assigned_user', getlogindetail('id'))->where('request_for', $requestFor)->orderby('id', 'desc')->get();
                $team = getteamId(getlogindetail('id'));

                $data['staff'] = U::where('team_id', $team->team_id)->where('id', '!=', getlogindetail('id'))->where('role', 'Retail Associate')->orderBy('id', 'desc')->get();
                return view('admin.leads.srassigned', $data);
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

        if (getlogindetail('role') == 'admin') {
            if ($request->status == 'inspection') {
                $data['leads'] =   $this->inspectionchecked2('inspection');
                return view('admin.leads.status.manager_inspection', $data);
            }
            if ($request->status == 'inspected') {
                $data['leads'] =   $this->inspectionchecked2('inspected');
                return view('admin.leads.status.manager_inspection', $data);
            }
        }
        if (getlogindetail('role') == 'Manager') {
            $team_ids = getteamId(getlogindetail('id'));
             $teamiddd = $team_ids->team_id;


            if ($request->status == 'today-contacted') {
                $data['leads'] = Assign_lead::with('lead')->where('user_id', getlogindetail('id'))->orderby('id', 'desc')->whereDate('created_at', date('Y-m-d'))->get();
                return view('admin.leads.status.todaymanager', $data);
            }
            if ($request->status == 'pending') {
                return $data['leads'] = Lead::with(['Assign' => function ($q){
                    return $q->where('user_id', getlogindetail('id'));
                }])->where('status', 'pending')->orderby('id', 'desc')->get();
            }
            if ($request->status == 'declined') {
                return  $data['leads'] = Lead::with(['Assign' => function ($q) {
                    return $q->where('user_id', getlogindetail('id'));
                }])->where('status', 'declined')->orderby('id', 'desc')->get();
            }
            if ($request->status == 'materialised') {
                $data['leads'] = Lead::with(['Assign' => function ($q) {
                    return $q->where('user_id', getlogindetail('id'));
                }])->where('status', 'materialised')->orderby('id', 'desc')->get();
            }
            if ($request->status == 'inspection') {
                $data['leads'] =   $this->inspectionchecked(getlogindetail('id'), 'inspection', 'assign_leads', 'user_id');
                return view('admin.leads.status.manager_inspection', $data);
            }
            if ($request->status == 'inspected') {
                $data['leads'] =   $this->inspectionchecked(getlogindetail('id'), 'inspected', 'assign_leads', 'user_id');
                return view('admin.leads.status.manager_inspection', $data);
            }
            return view('admin.leads.status.status', $data);
        }
        if (getlogindetail('role') == 'Senior Retail Associate') {
            $team = getteamId(getlogindetail('id'));
            $data['staff'] = U::where('team_id', $team->team_id)->where('id', '!=', getlogindetail('id'))->where('role', 'Retail Associate')->orderBy('id', 'desc')->get();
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
                $data['leads'] =   $this->inspectionchecked(getlogindetail('id'), 'inspected', 'sra_assigns', 'assigned_user');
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
                $data['leads'] =   $this->inspectionchecked(getlogindetail('id'), 'inspected', 'further_assigneds', 'assigned_user');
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
                $data['leads'] =   $this->inspectionchecked1(getlogindetail('id'), 'inspection', 'lead_assign_to_qcs', 'qc_id');
                // $data['leads'] =   $this->inspectionchecked(getlogindetail('id'), 'inspection', 'lead_assign_to_qcs', 'qc_id');
                return view('admin.leads.status.manager_inspection', $data);
            }
            if ($request->status == 'inspect') {
                $data['leads'] =   $this->inspectionchecked(getlogindetail('id'), 'inspected', 'lead_assign_to_qcs', 'qc_id');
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

            return view('admin.leads.status.pdstatus', $data);
        }
    }
    public function qctoday(Request $request)
    {
        return "sa";
      return   $data['staff'] =  Supervision::with('Users')->where('supervisor_id', getlogindetail('id'))->get();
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
        $data['users'] = U::where('role', 'Manager')->get();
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
        $getlastid = Lead::orderBy('id', 'desc')->select('id', 'unique_id')->first();
        if (!empty($getlastid->unique_id)) {
            $unique_id = str_replace("UNC-", "", $getlastid->unique_id);
            $code = "UNC-" . ($unique_id + 1);
        } else {
            $code = "UNC-100";
        }
        $team_ids =  getteamId($leadValidated->user_id);
        if ($leadid =  Lead::insertGetId(array_merge($leadValidated->except('_token', '_method'), ['created_at' => now(), 'unique_id' => $code]))) {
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
        $query = SraAssign::updateOrCreate($matchThese, ['assigned_user' =>   $request->flag, 'lead_id' =>  $request->id, 'assigned_by' => getlogindetail('id'), 'created_at' => date('Y-m-d H:i:s')]);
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
        $query = FurtherAssigned::updateOrCreate($matchThese, ['assigned_user' =>   $request->flag, 'lead_id' =>  $request->id, 'assigned_by' => getlogindetail('id'), 'created_at' => date('Y-m-d H:i:s')]);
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
        if (getlogindetail('role') == 'admin'  || getlogindetail('role') == 'Manager'   || getlogindetail('role') == 'Retail Associate') {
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
            Lead::where('id', $request->lead_id)->update(['status' => $request->lead_status]);
            $query = vahanVerify::where('lead_id', $request->lead_id)->update($data);
            if (!empty($query)) {
                return response()->json(['code' => 200, 'msg' => 'Final Price Has  been send successfully']);
            } else {
                return response()->json(['code' => 400, 'msg' => 'Something went wrong']);
            }
        }
    }

    public function raleads($slug)
    {
        if($slug == '1'){

        }else if($slug == '2'){

        }else if($slug == '2'){

        }else{

        }

        return view('admin.leads.raleads');
    }
}

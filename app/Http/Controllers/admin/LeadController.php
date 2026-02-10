<?php

namespace App\Http\Controllers\admin;

use App\Events\LatestAuctionBid;

use App\Models\CurrentLoginAddress;
use App\Models\SoldCarCustomerInfo;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Http;
use App\Models\BookInspection;
use App\Models\InspectedImage;
use Illuminate\Support\Facades\Storage;
use App\Services\WhatsAppService;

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
use App\Models\leadNextCall;

use App\Models\User as U;
use App\Models\FurtherAssigned;
use App\Models\SraAssign;
use App\Models\Supervision;
use App\Models\vahanVerify;
use App\Notifications\AssignedLead;
use App\Exports\LeadExport;
use App\Models\AssignToPrecurement;
use App\Models\LeadDescription;
use App\Models\CE;
use App\Models\Make;
use App\Models\makemodel;
use App\Models\modelVariant;
use App\Models\modelVarient;
;

use App\Models\Website;

use Maatwebsite\Excel\Facades\Excel;
use App\Models\CustomerNegotition;
use App\Models\InspectDetail;
use CustNegogiations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use App\Models\VehicalchallanModel;

use App\Models\Car;
use App\Models\CarLead;
use App\Models\Customer;



class LeadController extends Controller
{
    use DataTrait;

    protected $whatsAppService;

    public function leadAnalytics(Request $request)
{
    // 1. Overview Counts
    $totalListings = Car::count();
    $totalEnquiries = CarLead::count();
    // 2. Listings Analysis (Top Customers who listed cars)
    // Group by customer_id and count cars
    $listingStats = Car::select('customer_id', DB::raw('count(*) as total_cars'))
        ->with('customer') // Eager load customer
        ->whereNotNull('customer_id')
        ->groupBy('customer_id')
        ->orderByDesc('total_cars')
        ->limit(20) // Top 20
        ->get();
    // 3. Enquiry Analysis (Top Enquirers)
    // Group by mobile number (since CarLead might not have customer_id linked directly in all systems)
    $enquiryStats = CarLead::select('mobile', 'name', DB::raw('count(*) as total_enquiries'))
        ->groupBy('mobile', 'name')
        ->orderByDesc('total_enquiries')
        ->limit(20) // Top 20
        ->get();
    // 4. Graph Data - Listings (Last 30 Days)
    $listingsGraphData = Car::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
        ->where('created_at', '>=', now()->subDays(30))
        ->groupBy('date')
        ->orderBy('date')
        ->get();
    // 5. Graph Data - Enquiries (Last 30 Days)
    $enquiriesGraphData = CarLead::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
        ->where('created_at', '>=', now()->subDays(30))
        ->groupBy('date')
        ->orderBy('date')
        ->get();
    return view('admin.leads.analytics', compact(
        'totalListings',
        'totalEnquiries',
        'listingStats',
        'enquiryStats',
        'listingsGraphData',
        'enquiriesGraphData'
    ));
}


    public function challans(Request $request)
    {
        $data['challans'] = DB::table('web_challans')->orderby('id', 'desc')->get();
        return view('admin.leads.challans', $data);
    }
    public function challansinfo(Request $request)
    {
        $data['datashow'] = DB::table('web_challans')->where('id', $request->id)->first();
        return view('admin.leads.challaninfo', $data);
    }

    public function filterData(Request $request)
    {


        $query = DB::table('trackcalls')
            ->join('users', 'users.id', '=', 'trackcalls.user_id')
            ->orderBy('trackcalls.id', 'desc')
            ->select('trackcalls.*', 'users.name', 'users.role');

        // Apply additional filters based on user selection
        if (!empty($request->user_id)) {
            $query->where('trackcalls.user_id', $request->user_id);
        }

        if (!empty($request->date_from) && !empty($request->date_to)) {
            // Both dates are provided, filter between these dates
            $query->whereBetween('trackcalls.created_at', [$request->date_from, $request->date_to]);
        } elseif (!empty($request->date_from)) {
            // Only the "From" date is provided, filter from this date onward
            $query->whereDate('trackcalls.created_at', $request->date_from);
        } elseif (!empty($request->date_to)) {
            // Only the "To" date is provided, filter up to this date
            $query->whereDate('trackcalls.created_at', $request->date_to);
        }

        // Paginate the results
        $filteredData = $query->get();
        $uniquecount = $query->distinct('lead_id')->count();

        $data['traking'] = $filteredData;
        $data['totalshow'] = $filteredData->count();
        $data['uniquecount'] = $uniquecount;
        return view('admin.mis.callstracetable', $data);
    }

    public function tracecall(Request $request)
    {

        $status = $request->status;
        if (in_array($status, ['ca-ce-ra', 'drm'])) {

            $table = ($status == 'ca-ce-ra') ? 'leads' : 'delear';
            $roles = ($status == 'ca-ce-ra') ? ['Customer Associate', 'Customer Executive', 'Retail Associate', 'Manager'] : ['Drm', 'Drm Manager'];
            $data['roles'] = DB::table('users')->whereIn('role', $roles)->where('is_active', 1)->get();
            $data['traking'] = DB::table('trackcalls')->join('users', 'users.id', 'trackcalls.user_id')->where('table', $table)->orderby('trackcalls.id', 'desc')->select('trackcalls.*', 'users.name', 'users.role')->paginate(40);
            return view('admin.mis.callstrace', $data);
        } else {
            return abort(404);
        }
    }
    public function challaninfostore(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'challan_id' => 'required_if:settlement_type,individual|string',
            'leadid' => 'required|integer',
            'settlement_amount' => 'required|numeric',
            'settlement_date' => 'required|date',
            'settlement_files' => 'required|array',
            'settlement_files.*' => 'file|mimes:jpg,jpeg,png,pdf|max:10240', // Validate each file
            'settlement_type' => 'required|string|in:all,individual', // Validate settlement type
        ]);

        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'Validation error', 'errors' => $validator->errors()], 401);
        }

        // Get the challan table data
        $getinfo = DB::table('web_challans')->where('id', $request->leadid)->first();

        if (!empty($getinfo)) {
            $arr = json_decode($getinfo->challan_info, true);

            if ($request->settlement_type == 'all') {
                // If settling all, update only pending challans
                foreach ($arr as $key => $challanData) {
                    if ($challanData['challanStatus'] == 'Pending') {
                        $this->updateChallanData($arr[$key], $request); // Pass by reference
                    }
                }
            } else {
                // If settling individually, update only the specific pending challan
                $onlychallanNumbers = array_column($arr, 'challanNumber');
                $indexOfChallan = array_search($request->challan_id, $onlychallanNumbers);
                if ($indexOfChallan !== false && $arr[$indexOfChallan]['challanStatus'] == 'Pending') {
                    $this->updateChallanData($arr[$indexOfChallan], $request);
                }
            }

            // Save the updated challan_info back to the database
            DB::table('web_challans')
                ->where('id', $request->leadid)
                ->update(['challan_info' => json_encode($arr)]);

            return response()->json(['code' => 200, 'message' => 'Settlement details updated successfully', 'data' => $arr], 200);
        }

        return response()->json(['code' => 404, 'message' => 'Challan not found'], 404);
    }

    // Helper function to update challan data
    private function updateChallanData(&$challanData, $request)
    {
        // Upload files to S3 and get URLs
        $fileUrls = [];
        foreach ($request->file('settlement_files') as $file) {
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('settlements', $filename, 's3');
            $fileUrls[] = [
                'url' => Storage::disk('s3')->url($path),
                'type' => $file->getClientOriginalExtension(), // Get the file type (extension)
            ];
        }

        // Update the challan data with settlement details
        $challanData['settlement_amount'] = $request->settlement_amount;
        $challanData['settlement_date'] = $request->settlement_date;
        $challanData['settlement_files'] = $fileUrls; // Store the file URLs and types
        $challanData['unifi_paid'] = 1;
        $challanData['unifi_paid_date'] = now();
        $challanData['settlement_type'] = $request->settlement_type; // Store the settlement type
    }


    public function __construct(WhatsAppService $whatsAppService)
    {
        $this->whatsAppService = $whatsAppService;
    }

    public function updatescrapstatus(Request $request)
    {

        $matchThese = ['lead_id' => $request->lead_id];
        if ($request->has("disposed_image") && !empty($request->disposed_image)) {
            $file = $request->file('disposed_image');

            $disposed_image = $data['disposed_ceritficate'] = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/prdocx'), $disposed_image);
        }

        $data['add_by'] = getlogindetail('id');
        $data['lead_id'] = $request->lead_id;
        $data['payment_done'] = $request->payment_done;
        $data['is_pickup'] = $request->is_pickup;
        $data['created_at'] = now();
        $data['payment_amount'] = $request->payment_amount;
        $checkTable = DB::table('scrap_updates')->where('lead_id', $request->lead_id)->first();
        if (!empty($checkTable)) {
            $query = DB::table('scrap_updates')->where('lead_id', $request->lead_id)->update($data);
        } else {
            $query = DB::table('scrap_updates')->insert($data);
        }

        $message = ['message' => 'Scrap Maintain successfully'];
        return back()->with(['message' => $message]);
    }

    public function pricerelease(Request $request)
    {
        $qcdatahere = U::where('id', '!=', getlogindetail('id'))

            ->where('role', 'Car Jockey')
            ->where('is_active', 1)
            ->where('branch_id', getlogindetail('branch_id'))

            ->orderBy('id', 'desc')->get()->toarray();
        $sr = U::where('id', '!=', getlogindetail('id'))
            ->where('branch_id', getlogindetail('branch_id'))
            ->where('is_active', 1)

            ->where(function ($query) {
                $query->where('role', 'Senior Retail Associate')
                    ->orWhere('role', 'Bdm');
            })
            ->orderBy('id', 'desc')->get()->toarray();
        $data['staff'] = array_merge($sr, $qcdatahere);
        $data['staff1'] = U::where('id', '!=', getlogindetail('id'))
            ->where('role', 'Customer Executive')
            ->where('is_active', 1)

            ->where('branch_id', getlogindetail('branch_id'))

            ->orderBy('id', 'desc')->get();
        if ($request->status == 'all') {
            $data['leads'] = Lead::where('finalpriceoffer', '!=', '0')->orderby('id', 'desc')->paginate(40);
        } else if ($request->status == 'today') {
            $data['leads'] = Lead::whereDate('customer_offer_date', now())->orderby('id', 'desc')->paginate(40);
        }
        return view('admin.leads.pricerelease', $data);
    }


    public function storeInventory(Request $request)
    {
        $request->validate([
            'owned_price' => 'required',
            'material' => 'required',
            'subtotal' => 'required',
        ]);
        $materials = explode(',', $request->post('materialss'));
        $quantityss = explode(',', $request->post('quantityss'));

        $data = ['material' => json_encode($materials), 'cost' => json_encode($quantityss), 'owned_price' => $request->post('owned_price'), 'lead_id' => $request->post('lead_id'), 'subtotal' => $request->post('subtotal'), 'rfctotal' => $request->post('rfctotal')];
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

            return response()->json(['code' => 200, 'message' => 'Inventory Maintain successfully']);
        } else {
            return response()->json(['code' => 400, 'message' => 'Something went wrong']);
        }
    }


    public function trackagents(Request $request)
    {

        // get calling info
        $data['agents'] = DB::table('users')->where('role', 'Customer Executive')->where('is_active', 1)->get();

        $data['leads'] = [];
        return view('admin.agents.list', $data);
    }



    public function chat(Request $request)
    {
        return view('admin.leads.chat');
    }

    public function getagents(Request $request)
    {

        $data['leads'] = DB::table('c_e_s')->join('leads', 'leads.id', 'c_e_s.lead_id')->where('c_e_s.assigned_user', $request->agent_id)->whereDate('c_e_s.created_at', $request->date)->orderby('c_e_s.id', 'desc')->select('c_e_s.*', 'leads.*', 'leads.created_at as leaddate')->get();

        return view('admin.agents.tabledata', $data);


        // optimised end

    }


    // prupload challan 
    public function uploadprchallan(Request $request)
    {

        if ($request->has("chllanproof")) {
            $file = $request->file('chllanproof');

            $chllanproof = $data['challan_image'] = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/prdocx'), $chllanproof);
        }
        $data['challan'] = $request->post('challanoccurence');
        $data['lead_id'] = $request->post('leadid');
        $data['add_by'] = getlogindetail('id');
        $data['challanamt'] = $request->post('challanamt');
        $data['created_at'] = now();

        $count = DB::table('pr_docs')->where('lead_id', $request->post('leadid'))->exists();
        if ($count) {
            $query = DB::table('pr_docs')->where('lead_id', $request->post('leadid'))->update($data);
            return response()->json(['code' => 200, 'message' => 'Challan docs updated']);
        } else {
            $query = DB::table('pr_docs')->insert($data);
            return response()->json(['code' => 200, 'message' => 'Challan docs Uploaded']);
        }
    }
    // prupload addblacklist 
    public function addblacklist(Request $request)
    {

        if ($request->has("addblacklist")) {
            $file = $request->file('addblacklist');

            $addblacklist = $data['blacklisted_image'] = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/prdocx'), $addblacklist);
        }
        $data['blacklisted'] = $request->post('blacklist');
        $data['lead_id'] = $request->post('leadid');
        $data['add_by'] = getlogindetail('id');
        $data['created_at'] = now();

        $count = DB::table('pr_docs')->where('lead_id', $request->post('leadid'))->exists();
        if ($count) {
            $query = DB::table('pr_docs')->where('lead_id', $request->post('leadid'))->update($data);
            return response()->json(['code' => 200, 'message' => 'Blacklisted docs updated']);
        } else {
            $query = DB::table('pr_docs')->insert($data);
            return response()->json(['code' => 200, 'message' => 'Blacklisted docs Uploaded']);
        }
    }
    // submitpaymentsection  
    public function submitpaymentsection(Request $request)
    {


        $data['serviceamt'] = $request->post('serviceamt') ?? 0;
        $data['paymenttowingamt'] = $request->post('paymenttowingamt') ?? 0;
        $data['paymentpartypeshiamt'] = $request->post('paymentpartypeshiamt') ?? 0;
        $data['paymentbanknoc'] = $request->post('paymentbanknoc') ?? 0;
        $data['paymentstatenoc'] = $request->post('paymentstatenoc') ?? 0;
        $data['paymentfinalpayment'] = $request->post('paymentfinalpayment') ?? 0;
        $data['lead_id'] = $request->post('leadid');
        $data['add_by'] = getlogindetail('id');
        $data['created_at'] = now();

        $count = DB::table('pr_docs')->where('lead_id', $request->post('leadid'))->exists();
        if ($count) {
            $query = DB::table('pr_docs')->where('lead_id', $request->post('leadid'))->update($data);
            return response()->json(['code' => 200, 'message' => 'docs updated']);
        } else {
            $query = DB::table('pr_docs')->insert($data);
            return response()->json(['code' => 200, 'message' => 'docs Uploaded']);
        }
    }

    // pr 

    public function pr(Request $request)
    {



        // check the report for the  particular lead exist or not
        $check = InspectDetail::where('lead_id', $request->leadid)->select('id', 'registration_number')->first();

        $data['allqc'] = DB::table('users')->where('role', 'Quality Check')->select('id', 'name')->get();

        if (!empty($check)) {
            $data['pr_docs'] = DB::table('pr_docs')->where('lead_id', $request->leadid)->first();
            // check  if the api already hit or not
            $checkVahanRecord = vahanVerify::where('lead_id', $request->leadid)->select('id', 'details')->first();

            if (!empty($checkVahanRecord)) {
                $data['checkVahanRecord'] = $checkVahanRecord;
                $data['lead'] = Lead::where('id', $request->leadid)->first();
                $data['pr'] = DB::table('pr_docs')->where('lead_id', $request->leadid)->first();
                $data['cjdata'] = InspectDetail::where('lead_id', $request->leadid)->first();

                $data['pdrfc'] = $pdrfc = vahanVerify::where('lead_id', $request->leadid)->select('pd_tcp')->first();
                if (empty($pdrfc->pd_tcp)) {
                    $message = ['message' => 'GIVE THE UCP PRICE FIRST'];
                    return back()->with(['error' => $message]);
                }

                return view('admin.pr.list', $data);
            } else {
                $vehiclenumber = strtoupper($check->registration_number);
                $client = new \GuzzleHttp\Client();
                $number = "\"$vehiclenumber\"";

                $response = $client->request('POST', 'https://api.emptra.com/vehicleRegistrations', [
                    'body' => '{"vehicleNumber": ' . $number . '}',
                    'headers' => [
                        'Content-Type' => 'application/json',
                        'clientId' => 'cea1c0c0a9039a5a30a9553247ac73e1:305f741622feda45ec1bad61ef19ae8d',
                        'secretKey' => 'PhcGyaE6fTuRv9bwZddD8NjiBTpPhnnBdEGsckMzrzMQxXUSIOd2itBFJeHgi3tuq',
                    ],
                ]);
                $codestatus = $response->getBody();
                $statusss = json_decode($codestatus);

                if (isset($statusss->result->statusCode) && $statusss->result->statusCode == 400) {
                    $message = ['message' => $statusss->result->message];
                    return back()->with(['error' => $message]);
                } else {
                    $vahaan_details['details'] = $jsondata = $response->getBody();
                    $vahaan_details['lead_id'] = $request->leadid;
                    $newjsondata = json_decode($jsondata);

                    if ($newjsondata->code == 103) {
                        $message = ['message' => "Please fill the registration number"];

                        return back()->with(['error' => $message]);
                    } else {
                        if (DB::table('vahaan_details')->insert($vahaan_details)) {
                            $checkVahanRecord = vahanVerify::where('lead_id', $request->leadid)->select('id', 'details')->first();
                            $data['pr'] = DB::table('pr_docs')->where('lead_id', $request->leadid)->first();
                            $data['pdrfc'] = vahanVerify::where('lead_id', $request->leadid)->select('pd_tcp')->first();

                            $data['checkVahanRecord'] = $checkVahanRecord;
                            $data['lead'] = Lead::where('id', $request->leadid)->first();
                            $data['cjdata'] = InspectDetail::where('lead_id', $request->leadid)->first();
                            return view('admin.pr.list', $data);
                        } else {
                            $message = ['message' => "Something went wrong"];

                            return back()->with(['error' => $message]);
                        }
                    }
                }
            }
        } else {
            $message = ['message' => 'Please Generate The CJ Report First'];
            return back()->with(['error' => $message]);
        }
    }


    // prkyc

    public function addkycinfo(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'adharCard' => 'required',
            'cancelCheque' => 'required',
            'pan' => 'required',
            'passportphoto' => 'required',
        ]);
        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {
            if ($request->has("adharCard")) {
                $file = $request->file('adharCard');

                $adharCard = $data['adharCard'] = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('uploads/prdocx'), $adharCard);
            }
            if ($request->has("cancelCheque")) {
                $file = $request->file('cancelCheque');

                $cancelCheque = $data['cancelCheque'] = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('uploads/prdocx'), $cancelCheque);
            }
            if ($request->has("pan")) {
                $file = $request->file('pan');

                $pan = $data['pan'] = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('uploads/prdocx'), $pan);
            }
            if ($request->has("passportphoto")) {
                $file = $request->file('passportphoto');

                $passportphoto = $data['passportphoto'] = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('uploads/prdocx'), $passportphoto);
            }


            $count = DB::table('pr_docs')->where('lead_id', $request->post('leadid'))->exists();
            if ($count) {
                $query = DB::table('pr_docs')->where('lead_id', $request->post('leadid'))->update($data);
                return response()->json(['code' => 200, 'message' => 'KYC  docs updated']);
            } else {
                $query = DB::table('pr_docs')->insert($data);
                return response()->json(['code' => 200, 'message' => 'KYC docs Uploaded']);
            }
        }
    }




    // formsection
    public function formsection(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'form28' => 'required',
            'form29' => 'required',
            'form30' => 'required',
        ]);
        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {
            if ($request->has("adharCard")) {
                $file = $request->file('adharCard');

                $adharCard = $data['adharCard'] = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('uploads/prdocx'), $adharCard);
            }
            if ($request->has("form28")) {
                $file = $request->file('form28');

                $form28 = $data['form28'] = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('uploads/prdocx'), $form28);
            }
            if ($request->has("form29")) {
                $file = $request->file('form29');

                $form29 = $data['form29'] = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('uploads/prdocx'), $form29);
            }
            if ($request->has("form30")) {
                $file = $request->file('form30');

                $form30 = $data['form30'] = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('uploads/prdocx'), $form30);
            }


            $count = DB::table('pr_docs')->where('lead_id', $request->post('leadid'))->exists();
            if ($count) {
                $query = DB::table('pr_docs')->where('lead_id', $request->post('leadid'))->update($data);
                return response()->json(['code' => 200, 'message' => 'Form  docs updated']);
            } else {
                $query = DB::table('pr_docs')->insert($data);
                return response()->json(['code' => 200, 'message' => 'Form docs Uploaded']);
            }
        }
    }
    // otherdocs
    public function otherdocs(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'salesaffidavit' => 'required',
            'insurancetransfer' => 'required',
            'banknoc' => 'required',
        ]);
        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {
            if ($request->has("statenoc")) {
                $file = $request->file('statenoc');

                $statenoc = $data['statenoc'] = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('uploads/prdocx'), $statenoc);
            }
            if ($request->has("insurancetransfer")) {
                $file = $request->file('insurancetransfer');

                $insurancetransfer = $data['insurancetransfer'] = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('uploads/prdocx'), $insurancetransfer);
            }
            if ($request->has("banknoc")) {
                $file = $request->file('banknoc');

                $banknoc = $data['banknoc'] = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('uploads/prdocx'), $banknoc);
            }

            if ($request->has("salesaffidavit")) {
                $file = $request->file('salesaffidavit');

                $salesaffidavit = $data['salesaffidavit'] = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('uploads/prdocx'), $salesaffidavit);
            }



            $count = DB::table('pr_docs')->where('lead_id', $request->post('leadid'))->exists();
            if ($count) {
                $query = DB::table('pr_docs')->where('lead_id', $request->post('leadid'))->update($data);
                return response()->json(['code' => 200, 'message' => 'Other   docs updated']);
            } else {
                $query = DB::table('pr_docs')->insert($data);
                return response()->json(['code' => 200, 'message' => 'Other docs Uploaded']);
            }
        }
    }



    // praccepetence by ra
    public function praccepetencebyra(Request $request)
    {
        $query = DB::table('pr_docs')->where('lead_id', $request->post('leadid'))->update(
            ['acceptencebyra' => $request->post('acceptencebyra'), 'qc_id' => $request->post('qc_id'), 'add_by' => $request->post('add_by'), 'acceptencebyra_dated' => now()]
        );

        if ($query) {
            $error = ['message' => 'Your PR Request Has  Been Genrated'];
            return back()->with('message', $error);
        } else {
            $error = ['error' => 'Something Went Wrong'];
            return back()->with('error', $error);
        }

        return $request->all();
    }



    public function reframe(Request $request)
    {


        $validate = Validator::make($request->all(), [
            'reason' => 'required',
        ], [
            'reason.required' => 'Please explain the reason'
        ]);
        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {
            $query = DB::table('reframereason')->insert(['vahan_verify_id' => $request->post('vahanid'), 'reason' => $request->post('reason'), 'created_at' => now(), 'request_by' => getlogindetail('id')]);

            if ($query) {
                return response()->json(['code' => 200, 'message' => 'Your query  has been submiited admi will response back soon! ']);
            } else {
                return response()->json(['code' => 400, 'message' => 'Something went wrong']);
            }
        }
    }


    public function reframprice(Request $request)
    {
        $data['reframe'] = DB::table('reframereason')
            ->join('users', 'users.id', 'reframereason.request_by')
            ->join('vahaan_details', 'vahaan_details.id', 'reframereason.vahan_verify_id')
            ->where('users.branch_id', getlogindetail('branch_id'))
            ->select('reframereason.*', 'users.name', 'users.role', 'vahaan_details.details')
            ->orderBy('reframereason.id', 'desc')
            ->get();
        return view('admin.reframe.list', $data);
    }



    public function assigntora(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'raid' => 'required',

        ], [
            'raid.required' => 'Select RA first'
        ]);

        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {


            // check the existence of the detail 
            $count = InspectDetail::where('lead_id', $request->post('lead_id'))->exists();
            if ($count) {
                $query = InspectDetail::where('lead_id', $request->post('lead_id'))->update(['raid' => $request->POST('raid'), 'ra_assigndate' => now()]);
            } else {
                $query = InspectDetail::insert(
                    ['lead_id' => $request->post('lead_id'), 'raid' => $request->post('raid'), 'ra_assigndate' => now()]
                );
            }



            if ($query) {
                return response()->json(['code' => 200, 'message' => 'Assign to Ra Successfully']);
            } else {
                return response()->json(['code' => 400, 'message' => 'Something went wrong']);
            }
        }



        return $request->post('raid');
    }

    public function assigntora2(Request $request)
    {
        $data['lead_id'] = $request->listid;
        $data['ra_id'] = $request->assignid;
        $data['assigned_by'] = getlogindetail('id') ?? '';
        $data['status'] = 'pending';

        $checkid = DB::table('assign_lead_to_ra')->where('lead_id', $request->listid)->first();
        if (empty($checkid)) {
            $data['created_at'] = now();

            $query = DB::table('assign_lead_to_ra')->insert($data);
            if ($query) {
                return response()->json(['code' => '200', 'message' => 'Assigned Successfully ']);
            } else {
                return response()->json(['code' => '400', 'message' => 'Something went wrong']);
            }
        } else {
            $data['updated_at'] = now();

            $query = DB::table('assign_lead_to_ra')->where('lead_id', $request->listid)->update($data);
            if ($query) {
                return response()->json(['code' => '200', 'message' => 'Assigned Successfully ']);
            } else {
                return response()->json(['code' => '400', 'message' => 'Something went wrong']);
            }
        }
    }
    public function updategoogleaddress(Request $request)
    {


        CurrentLoginAddress::insert(['lead_id' => $request->lead_id, 'start_time' => date('h:i:s a'), 'checkin_location' => $request->address, 'user_id' => getlogindetail('id'), 'created_at' => now()]);
    }



    public function websitephotos($id)
    {
        $data['lead'] = Lead::where('id', $id)->select('id', 'unique_id', 'website_price')->first();

        $data['uploadedinfo'] = Website::where('lead_id', $id)->get();
        return view('admin/website/upload', $data);
    }

    public function getcustomernegociationhistory(Request $request)
    {
        // get the whole history
        $data['history'] = CustomerNegotition::with('User')->where('lead_id', $request->id)->orderby('id', 'desc')->get();
        return view('admin/leads/leadcanvas', $data);
    }


    public function getcommenttshistory(Request $request)
    {
        $data['history'] = leadStatus::with('User')->where('lead_id', $request->id)->orderby('id', 'desc')->get();

        return view('admin/leads/leadcanvas', $data);
    }



    public function customernegogiation(Request $request)
    {

        $remark = $request->post('customer_remark');
        $status = $request->post('customer_price');

        // return $request->all();
        // return getlogindetail('role');


        //   if the getlogin role is retail associate h then 
        if (getlogindetail('role') == 'Retail Associate') {
            $assignedd = DB::table('raleadremarks')->where('lead_id', $request->lead_id ?? 0)->first();
            if (!empty($assignedd)) {
                DB::table('raleadremarks')->where('lead_id', $request->lead_id)->update(['status' => $request->post('leadstatus'), 'add_by' => getlogindetail('id')]);
            } else {
                DB::table('raleadremarks')->insert(['lead_id' => $request->lead_id, 'add_by' => getlogindetail('id'), 'status' => $request->post('leadstatus'), 'created_at' => now()]);
            }
        }

        // return $request->all();
        // first update the status of the further assigned date


        date_default_timezone_set('Asia/Kolkata');



        if (CustomerNegotition::insert(['lead_id' => $request->lead_id, 'customer_remark' => $remark, 'customer_price' => $status, 'add_by' => getlogindetail('id'), 'created_at' => date('Y-m-d h:i:s')])) {

            return response()->json(['code' => 200, 'message' => 'Customer Remark added Successfully!']);
        } else {
            return response()->json(['code' => 201, 'message' => 'Something Went wrong']);
        }
    }
    public function customernegogiation2(Request $request)
    {

        $remark = $request->post('customer_remark');
        $status = $request->post('customer_price');



        // return getlogindetail('role');


        //   if the getlogin role is retail associate h then 
        if (getlogindetail('role') == 'Retail Associate') {

            $assignedd = DB::table('raleadremarks')->where('lead_id', $request->lead_id ?? 0)->first();
            if (!empty($assignedd)) {
                DB::table('raleadremarks')->where('lead_id', $request->lead_id)->update(['status' => $request->post('leadstatus'), 'add_by' => getlogindetail('id')]);
            } else {
                DB::table('raleadremarks')->insert(['lead_id' => $request->lead_id, 'add_by' => getlogindetail('id'), 'status' => $request->post('leadstatus'), 'created_at' => now()]);
            }
            $assignedd = DB::table('assign_lead_to_ra')->where('id', $request->maininfoid ?? 0)->first();

            if (!empty($assignedd)) {
                DB::table('assign_lead_to_ra')->where('id', $request->maininfoid)->update(['status' => $request->post('leadstatus')]);
            }
        }

        // return $request->all();
        // first update the status of the further assigned date


        date_default_timezone_set('Asia/Kolkata');



        if (CustomerNegotition::insert(['lead_id' => $request->lead_id, 'customer_remark' => $remark, 'customer_price' => $status, 'add_by' => getlogindetail('id'), 'created_at' => date('Y-m-d h:i:s')])) {

            return response()->json(['code' => 200, 'message' => 'Customer Remark added Successfully!']);
        } else {
            return response()->json(['code' => 201, 'message' => 'Something Went wrong']);
        }
    }
    public function fectechedleadsrecored(Request $request)
    {
        $branchId = getlogindetail('branch_id');
        $data = [];

        if (!empty($request->post('datevalue'))) {

            $date = $request->post('datevalue');
            $start = $date . ' 00:00:00';
            $end = $date . ' 23:59:59';

            // LEADS COUNTS (single query)
            $leadCounts = DB::table('leads')
                ->where('branch_id', $branchId)
                ->whereBetween('created_at', [$start, $end])
                ->selectRaw("
                COUNT(*) as total,
                SUM(request_for = 'Buy') as buy,
                SUM(request_for = 'Sell') as sell,
                SUM(source = 'Web Enquiry') as web
            ")
                ->first();

            $data[] = $leadCounts->total;
            $data[] = DB::table('book_inspections')
                ->whereBetween('inspection_date', [$start, $end])
                ->distinct('lead_id')
                ->count('lead_id');

            $data[] = DB::table('inspect_details')
                ->join('leads', 'leads.id', '=', 'inspect_details.lead_id')
                ->where('leads.branch_id', $branchId)
                ->where('inspect_details.final_submission', 1)
                ->whereBetween('inspect_details.created_at', [$start, $end])
                ->count();

            $data[] = DB::table('vahaan_details')
                ->join('leads', 'leads.id', '=', 'vahaan_details.lead_id')
                ->where('leads.branch_id', $branchId)
                ->whereBetween('vahaan_details.pdrealseddate', [$start, $end])
                ->count();

            $data[] = $leadCounts->buy;
            $data[] = $leadCounts->sell;
            $data[] = $leadCounts->web;
        } else {

            [$year, $month] = explode('-', $request->post('month'));
            $start = "$year-$month-01 00:00:00";
            $end = date('Y-m-t 23:59:59', strtotime($start));

            $leadCounts = DB::table('leads')
                ->where('branch_id', $branchId)
                ->whereBetween('created_at', [$start, $end])
                ->selectRaw("COUNT(*) as total")
                ->first();

            $data[] = $leadCounts->total;

            $data[] = DB::table('book_inspections')
                ->whereBetween('inspection_date', [$start, $end])
                ->distinct('lead_id')
                ->count('lead_id');

            $data[] = DB::table('inspect_details')
                ->join('leads', 'leads.id', '=', 'inspect_details.lead_id')
                ->where('leads.branch_id', $branchId)
                ->where('inspect_details.final_submission', 1)
                ->whereBetween('inspect_details.created_at', [$start, $end])
                ->count();

            $data[] = DB::table('vahaan_details')
                ->join('leads', 'leads.id', '=', 'vahaan_details.lead_id')
                ->where('leads.branch_id', $branchId)
                ->whereBetween('vahaan_details.pdrealseddate', [$start, $end])
                ->count();
        }

        // HTML OUTPUT (unchanged logic)
        $output = '<div class="row">';
        foreach ($data as $key => $list) {

            $map = [
                0 => ['Total Leads', 'today'],
                1 => ['Inspection', 'inspection'],
                2 => ['Completed Inspection', 'inspected'],
                3 => ['Pd Realeased Price', 'inspected'],
                4 => ['Buy', 'buy'],
                5 => ['Sell', 'sell'],
                6 => ['Web Enquiry', 'web-enquiry'],
            ];

            [$name, $status] = $map[$key];
            $orm = $request->post('datevalue') ?? $request->post('month');
            $url = url('admin/leads/dashboard/' . $status . '/' . $orm);

            $output .= '<div class="col-xl-3 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <p class="text-uppercase fw-medium text-muted mb-0">' . $name . '</p>
                    <h4 class="fs-22 fw-semibold mb-4">' . $list . '</h4>' .
                ($key != 3 ? '<a href="' . $url . '">View</a>' : '<a href="#">#</a>') .
                '</div>
            </div>
        </div>';
        }

        $output .= '</div>';
        echo $output;
    }



    // public   function fectechedleadsrecored(Request $request)
    // {

    //     if (!empty($request->post('datevalue'))) {
    //         // get the record on the behalf  of the selected date
    //         $data[] = DB::table('leads')->select('id')->whereDate('created_at', $request->post('datevalue'))->count();
    //         $data[] = DB::table('leads')->select('id')->whereDate('created_at', $request->post('datevalue'))->where(function ($query) {
    //             $query->where('status', 'In Negotitation')
    //                 ->orWhere('status', 'Precured')
    //                 ->orWhere('status', 'inspection')
    //                 ->orWhere('status', 'inspected');
    //         })->count();
    //         $data[] =  DB::table('inspect_details')->whereDate('updated_at', $request->post('datevalue'))->count();

    //         $data[] = DB::table('vahaan_details')->select('id')->whereDate('pdrealseddate', $request->post('datevalue'))->count();
    //     } else {
    //         $montharray =  explode('-', $request->post('month'));
    //         // get the record on the behalf  of the selected date
    //         $data[] = DB::table('leads')->select('id')->whereMonth('created_at', $montharray[1])->whereYear('created_at', $montharray[0])->count();
    //         $data[] = DB::table('leads')->select('id')->whereMonth('created_at', $montharray[1])->whereYear('created_at', $montharray[0])->where(function ($query) {
    //             $query->where('status', 'In Negotitation')
    //                 ->orWhere('status', 'Precured')
    //                 ->orWhere('status', 'inspection')
    //                 ->orWhere('status', 'inspected');
    //         })->count();
    //         $data[] =  DB::table('inspect_details')->whereMonth('updated_at', $montharray[1])->whereYear('updated_at', $montharray[0])->count();

    //         $data[] = DB::table('vahaan_details')->select('id')->whereMonth('pdrealseddate', $montharray[1])->whereYear('pdrealseddate', $montharray[0])->count();
    //     }

    //     $output = '<div class="row">';
    //     $name =  $status = '';
    //     foreach ($data as $key => $list) {
    //         if ($key == 0) {
    //             $name = 'Total Leads';
    //             $status = 'today';
    //         }
    //         if ($key == 1) {
    //             $name = 'Inspection';
    //             $status = 'inspection';
    //         }
    //         if ($key == 2) {
    //             $name = 'Completed Inspection';
    //             $status = 'inspected';
    //         }
    //         if ($key == 3) {
    //             $name = 'Pd Realeased Price';
    //             $status = 'inspected';
    //         }
    //         $orm =  !empty($request->post('datevalue')) ? $request->post('datevalue') :  $request->post('month');

    //         $url = url('admin/leads/dashboard/' . $status . '/' . $orm);


    //         $output .= '<div class="col-xl-3 col-md-6">

    //         <div class="card card-animate">
    //             <div class="card-body">
    //                 <div class="d-flex align-items-center">
    //                     <div class="flex-grow-1 overflow-hidden">
    //                         <p class="text-uppercase fw-medium text-muted text-truncate mb-0"> ' . $name . '</p>
    //                     </div>

    //                 </div>
    //                 <div class="d-flex align-items-end justify-content-between mt-4">
    //                     <div>
    //                         <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value" data-target="' . $list . '">' . $list . '</span></h4>';

    //         if ($key != 3) {
    //             $output .= ' <a href="' . $url . '" class="text-decoration-underline">View </a>';
    //         } else {
    //             $output .= '<a href="#" class="text-decoration-underline">#</a>';
    //         }
    //         $output .= '</div>
    //                     <div class="avatar-sm flex-shrink-0">
    //                         <span class="avatar-title bg-soft-success rounded fs-3">
    //                             <i class="bx bx-dollar-circle text-success"></i>
    //                         </span>
    //                     </div>
    //                 </div>
    //             </div>
    //         </div>
    //     </div>';
    //     }
    //     $output .= ' </div>';
    //     echo   $output;
    // }
    public static function sentowebsite($id, $table)
    {
        $data['id'] = $id;
        $data['table'] = $table;
        // first get the lead data
        $leaddata = Lead::where('id', $id)->select('id', 'cwebsite_price', 'refurbished_price', 'featured')->first();
        $data['website'] = $leaddata->cwebsite_price ?? '';
        $data['refurbished_price'] = $leaddata->refurbished_price ?? '';
        $data['featured'] = $leaddata->featured ?? '';
        return view('admin/leads/senttowebsite', $data);
    }
    public static function cjhistroy($id, $table)
    {
        $data['id'] = $id;
        $data['table'] = $table;
        // first get the lead data
        $data['leaddata'] = Lead::where('id', $id)->select('id', 'unique_id')->first();
        $data['history'] = CurrentLoginAddress::with('User')->where('lead_id', $id)->orderby('id', 'desc')->get();

        return view('admin/leads/cjhistory', $data);
    }
    // public static function sentWebsite(Request $request)
    // {
    //     $validate = Validator::make($request->all(), [
    //         'rowid' => 'required',
    //         'table' => 'required',
    //         'website_price' => 'required',
    //     ]);

    //     if ($validate->fails()) {
    //         return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
    //     } else {
    //         $data['website_price'] = $request->post('website_price');
    //         $data['website_sent_date'] = now();
    //         $data['website_sent_status'] = 1;


    //         $query = DB::table($request->table)->where('id', $request->rowid)->update($data);

    //         if ($query) {
    //             return response()->json(['code' => 200, 'message' => 'Sent To website successfully']);
    //         } else {
    //             return response()->json(['code' => 400, 'message' => 'Something went wrong']);
    //         }
    //     }
    // }


    public static function sentWebsite(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'rowid' => 'required',
            'table' => 'required',
            'website_price' => 'required',
            'refurbished_price' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {
            // $data['website_price'] = $request->post('website_price');
            // $data['website_sent_date'] = now();
            // $data['website_sent_status'] = 1;

            $data['cwebsite_price'] = $request->post('website_price');
            $data['refurbished_price'] = $request->post('refurbished_price');
            $data['cwebsite_sent_date'] = now();
            $data['cwebsite_sent_status'] = 1;
            $data['featured'] = $request->featured ?? 0;


            $query = DB::table($request->table)->where('id', $request->rowid)->update($data);

            if ($query) {
                return response()->json(['code' => 200, 'message' => 'Sent To website successfully']);
            } else {
                return response()->json(['code' => 400, 'message' => 'Something went wrong']);
            }
        }
    }

    public function missedcalls()
    {
        $missedcalls = DB::table('messed_calls')->whereDate('created_at', now())->orderby('id', 'desc')->get();


        if (getlogindetail('role') == 'admin') {
            $data['missedcalls'] = $missedcalls;
        } else {
            $searchId = [];
            $missedCount = 0;
            $userphone = DB::table('users')->where('id', getlogindetail('id'))->first();
            $userPhoneNumber = $userphone->phone;
            $missedcalls = DB::table('messed_calls')->whereDate('created_at', now())->get();
            if (!empty($missedcalls)) {
                foreach ($missedcalls as $listing) {
                    $decodedJson = json_decode($listing->json_data);
                    if (isset($decodedJson->missed_agent)) {
                        if ($decodedJson->missed_agent[0]->number == '91' . $userPhoneNumber) {
                            array_push($searchId, $listing->id);
                        }
                    }
                }
            }
            $missedcalls = DB::table('messed_calls')->whereiN('id', $searchId)->get();
            $data['missedcalls'] = $missedcalls;
        }



        return view('admin.leads.missed', $data);


        // @foreach()

    }


    public function webenquiries(Request $request)
    {




        // first create code for creating means converting unc  in system 



        //    $getwebenquiries=  DB::table('user_webisterequestforsellcars')->orderBy('id','desc')->get();

        //    if(!empty($getwebenquiries)){
        //         foreach($getwebenquiries as $listing){
        //             // now get the last inserted 

        //             $getlastid = Lead::orderBy('id', 'desc')->select('id', 'unique_id', 'mobile')->first();
        //             if (!empty($getlastid->unique_id)) {
        //                 $unique_id = str_replace("UNC-", "", $getlastid->unique_id);
        //                 $code = "UNC-" . ($unique_id + 1);
        //             } else {
        //                 $code = "UNC-100";
        //             }

        //             // now insert it into the lead
        //           $leadid =   Lead::insertGetId([
        //             'unique_id'=>$code ,
        //             'brand'=>$listing->make. ' '.$listing->model. ' '.$listing->variant ,
        //             'model'=>$listing->year,
        //             'mobile'=>$listing->mobile_number,
        //             'engine_type'=>$listing->fueltype ,
        //             'ownership'=>$listing->ownership,
        //             'km_driven'=>$listing->km_driven,
        //             'city'=>$listing->location,
        //             'cli_name'=>$listing->name,
        //             'address'=>$listing->address ,
        //             'detail_description'=>$listing->date . ' '. $listing->time . ' '.$listing->inspection_type,'source'=>'Web Enquiry','request_for'=>'Sell','created_at'=>$listing->created_at]);


        //         //   now update the lead id 

        //         DB::table('user_webisterequestforsellcars')->where('id',$listing->id)->update(['lead_id'=>$leadid]);


        //         Assign_lead::insert(['lead_id' => $leadid, 'user_id' => 124, 'team_id' => 1, 'created_at' => now(), 'asigned_by' => getlogindetail('id')]);

        //         }

        //    }




        //    return "a";

        $data['customerexc'] = DB::table("users")->where('role', '=', 'Customer Executive')->where('is_active', '=', '1')->get();


        $data['leads'] = Lead::with([
            'Assign' => function ($query) {
                $query->select('id', 'team_id', 'user_id');
            }
        ])->when(getlogindetail('role') == 'Customer Executive', function ($querys) use ($request) {
            $querys->where('add_by', getlogindetail('id'));
        })
            ->where('branch_id', getlogindetail('branch_id'))
            ->where('source', 'Web Enquiry')

            ->orderBy('id', 'desc')->select('id', 'lead_date', 'unique_id', 'cli_name', 'request_for', 'source', 'mobile', 'status', 'created_at', 'brand', 'model')->paginate(20);
        // optimised end

        //  $data['enquires']= Lead::where('source','Web Enquiry')->orderby('id', 'desc')->paginate(20);
        // $data['enquires'] = DB::join('leads','leads.id','user_webisterequestforsellcars.lead_id')->table("user_webisterequestforsellcars")->orderby('id', 'desc')->paginate(20);


        $data['totalenquires'] = Lead::where('source', 'Web Enquiry')->orderby('id', 'desc')->count();
        $data['todayenquiries'] = Lead::where('source', 'Web Enquiry')->whereDate('created_at', now())->count();
        if (getlogindetail('role') == 'Customer Executive') {
            $data['enquires'] = DB::table("user_webisterequestforsellcars")->where('assign_to', getlogindetail('id'))->orderby('id', 'desc')->paginate(20);


            $data['totalenquires'] = DB::table("user_webisterequestforsellcars")->where('assign_to', getlogindetail('id'))->orderby('id', 'desc')->count();
            $data['todayenquiries'] = DB::table("user_webisterequestforsellcars")->where('assign_to', getlogindetail('id'))->whereDate('created_at', now())->count();
        }


        return view('admin.webenquiries.list', $data);
    }



    public function searchwebenquiry(Request $request)
    {
        if (getlogindetail('role') == 'Customer Executive') {
            $fetchdata = DB::table("user_webisterequestforsellcars")->where('assign_to', getlogindetail('id'));
            if (!empty($request->search)) {
                $fetchdata = $fetchdata->where(function ($query) use ($request) {
                    $query->where('make', 'like', '%' . $request->search . '%')
                        ->orWhere('model', 'like', '%' . $request->search . '%')
                        ->orWhere('variant', 'like', '%' . $request->search . '%');
                });
            }
        } else {
            $fetchdata = DB::table("user_webisterequestforsellcars");
            if (!empty($request->search)) {
                $fetchdata = $fetchdata->where(function ($query) use ($request) {
                    $query->where('make', 'like', '%' . $request->search . '%')
                        ->orWhere('model', 'like', '%' . $request->search . '%')
                        ->orWhere('variant', 'like', '%' . $request->search . '%');
                });
            }
        }
        $data['enquires'] = $fetchdata->orderby('id', 'desc')->get();
        $data['customerexc'] = DB::table("users")->where('role', '=', 'Customer Executive')->where('flag', '=', '0')->get();

        return view('admin.webenquiries.search', $data);
    }
    public function webenquiriesfrom(Request $request)
    {

        // if (getlogindetail('role') == 'Customer Executive') {
        //     $from  = $request->post('from');
        //     $to  = $request->post('to');

        //     if ($from  != ''  && $to  == '') {
        //         $data['enquires'] = DB::table("user_webisterequestforsellcars")->where('assign_to', getlogindetail('id'))->whereDate('created_at', $from)->orderby('id', 'desc')->paginate(20);
        //     }

        //     if ($from  == ''  && $to  != '') {
        //         $data['enquires'] = DB::table("user_webisterequestforsellcars")->where('assign_to', getlogindetail('id'))->whereDate('created_at', $to)->orderby('id', 'desc')->paginate(20);
        //     }

        //     if ($from  != ''  && $to  != '') {
        //         $data['enquires'] = DB::table("user_webisterequestforsellcars")->where('assign_to', getlogindetail('id'))->whereBetween('created_at', [$from, $to])->paginate(20);
        //     }


        //     $data['totalenquires'] = DB::table("user_webisterequestforsellcars")->where('assign_to', getlogindetail('id'))->orderby('id', 'desc')->count();
        //     $data['todayenquiries'] = DB::table("user_webisterequestforsellcars")->where('assign_to', getlogindetail('id'))->whereDate('created_at', now())->count();
        //     $message = $from != '' && $to != '' ? "$from - $to" : ($from != '' ? "From $from" : ($to != '' ? "To $to" : ""));

        //     Session::flash('message2', $message);
        // } else {
        //     $from  = $request->post('from');
        //     $to  = $request->post('to');

        //     if ($from  != ''  && $to  == '') {
        //         $data['enquires'] = DB::table("user_webisterequestforsellcars")->whereDate('created_at', $from)->orderby('id', 'desc')->paginate(20);
        //     }

        //     if ($from  == ''  && $to  != '') {
        //         $data['enquires'] = DB::table("user_webisterequestforsellcars")->whereDate('created_at', $to)->orderby('id', 'desc')->paginate(20);
        //     }

        //     if ($from  != ''  && $to  != '') {
        //         $data['enquires'] = DB::table("user_webisterequestforsellcars")->whereBetween('created_at', [$from, $to])->paginate(20);
        //     }


        //     $data['totalenquires'] = DB::table("user_webisterequestforsellcars")->orderby('id', 'desc')->count();
        //     $data['todayenquiries'] = DB::table("user_webisterequestforsellcars")->whereDate('created_at', now())->count();
        //     $message = $from != '' && $to != '' ? "$from - $to" : ($from != '' ? "From $from" : ($to != '' ? "To $to" : ""));

        //     Session::flash('message2', $message);
        // }

        // return view('admin.webenquiries.list', $data);
        $from = $request->post('from');
        $to = $request->post('to');
        $enquiresQuery = DB::table("user_webisterequestforsellcars")->orderby('id', 'desc');

        if (getlogindetail('role') == 'Customer Executive') {
            $enquiresQuery->where('assign_to', getlogindetail('id'));
        }

        if ($from && !$to) {
            $enquiresQuery->whereDate('created_at', $from);
        }

        if (!$from && $to) {
            $enquiresQuery->whereDate('created_at', $to);
        }

        if ($from && $to) {
            $enquiresQuery->whereBetween('created_at', [$from, $to]);
        }

        $totalEnquires = $enquiresQuery->count();
        $data['enquires'] = $enquiresQuery->paginate(100);

        $data['totalenquires'] = $totalEnquires;
        $data['todayenquiries'] = $enquiresQuery->whereDate('created_at', now())->count();
        $message = $from && $to ? "$from - $to" : ($from ? "From $from" : ($to ? "To $to" : ""));

        Session::flash('message2', $message);

        return view('admin.webenquiries.list', $data);
    }
    public function webenquiriesstatus(Request $request)
    {

        $data['totalenquires'] = DB::table("user_webisterequestforsellcars")->orderby('id', 'desc')->count();
        $data['todayenquiries'] = DB::table("user_webisterequestforsellcars")->whereDate('created_at', now())->count();

        if ($request->status == 'today') {
            $data['enquires'] = DB::table("user_webisterequestforsellcars")->whereDate('created_at', now())->get();
        } else {
            $data['enquires'] = DB::table("user_webisterequestforsellcars")->orderby('id', 'desc')->get();
        }

        return view('admin.webenquiries.list', $data);
    }


    public function subcribes(Request $request)
    {
        $data['subscribes'] = DB::table("subscribeuses")->orderby('id', 'desc')->get();
        return view('admin.subscribe.list', $data);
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
        // ----------------------------------
        // 1. Logged-in user details
        // ----------------------------------
        $userId = getlogindetail('id');
        $branchId = getlogindetail('branch_id');
        $role = getlogindetail('role');

        // ----------------------------------
        // 2. Staff listing (UPDATED)
        // ----------------------------------

        // Car Jockey
        $qcStaff = U::where('id', '!=', $userId)
            ->where('role', 'Car Jockey')
            ->where('is_active', 1)
            ->where('branch_id', $branchId)
            ->select('id', 'name', 'role')
            ->latest()
            ->get();

        // Senior Retail Associate + BDM
        $srStaff = U::where('id', '!=', $userId)
            ->where('branch_id', $branchId)
            ->where('is_active', 1)
            ->whereIn('role', ['Senior Retail Associate', 'Bdm'])
            ->select('id', 'name', 'role')
            ->latest()
            ->get();

        // Used in Assign SRA / QC / CJ dropdown
        $data['staff'] = $qcStaff->merge($srStaff);

        // Customer Executive
        $data['staff1'] = U::where('id', '!=', $userId)
            ->where('role', 'Customer Executive')
            ->where('is_active', 1)
            ->where('branch_id', $branchId)
            ->select('id', 'name', 'role')
            ->latest()
            ->get();

        // Retail Associate (RA)
        $data['retailers'] = U::where('role', 'Retail Associate')
            ->where('is_active', 1)
            ->where('flag', 0)
            ->where('branch_id', $branchId)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        // DRM
        $data['drms'] = U::where('role', 'Drm')
            ->where('is_active', 1)
            ->where('branch_id', $branchId)
            ->select('id', 'name', 'role')
            ->orderBy('name')
            ->get();

        // Customer Associate (FBCA)
        $data['cas'] = U::where('role', 'Customer Associate')
            ->where('is_active', 1)
            ->where('branch_id', $branchId)
            ->select('id', 'name', 'role')
            ->orderBy('name')
            ->get();


        // ----------------------------------
        // 3. Base Leads Query (FIXED)
        // ----------------------------------
        $leadsQuery = Lead::with([
            'Assign.user:id,name',
            'inspectDetail:id,lead_id,final_submission',
            'Further:id,lead_id,assigned_user',
            'CJ:id,lead_id,cj_id',
            'QC:id,lead_id,qc_id',
            'Assigntob2b:id,lead_id,user_id'
        ])
            ->where('branch_id', $branchId)
            ->where('pdi', 0)
            ->select(
                'id',
                'lead_date',
                'unique_id',
                'cli_name',
                'request_for',
                'source',
                'mobile',
                'status',
                'created_at',
                'brand',
                'model'
            )
            ->orderByDesc('id');

        // ----------------------------------
        // 4. Role-based filter (unchanged)
        // ----------------------------------
        if ($role === 'Customer Executive') {
            $leadsQuery->where('add_by', $userId);
        }

        // ----------------------------------
        // 5. Filters
        // ----------------------------------
        if ($request->filled('lead_id')) {
            $leadsQuery->where('id', $request->lead_id);
        }

        if ($request->filled('lead_date')) {
            $leadsQuery->whereBetween('created_at', [
                $request->lead_date . ' 00:00:00',
                $request->lead_date . ' 23:59:59'
            ]);
            $data['date'] = $request->lead_date;
        } else {
            $data['date'] = '';
        }

        // ----------------------------------
        // 6. Final data
        // ----------------------------------
        $data['leads'] = $leadsQuery->paginate(20);

        $data['uncode'] = Lead::select('id', 'unique_id', 'mobile')
            ->where('pdi', 0)
            ->when($role === 'Customer Executive', function ($q) use ($userId) {
                $q->where('add_by', $userId);
            })
            ->limit(500)
            ->get();

        return view('admin.leads.list', $data);
    }


    public function pdi(Request $request)
    {
        // ----------------------------------
        // 1. Logged-in user details
        // ----------------------------------
        $userId = getlogindetail('id');
        $branchId = getlogindetail('branch_id');
        $role = getlogindetail('role');

        // ----------------------------------
        // 2. Staff listing (same as index)
        // ----------------------------------
        $qcStaff = U::where('id', '!=', $userId)
            ->where('role', 'Car Jockey')
            ->where('is_active', 1)
            ->where('branch_id', $branchId)
            ->select('id', 'name', 'role')
            ->latest()
            ->get();

        $srStaff = U::where('id', '!=', $userId)
            ->where('branch_id', $branchId)
            ->where('is_active', 1)
            ->whereIn('role', ['Senior Retail Associate', 'Bdm'])
            ->select('id', 'name', 'role')
            ->latest()
            ->get();

        $data['staff'] = $qcStaff->merge($srStaff);

        $data['staff1'] = U::where('id', '!=', $userId)
            ->where('role', 'Customer Executive')
            ->where('is_active', 1)
            ->where('branch_id', $branchId)
            ->select('id', 'name', 'role')
            ->latest()
            ->get();

        // ----------------------------------
        // 3. Base PDI Leads Query (SINGLE SOURCE)
        // ----------------------------------
        $leadsQuery = Lead::with([
            'Assign.user:id,name',
            'inspectDetail:id,lead_id,final_submission',
            'Further:id,lead_id,assigned_user',
            'CJ:id,lead_id,cj_id',
            'QC:id,lead_id,qc_id',
            'Assigntob2b:id,lead_id,user_id'
        ])
            ->where('branch_id', $branchId)
            ->where('pdi', 1)
            ->select(
                'id',
                'lead_date',
                'unique_id',
                'cli_name',
                'request_for',
                'source',
                'mobile',
                'status',
                'created_at',
                'brand',
                'model'
            )
            ->orderByDesc('id');

        // ----------------------------------
        // 4. Role-based filter
        // ----------------------------------
        if ($role === 'Customer Executive') {
            $leadsQuery->where('add_by', $userId);
        }

        // ----------------------------------
        // 5. Filters
        // ----------------------------------
        if ($request->filled('lead_id')) {
            $leadsQuery->where('id', $request->lead_id);
        }

        if ($request->filled('lead_date')) {
            $leadsQuery->whereBetween('created_at', [
                $request->lead_date . ' 00:00:00',
                $request->lead_date . ' 23:59:59'
            ]);
            $data['date'] = $request->lead_date;
        } else {
            $data['date'] = '';
        }

        // ----------------------------------
        // 6. Final data
        // ----------------------------------
        $data['leads'] = $leadsQuery->paginate(20);

        // UNC search list (same logic as index)
        $data['uncode'] = Lead::select('id', 'unique_id', 'mobile')
            ->where('pdi', 1)
            ->when($role === 'Customer Executive', function ($q) use ($userId) {
                $q->where('add_by', $userId);
            })
            ->limit(500)
            ->get();

        return view('admin.leads.list', $data);
    }

    public function buywebenquiry(Request $request)
    {
        $loginId = getlogindetail('id');
        $branchId = getlogindetail('branch_id');
        $role = getlogindetail('role');

        /* -------------------------------------------------
       BASE LEAD QUERY 
    ------------------------------------------------- */

        $leadQuery = Lead::with([
            // Used in list.blade.php
            'Assign.user:id,name',
            'inspectDetail:id,lead_id,final_submission',
        ])
            ->select(
                'id',
                'unique_id',
                'cli_name',
                'mobile',
                'status',
                'created_at',
                'brand',
                'model',
                'source',
                'request_for'
            )
            ->where('branch_id', $branchId)
            ->where('request_for', 'Buy')
            ->where('source', 'Web Enquiry')
            ->when($role === 'Customer Executive', function ($q) use ($loginId) {
                $q->where('add_by', $loginId);
            });

        /* -------------------------------------------------
       OPTIONAL FILTERS
    ------------------------------------------------- */

        if ($request->filled('lead_id')) {
            $leadQuery->where('id', $request->lead_id);
        }

        if ($request->filled('lead_date')) {
            $leadQuery->whereDate('created_at', $request->lead_date);
            $data['date'] = $request->lead_date;
        } else {
            $data['date'] = '';
        }

        /* -------------------------------------------------
       PAGINATION (FAST)
    ------------------------------------------------- */

        $data['leads'] = $leadQuery
            ->orderByDesc('id')
            ->simplePaginate(20);

        /* -------------------------------------------------
       UNC SEARCH DATA (OPTIONAL – KEEP IF USED)
    ------------------------------------------------- */

        $data['uncode'] = Lead::select('id', 'unique_id', 'mobile')
            ->when($role === 'Customer Executive', function ($q) use ($loginId) {
                $q->where('add_by', $loginId);
            })
            ->get();

        return view('admin.leads.list', $data);
    }


    public function assignView($leadId)
    {
        $loginId = getlogindetail('id');
        $branchId = getlogindetail('branch_id');

        $lead = Lead::with([
            'Further:id,lead_id,assigned_user',
            'QC:id,lead_id,qc_id',
            'CJ:id,lead_id,cj_id',
            'Assigntob2b:id,user_id'
        ])->findOrFail($leadId);

        // Staff lists (same logic as before, just centralized)
        $qcdatahere = U::where('id', '!=', $loginId)
            ->where('role', 'Car Jockey')
            ->where('is_active', 1)
            ->where('branch_id', $branchId)
            ->select('id', 'name', 'role')
            ->get();

        $sr = U::where('id', '!=', $loginId)
            ->where('branch_id', $branchId)
            ->where('is_active', 1)
            ->whereIn('role', ['Senior Retail Associate', 'Bdm'])
            ->select('id', 'name', 'role')
            ->get();

        $staff = $sr->merge($qcdatahere);

        $staff1 = U::where('id', '!=', $loginId)
            ->where('role', 'Customer Executive')
            ->where('is_active', 1)
            ->where('branch_id', $branchId)
            ->select('id', 'name', 'role')
            ->get();

        return view('admin.leads.assign-modal', [
            'lead' => $lead,
            'staff' => $staff,
            'staff1' => $staff1,
            'retailers' => $retailers ?? [],
            'drms' => $drms ?? [],
            'cas' => $cas ?? [],
        ]);
    }


    public function getlist(Request $request)
    {
        // optimised
        $data['leads'] = Lead::with([
            'Assign' => function ($query) {
                $query->select('id', 'team_id', 'user_id');
            }
        ])->when(getlogindetail('role') == 'Customer Executive', function ($querys) use ($request) {
            $querys->where('add_by', getlogindetail('id'));
        })
            ->where('branch_id', getlogindetail('branch_id'))

            ->orderBy('id', 'desc')->select('id', 'lead_date', 'unique_id', 'cli_name', 'request_for', 'source', 'mobile', 'status', 'created_at', 'brand', 'model')->paginate(20);
        // optimised end


        // optimised
        $data['uncode'] = Lead::select('id', 'unique_id', 'mobile', 'brand', 'model')
            ->when(getlogindetail('role') == 'Customer Executive', function ($query) use ($request) {
                $query->where('add_by', getlogindetail('id'));
            })

            ->get();

        $data['date'] = '';
        // optimised end


        if ($request->has('lead_id')) {
            $type = $request->type;
            if ($type == 'All') {
                $data['leads'] = Lead::with([
                    'Assign' => function ($query) {
                        $query->select('id', 'team_id', 'user_id');
                    }
                ])->where('id', $request->post('lead_id'))->orderBy('lead_date', 'desc')->select('id', 'lead_date', 'unique_id', 'cli_name', 'request_for', 'source', 'mobile', 'status', 'created_at')->paginate(20);
            } else {
                $data['leads'] = Lead::with([
                    'Assign' => function ($query) {
                        $query->select('id', 'team_id', 'user_id');
                    }
                ])->where('id', $request->post('lead_id'))->where('request_for', $type)->orderBy('lead_date', 'desc')->select('id', 'lead_date', 'unique_id', 'cli_name', 'request_for', 'source', 'mobile', 'status', 'created_at')->paginate(20);
            }
        }
        if ($request->has('lead_date')) {


            $type = $request->type;
            if ($type == 'All') {
                $data['countleads'] = Lead::whereDate('created_at', $request->post('lead_date'))->count();

                $data['leads'] = Lead::with([
                    'Assign' => function ($query) {
                        $query->select('id', 'team_id', 'user_id');
                    }
                ])->whereDate('created_at', $request->post('lead_date'))->orderBy('lead_date', 'desc')->select('id', 'lead_date', 'unique_id', 'cli_name', 'request_for', 'source', 'mobile', 'status', 'created_at', 'brand', 'model')->paginate(500);
            } else {
                $data['countleads'] = Lead::whereDate('created_at', $request->post('lead_date'))->where('request_for', $type)->count();

                $data['leads'] = Lead::with([
                    'Assign' => function ($query) {
                        $query->select('id', 'team_id', 'user_id');
                    }
                ])->whereDate('created_at', $request->post('lead_date'))->where('request_for', $type)->orderBy('lead_date', 'desc')->select('id', 'lead_date', 'unique_id', 'cli_name', 'request_for', 'source', 'mobile', 'status', 'created_at', 'brand', 'model')->paginate(500);
            }

            $data['date'] = $request->post('lead_date');
            $data['type'] = $request->post('type');
        }



        return view('admin.leads.list', $data);
    }
    public function indexstatus(Request $request)
    {
        $loginId = getlogindetail('id');
        $branchId = getlogindetail('branch_id');
        $userRole = getlogindetail('role');

        /* ---------------- STAFF (LOGIC) ---------------- */

        $qcdatahere = U::where('id', '!=', $loginId)
            ->where('role', 'Car Jockey')
            ->where('is_active', 1)
            ->where('branch_id', $branchId)
            ->orderByDesc('id')
            ->get();

        $sr = U::where('id', '!=', $loginId)
            ->where('branch_id', $branchId)
            ->where('is_active', 1)
            ->where(function ($query) {
                $query->where('role', 'Senior Retail Associate')
                    ->orWhere('role', 'Bdm');
            })
            ->orderByDesc('id')
            ->get();

        $data['staff'] = $sr->merge($qcdatahere);

        $data['staff1'] = U::where('id', '!=', $loginId)
            ->where('role', 'Customer Executive')
            ->where('is_active', 1)
            ->where('branch_id', $branchId)
            ->orderByDesc('id')
            ->get();

        /* ---------------- STATUS NORMALIZATION (DISPLAY ONLY) ---------------- */

        $status = $request->status;

        if ($status === 'buy')
            $status = 'Buy';
        if ($status === 'sell')
            $status = 'Sell';
        if ($status === 'web-enquiry')
            $status = 'Web Enquiry';
        if ($status === 'facebook')
            $status = 'Facebook';
        if ($status === 'just-dial')
            $status = 'Just Dial';
        if ($status === 'other')
            $status = 'Other';

        /* ---------------- BASE LEAD QUERY (REUSED) ---------------- */

        $leadQuery = Lead::with([
            'Assign:id,team_id,user_id',
            'Assign.user:id,name',

            'Further:id,lead_id,assigned_user',
            'QC:id,lead_id,qc_id',
            'CJ:id,lead_id,cj_id',
            'Assigntob2b:id,user_id',

            'inspectDetail:id,lead_id,final_submission'
        ])

            ->select(
                'id',
                'lead_date',
                'unique_id',
                'cli_name',
                'request_for',
                'source',
                'mobile',
                'status',
                'created_at'
            )
            ->where('branch_id', $branchId)
            ->when($userRole === 'Customer Executive', function ($q) use ($loginId) {
                $q->where('add_by', $loginId);
            });

        /* ---------------- STATUS FILTER ---------------- */

        if ($status === 'Buy' || $status === 'Sell') {
            $leadQuery->where('request_for', $status);
        } else {
            $leadQuery->where('source', $status);
        }

        /* ---------------- OVERRIDES (STANDARD BEHAVIOR) ---------------- */

        if ($request->has('lead_id')) {
            $leadQuery->where('id', $request->post('lead_id'));
        }

        if ($request->has('lead_date')) {
            $leadQuery->whereDate('created_at', $request->post('lead_date'));
            $data['date'] = $request->post('lead_date');
        } else {
            $data['date'] = '';
        }

        $data['leads'] = $leadQuery
            ->orderByDesc('id')
            ->paginate(20);

        /* ---------------- UNCODE (FULL DATA – UNCHANGED) ---------------- */

        $data['uncode'] = Lead::select('id', 'unique_id', 'mobile')
            ->when($userRole === 'Customer Executive', function ($q) use ($loginId) {
                $q->where('add_by', $loginId);
            })
            ->get();

        return view('admin.leads.list', $data);
    }

    public function indexstatusrequestfor(Request $request)
    {
        // optimised
        $qcdatahere = U::where('id', '!=', getlogindetail('id'))
            ->where('role', 'Car Jockey')
            ->where('is_active', 1)
            ->where('branch_id', getlogindetail('branch_id'))
            ->orderBy('id', 'desc')->get()->toarray();
        $sr = U::where('id', '!=', getlogindetail('id'))
            ->where('branch_id', getlogindetail('branch_id'))
            ->where('is_active', 1)
            ->where(function ($query) {
                $query->where('role', 'Senior Retail Associate')
                    ->orWhere('role', 'Bdm');
            })
            ->orderBy('id', 'desc')->get()->toarray();
        $data['staff'] = array_merge($sr, $qcdatahere);
        $data['staff1'] = U::where('id', '!=', getlogindetail('id'))
            ->where('role', 'Customer Executive')
            ->where('is_active', 1)
            ->where('branch_id', getlogindetail('branch_id'))
            ->orderBy('id', 'desc')->get();
        // return $request->post('searchlead_id');
        $requesfor = $request->request_for;
        $status = $request->status;
        if ($requesfor == 'buy') {
            $requesfor = 'Buy';
        }
        if ($requesfor == 'sell') {
            $requesfor = 'Sell';
        }

        if ($status == 'web-enquiry') {
            $status = 'Web Enquiry';
        }
        if ($status == 'facebook') {
            $status = 'Facebook';
        }
        if ($status == 'just-dial') {
            $status = 'Just Dial';
        }
        if ($status == 'other') {
            $status = 'Other';
        }
        $data['leads'] = Lead::with([
            'Assign' => function ($query) {
                $query->select('id', 'team_id', 'user_id');
            }
        ])->when(getlogindetail('role') == 'Customer Executive', function ($querys) use ($request) {
            $querys->where('add_by', getlogindetail('id'));
        })
            ->where('branch_id', getlogindetail('branch_id'))
            ->where('request_for', $requesfor)
            ->where('source', $status)

            ->orderBy('id', 'desc')->select('id', 'lead_date', 'unique_id', 'cli_name', 'request_for', 'source', 'mobile', 'status', 'created_at', 'brand', 'model')->paginate(20);
        // optimised end





        // optimised
        $data['uncode'] = Lead::select('id', 'unique_id', 'mobile')
            ->when(getlogindetail('role') == 'Customer Executive', function ($query) use ($request) {
                $query->where('add_by', getlogindetail('id'));
            })

            ->get();

        $data['date'] = '';
        // optimised end


        if ($request->has('lead_id')) {
            $data['leads'] = Lead::with([
                'Assign' => function ($query) {
                    $query->select('id', 'team_id', 'user_id');
                }
            ])->where('id', $request->post('lead_id'))->orderBy('lead_date', 'desc')->select('id', 'lead_date', 'unique_id', 'cli_name', 'request_for', 'source', 'mobile', 'status', 'created_at')->paginate(20);
        }
        if ($request->has('lead_date')) {
            $data['leads'] = Lead::with([
                'Assign' => function ($query) {
                    $query->select('id', 'team_id', 'user_id');
                }
            ])->whereDate('created_at', $request->post('lead_date'))->orderBy('lead_date', 'desc')->select('id', 'lead_date', 'unique_id', 'cli_name', 'request_for', 'source', 'mobile', 'status', 'created_at')->paginate(20);
            $data['date'] = $request->post('lead_date');
        }



        return view('admin.leads.list', $data);
    }


    // search leads and sorleaddata
    public function leadsindex(Request $request)
    {
        $data['date'] = '';
        $qcdatahere = U::where('id', '!=', getlogindetail('id'))

            ->where('role', 'Car Jockey')
            ->where('is_active', 1)
            ->where('branch_id', getlogindetail('branch_id'))

            ->orderBy('id', 'desc')->get()->toarray();
        $sr = U::where('id', '!=', getlogindetail('id'))
            ->where('branch_id', getlogindetail('branch_id'))
            ->where('is_active', 1)

            ->where(function ($query) {
                $query->where('role', 'Senior Retail Associate')
                    ->orWhere('role', 'Bdm');
            })
            ->orderBy('id', 'desc')->get()->toarray();
        $data['staff'] = array_merge($sr, $qcdatahere);
        $data['staff1'] = U::where('id', '!=', getlogindetail('id'))
            ->where('role', 'Customer Executive')
            ->where('is_active', 1)

            ->where('branch_id', getlogindetail('branch_id'))

            ->orderBy('id', 'desc')->get();
        // return $request->post('searchlead_id');
        // optimised ;end

        // optimised
        $data['uncode'] = Lead::select('id', 'unique_id', 'mobile')
            ->when(getlogindetail('role') == 'Customer Executive', function ($query) use ($request) {
                $query->where('add_by', getlogindetail('id'));
            })

            ->get();

        $data['date'] = '';

        // return $request->all();
        if ($request->has('searchlead_id')) {

            // FIRSTLY BREAK  the data and get iD
            $LEADID = (explode("TAT-", $request->post('searchlead_id')));

            if (empty($LEADID)) {
                return back()->with('error', ['error' => 'Please choose correctly']);
            } else {
                $ID = $LEADID[1];
            }



            $data['leads'] = Lead::with([
                'Assign' => function ($query) {
                    $query->select('id', 'team_id', 'user_id');
                }
            ])->where('id', $ID)->orderBy('lead_date', 'desc')->select('id', 'lead_date', 'unique_id', 'cli_name', 'request_for', 'source', 'mobile', 'status', 'created_at')->paginate(20);
        }
        if ($request->has('lead_date')) {
            $data['leads'] = Lead::with([
                'Assign' => function ($query) {
                    $query->select('id', 'team_id', 'user_id');
                }
            ])->whereDate('created_at', $request->post('lead_date'))->orderBy('lead_date', 'desc')->select('id', 'lead_date', 'unique_id', 'cli_name', 'request_for', 'source', 'mobile', 'status')->paginate(20);
            $data['date'] = $request->post('lead_date');
        }
        return view('admin.leads.list', $data);
    }
    // public function dashboardstatus(Request $request)
    // {
    //     if ($request->status  == 'inspection') {

    //         $datecount =   explode('-', $request->date);

    //         if (count($datecount) == 3) {

    //             $data['leads'] = Lead::with(['Assign' => function ($query) {
    //                 $query->select('id', 'team_id', 'user_id');
    //             }])
    //                 ->where(function ($query) {
    //                     $query->where('status', 'In Negotitation')
    //                         ->orWhere('status', 'Precured')
    //                         ->orWhere('status', 'inspection')
    //                         ->orWhere('status', 'inspected');
    //                 })
    //                 ->where('branch_id', getlogindetail('branch_id'))

    //                 ->whereDate('created_at', $request->date  ?? now())
    //                 ->select('id', 'lead_date', 'unique_id', 'cli_name', 'request_for', 'source', 'mobile', 'status')->paginate(20);
    //         } else {
    //             $data['leads'] = Lead::with(['Assign' => function ($query) {
    //                 $query->select('id', 'team_id', 'user_id');
    //             }])
    //                 ->where(function ($query) {
    //                     $query->where('status', 'In Negotitation')
    //                         ->orWhere('status', 'Precured')
    //                         ->orWhere('status', 'inspection')
    //                         ->orWhere('status', 'inspected');
    //                 })
    //                 ->where('branch_id', getlogindetail('branch_id'))

    //                 ->whereMonth('created_at', $datecount[1]  ?? now())
    //                 ->select('id', 'lead_date', 'unique_id', 'cli_name', 'request_for', 'source', 'mobile', 'status')->paginate(20);
    //         }
    //         return view('admin.leads.list', $data);
    //     }

    //     if ($request->status  == 'inspected') {
    //         $datecount =   explode('-', $request->date);

    //         if (count($datecount) == 3) {
    //             $data['leads'] =   $this->inspectionchecked500($request->date);
    //         } else {
    //             $data['leads'] =   $this->inspectionchecked5001($datecount[1]);
    //         }

    //         $data['staff'] =  U::where('role', 'Manager')->where('team_id', '!=', '1')->get();
    //         return view('admin.leads.status.manager_inspection', $data);
    //     }
    //     $datecount =   explode('-', $request->date);

    //     if (count($datecount) == 3) {
    //         $data['leads'] =    DB::table('leads as l')
    //             ->whereDate('l.created_at', $request->date)
    //             ->where('branch_id', getlogindetail('branch_id'))

    //             ->orderBy('l.id', 'desc')

    //             ->select('l.*')
    //             ->paginate(20);
    //     } else {
    //         $data['leads'] =    DB::table('leads as l')
    //             ->where('branch_id', getlogindetail('branch_id'))

    //             ->whereMonth('l.created_at', $datecount[1])

    //             ->orderBy('l.id', 'desc')
    //             ->select('l.*')
    //             ->paginate(20);
    //     }

    //     return view('admin.leads.list', $data);
    // }

    public function dashboardstatus(Request $request)
    {
        $qcdatahere = U::where('id', '!=', getlogindetail('id'))

            ->where('role', 'Car Jockey')
            ->where('is_active', 1)
            ->where('branch_id', getlogindetail('branch_id'))

            ->orderBy('id', 'desc')->get()->toarray();
        $sr = U::where('id', '!=', getlogindetail('id'))
            ->where('branch_id', getlogindetail('branch_id'))
            ->where('is_active', 1)

            ->where(function ($query) {
                $query->where('role', 'Senior Retail Associate')
                    ->orWhere('role', 'Bdm');
            })
            ->orderBy('id', 'desc')->get()->toarray();
        $data['staff'] = array_merge($sr, $qcdatahere);
        $data['staff1'] = U::where('id', '!=', getlogindetail('id'))
            ->where('role', 'Customer Executive')
            ->where('is_active', 1)

            ->where('branch_id', getlogindetail('branch_id'))

            ->orderBy('id', 'desc')->get();
        if ($request->status == 'inspection') {

            $datecount = explode('-', $request->date);

            if (count($datecount) == 3) {

                $data['leads'] = Lead::with([
                    'Assign' => function ($query) {
                        $query->select('id', 'team_id', 'user_id');
                    }
                ])
                    ->join('book_inspections', function ($join) use ($request) {
                        $join->on('leads.id', '=', 'book_inspections.lead_id');
                        // Additional condition to filter by today's date
                        $join->whereDate('book_inspections.inspection_date', $request->date);
                    })
                    ->select('leads.id', 'leads.created_at as lead_date', 'leads.unique_id', 'leads.cli_name', 'leads.brand', 'leads.request_for', 'leads.source', 'leads.mobile', 'leads.status')
                    ->selectRaw('COUNT(DISTINCT book_inspections.lead_id) AS total_distinct_lead_ids')
                    ->groupBy('leads.id', 'leads.created_at', 'leads.unique_id', 'leads.cli_name', 'leads.brand', 'leads.request_for', 'leads.source', 'leads.mobile', 'leads.status')

                    ->paginate(20);
            } else {


                $data['leads'] = Lead::with([
                    'Assign' => function ($query) {
                        $query->select('id', 'team_id', 'user_id');
                    }
                ])
                    ->join('book_inspections', function ($join) use ($datecount) {
                        $join->on('leads.id', '=', 'book_inspections.lead_id');
                        // Additional condition to filter by today's date
                        $join->whereMonth('book_inspections.inspection_date', $datecount[1] ?? now())->whereYear('book_inspections.inspection_date', $datecount[2] ?? date('Y'));
                    })
                    ->select('leads.id', 'leads.created_at as lead_date', 'leads.unique_id', 'leads.cli_name', 'leads.brand', 'leads.request_for', 'leads.source', 'leads.mobile', 'leads.status')
                    ->selectRaw('COUNT(DISTINCT book_inspections.lead_id) AS total_distinct_lead_ids')
                    ->groupBy('leads.id', 'leads.created_at', 'leads.unique_id', 'leads.cli_name', 'leads.brand', 'leads.request_for', 'leads.source', 'leads.mobile', 'leads.status')

                    ->paginate(20);



                // return  $datecount[1]  ?? now();
                // $data['leads'] = Lead::with(['Assign' => function ($query) {
                //     $query->select('id', 'team_id', 'user_id');
                // }])
                //     ->where(function ($query) {
                //         $query->where('status', 'In Negotitation')
                //             ->orWhere('status', 'Precured')
                //             ->orWhere('status', 'inspection')
                //             ->orWhere('status', 'inspected');
                //     })

                //     ->where('branch_id', getlogindetail('branch_id'))
                //     ->whereMonth('created_at', $datecount[1]  ?? now())
                //     ->select('id', 'lead_date', 'unique_id', 'cli_name', 'request_for', 'source', 'mobile', 'status')->paginate(20);
            }
            return view('admin.leads.list', $data);
        }

        if ($request->status == 'inspected') {
            $datecount = explode('-', $request->date);

            if (count($datecount) == 3) {
                $data['leads'] = $this->inspectionchecked500($request->date);
            } else {
                $data['leads'] = $this->inspectionchecked5001($datecount[1]);
            }

            $data['staff'] = U::where('role', 'Manager')->where('team_id', '!=', '1')->get();
            return view('admin.leads.status.manager_inspection', $data);
        }
        $datecount = explode('-', $request->date);

        if (count($datecount) == 3) {

            if ($request->status == 'buy' || $request->status == 'sell') {
                $data['leads'] = DB::table('leads as l')
                    ->whereDate('l.created_at', $request->date)
                    ->where('l.request_for', $request->status)
                    ->where('l.branch_id', getlogindetail('branch_id'))
                    ->orderBy('l.id', 'desc')
                    ->select('l.*')
                    ->paginate(20);
            } else {
                $data['leads'] = DB::table('leads as l')
                    ->whereDate('l.created_at', $request->date)
                    ->where('l.branch_id', getlogindetail('branch_id'))
                    ->orderBy('l.id', 'desc')
                    ->select('l.*')
                    ->paginate(20);
            }
        } else {
            $data['leads'] = DB::table('leads as l')
                ->where('l.branch_id', getlogindetail('branch_id'))
                ->whereMonth('l.created_at', $datecount[1])
                ->orderBy('l.id', 'desc')
                ->select('l.*')
                ->paginate(20);
        }

        return view('admin.leads.list', $data);
    }




    public function dashboardstatustype(Request $request)
    {
        $branchId = getlogindetail('branch_id');
        $dateParts = explode('-', $request->date ?? '');

        $isExactDate = count($dateParts) === 3;

        if ($request->status === 'inspection') {

            $query = Lead::with(['Assign:id,team_id,user_id'])
                ->where('branch_id', $branchId)
                ->whereIn('status', [
                    'In Negotitation',
                    'Precured',
                    'inspection',
                    'inspected'
                ])
                ->select(
                    'id',
                    'lead_date',
                    'unique_id',
                    'cli_name',
                    'request_for',
                    'source',
                    'mobile',
                    'status'
                );

            if ($isExactDate) {
                $start = $request->date . ' 00:00:00';
                $end = $request->date . ' 23:59:59';
            } else {
                $start = $dateParts[0] . '-' . $dateParts[1] . '-01 00:00:00';
                $end = date('Y-m-t 23:59:59', strtotime($start));
            }

            $data['leads'] = $query
                ->whereBetween('created_at', [$start, $end])
                ->paginate(20);

            return view('admin.leads.list', $data);
        }

        if ($request->status === 'inspected') {

            $data['leads'] = $isExactDate
                ? $this->inspectionchecked500($request->date)
                : $this->inspectionchecked5001($dateParts[1]);

            $data['staff'] = cache()->remember(
                "manager_staff_$branchId",
                600,
                fn() => U::where('role', 'Manager')
                    ->where('team_id', '!=', 1)
                    ->select('id', 'name')
                    ->get()
            );

            return view('admin.leads.status.manager_inspection', $data);
        }

        // BUY / SELL / OTHER TYPES
        $query = DB::table('leads as l')
            ->where('l.branch_id', $branchId)
            ->where('l.request_for', ucwords($request->type))
            ->orderBy('l.id', 'desc');

        if ($isExactDate) {
            $start = $request->date . ' 00:00:00';
            $end = $request->date . ' 23:59:59';
        } else {
            $start = $dateParts[0] . '-' . $dateParts[1] . '-01 00:00:00';
            $end = date('Y-m-t 23:59:59', strtotime($start));
        }

        $data['leads'] = $query
            ->whereBetween('l.created_at', [$start, $end])
            ->select('l.*')
            ->paginate(20);

        return view('admin.leads.list', $data);
    }


    public function inventoryManage(Request $request)
    {
        $data['leads'] = Lead::where('id', $request->id)->get();
        // get the pd date
        $pddate = DB::table('vahaan_details')->where('lead_id', $request->id)->select('id', 'pdrealseddate')->first();
        $data['pddate'] = date('Y-m-d', strtotime($pddate->pdrealseddate));
        //  first get inventory details
        $data['inventory'] = DB::table('inventory_manage')->where('lead_id', $request->id)->get()->toArray();
        return view('admin.leads.status.inventory-manage', $data);
    }

    public function sellthiscar(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'customer_name' => 'required',
            'phone' => 'required',
            'payement_description' => 'required',
            'selldate' => 'required',
            'phone' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {
            $data = [
                'customer_name' => $request->post('customer_name'),
                'payement_description' => $request->post('payement_description'),
                'phone' => $request->post('phone'),
                'selldate' => $request->post('selldate'),
                'address' => $request->post('address'),
                'sellamount' => $request->post('sellamount'),
            ];


            if ($request->has("rc")) {
                $file = $request->file('rc');

                $rc = $data['rc'] = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('uploads/customerdocs'), $rc);
            }
            if ($request->has("pancard")) {
                $file = $request->file('pancard');

                $pancard = $data['pancard'] = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('uploads/customerdocs'), $pancard);
            }
            if ($request->has("adharcard")) {
                $file = $request->file('adharcard');

                $adharcard = $data['adharcard'] = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('uploads/customerdocs'), $adharcard);
            }
            if ($request->has("invoice")) {
                $file = $request->file('invoice');

                $invoice = $data['invoice'] = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('uploads/customerdocs'), $invoice);
            }

            $exist = SoldCarCustomerInfo::where('lead_id', $request->post('lead_id'))->exists();
            if ($exist) {
                $query = SoldCarCustomerInfo::where('lead_id', $request->post('lead_id'))->update(array_merge($data, ['updated_at' => now()]));
            } else {
                $query = SoldCarCustomerInfo::insert(array_merge($data, ['created_at' => now(), 'lead_id' => $request->post('lead_id')]));
            }

            if ($query) {
                Lead::where('id', $request->post('lead_id'))->update(['status' => 'Sold']);
                return response()->json(['code' => 200, 'status' => "This Car has been sold sucessfully!"]);
            } else {
                return response()->json(['code' => 400, 'status' => "Something went wrong"]);
            }
        }
    }

    public function live()
    {
        $data['ending'] = 1;

        $data['auction'] = Lead::select([
            'id',
            'brand',
            'model',
            'unique_id',
            'engine_type',
            'colour',
            'km_driven',
            'updated_at',
            'status'
        ])
            ->with([
                'auctions' => function ($q) {
                    $q->select(
                        'id',
                        'lead_id',
                        'auction_id',
                        'start_date',
                        'start_time',
                        'end_time',
                        'fmv_amount',
                        'ancheramount',
                        'winner',
                        'ocb'
                    )->withCount('bids');
                },
                'vahan:id,lead_id,pd_tcp',
                'inspectDetail:id,lead_id',
                'inspectDetail.images:id,inspect_detail_id,image'
            ])
            ->whereHas('auctions', function ($q) {
                $q->where('ocb', 0);
            })
            ->where('status', 'Auction')
            ->orderByDesc('updated_at')
            ->paginate(20);

        return view('admin.auction.live-auction', $data);
    }





    public function ocbpanel()
    {
        $data['auction'] = Lead::select([
            'id',
            'brand',
            'model',
            'unique_id',
            'status',
            'updated_at'
        ])
            ->with([
                'auctions' => function ($q) {
                    $q->select(
                        'id',
                        'lead_id',
                        'auction_id',
                        'ocb',
                        'ocb_send_date',
                        'fmv_amount',
                        'ancheramount'
                    )
                        ->where('ocb', 1)
                        ->orderByDesc('ocb_send_date');
                },
                'vahan:id,lead_id,pd_tcp'
            ])
            ->whereHas('auctions', function ($q) {
                $q->where('ocb', 1);
            })
            ->where('status', 'Auction')
            ->orderByDesc('id')
            ->paginate(30);

        return view('admin.auction.ocbpanel', $data);
    }


    public function updaterctransferstatus(Request $request)
    {


        $updated = DB::table('sold_car_customer_infos')->where('lead_id', $request->lead_id)->first();
        if ($updated) {
            DB::table('sold_car_customer_infos')->where('lead_id', $request->lead_id)->update(['rc_transfer_status' => $request->rc_transfer_status, 'transferdate' => $request->transferdate]);

            $message = ['message' => 'Successfully Updated'];
            return redirect()->back()->withErrors($message);
        }
    }

    public function getdatewiseocbdata(Request $request)
    {

        $from = $request->fromDate;
        $to = date('Y-m-d 23:59:59', strtotime(date('y-m-d')));

        $data['auction'] = Auction::join('leads', 'leads.id', 'auctions.lead_id')->whereBetween('ocb_send_date', [$from, $to])->where('ocb', 1)->orderby('ocb_send_date', 'asc')->get();
        return view('admin.auction.ocbtable', $data);
    }
    public function ocbpannelstaging(Request $request)
    {
        $query = Auction::join('leads', 'leads.id', '=', 'auctions.lead_id')
            ->where('auctions.ocb', 1);

        // ✅ Apply date filter ONLY if date is provided
        if ($request->filled('date')) {
            $query->whereDate('auctions.ocb_send_date', $request->date);
        }

        $data['auction'] = $query
            ->orderByDesc('auctions.ocb_send_date')
            ->select([
                'auctions.*',
                'leads.brand',
                'leads.model',
                'leads.unique_id',
                'leads.engine_type',
                'leads.colour',
                'leads.km_driven'
            ])
            ->paginate(30);

        return view('admin.auction.ocbpannelstaging', $data);
    }




    public function auctionstatusmanagement(Request $request)
    {
        $id = $request->id;
        $data['auction'] = Lead::with(['Auction', 'Vahan'])->whereHas('Auction', function ($query) use ($id) {
            return $query->where('status', $id);
        })->where('status', 'Auction')->orderby('id', 'desc')->paginate(20);

        $data['ending'] = 1;

        return view('admin.auction.live-auction', $data);
    }


    public function sendtoocb(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'auction_id' => 'required',
            'closure_amount' => 'required',
        ]);
        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {
            $data['ocb'] = 1;
            $data['ocb_send_date'] = now();
            $data['closure_amount'] = $request->closure_amount;
            $data['winner'] = 0;
            $data['winner_date'] = 0;
            $data['readed'] = 0;
            $data['status'] = 0;
            $data['winner_amount'] = 0;
            DB::table('auctions')->where('id', $request->auction_id)->update($data);


            // token code for quick buy 
            $auction = DB::table('auctions')->where('id', $request->post('auction_id'))->first();
            $inspect = DB::table('inspect_details')->where('lead_id', $auction->lead_id)->first();
            $inspect_image = DB::table('inspected_images')->where('inspect_detail_id', $inspect->id)->where('title', 'Front Main')->first();

            if (!empty($inspect_image)) {
                $image = 'https://crm.unificars.com/uploads/inpectedImages/' . $inspect_image->image;
            } else {
                $image = "https://crm.unificars.com/admin/images/Taca-logo.png";
            }
            $cars = DB::table('leads')->where('id', $auction->lead_id)->get();


            // get the delear detal 
            $gettoken = DB::table('delears')->where('token', '!=', '')->select(['id', 'token', 'contact'])->get();
            $tokenarray = [];
            $msg = array(
                'body' => $cars[0]->brand . ' ' . $inspect->varient . ' ' . $cars[0]->model,
                'title' => "Quick Buy-ID" . $auction->id,
                'style' => 'picture',
                'image' => $image,
                // 'click_action' => "auction_detail",
                // 'vibrate' => 1,
                'sound' => "notificationsound.wav"
            );
            foreach ($gettoken as $tokenlist) {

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














            return response()->json(['code' => 200, 'status' => true]);
        }
    }


    public function amountchangeinnegotiation(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'auction_id' => 'required',
            'winner_amount' => 'required',
        ]);
        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {
            $data['status'] = "2";
            $data['winner_amount'] = $request->winner_amount;
            $data['token_amount'] = $request->winner_amount / 10;

            $details = DB::table('bid_amounts')->where('auction_id', $request->auction_id)->orderby('id', 'desc')->first();

            DB::table('auctions')->where('id', $request->auction_id)->update($data);

            $details = DB::table('auctions')->where('id', $request->auction_id)->first();
            $dealer = DB::table('delears')->where('id', $details->winner)->first();


            $msgx = "We have procured " . $details->auction_id . ". Kindly pay the token amount";

            if (!empty($dealer->token)) {
                $access_key = 'AAAApcVF31Q:APA91bE2c4a7o4GODhDPXKc59Sf9SNmcKoTTgJQurMeQEvd1MyqALkipNi2qRyPf_Ig1WaF69NUUG6h18uNUADMkHOHTOpMxO41EV-qi2O1Zov499I2wS9fQbeYR4llbx4KRlWL10fV6';

                $msg = array(
                    'body' => $msgx,
                    'title' => "Congratulations",
                );
                $fields = array(
                    'to' => $dealer->token,
                    'notification' => $msg,
                );
                $headers = array(
                    'Authorization: key=' . $access_key,
                    'Content-Type: application/json',
                );
                #Send Reponse To FireBase Server
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
                $result = curl_exec($ch);
                curl_close($ch);
            }

            return response()->json(['code' => 200, 'status' => true]);
        }
    }


    public function updateauctionstatus(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'auctionid' => 'required',
            'status' => 'required',
        ]);
        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {
            $data['status'] = $request->status;
            $msgx = "Hello";
            if ($request->status == '3') {
                $msgx = "You have successfully paid the token amount. Kindly pay the remaining payment and upload RC to get the car";
            } else if ($request->status == '4') {
                $data['rc_image_status'] = 1;
            }

            DB::table('auctions')->where('id', $request->auctionid)->update($data);

            $details = DB::table('auctions')->where('id', $request->auctionid)->first();
            $dealer = DB::table('delears')->where('id', $details->winner)->first();

            if ($request->status == 2) {
                $msgx = "We have procured " . $details->auction_id . ". Kindly pay the token amount";
            }

            if (!empty($dealer->token)) {
                $access_key = 'AAAApcVF31Q:APA91bE2c4a7o4GODhDPXKc59Sf9SNmcKoTTgJQurMeQEvd1MyqALkipNi2qRyPf_Ig1WaF69NUUG6h18uNUADMkHOHTOpMxO41EV-qi2O1Zov499I2wS9fQbeYR4llbx4KRlWL10fV6';

                $msg = array(
                    'body' => $msgx,
                    'title' => "Congratulations",
                );
                $fields = array(
                    'to' => $dealer->token,
                    'notification' => $msg,
                );
                $headers = array(
                    'Authorization: key=' . $access_key,
                    'Content-Type: application/json',
                );
                #Send Reponse To FireBase Server
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
                $result = curl_exec($ch);
                curl_close($ch);
            }
        }
    }


    public function detail(Request $request)
    {
        // retun 
        $auction = Auction::where('auction_id', $request->auction_id)->firstOrFail();
        $getinspectedid = DB::table('inspect_details')->where('lead_id', $auction->lead_id)->select('id')->first();
        $data['carimages'] = (!empty($getinspectedid)) ?
            DB::table('inspected_images')->where('inspect_detail_id', $getinspectedid->id)->where(function ($query) {

                $query->where('title', 'Front Main')
                    ->orwhere('title', 'Front Left')
                    ->orWhere('title', 'Rear Main')
                    ->orWhere('title', 'Rear Right');
            })->limit(5)->cursor() : '';

        $data['info'] = $auction;
        $data['lead'] = Lead::where('id', $auction->lead_id)->first();
        $data['deals'] = $deals = DB::table('radeals')->where('lead_id', $auction->lead_id)->first();

        // if status  is 2  then ad margin  here
        if (!empty($deals)) {
            // check status 
            $marginamount1 = 0;
            if ($deals->status == 2) {
                $higeshtbidonthiscarr1 = $deals->expected_price ?? 0;

                // then add margin in customer expected price
                if ($higeshtbidonthiscarr1 > 0 && $higeshtbidonthiscarr1 <= 100000) {
                    $marginamount1 = 10000;
                }
                if ($higeshtbidonthiscarr1 > 100000 && $higeshtbidonthiscarr1 <= 300000) {
                    $marginamount1 = 25000;
                }
                if ($higeshtbidonthiscarr1 > 300000 && $higeshtbidonthiscarr1 <= 500000) {
                    $marginamount1 = 35000;
                }
                if ($higeshtbidonthiscarr1 > 500000 && $higeshtbidonthiscarr1 <= 1000000) {
                    $marginamount1 = 45000;
                }
                if ($higeshtbidonthiscarr1 > 1000000) {
                    $marginamount1 = 1000000;
                }

                $checkmarhin = DB::table('auctions')->where('lead_id', $auction->lead_id)->first();
                if ($checkmarhin->magin != 0) {
                    $marginamount1 = $checkmarhin->magin;
                }
            }
        }

        $data['customer_price'] = !empty($deals) ? $deals->expected_price + $marginamount1 : 0;



        $checkIFThisCarIsInAuction = DB::table('auctions')->where('lead_id', $request->id)->exists();
        if ($checkIFThisCarIsInAuction) {
            // step 2 if the  This is lead is in auction so then auction has been  stoped or not
            $checkstartorendtime = DB::table('auctions')->where('lead_id', $request->id)->select(['id', 'start_date', 'start_time', 'end_time', 'magin'])->first();
            $currentDate = date('Y-m-d H:i');

            // checking  if auction is stoped or not 
            $convertedTime = date('Y-m-d H:i', strtotime(date('h:i a')));

            if ($currentDate >= $convertedTime) {
                // that means auction has been over and now calculate the unificars price
                $highestbid = DB::select("SELECT MAX(auction_amount) as auction_amount,dealer_id,id FROM `bid_amounts` WHERE auction_id=$checkstartorendtime->id ");

                $dealer_id = DB::table('bid_amounts')->where('auction_amount', $highestbid[0]->auction_amount)->first();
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
                    $checkmarhin = DB::table('auctions')->where('id', $checkstartorendtime->id)->first();
                    if ($checkmarhin->magin != 0) {
                        $marginamount = $checkmarhin->magin;
                    }
                    $customerprice = $higeshtbidonthiscarr - $marginamount;
                    $data['customer_price'] = $customerprice;
                } else {
                    $data['customer_price'] = 0;
                }
            } else {
                // auction is still proceessing
                $data['customer_price'] = 0;
            }
        }


        return view('admin.auction.auction-detail', $data);
    }








    public function viz()
    {
        $data['leads'] = Lead::where('status', 'Auction')->orderBy('lead_date', 'desc')->get();
        return view('admin.leads.list', $data);
    }

    public function status(Request $request)
    {
        $baseUserQuery = U::where('id', '!=', getlogindetail('id'))
            ->where('branch_id', getlogindetail('branch_id'))
            ->where('is_active', 1);

        $qcdatahere = (clone $baseUserQuery)
            ->where('role', 'Car Jockey')
            ->orderByDesc('id')
            ->get();

        $sr = (clone $baseUserQuery)
            ->whereIn('role', ['Senior Retail Associate', 'Bdm'])
            ->orderByDesc('id')
            ->get();

        $data['staff'] = $sr->merge($qcdatahere);

        $data['staff1'] = (clone $baseUserQuery)
            ->where('role', 'Customer Executive')
            ->orderByDesc('id')
            ->get();

        $leadQuery = Lead::with(['Assign.user', 'inspectDetail'])
            ->orderByDesc('lead_date');

        switch ($request->status) {
            case 'inspection':
                $leadQuery->whereIn('status', ['inspection', 'inspected', 'Auction', 'Inventory']);
                break;

            case 'inspected':
                $leadQuery->whereIn('status', ['inspected', 'Auction', 'Inventory']);
                break;

            case 'declined':
                $leadQuery->where('status', 'declined');
                break;

            case 'not-action':
                $leadQuery->where(function ($q) {
                    $q->whereNull('status')->orWhere('status', '');
                });
                break;
        }

        $data['leads'] = $leadQuery->paginate(20);

        return view('admin.leads.list', $data);
    }



    public function assignetodrm(Request $request)
    {
        $data['lead_id'] = $request->id;
        $data['drm_id'] = $request->drm_id;
        $data['assigned_by'] = getlogindetail('id') ?? '';
        $data['status'] = 'pending';

        $checkid = DB::table('assign_lead_to_drm')->where('lead_id', $request->id)->first();
        if (empty($checkid)) {
            $data['created_at'] = now();

            $query = DB::table('assign_lead_to_drm')->insert($data);
            if ($query) {
                return response()->json(['code' => '200', 'message' => 'Assigned Successfully ']);
            } else {
                return response()->json(['code' => '400', 'message' => 'Something went wrong']);
            }
        } else {
            $data['updated_at'] = now();

            $query = DB::table('assign_lead_to_drm')->where('lead_id', $request->id)->update($data);
            if ($query) {
                return response()->json(['code' => '200', 'message' => 'Assigned Successfully ']);
            } else {
                return response()->json(['code' => '400', 'message' => 'Something went wrong']);
            }
        }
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

        $data['employees'] = $this->getEmployeesList();
        $data['statusname'] = $this->getStatus();

        // for drm 
        if (getlogindetail('role') == 'Drm') {
            // join with two tables
            $data['leads'] = DB::table('assign_lead_to_drm')->join('leads', 'leads.id', 'assign_lead_to_drm.lead_id')->where('assign_lead_to_drm.drm_id', getlogindetail('id'))->orderby('assign_lead_to_drm.id', 'desc')->select('assign_lead_to_drm.*', 'leads.*', 'assign_lead_to_drm.created_at as drmcreated_at', 'assign_lead_to_drm.status as mstatus')->paginate(200);


            if ($request->has('searchlead_id')) {

                $LEADID = (explode("TAT-", $request->post('searchlead_id')));
                $ID = $LEADID[1];

                // return  $request->post('lead_id');
                $data['leads'] = DB::table('assign_lead_to_drm')->join('leads', 'leads.id', 'assign_lead_to_drm.lead_id')->where('assign_lead_to_drm.drm_id', getlogindetail('id'))->orderby('assign_lead_to_drm.id', 'desc')->where('assign_lead_to_drm.lead_id', $ID)->paginate(200);
            }
            return view('admin.leads.drmassigned', $data);
        }


        if ($second == '0') {


            if (getlogindetail('role') == 'Manager' || getlogindetail('role') == 'Bdm') {
                if ($team_ids->team_id == 1 || $team_ids->team_id == 3) {


                    $data['leads'] = Assign_lead::with('lead')->where('user_id', getlogindetail('id'))->orderby('id', 'desc')->paginate(20);
                    $team = getteamId(getlogindetail('id'));
                } else {
                    $data['uncode'] = Lead::with('Assigntob2b')->where('branch_id', getlogindetail('branch_id'))->select('id', 'unique_id')->get();



                    $data['leads'] = AssignToB2B::with('lead')->where('user_id', getlogindetail('id'))->orderby('id', 'desc')->paginate(20);
                    $team = getteamId(getlogindetail('id'));
                }
                if (getlogindetail('role') == 'Bdm') {

                    $data['staff'] = U::where('id', '!=', getlogindetail('id'))
                        ->where('role', 'Procurement Associate')
                        ->where('branch_id', getlogindetail('branch_id'))
                        ->where('is_active', 1)

                        ->orderBy('id', 'desc')->get()->toarray();
                    return view('admin.leads.bdm', $data);
                } else {





                    $qcdatahere = U::where('id', '!=', getlogindetail('id'))

                        ->where('role', 'Car Jockey')
                        ->where('is_active', 1)
                        ->where('branch_id', getlogindetail('branch_id'))

                        ->orderBy('id', 'desc')->get()->toarray();
                    $sr = U::where('id', '!=', getlogindetail('id'))
                        ->where('branch_id', getlogindetail('branch_id'))
                        ->where('is_active', 1)

                        ->where(function ($query) {
                            $query->where('role', 'Senior Retail Associate')
                                ->orWhere('role', 'Bdm');
                        })
                        ->orderBy('id', 'desc')->get()->toarray();
                    $data['staff'] = array_merge($sr, $qcdatahere);
                    $data['staff1'] = U::where('id', '!=', getlogindetail('id'))
                        ->where('role', 'Customer Executive')
                        ->where('is_active', 1)

                        ->where('branch_id', getlogindetail('branch_id'))

                        ->orderBy('id', 'desc')->get();
                }
            }


            if (getlogindetail('role') == 'Senior Retail Associate' || getlogindetail('role') == 'Customer Executive' || getlogindetail('role') == 'Retail Manager') {



                // optimised
                $data['uncode'] = Lead::select('id', 'unique_id', 'mobile')
                    ->when(getlogindetail('role') == 'Customer Executive', function ($query) use ($request) {
                        $query->where('add_by', getlogindetail('id'));
                    })

                    ->get();

                // optimised end
                if (getlogindetail('role') == 'Customer Executive') {
                    $data['uncode'] = CE::with([
                        'Lead' => function ($query) {
                            return $query->select('id', 'unique_id', 'request_for');
                        }
                    ])->where('assigned_user', getlogindetail('id'))->get();


                    if ($request->status == 'assigned-leads') {
                        $data['leads'] = CE::with('Lead')->where('assigned_user', getlogindetail('id'))->orderby('id', 'desc')->paginate(20);
                    }


                    if ($request->status == 'today-followups') {

                        $data['leads'] = leadNextCall::with(
                            [
                                'Leads' => function ($query) {
                                    return $query->select('id', 'unique_id');
                                }
                            ]
                        )

                            ->where('add_by', getlogindetail('id'))->where('nextcall_date', date('Y-m-d'))
                            ->orderby('nextcall_time', 'asc')->paginate(20);

                        return view('admin.followups.list', $data);
                    }

                    if ($request->status == 'future-followups') {

                        $data['leads'] = leadNextCall::with(
                            [
                                'Leads' => function ($query) {
                                    return $query->select('id', 'unique_id');
                                }
                            ]
                        )

                            ->where('add_by', getlogindetail('id'))->where('nextcall_date', '!=', date('Y-m-d'))->orderby('nextcall_date', 'desc')->paginate(20);

                        return view('admin.followups.list', $data);
                    }







                    if ($request->status == 'today-contacted') {
                        $data['leads'] = CE::with('Lead')->where('assigned_user', getlogindetail('id'))->whereDate('created_at', now())->orderby('created_at', 'desc')->paginate(20);
                    }
                    if ($request->status == 'pending' || $request->status == 'declined' || $request->status == 'interested') {
                        $data['leads'] = CE::with('Lead')->where('assigned_user', getlogindetail('id'))->where('status', $request->status)->orderby('id', 'desc')->paginate(20);
                    }


                    if ($request->has('lead_id')) {

                        // return  $request->post('lead_id');
                        $data['leads'] = CE::with(['lead' => function ($query) {}])->where('lead_id', $request->post('lead_id'))->where('assigned_user', getlogindetail('id'))->orderby('id', 'desc')->paginate(20);
                    }


                    // return $request->status;
                    //  $data['leads'] = CE::with('lead')->where('assigned_user', getlogindetail('id'))->orderby('id', 'desc')->paginate(20);


                } else {
                    $data['uncode'] = SraAssign::with([
                        'Lead' => function ($query) {
                            return $query->select('id', 'unique_id');
                        }
                    ])->where('assigned_user', getlogindetail('id'))->get();


                    $data['leads'] = SraAssign::with('lead')->where('assigned_user', getlogindetail('id'))->orderby('id', 'desc')->paginate(20);
                    if ($request->has('lead_id')) {
                        $data['leads'] = SraAssign::with(['lead' => function ($query) {}])->where('lead_id', $request->lead_id)->where('assigned_user', getlogindetail('id'))->orderby('id', 'desc')->paginate(20);
                    }
                }
                $team = getteamId(getlogindetail('id'));

                $ourstaff = U::where('branch_id', getlogindetail('branch_id'))->where('id', '!=', getlogindetail('id'))

                    ->where(
                        function ($query) {
                            return $query
                                ->where('role', 'Retail Associate')->orwhere('role', 'Quality Check');
                        }
                    )
                    ->orderBy('id', 'desc')->get()->toArray();
                // but sra can also assign to the 2nd department manager
                // $anotherstaff =    U::where('role', 'Manager')->where('team_id', '!=', $team_ids->team_id)->where('role', '')->get()->toArray();
                $data['staff'] = $ourstaff;
                $data['staff1'] = U::where('branch_id', getlogindetail('branch_id'))->where('id', '!=', getlogindetail('id'))

                    ->orwhere('role', 'Customer Executive')
                    ->orderBy('id', 'desc')->get();

                if ($request->has('lead_date')) {
                    if (getlogindetail('role') == 'Senior Retail Associate') {
                        $data['leads'] = SraAssign::with('lead')->where('assigned_user', getlogindetail('id'))->whereDate('created_at', $request->post('lead_date'))->orderby('id', 'desc')->paginate(20);
                        $team = getteamId(getlogindetail('id'));
                        $data['date'] = $request->post('lead_date');
                        $ourstaff = U::where('team_id', $team->team_id)->where('id', '!=', getlogindetail('id'))->where('role', 'Retail Associate')->orderBy('id', 'desc')->get()->toArray();
                        // but sra can also assign to the 2nd department manager
                        $anotherstaff = U::where('role', 'Manager')->where('team_id', '!=', $team_ids->team_id)->get()->toArray();
                        $data['date'] = $request->post('lead_date');

                        $data['staff'] = array_merge($ourstaff, $anotherstaff);
                        return view('admin.leads.srassigned', $data);
                    }

                    if (getlogindetail('role') == 'Customer Executive') {
                        $data['date'] = $request->post('lead_date');

                        $data['leads'] = CE::with('Lead')->where('assigned_user', getlogindetail('id'))->whereDate('created_at', $request->post('lead_date'))->orderby('id', 'desc')->paginate(20);
                    }
                }
                // return getlogindetail('role')
                if (getlogindetail('role') == 'Procurement Associate') {

                    if ($request->status == 'assigned-leads') {
                        $data['leads'] = AssignToPrecurement::with('Lead')->where('user_id', getlogindetail('id'))->orderby('id', 'desc')->paginate(20);
                    }
                    if ($request->status == 'today-contacted') {

                        $data['leads'] = AssignToPrecurement::with('Lead')->where('user_id', getlogindetail('id'))->whereDate('created_at', now())->orderby('id', 'desc')->paginate(20);
                    }
                    if ($request->status == 'pending' || $request->status == 'declined' || $request->status == 'interested') {
                        $data['leads'] = AssignToPrecurement::with('Lead')->where('user_id', getlogindetail('id'))->where('status', $request->status)->orderby('id', 'desc')->paginate(20);
                    }


                    return view('admin.leads.precurement', $data);
                    // return $request->status;
                    //  $data['leads'] = CE::with('lead')->where('assigned_user', getlogindetail('id'))->orderby('id', 'desc')->paginate(20);


                }
                return view('admin.leads.srassigned', $data);
            }
            if ($request->has('lead_id') || $request->post('searchlead_id')) {

                if (getlogindetail('role') == 'Manager' || getlogindetail('role') == 'Bdm') {
                    if ($team_ids->team_id == 1) {
                        $LEADID = (explode("TAT-", $request->post('searchlead_id')));
                        $ID = $LEADID[1];
                        $data['leads'] = Assign_lead::with('lead')->where('team_id', $team_ids->team_id)->where('lead_id', $ID)->orderby('id', 'desc')->paginate(20);
                        $team = getteamId(getlogindetail('id'));
                    } else {
                        $data['leads'] = AssignToB2B::with('lead')->where('user_id', getlogindetail('id'))->where('lead_id', $request->post('lead_id'))->orderby('id', 'desc')->paginate(20);
                        $team = getteamId(getlogindetail('id'));
                    }
                    $qcdatahere = U::where('id', '!=', getlogindetail('id'))
                        ->where('role', 'Car Jockey')
                        ->orderBy('id', 'desc')->get()->toarray();
                    $sr = U::where('id', '!=', getlogindetail('id'))
                        ->where('role', 'Senior Retail Associate')
                        ->orwhere('role', 'Bdm')
                        ->orderBy('id', 'desc')->get()->toarray();

                    $data['staff'] = array_merge($sr, $qcdatahere);
                    $data['staff1'] = U::where('id', '!=', getlogindetail('id'))
                        ->where('role', 'Customer Executive')
                        ->orderBy('id', 'desc')->get();
                    // $qcdatahere = U::where('id', '!=', getlogindetail('id'))
                    //     ->where('role', 'Car Jockey')
                    //     ->orderBy('id', 'desc')->get()->toarray();
                    // $sr = U::where('id', '!=', getlogindetail('id'))
                    //     ->where('role', 'Senior Retail Associate')
                    //     ->orderBy('id', 'desc')->get()->toarray();

                    // $data['staff']  = array_merge($sr, $qcdatahere);
                    // $data['staff1'] = U::where('id', '!=', getlogindetail('id'))
                    //     ->where('role', 'Customer Executive')
                    //     ->orderBy('id', 'desc')->get();
                    // $data['staff'] = U::where('team_id', $team->team_id)->where('id', '!=', getlogindetail('id'))->where('role', 'Senior Retail Associate')->orderBy('id', 'desc')->get();
                }

                if (getlogindetail('role') == 'Senior Retail Associate') {
                    $data['leads'] = SraAssign::with('lead')->where('assigned_user', getlogindetail('id'))->where('lead_id', $request->post('lead_id'))->orderby('id', 'desc')->paginate(20);
                    $team = getteamId(getlogindetail('id'));

                    $ourstaff = U::where('team_id', $team->team_id)->where('id', '!=', getlogindetail('id'))->where('role', 'Retail Associate')->orderBy('id', 'desc')->get()->toArray();
                    // but sra can also assign to the 2nd department manager
                    $anotherstaff = U::where('role', 'Manager')->where('team_id', '!=', $team_ids->team_id)->get()->toArray();
                    $data['staff'] = array_merge($ourstaff, $anotherstaff);
                    return view('admin.leads.srassigned', $data);
                }
            }
            if (getlogindetail('role') == 'Procurement Associate') {

                if ($request->status == 'assigned-leads') {
                    $data['leads'] = AssignToPrecurement::with('Lead')->where('user_id', getlogindetail('id'))->orderby('id', 'desc')->paginate(20);
                }
                if ($request->status == 'today-contacted') {

                    $data['leads'] = AssignToPrecurement::with('Lead')->where('user_id', getlogindetail('id'))->whereDate('created_at', now())->orderby('id', 'desc')->paginate(20);
                }
                if ($request->status == 'pending' || $request->status == 'declined' || $request->status == 'interested') {
                    $data['leads'] = AssignToPrecurement::with('Lead')->where('user_id', getlogindetail('id'))->where('status', $request->status)->orderby('id', 'desc')->paginate(20);
                }


                return view('admin.leads.precurement', $data);
                // return $request->status;
                //  $data['leads'] = CE::with('lead')->where('assigned_user', getlogindetail('id'))->orderby('id', 'desc')->paginate(20);


            }

            // Procurement Associate

            // while searh with date universal
            if ($request->has('lead_date')) {

                if (getlogindetail('role') == 'Manager' || getlogindetail('role') == 'Bdm') {
                    if ($team_ids->team_id == 1) {
                        $data['leads'] = Assign_lead::with('lead')->where('team_id', $team_ids->team_id)->whereDate('created_at', $request->post('lead_date'))->orderby('id', 'desc')->paginate(20);
                        $team = getteamId(getlogindetail('id'));
                    } else {
                        $data['leads'] = AssignToB2B::with('lead')->where('user_id', getlogindetail('id'))->whereDate('created_at', $request->post('lead_date'))->orderby('id', 'desc')->paginate(20);
                        $team = getteamId(getlogindetail('id'));
                    }
                    $qcdatahere = U::where('id', '!=', getlogindetail('id'))
                        ->where('role', 'Car Jockey')
                        ->orderBy('id', 'desc')->get()->toarray();
                    $sr = U::where('id', '!=', getlogindetail('id'))
                        ->where('role', 'Senior Retail Associate')
                        ->orderBy('id', 'desc')->get()->toarray();

                    $data['staff'] = array_merge($sr, $qcdatahere);
                    $data['staff1'] = U::where('id', '!=', getlogindetail('id'))
                        ->where('role', 'Customer Executive')
                        ->orderBy('id', 'desc')->get();
                    $data['date'] = $request->post('lead_date');

                    // $data['staff'] = U::where('team_id', $team->team_id)->where('id', '!=', getlogindetail('id'))->where('role', 'Senior Retail Associate')->orderBy('id', 'desc')->get();
                }

                if (getlogindetail('role') == 'Senior Retail Associate') {
                    $data['leads'] = SraAssign::with('lead')->where('assigned_user', getlogindetail('id'))->whereDate('created_at', $request->post('lead_date'))->orderby('id', 'desc')->paginate(20);
                    $team = getteamId(getlogindetail('id'));
                    $data['date'] = $request->post('lead_date');
                    $ourstaff = U::where('team_id', $team->team_id)->where('id', '!=', getlogindetail('id'))->where('role', 'Retail Associate')->orderBy('id', 'desc')->get()->toArray();
                    // but sra can also assign to the 2nd department manager
                    $anotherstaff = U::where('role', 'Manager')->where('team_id', '!=', $team_ids->team_id)->get()->toArray();
                    $data['date'] = $request->post('lead_date');

                    $data['staff'] = array_merge($ourstaff, $anotherstaff);
                    return view('admin.leads.srassigned', $data);
                }
            }
        } else {

            if (getlogindetail('role') == 'Manager') {
                $data['leads'] = Assign_lead::with([
                    'lead' => function ($q) use ($requestFor) {

                        return $q->where('request_for', $requestFor)->get();
                    }
                ])
                    ->whereHas('lead', function ($query) use ($requestFor) {
                        return $query->where('request_for', $requestFor)->where('branch_id', getlogindetail('branch_id'));
                    })
                    ->where('user_id', getlogindetail('id'))
                    ->orderby('id', 'desc')->paginate(20);
                $team = getteamId(getlogindetail('id'));

                // $data['staff'] = U::where('team_id', $team->team_id)->where('id', '!=', getlogindetail('id'))->where('role', 'Senior Retail Associate')->orderBy('id', 'desc')->get();

                // $data['staff'] = U::where('id', '!=', getlogindetail('id'))
                //     ->where('role', 'Senior Retail Associate')
                //     ->orderBy('id', 'desc')->get();
                // $data['staff1'] = U::where('id', '!=', getlogindetail('id'))
                //     ->where('role', 'Customer Executive')
                //     ->orderBy('id', 'desc')->get();


                $qcdatahere = U::where('id', '!=', getlogindetail('id'))
                    ->where('role', 'Car Jockey')
                    ->where('is_active', 0)
                    ->where('branch_id', getlogindetail('branch_id'))

                    ->orderBy('id', 'desc')->get()->toarray();
                $sr = U::where('id', '!=', getlogindetail('id'))
                    ->where('branch_id', getlogindetail('branch_id'))
                    ->where('is_active', 0)

                    ->where('role', 'Senior Retail Associate')
                    ->orwhere('role', 'Bdm')
                    ->orderBy('id', 'desc')->get()->toarray();

                $data['staff'] = array_merge($sr, $qcdatahere);
                $data['staff1'] = U::where('id', '!=', getlogindetail('id'))
                    ->where('branch_id', getlogindetail('branch_id'))
                    ->where('is_active', 0)

                    ->where('role', 'Customer Executive')
                    ->orderBy('id', 'desc')->get();
            }
            if (getlogindetail('role') == 'Senior Retail Associate') {
                $data['leads'] = SraAssign::with('lead')->where('assigned_user', getlogindetail('id'))->where('request_for', $requestFor)->orderby('id', 'desc')->paginate(20);
                $team = getteamId(getlogindetail('id'));

                $data['staff'] = U::where('team_id', $team->team_id)->where('id', '!=', getlogindetail('id'))->where('role', 'Retail Associate')->orderBy('id', 'desc')->get();


                return view('admin.leads.srassigned', $data);
            }

            if ($request->has('lead_id')) {

                if (getlogindetail('role') == 'Manager') {
                    $data['leads'] = Assign_lead::with([
                        'lead' => function ($q) use ($requestFor) {
                            return $q->where('request_for', $requestFor)->get();
                        }
                    ])->where('team_id', $team_ids->team_id)->Where('lead_id', $request->post('lead_id'))->orderby('id', 'desc')->paginate(20);
                    $team = getteamId(getlogindetail('id'));

                    $data['staff'] = U::where('team_id', $team->team_id)->where('id', '!=', getlogindetail('id'))->where('role', 'Senior Retail Associate')->orderBy('id', 'desc')->get();
                }

                if (getlogindetail('role') == 'Senior Retail Associate') {
                    $data['leads'] = SraAssign::with('lead')->where('assigned_user', getlogindetail('id'))->where('request_for', $requestFor)->Where('lead_id', $request->post('lead_id'))->orderby('id', 'desc')->paginate(20);
                    $team = getteamId(getlogindetail('id'));

                    $data['staff'] = U::where('team_id', $team->team_id)->where('id', '!=', getlogindetail('id'))->where('role', 'Retail Associate')->orderBy('id', 'desc')->get();


                    return view('admin.leads.srassigned', $data);
                }
            }
            if ($request->has('lead_date')) {
                $data['date'] = $request->has('lead_date');
                if (getlogindetail('role') == 'Manager') {
                    $data['leads'] = Assign_lead::with([
                        'lead' => function ($q) use ($requestFor) {
                            return $q->where('request_for', $requestFor)->get();
                        }
                    ])->where('team_id', $team_ids->team_id)->WhereDate('lead_id', $request->post('lead_date'))->orderby('id', 'desc')->paginate(20);
                    $team = getteamId(getlogindetail('id'));


                    $data['staff'] = U::where('team_id', $team->team_id)->where('id', '!=', getlogindetail('id'))->where('role', 'Senior Retail Associate')->orderBy('id', 'desc')->get();
                }

                if (getlogindetail('role') == 'Senior Retail Associate') {
                    $data['leads'] = SraAssign::with('lead')->where('assigned_user', getlogindetail('id'))->where('request_for', $requestFor)->WhereDate('lead_id', $request->post('lead_date'))->orderby('id', 'desc')->paginate(20);
                    $team = getteamId(getlogindetail('id'));

                    $data['staff'] = U::where('team_id', $team->team_id)->where('id', '!=', getlogindetail('id'))->where('role', 'Retail Associate')->orderBy('id', 'desc')->get();


                    return view('admin.leads.srassigned', $data);
                }
            }
        }

        return view('admin.leads.assigned', $data);
    }


    public function filterleads(Request $request)
    {

        // Retrieve the input values
        $employeeId = $request->input('employeeid');
        $fromDate = $request->input('from');
        $toDate = $request->input('to');
        $status = $request->input('status');
        $role = DB::table('users')->where('id', $employeeId)->select('role')->first();

        if ($role->role == 'Customer Executive') {

            // Build the query
            $query = CE::with('lead');
            if (!empty($employeeId)) {
                $role = DB::table('users')->where('id', $employeeId)->select('role')->first();
                if ($role && ($role->role == 'Customer Executive')) {
                    $query->where('assigned_user', $employeeId);
                }
            }
        }

        if ($role->role == 'Car Jockey') {
            // Build the query

            $query = AssignLeadToCJ::with('lead');

            if (!empty($employeeId)) {
                $role = DB::table('users')->where('id', $employeeId)->select('role')->first();
                $query->where('cj_id', $employeeId);
            }
        }



        if (!empty($fromDate)) {
            $query->whereDate('created_at', '>=', $fromDate);
        }

        if (!empty($toDate)) {
            $query->whereDate('created_at', '<=', $toDate);
        }

        if (!empty($status)) {
            if ($role->role == 'Car Jockey') {
                $query->whereHas('lead', function ($q) use ($status) {
                    $q->where('status', $status);
                    $q->orwhere('status', 'inspected');
                });
            } else {
                $query->whereHas('lead', function ($q) use ($status) {
                    $q->where('status', $status);
                });
            }
        }

        // Get the filtered leads
        $leads = $query->orderby('id', 'desc')->get();

        $data['leads'] = $leads;

        $qcdatahere = U::where('id', '!=', getlogindetail('id'))
            ->where('role', 'Car Jockey')
            ->where('is_active', 0)
            ->where('branch_id', getlogindetail('branch_id'))

            ->orderBy('id', 'desc')->get()->toarray();
        $sr = U::where('id', '!=', getlogindetail('id'))
            ->where('branch_id', getlogindetail('branch_id'))
            ->where('is_active', 0)

            ->where('role', 'Senior Retail Associate')
            ->orwhere('role', 'Bdm')
            ->orderBy('id', 'desc')->get()->toarray();

        $data['staff'] = array_merge($sr, $qcdatahere);
        $data['staff1'] = U::where('id', '!=', getlogindetail('id'))
            ->where('branch_id', getlogindetail('branch_id'))
            ->where('is_active', 0)

            ->where('role', 'Customer Executive')
            ->orderBy('id', 'desc')->get();

        return view('admin.leads.table', $data);
    }
    public function userLeads()
    {
        $data['leads'] = FurtherAssigned::with('lead')->where('assigned_user', getlogindetail('id'))->get();
        $data['staff'] = Supervision::with('Users')->where('supervisor_id', getlogindetail('id'))->get();
        return view('admin.leads.userleads', $data);
    }
    public function today(Request $request)
    {

        if (getlogindetail('role') == 'admin' || getlogindetail('role') == 'Bdm' || getlogindetail('role') == 'Senior Manager' || getlogindetail('role') == 'Procurement Associate' || getlogindetail('role') == 'Retail Manager' || getlogindetail('role') == 'Drm' || getlogindetail('role') == 'Operation Manager' || getlogindetail('role') == 'Dealer Associate' || getlogindetail('role') == 'Sales Team Leader' || getlogindetail('role') == 'Senior Retail Associate' || getlogindetail('role') == 'subadmin') {

            if ($request->status == 'inspection') {
                $data['leads'] = $this->inspectionchecked2('inspection');
                return view('admin.leads.status.manager_inspection', $data);
            }
            if ($request->status == 'cancel') {

                // optimised
                $data['leads'] = Lead::with([
                    'Assign' => function ($query) {
                        $query->select('id', 'team_id', 'user_id');
                    }
                ])->when(getlogindetail('role') == 'Customer Executive', function ($querys) use ($request) {
                    $querys->where('add_by', getlogindetail('id'));
                })
                    ->where('branch_id', getlogindetail('branch_id'))
                    ->where('leads.status', 'cancel')

                    ->orderBy('id', 'desc')->select('id', 'lead_date', 'unique_id', 'cli_name', 'request_for', 'source', 'mobile', 'status', 'created_at')->paginate(20);
                // optimised end


                // optimised
                $data['uncode'] = Lead::select('id', 'unique_id', 'mobile')
                    ->when(getlogindetail('role') == 'Customer Executive', function ($query) use ($request) {
                        $query->where('add_by', getlogindetail('id'));
                    })

                    ->get();

                $data['date'] = '';
                // optimised end


                if ($request->has('lead_id')) {
                    $data['leads'] = Lead::with([
                        'Assign' => function ($query) {
                            $query->select('id', 'team_id', 'user_id');
                        }
                    ])->where('id', $request->post('lead_id'))->orderBy('lead_date', 'desc')->select('id', 'lead_date', 'unique_id', 'cli_name', 'request_for', 'source', 'mobile', 'status', 'created_at')->paginate(20);
                }
                if ($request->has('lead_date')) {
                    $data['leads'] = Lead::with([
                        'Assign' => function ($query) {
                            $query->select('id', 'team_id', 'user_id');
                        }
                    ])->whereDate('created_at', $request->post('lead_date'))->orderBy('lead_date', 'desc')->select('id', 'lead_date', 'unique_id', 'cli_name', 'request_for', 'source', 'mobile', 'status', 'created_at')->paginate(20);
                    $data['date'] = $request->post('lead_date');
                }



                return view('admin.leads.list', $data);
            }
            if ($request->status == 'inspected') {

                $data['leads'] = $this->inspectionchecked5('inspected');
                $data['staff'] = U::where('role', 'Manager')->where('branch_id', getlogindetail('branch_id'))->where('team_id', '!=', '1')->get();
                return view('admin.leads.status.manager_inspection', $data);
            }
            if ($request->status == 'auction') {

                $data['leads'] = $this->inspectionchecked2('auction');
                $data['staff'] = U::where('role', 'Manager')->where('branch_id', getlogindetail('branch_id'))->where('team_id', '!=', '1')->get();
                return view('admin.leads.status.manager_auction', $data);
            }
            if ($request->status == 'inventory') {

                $data['leads'] = $this->inspectionchecked22221('inventory', 'precured');
                $data['staff'] = U::where('role', 'Manager')->where('branch_id', getlogindetail('branch_id'))->where('team_id', '!=', '1')->get();
                return view('admin.leads.status.inventory', $data);
            }
            if ($request->status == 'sold-cars') {

                $data['leads'] = $this->inspectionchecked222212('sold');
                $data['staff'] = U::where('role', 'Manager')->where('branch_id', getlogindetail('branch_id'))->where('team_id', '!=', '1')->get();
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
                    $data['leads'] = Lead::with([
                        'User' => function ($q) use ($teamiddd) {
                            return $q->where('team_id', $teamiddd);
                        }
                    ])->where('status', 'pending')->where('branch_id', getlogindetail('branch_id'))->orderby('id', 'desc')->get();
                }
            }


            if ($request->status == 'declined') {
                $data['leads'] = Lead::with([
                    'User' => function ($q) use ($teamiddd) {
                        return $q->where('team_id', $teamiddd);
                    }
                ])->where('status', 'declined')->where('branch_id', getlogindetail('branch_id'))->orderby('id', 'desc')->get();
            }
            if ($request->status == 'materialised') {
                $data['leads'] = Lead::with([
                    'User' => function ($q) use ($teamiddd) {
                        return $q->where('team_id', $teamiddd);
                    }
                ])->where('status', 'materialised')->where('branch_id', getlogindetail('branch_id'))->orderby('id', 'desc')->get();
            }
            if ($request->status == 'inspection') {
                $data['leads'] = $this->inspectionchecked(getlogindetail('id'), 'inspection', 'assign_leads', 'user_id');
                return view('admin.leads.status.manager_inspection', $data);
            }
            if ($request->status == 'inspected') {
                $data['leads'] = $this->inspectionchecked5('inspected');
                // $data['leads'] =   $this->inspectionchecked21(getlogindetail('id'), 'assign_leads', 'user_id');
                $data['staff'] = U::where('role', 'Manager')->where('team_id', '!=', '1')->get();
                return view('admin.leads.status.manager_inspection', $data);
            }
            if ($request->status == 'auction') {
                $data['leads'] = $this->inspectionchecked(getlogindetail('id'), 'auction', 'assign_leads', 'user_id');
                $data['staff'] = U::where('role', 'Manager')->where('branch_id', getlogindetail('branch_id'))->where('team_id', '!=', '1')->get();
                return view('admin.leads.status.manager_auction', $data);
            }
            return view('admin.leads.status.status', $data);
        }
        if (getlogindetail('role') == 'Senior Retail Associatess') {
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
            if ($request->status == 'inventory') {

                $data['leads'] = $this->inspectionchecked22221('inventory', 'precured');
                $data['staff'] = U::where('role', 'Manager')->where('branch_id', getlogindetail('branch_id'))->where('team_id', '!=', '1')->get();
                return view('admin.leads.status.inventory', $data);
            }
            if ($request->status == 'pending') {
                $data['leads'] = $this->leadsAssigned(new SraAssign, 'pending');
            }
            if ($request->status == 'declined') {
                $data['leads'] = $this->leadsAssigned(new SraAssign, 'declined');
            }
            if ($request->status == 'materialised') {
                $data['leads'] = $this->leadsAssigned(new SraAssign, 'materialised');
            }
            if ($request->status == 'inspection') {
                $data['leads'] = $this->inspectionchecked(getlogindetail('id'), 'inspection', 'sra_assigns', 'assigned_user');
                return view('admin.leads.status.manager_inspection', $data);
            }
            if ($request->status == 'inspect') {
                // $data['leads'] =   $this->inspectionchecked21(getlogindetail('id'), 'sra_assigns', 'assigned_user');
                $data['leads'] = $this->inspectionchecked5('inspected');
                return view('admin.leads.status.manager_inspection', $data);
            }
            if ($request->status == 'sold-cars') {

                $data['leads'] = $this->inspectionchecked222212('sold');
                $data['staff'] = U::where('role', 'Manager')->where('branch_id', getlogindetail('branch_id'))->where('team_id', '!=', '1')->get();
                return view('admin.leads.status.inventory', $data);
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
                $data['leads'] = $this->leadsAssigned(new FurtherAssigned, 'pending');
            }
            if ($request->status == 'declined') {
                $data['leads'] = $this->leadsAssigned(new FurtherAssigned, 'declined');
            }
            if ($request->status == 'materialised') {
                $data['leads'] = $this->leadsAssigned(new FurtherAssigned, 'materialised');
            }
            if ($request->status == 'inspection') {
                $data['leads'] = $this->inspectionchecked(getlogindetail('id'), 'inspection', 'further_assigneds', 'assigned_user');
                return view('admin.leads.status.manager_inspection', $data);
            }


            $data = [];
            if ($request->status == 'ra_today-contacted') {
                $assigndata['title'] = 'Today Contact';
                $assigndata['leads'] =


                    DB::table('assign_lead_to_ra')
                        ->join('customerrequestshistory', 'customerrequestshistory.id', 'assign_lead_to_ra.lead_id')

                        ->where('assign_lead_to_ra.ra_id', getlogindetail('id'))

                        ->whereDate('assign_lead_to_ra.created_at', now())
                        ->select('assign_lead_to_ra.*', 'customerrequestshistory.*', 'assign_lead_to_ra.created_at as assigndate', 'assign_lead_to_ra.id as ID')


                        ->paginate(200);

                // DB::table('assign_lead_to_ra')
                // ->join('leads','leads.id','assign_lead_to_ra.lead_id')
                // ->join('customerrequestshistory', 'customerrequestshistory.id', 'assign_lead_to_ra.lead_id')
                // ->where('assign_lead_to_ra.ra_id', getlogindetail('id'))
                // ->whereDate('assign_lead_to_ra.created_at', now())
                // ->orderby('assign_lead_to_ra.id', 'desc')->select('assign_lead_to_ra.*','customerrequestshistory.*','leads.*','assign_lead_to_ra.created_at as drmcreated_at','assign_lead_to_ra.status as mstatus')->paginate(200);
                return view('admin.leads.caassigned', $assigndata);
            }
            if ($request->status == 'ra_pending') {


                $assigndata['title'] = 'Pending';
                $assigndata['leads'] = DB::table('assign_lead_to_ra')
                    ->join('customerrequestshistory', 'customerrequestshistory.id', 'assign_lead_to_ra.lead_id')

                    ->where('assign_lead_to_ra.ra_id', getlogindetail('id'))
                    ->Where('assign_lead_to_ra.status', 'pending')

                    ->select('assign_lead_to_ra.*', 'customerrequestshistory.*', 'assign_lead_to_ra.created_at as assigndate', 'assign_lead_to_ra.id as ID')


                    ->paginate(200);










                return view('admin.leads.caassigned', $assigndata);
            }
            if ($request->status == 'ra_declined') {
                $assigndata['title'] = 'Declined';
                $assigndata['leads'] = DB::table('assign_lead_to_ra')
                    ->join('customerrequestshistory', 'customerrequestshistory.id', 'assign_lead_to_ra.lead_id')

                    ->where('assign_lead_to_ra.ra_id', getlogindetail('id'))
                    ->Where('assign_lead_to_ra.status', 'declined')

                    ->select('assign_lead_to_ra.*', 'customerrequestshistory.*', 'assign_lead_to_ra.created_at as assigndate', 'assign_lead_to_ra.id as ID')->paginate(200);
                return view('admin.leads.caassigned', $assigndata);
            }
            if ($request->status == 'ra_materialised') {
                $assigndata['title'] = 'Materialised';
                $assigndata['leads'] =
                    DB::table('assign_lead_to_ra')
                        ->join('customerrequestshistory', 'customerrequestshistory.id', 'assign_lead_to_ra.lead_id')

                        ->where('assign_lead_to_ra.ra_id', getlogindetail('id'))
                        ->Where('assign_lead_to_ra.status', 'materialised')

                        ->select('assign_lead_to_ra.*', 'customerrequestshistory.*', 'assign_lead_to_ra.created_at as assigndate', 'assign_lead_to_ra.id as ID')->paginate(200);
                return view('admin.leads.caassigned', $assigndata);
            }
            if ($request->status == 'ra_intersted') {
                $assigndata['title'] = 'Interested';
                $assigndata['leads'] =
                    DB::table('assign_lead_to_ra')
                        ->join('customerrequestshistory', 'customerrequestshistory.id', 'assign_lead_to_ra.lead_id')

                        ->where('assign_lead_to_ra.ra_id', getlogindetail('id'))
                        ->Where('assign_lead_to_ra.status', 'interested')

                        ->select('assign_lead_to_ra.*', 'customerrequestshistory.*', 'assign_lead_to_ra.created_at as assigndate', 'assign_lead_to_ra.id as ID')->paginate(200);
                return view('admin.leads.caassigned', $assigndata);
            }
            if ($request->status == 'ra_all') {
                $assigndata['title'] = 'All';
                $assigndata['leads'] =
                    DB::table('assign_lead_to_ra')
                        ->join('customerrequestshistory', 'customerrequestshistory.id', 'assign_lead_to_ra.lead_id')

                        ->where('assign_lead_to_ra.ra_id', getlogindetail('id'))

                        ->select('assign_lead_to_ra.*', 'customerrequestshistory.*', 'assign_lead_to_ra.created_at as assigndate', 'assign_lead_to_ra.id as ID')->paginate(200);
                return view('admin.leads.caassigned', $assigndata);
            }

            if ($request->status == 'inspected') {

                $data['leads'] = $this->inspectionchecked5('inspected');
                $data['staff'] = U::where('role', 'Manager')->where('branch_id', getlogindetail('branch_id'))->where('team_id', '!=', '1')->get();
                return view('admin.leads.status.manager_inspection', $data);
            }
            if ($request->status == 'inspect') {
                // $data['leads'] =   $this->inspectionchecked52222(getlogindetail('id'));
                $data['leads'] = $this->inspectionchecked5('inspected');

                // $data['leads'] =   $this->inspectionchecked21(getlogindetail('id'), 'further_assigneds', 'assigned_user');
                // $data['leads'] =  $this->inspectionchecked5('inspected');

                return view('admin.leads.status.manager_inspection', $data);
            }
            if ($request->status == 'cjassigned') {

                $data['leads'] = $this->inspectionchecked52222(getlogindetail('id'));

                // $data['leads'] =   $this->inspectionchecked21(getlogindetail('id'), 'further_assigneds', 'assigned_user');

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
                $data['leads'] = $this->leadsAssigned1(new LeadAssignToQc, 'pending', 'qc_id');
            }
            if ($request->status == 'declined') {
                $data['leads'] = $this->leadsAssigned(new LeadAssignToQc, 'declined', 'qc_id');
            }
            if ($request->status == 'materialised') {
                $data['leads'] = $this->leadsAssigned(new LeadAssignToQc, 'materialised', 'qc_id');
            }
            if ($request->status == 'inspection') {
                $data['leads'] = $this->inspectionchecked2(getlogindetail('id'), 'inspection', 'lead_assign_to_qcs', 'qc_id');
                // $data['leads'] =   $this->inspectionchecked(getlogindetail('id'), 'inspection', 'lead_assign_to_qcs', 'qc_id');
                return view('admin.leads.status.manager_inspection', $data);
            }
            if ($request->status == 'inspect') {
                $data['leads'] = $this->inspectionchecked5('inspected');

                // $data['leads'] =   $this->inspectioncheckqced5(getlogindetail('id'), 'lead_assign_to_qcs', 'qc_id');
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
            if ($request->status == 'inventory') {

                $data['leads'] = $this->inspectionchecked22221('inventory', 'precured');

                // $data['leads'] =   $this->inspectionchecked2222('inventory');
                $data['staff'] = U::where('role', 'Manager')->where('team_id', '!=', '1')->get();
                return view('admin.leads.status.inventory', $data);
            }

            if ($request->status == 'inspected') {

                $data['leads'] = $this->inspectionchecked5('inspected');
                $data['staff'] = U::where('role', 'Manager')->where('team_id', '!=', '1')->get();
                return view('admin.leads.status.manager_inspection', $data);
            }

            return view('admin.leads.status.pdstatus', $data);
        }

        if (getlogindetail('role') == 'Drm') {

            $data = [];
            if ($request->status == 'today-contacted') {
                $data['leads'] = DB::table('assign_lead_to_drm')->join('leads', 'leads.id', 'assign_lead_to_drm.lead_id')->where('assign_lead_to_drm.drm_id', getlogindetail('id'))->whereDate('assign_lead_to_drm.created_at', now())->orderby('assign_lead_to_drm.id', 'desc')->select('assign_lead_to_drm.*', 'leads.*', 'assign_lead_to_drm.created_at as drmcreated_at', 'assign_lead_to_drm.status as mstatus')->paginate(200);
                return view('admin.leads.drmassigned', $data);
            }
            if ($request->status == 'pending') {
                $data['leads'] = DB::table('assign_lead_to_drm')->join('leads', 'leads.id', 'assign_lead_to_drm.lead_id')->where('assign_lead_to_drm.drm_id', getlogindetail('id'))->where('assign_lead_to_drm.status', 'pending')->orderby('assign_lead_to_drm.id', 'desc')->select('assign_lead_to_drm.*', 'leads.*', 'assign_lead_to_drm.created_at as drmcreated_at', 'assign_lead_to_drm.status as mstatus')->paginate(200);
                return view('admin.leads.drmassigned', $data);
            }
            if ($request->status == 'declined') {
                $data['leads'] = DB::table('assign_lead_to_drm')->join('leads', 'leads.id', 'assign_lead_to_drm.lead_id')->where('assign_lead_to_drm.drm_id', getlogindetail('id'))->where('assign_lead_to_drm.status', 'declined')->orderby('assign_lead_to_drm.id', 'desc')->select('assign_lead_to_drm.*', 'leads.*', 'assign_lead_to_drm.created_at as drmcreated_at', 'assign_lead_to_drm.status as mstatus')->paginate(200);
                return view('admin.leads.drmassigned', $data);
            }
            if ($request->status == 'materialised') {
                $data['leads'] = DB::table('assign_lead_to_drm')->join('leads', 'leads.id', 'assign_lead_to_drm.lead_id')->where('assign_lead_to_drm.drm_id', getlogindetail('id'))->where('assign_lead_to_drm.status', 'materialised')->orderby('assign_lead_to_drm.id', 'desc')->select('assign_lead_to_drm.*', 'leads.*', 'assign_lead_to_drm.created_at as drmcreated_at', 'assign_lead_to_drm.status as mstatus')->paginate(200);
                return view('admin.leads.drmassigned', $data);
            }
        }

        if (getlogindetail('role') == 'Customer Associate') {
            $data = [];
            if ($request->status == 'today-contacted') {
                $data['title'] = 'Today Contact';
                $data['leads'] = DB::table('assign_lead_to_ca')->join('leads', 'leads.id', 'assign_lead_to_ca.lead_id')->join('customerrequestshistory', 'customerrequestshistory.id', 'assign_lead_to_ca.lead_id')->where('assign_lead_to_ca.ca_id', getlogindetail('id'))->orWhere('assign_lead_to_ca.ca_status', '0')->whereDate('assign_lead_to_ca.created_at', now())->orderby('assign_lead_to_ca.id', 'desc')->select('assign_lead_to_ca.*', 'customerrequestshistory.*', 'leads.*', 'assign_lead_to_ca.created_at as drmcreated_at', 'assign_lead_to_ca.status as mstatus')->paginate(200);
                return view('admin.leads.caassigned', $data);
            }
            if ($request->status == 'pending') {
                $data['title'] = 'Pending';
                $data['leads'] = DB::table('assign_lead_to_ca')->join('leads', 'leads.id', 'assign_lead_to_ca.lead_id')->join('customerrequestshistory', 'customerrequestshistory.id', 'assign_lead_to_ca.lead_id')->where('assign_lead_to_ca.ca_id', getlogindetail('id'))->Where('assign_lead_to_ca.ca_status', '1')->orderby('assign_lead_to_ca.id', 'desc')->select('assign_lead_to_ca.*', 'customerrequestshistory.*', 'leads.*', 'assign_lead_to_ca.created_at as drmcreated_at', 'assign_lead_to_ca.status as mstatus')->paginate(200);
                return view('admin.leads.caassigned', $data);
            }
            if ($request->status == 'declined') {
                $data['title'] = 'Declined';
                $data['leads'] = DB::table('assign_lead_to_ca')->join('leads', 'leads.id', 'assign_lead_to_ca.lead_id')->join('customerrequestshistory', 'customerrequestshistory.id', 'assign_lead_to_ca.lead_id')->where('assign_lead_to_ca.ca_id', getlogindetail('id'))->Where('assign_lead_to_ca.ca_status', '2')->orderby('assign_lead_to_ca.id', 'desc')->select('assign_lead_to_ca.*', 'customerrequestshistory.*', 'leads.*', 'assign_lead_to_ca.created_at as drmcreated_at', 'assign_lead_to_ca.status as mstatus')->paginate(200);
                return view('admin.leads.caassigned', $data);
            }
            if ($request->status == 'materialised') {
                $data['title'] = 'Materialised';
                $data['leads'] = DB::table('assign_lead_to_ca')->join('leads', 'leads.id', 'assign_lead_to_ca.lead_id')->join('customerrequestshistory', 'customerrequestshistory.id', 'assign_lead_to_ca.lead_id')->where('assign_lead_to_ca.ca_id', getlogindetail('id'))->Where('assign_lead_to_ca.ca_status', '3')->orderby('assign_lead_to_ca.id', 'desc')->select('assign_lead_to_ca.*', 'customerrequestshistory.*', 'leads.*', 'assign_lead_to_ca.created_at as drmcreated_at', 'assign_lead_to_ca.status as mstatus')->paginate(200);
                return view('admin.leads.caassigned', $data);
            }
        }

        if (getlogindetail('role') == 'Customer Associate') {
            $data = [];
            if ($request->status == 'fb-today-contacted') {
                $data['title'] = 'Today Contact';

                $data['leads'] = DB::table('assign_lead_to_fbca')->join('leads', 'leads.id', 'assign_lead_to_fbca.lead_id')->where('assign_lead_to_fbca.ca_id', getlogindetail('id'))->orWhere('assign_lead_to_fbca.ca_status', '0')->whereDate('assign_lead_to_fbca.created_at', now())->orderby('assign_lead_to_fbca.id', 'desc')->select('assign_lead_to_fbca.*', 'leads.*', 'assign_lead_to_fbca.created_at as drmcreated_at', 'assign_lead_to_fbca.status as mstatus')->paginate(200);
                return view('admin.leads.fb-assigned', $data);
            }
            if ($request->status == 'fb-pending') {
                $data['title'] = 'Pending';
                $data['leads'] = DB::table('assign_lead_to_fbca')->join('leads', 'leads.id', 'assign_lead_to_fbca.lead_id')->where('assign_lead_to_fbca.ca_id', getlogindetail('id'))->Where('assign_lead_to_fbca.status', 'pending')->orderby('assign_lead_to_fbca.id', 'desc')->select('assign_lead_to_fbca.*', 'leads.*', 'assign_lead_to_fbca.created_at as drmcreated_at', 'assign_lead_to_fbca.status as mstatus')->paginate(200);
                return view('admin.leads.fb-assigned', $data);
            }
            if ($request->status == 'fb-intersted') {
                $data['title'] = 'Interested';
                $data['leads'] = DB::table('assign_lead_to_fbca')->join('leads', 'leads.id', 'assign_lead_to_fbca.lead_id')->where('assign_lead_to_fbca.ca_id', getlogindetail('id'))->Where('assign_lead_to_fbca.status', 'interested')->orderby('assign_lead_to_fbca.id', 'desc')->select('assign_lead_to_fbca.*', 'leads.*', 'assign_lead_to_fbca.created_at as drmcreated_at', 'assign_lead_to_fbca.status as mstatus')->paginate(200);
                return view('admin.leads.fb-assigned', $data);
            }
            if ($request->status == 'fb-declined') {
                $data['title'] = 'Declined';
                $data['leads'] = DB::table('assign_lead_to_fbca')->join('leads', 'leads.id', 'assign_lead_to_fbca.lead_id')->where('assign_lead_to_fbca.ca_id', getlogindetail('id'))->Where('assign_lead_to_fbca.status', 'declined')->orderby('assign_lead_to_fbca.id', 'desc')->select('assign_lead_to_fbca.*', 'leads.*', 'assign_lead_to_fbca.created_at as drmcreated_at', 'assign_lead_to_fbca.status as mstatus')->paginate(200);
                return view('admin.leads.fb-assigned', $data);
            }
            if ($request->status == 'fb-materialised') {
                $data['title'] = 'Materialised';
                $data['leads'] = DB::table('assign_lead_to_fbca')->join('leads', 'leads.id', 'assign_lead_to_fbca.lead_id')->where('assign_lead_to_fbca.ca_id', getlogindetail('id'))->Where('assign_lead_to_fbca.status', 'materialised')->orderby('assign_lead_to_fbca.id', 'desc')->select('assign_lead_to_fbca.*', 'leads.*', 'assign_lead_to_fbca.created_at as drmcreated_at', 'assign_lead_to_fbca.status as mstatus')->paginate(200);
                return view('admin.leads.fb-assigned', $data);
            }
            if ($request->status == 'fb-all') {
                $data['title'] = 'All';
                $data['leads'] = DB::table('assign_lead_to_fbca')->join('leads', 'leads.id', 'assign_lead_to_fbca.lead_id')->where('assign_lead_to_fbca.ca_id', getlogindetail('id'))->orderby('assign_lead_to_fbca.id', 'desc')->select('assign_lead_to_fbca.*', 'leads.*', 'assign_lead_to_fbca.created_at as drmcreated_at', 'assign_lead_to_fbca.status as mstatus')->paginate(200);
                return view('admin.leads.fb-assigned', $data);
            }
        }
    }



    public function assignedbyyou(Request $request)
    {
        $data['leads'] = FurtherAssigned::with('lead')->where('assigned_user', $request->id)->where('assigned_by', getlogindetail('id'))->orderby('id', 'desc')->get();
        return view('admin.leads.status.rastatus', $data);
    }

    public function fromandtoinspectionto(Request $request)
    {

        $data['leads'] = DB::table('leads as l')
            ->join('assign_lead_to_c_j_s as aucjs', 'aucjs.lead_id', '=', 'l.id')
            ->join('users as u', 'aucjs.cj_id', '=', 'u.id')
            ->join('inspect_details as dd', 'dd.lead_id', '=', 'l.id')
            ->where('l.branch_id', getlogindetail('branch_id'))
            ->where('dd.final_submission', 1)
            ->whereBetween('dd.created_at', [$request->from, $request->to])
            ->orderBy('dd.created_at', 'desc')
            ->select('l.*', 'u.name')
            ->paginate(100);

        $data['staff'] = U::where('role', 'Manager')->where('branch_id', getlogindetail('branch_id'))->where('team_id', '!=', '1')->get();

        return view('admin.leads.status.manager_inspectiontable', $data);
    }
    public function detailsqctoday(Request $request)
    {
        $data['staff'] = Supervision::with('Users')->where('supervisor_id', getlogindetail('id'))->get();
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
        $data['staff'] = Supervision::with('Users')->where('supervisor_id', getlogindetail('id'))->get();
        return view('admin.leads.qcleads', $data);
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['users'] = U::whereIn('role', ['Manager', 'Customer Associate'])->where('branch_id', getlogindetail('branch_id'))->get();
        $data['teams'] = Team::all();
        $data['source'] = Source::all();
        $data['status'] = Status::all();
        $data['brands'] = DB::table('brands')->get();
        $data['cities'] = DB::table('cities')->get();
        $data['states'] = DB::table('states')->get();
        $data['branches'] = DB::table('branches')->get();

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
        $getlastid = Lead::orderBy('id', 'desc')->where('pdi', 0)->select('id', 'unique_id', 'mobile')->first();
        if (!empty($getlastid->unique_id)) {
            $unique_id = str_replace("UNC-", "", $getlastid->unique_id);
            $code = "UNC-" . ($unique_id + 1);
        } else {
            $code = "UNC-100";
        }
        $team_ids = getteamId($leadValidated->user_id);
        if ($leadid = Lead::insertGetId(array_merge($leadValidated->except('_token', '_method'), ['created_at' => now(), 'unique_id' => $code, 'add_by' => getlogindetail('id'), 'branch_id' => getlogindetail('branch_id')]))) {


            // check role 
            $getrole = U::where('id', $leadValidated->user_id)->first();

            if ($getrole->role == 'Customer Associate') {


                $data['lead_id'] = $leadid;
                $data['ca_id'] = $leadValidated->user_id;
                $data['assigned_by'] = getlogindetail('id') ?? '';
                $data['status'] = 'pending';

                $checkid = DB::table('assign_lead_to_fbca')->where('lead_id', $leadValidated->user_id)->first();
                if (empty($checkid)) {
                    $data['created_at'] = now();

                    $query = DB::table('assign_lead_to_fbca')->insert($data);
                } else {
                    $data['updated_at'] = now();

                    $query = DB::table('assign_lead_to_fbca')->where('lead_id', $leadValidated->user_id)->update($data);
                }
            } else {
                Assign_lead::insert(['lead_id' => $leadid, 'user_id' => $leadValidated->user_id, 'team_id' => $team_ids->team_id, 'created_at' => now(), 'asigned_by' => getlogindetail('id')]);
                // notification and user info
                $userInfo = U::where('id', $leadValidated->user_id)->first();
                $userSchema = ['lead_id' => $leadid, 'message' => $userInfo->name . ' you have assigned a new Lead'];

                $use = U::where('id', $leadValidated->user_id)->get();
                Notification::send($use, new AssignedLead($userSchema));
            }

            $message = ['message' => 'Lead Added Succesfully'];
        } else {
            $message = ['message' => 'Something Went Wrong'];
        }
        if (getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin') {
            return redirect('admin/leads')->with('message', $message);
        } else {
            return back()->with('message', $message);
        }
    }
    public function edit(Request $request)
    {
        // get the team and user id from asssign lead table
        $assigneduserdetail = Assign_lead::where('lead_id', $request->lead)->first();
        $data['assignedid'] = $assigneduserdetail['user_id'] ?? 0;
        $data['assigned_team_id'] = $assigneduserdetail['team_id'] ?? 2;
        $data['lead'] = Lead::find($request->lead);
        $data['users'] = U::where('role', 'Manager')->where('team_id', 1)->get();
        $data['teams'] = Team::all();
        $data['source'] = Source::all();
        $data['status'] = Status::all();
        $data['assign'] = Assign_lead::all();
        $data['branches'] = DB::table('branches')->get();

        return view('admin.leads.edit', $data);
    }



    public function update(LeadValidated $leadValidated)
    {
        // return $leadValidated->all();
        $team_ids = getteamId($leadValidated->user_id ?? 2);

        if ($leadValidated->post('status') == null) {

            $statusname = Lead::where('id', $leadValidated->lead)->select('status')->first();
            $status = $statusname->status;
        } else {

            $status = $leadValidated->status;
        }


        if (Lead::where('id', $leadValidated->lead)->update(array_merge($leadValidated->except('_token', '_method', 'lead_id', 'lead_ids', 'assignedid', 'status', 'assigned_team_id'), ['updated_at' => now(), 'status' => $status]))) {
            $matchThese = ['lead_id' => $leadValidated->lead];
            // Assign_lead::updateOrCreate($matchThese, ['user_id' => $leadValidated->user_id, 'team_id' =>  $team_ids->team_id]);

            $data = ['description' => $leadValidated->car_description, 'user_id' => getlogindetail('id'), 'lead_id' => $leadValidated->lead_ids];
            LeadDescription::insert($data);


            if (getlogindetail('role') == 'Quality Check') {
                $newreg = $leadValidated->registration_in;

                $currentRegistration = DB::table('inspect_details')->where('lead_id', $leadValidated->lead)->value('registration_number');

                if ($currentRegistration === null) {
                    $updatedRegistration = substr($newreg, 0, 4);
                } else {
                    // Update the first four characters of the current registration number with the first four characters of newreg
                    $updatedRegistration = substr_replace($currentRegistration, substr($newreg, 0, 4), 0, 4);
                }
                DB::table('inspect_details')->where('lead_id', $leadValidated->lead)->update(['varient' => '', 'registration_number' => $updatedRegistration]);
            }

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
        $userrole = U::where('id', $request->flag)->select('id', 'role')->first();
        if ($userrole->role == 'Senior Retail Associate') {
            $query = SraAssign::updateOrCreate($matchThese, ['assigned_user' => $request->flag, 'lead_id' => $request->id, 'assigned_by' => getlogindetail('id'), 'created_at' => date('Y-m-d H:i:s')]);
        }
        if ($userrole->role == 'Bdm') {
            $query = AssignToB2B::updateOrCreate($matchThese, ['user_id' => $request->flag, 'lead_id' => $request->id, 'assigned_by' => getlogindetail('id'), 'created_at' => date('Y-m-d H:i:s'), 'team_id' => 2]);
        }
        if ($userrole->role == 'Procurement Associate') {
            $query = AssignToPrecurement::updateOrCreate($matchThese, ['user_id' => $request->flag, 'lead_id' => $request->id, 'assigned_by' => getlogindetail('id'), 'created_at' => date('Y-m-d H:i:s')]);
        }
        if ($userrole->role == 'Customer Executive') {
            // Attempt to find the record with matching criteria
            $existingRecord = CE::where($matchThese)->first();

            // If the record exists, update it
            if ($existingRecord) {
                $existingRecord->update([
                    'assigned_user' => $request->flag,
                    'lead_id' => $request->id,
                    'assigned_by' => getlogindetail('id'),
                    'created_at' => date('Y-m-d H:i:s')  // Ensure created_at is updated
                ]);
                $query = 1;
            } else {
                // If the record does not exist, create a new one
                $query = CE::create([
                    'assigned_user' => $request->flag,
                    'lead_id' => $request->id,
                    'assigned_by' => getlogindetail('id'),
                    'created_at' => date('Y-m-d H:i:s')
                ]);
            }
        }
        if ($userrole->role == 'Car Jockey') {
            $query = AssignLeadToCJ::updateOrCreate($matchThese, ['cj_id' => $request->flag, 'lead_id' => $request->id, 'assigned_by' => getlogindetail('id')]);

            $remarkinfo = BookInspection::where('lead_id', $request->id)->first();
            $leadinfo = Lead::where('id', $request->id)->first();
            $cjinfo = DB::table('users')->where('id', $request->flag)->first();

            if (!empty($remarkinfo)) {
                date_default_timezone_set('Asia/Kolkata');
                $inspection_date_time = date('h:i:s a', strtotime($remarkinfo->inspection_date . ' ' . $remarkinfo->inspection_time));





                if (!empty($leadinfo)) {
                    $curl = curl_init();
                    $mobile = '91' . $leadinfo->mobile;
                    // $mobile = '918595529873' ;

                    $data21 = [
                        "template_id" => "662b5990d6fc0546641b6043",
                        "short_url" => "1",
                        "recipients" => [
                            [
                                "mobiles" => $mobile,
                                "var1" => $leadinfo->cli_name,
                                "var2" => $cjinfo->name ?? '',
                                "var3" => $remarkinfo->inspection_date,
                                "var4" => $inspection_date_time,
                            ]
                        ]
                    ];

                    $payload = json_encode($data21);

                    curl_setopt_array($curl, [
                        CURLOPT_URL => "https://control.msg91.com/api/v5/flow/",
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_ENCODING => "",
                        CURLOPT_MAXREDIRS => 10,
                        CURLOPT_TIMEOUT => 30,
                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                        CURLOPT_CUSTOMREQUEST => "POST",
                        CURLOPT_POSTFIELDS => $payload,
                        CURLOPT_HTTPHEADER => [
                            "authkey: 386982AXMqYu972F63a0091fP1",
                            "content-type: application/JSON"
                        ],
                    ]);

                    $response = curl_exec($curl);
                    $err = curl_error($curl);

                    curl_close($curl);
                }

                if (!empty($leadinfo)) {
                    $this->bookinspectionwatimessage($leadinfo->mobile, $leadinfo->cli_name, $cjinfo->name, $remarkinfo->inspection_date, $inspection_date_time);
                } else {
                }
            } else {
                $this->bookinspectionwatimessage2($leadinfo->mobile, $leadinfo->cli_name, $cjinfo->name);
            }
        }
        if ($userrole->role == 'Manager') {
            $query = AssignToB2B::updateOrCreate($matchThese, ['user_id' => $request->flag, 'lead_id' => $request->id, 'assigned_by' => getlogindetail('id'), 'team_id' => 1]);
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
            $query = FurtherAssigned::updateOrCreate($matchThese, ['assigned_user' => $request->flag, 'lead_id' => $request->id, 'assigned_by' => getlogindetail('id'), 'created_at' => date('Y-m-d H:i:s')]);
        }
        if ($checkteam->role == 'Manager') {
            $query = AssignToB2B::updateOrCreate($matchThese, ['user_id' => $request->flag, 'lead_id' => $request->id, 'assigned_by' => getlogindetail('id'), 'created_at' => date('Y-m-d H:i:s'), 'team_id' => $checkteam->team_id]);
        }
        if ($checkteam->role == 'Quality Check') {
            $query = LeadAssignToQc::updateOrCreate(
                $matchThese,
                [
                    'qc_id' => $request->flag,
                    'lead_id' => $request->id,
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
        $query = LeadAssignToQc::updateOrCreate($matchThese, ['qc_id' => $request->flag, 'lead_id' => $request->id, 'assigned_by' => getlogindetail('id')]);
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
        $query = AssignLeadToCJ::updateOrCreate($matchThese, ['cj_id' => $request->flag, 'lead_id' => $request->id, 'assigned_by' => getlogindetail('id')]);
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
        $query = AssignLeadToCJ::updateOrCreate($matchThese, ['cj_id' => $request->flag, 'status' => 'inspection', 'lead_id' => $request->id, 'assigned_by' => getlogindetail('id')]);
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
        $team_ids = getteamId($request->flag);
        $matchThese = ['lead_id' => $request->id,];
        $query = AssignToB2B::updateOrCreate($matchThese, ['user_id' => $request->flag, 'lead_id' => $request->id, 'assigned_by' => getlogindetail('id'), 'team_id' => $team_ids->team_id]);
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


    public function getdescriptionhistory(Request $request)
    {
        $data['description'] = LeadDescription::where('lead_id', $request->id)->orderBy('id', 'desc')->get();
        return view('admin.leads.leaddescriptioncanvas', $data);
    }

    public function markassold(Request $request)
    {
        if ($request->value == 0) {
            $query = Lead::where('id', $request->post('leadid'))->update(['status' => 'Precured']);
            $message = 'Marked as unsold and  this lead is in Inventory';
        } else {
            $query = Lead::where('id', $request->post('leadid'))->update(['status' => 'sold']);
            $message = 'Marked as sold and  this lead is in Sold Inventory';
        }
        if ($query) {
            return response()->json(['code' => 200, 'msg' => $message]);
        } else {
            return response()->json(['code' => 400, 'msg' => 'Something went wrong']);
        }
    }



    public function details(Request $request)
    {

        $data['table'] = '';

        // get the team and user id from asssign lead table
        $assigneduserdetail = Assign_lead::where('lead_id', $request->id)->first();
        $data['assignedid'] = !empty($assigneduserdetai) ? $assigneduserdetail['user_id'] : '';
        $data['assigned_team_id'] = !empty($assigneduserdetail) ? $assigneduserdetail['team_id'] : '';
        $data['lead'] = Lead::find($request->id);
        $data['users'] = U::where('role', 'Manager')->get();
        $data['teams'] = Team::all();
        $data['source'] = Source::all();
        $data['status'] = Status::all();

        // $data['assign'] = Assign_lead::all();
        if (getlogindetail('role') == 'admin' || getlogindetail('role') == 'Manager' || getlogindetail('role') == 'Retail Associate' || getlogindetail('role') == 'Senior Manager' || getlogindetail('role') == 'Customer Executive' || getlogindetail('role') == 'Procurement Associate' || getlogindetail('role') == 'Quality Check' || getlogindetail('role') == 'subadmin' || getlogindetail('role') == 'Drm' || getlogindetail('role') == 'Customer Associate') {
            $data['disabled'] = '';
        } else {
            $data['disabled'] = 'disabled';
        }
        $data['staff'] = Supervision::with('Users')->where('supervisor_id', getlogindetail('id'))->get();

        $auction = Auction::where('lead_id', $request->id)->first();
        $data['lead'] = Lead::where('id', $request->id)->first();
        $data['deals'] = $deals = DB::table('radeals')->where('lead_id', $request->id)->first();

        // if(!empty($auction)){

        // }


        // here  first we check is this car is in auction or   not if  yes check the auction is closed or not if closed then  geth the  highest bid

        // step 1 check from the  auction 
        $data['customer_price'] = 0;
        $checkIFThisCarIsInAuction = DB::table('auctions')->where('lead_id', $request->id)->exists();
        if ($checkIFThisCarIsInAuction) {
            // step 2 if the  This is lead is in auction so then auction has been  stoped or not
            $checkstartorendtime = DB::table('auctions')->where('lead_id', $request->id)->select(['id', 'start_date', 'start_time', 'end_time', 'magin'])->first();
            $currentDate = date('Y-m-d H:i');

            // checking  if auction is stoped or not 
            $convertedTime = date('Y-m-d H:i', strtotime(date('h:i a')));

            if ($currentDate >= $convertedTime) {
                // that means auction has been over and now calculate the unificars price
                $highestbid = DB::select("SELECT MAX(auction_amount) as auction_amount,dealer_id,id FROM `bid_amounts` WHERE auction_id=$checkstartorendtime->id ");
                $marginamount = 0;
                $dealer_id = DB::table('bid_amounts')->where('auction_amount', $highestbid[0]->auction_amount)->first();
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
                        $marginamount = 65000;
                    }
                    // check if the margin is already set \
                    $checkmarhin = DB::table('auctions')->where('id', $checkstartorendtime->id)->first();
                    if ($checkmarhin->magin != 0) {
                        $marginamount = $checkmarhin->magin;
                    }
                    $customerprice = $higeshtbidonthiscarr - $marginamount;
                    $data['customer_price'] = $customerprice;
                } else {
                    $data['customer_price'] = 0;
                }
            } else {
                // auction is still proceessing
                $data['customer_price'] = 0;
            }
        }

        return view('admin.leads.detail', $data);
    }
    public function detailsinfo(Request $request)
    {

        $data['table'] = 'ravala';

        $data['second'] = $request->second;


        // get the team and user id from asssign lead table
        $assigneduserdetail = Assign_lead::where('lead_id', $request->id)->first();
        $data['assignedid'] = $assigneduserdetail['user_id'];
        $data['assigned_team_id'] = $assigneduserdetail['team_id'];
        $data['lead'] = Lead::find($request->id);
        $data['users'] = U::where('role', 'Manager')->get();
        $data['teams'] = Team::all();
        $data['source'] = Source::all();
        $data['status'] = Status::all();

        // $data['assign'] = Assign_lead::all();
        if (getlogindetail('role') == 'admin' || getlogindetail('role') == 'Manager' || getlogindetail('role') == 'Retail Associate' || getlogindetail('role') == 'Senior Manager' || getlogindetail('role') == 'Customer Executive' || getlogindetail('role') == 'Procurement Associate' || getlogindetail('role') == 'Quality Check' || getlogindetail('role') == 'subadmin' || getlogindetail('role') == 'Drm' || getlogindetail('role') == 'Customer Associate') {
            $data['disabled'] = '';
        } else {
            $data['disabled'] = 'disabled';
        }
        $data['staff'] = Supervision::with('Users')->where('supervisor_id', getlogindetail('id'))->get();

        $auction = Auction::where('lead_id', $request->id)->first();
        $data['lead'] = Lead::where('id', $request->id)->first();
        $data['deals'] = $deals = DB::table('radeals')->where('lead_id', $request->id)->first();

        // if(!empty($auction)){

        // }


        // here  first we check is this car is in auction or   not if  yes check the auction is closed or not if closed then  geth the  highest bid

        // step 1 check from the  auction 
        $data['customer_price'] = 0;
        $checkIFThisCarIsInAuction = DB::table('auctions')->where('lead_id', $request->id)->exists();
        if ($checkIFThisCarIsInAuction) {
            // step 2 if the  This is lead is in auction so then auction has been  stoped or not
            $checkstartorendtime = DB::table('auctions')->where('lead_id', $request->id)->select(['id', 'start_date', 'start_time', 'end_time', 'magin'])->first();
            $currentDate = date('Y-m-d H:i');

            // checking  if auction is stoped or not 
            $convertedTime = date('Y-m-d H:i', strtotime(date('h:i a')));

            if ($currentDate >= $convertedTime) {
                // that means auction has been over and now calculate the unificars price
                $highestbid = DB::select("SELECT MAX(auction_amount) as auction_amount,dealer_id,id FROM `bid_amounts` WHERE auction_id=$checkstartorendtime->id ");
                $marginamount = 0;
                $dealer_id = DB::table('bid_amounts')->where('auction_amount', $highestbid[0]->auction_amount)->first();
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
                        $marginamount = 65000;
                    }
                    // check if the margin is already set \
                    $checkmarhin = DB::table('auctions')->where('id', $checkstartorendtime->id)->first();
                    if ($checkmarhin->magin != 0) {
                        $marginamount = $checkmarhin->magin;
                    }
                    $customerprice = $higeshtbidonthiscarr - $marginamount;
                    $data['customer_price'] = $customerprice;
                } else {
                    $data['customer_price'] = 0;
                }
            } else {
                // auction is still proceessing
                $data['customer_price'] = 0;
            }
        }


        return view('admin.leads.detailinfo', $data);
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
        if (getlogindetail('role') == 'admin' || getlogindetail('role') == 'Manager' || getlogindetail('role') == 'Senior Manager' || getlogindetail('role') == 'Quality Check' || getlogindetail('role') == 'subadmin') {
            $data['disabled'] = '';
        } else {
            $data['disabled'] = 'disabled';
        }
        // $data['staff'] =  Supervision::with('Users')->where('supervisor_id', getlogindetail('id'))->get();
        // $data['detail'] = Lead::where('id', $request->id)->first();
        // $data['status'] = Status::all();
        // $data['remarks'] = leadStatus::with('User')->where('lead_id', $request->id)->get();
        $data['staff'] = DB::table('users')
            ->where('role', 'Price Discovery')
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

            // return $request->lead_id;
            $checkexist = vahanVerify::where('lead_id', $request->lead_id)->first();

            if ($checkexist) {

                $query = vahanVerify::where('lead_id', $request->lead_id)->update($savedata);
            } else {
                $savedata['lead_id'] = $request->lead_id;
                $query = vahanVerify::insert($savedata);
            }

            // $query = vahanVerify::where('lead_id', $request->lead_id)->update($savedata);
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
            $data['pd_count'] = 1;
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

    public function inspectedsearchbar(Request $request)
    {


        $data['leads'] = DB::table('leads as l')
            ->join('assign_lead_to_c_j_s as aucjs', 'aucjs.lead_id', '=', 'l.id')
            ->join('users as u', 'aucjs.cj_id', '=', 'u.id')
            ->join('inspect_details as dd', 'dd.lead_id', '=', 'l.id')
            ->where('l.branch_id', getlogindetail('branch_id'))
            ->where('dd.final_submission', 1)
            ->where(function ($query) use ($request) {
                $searchTerm = $request->post('id');
                $query->where('l.unique_id', 'like', "%$searchTerm%")
                    ->orWhere('l.brand', 'like', "%$searchTerm%")
                    ->orWhere('l.cli_name', 'like', "%$searchTerm%")
                    ->orWhere('dd.registration_number', 'like', "%$searchTerm%");
            })
            ->orderByDesc('dd.created_at')
            ->select('l.*', 'u.name')
            ->paginate(15);

        $data['staff'] = U::where('role', 'Manager')
            ->where('branch_id', getlogindetail('branch_id'))
            ->where('team_id', '!=', 1)
            ->get();

        return view('admin.leads.status.manager_inspectiontable', $data);
    }
    // featues
    public function submitcomfort(Request $request)
    {

        // insert or  update
        $exist = DB::table('features')->where('lead_id', $request->lead_id)->first();
        $data['power_streeing'] = $request->power_streeing;
        $data['power_window_front'] = $request->power_window_front;
        $data['remote_trunk_opener'] = $request->remote_trunk_opener;
        $data['remote_fuel_lid_opener'] = $request->remote_fuel_lid_opener;
        $data['rear_seat_headrest'] = $request->rear_seat_headrest;
        $data['lead_id'] = $request->lead_id;

        if (!empty($exist)) {

            $exist = DB::table('features')->where('lead_id', $request->lead_id)->update($data);
        } else {
            $exist = DB::table('features')->insert($data);
        }




        // first delete  than insert


        if ($exist) {
            return response()->json(['code' => 200, 'message' => 'Features added sucessfully']);
        } else {
            return response()->json(['code' => 401, 'message' => 'Something went wrong']);
        }
    }
    public function submitinterior(Request $request)
    {

        // insert or  update
        $exist = DB::table('features')->where('lead_id', $request->lead_id)->first();
        $data['air_conditioner'] = $request->air_conditioner;
        $data['heater'] = $request->heater;
        $data['fabric_upholstery'] = $request->fabric_upholstery;
        $data['glove_compartment'] = $request->glove_compartment;
        $data['digital_clock'] = $request->digital_clock;
        $data['dual_tone_dashboard'] = $request->dual_tone_dashboard;
        $data['lead_id'] = $request->lead_id;

        if (!empty($exist)) {

            $exist = DB::table('features')->where('lead_id', $request->lead_id)->update($data);
        } else {
            $exist = DB::table('features')->insert($data);
        }




        // first delete  than insert


        if ($exist) {
            return response()->json(['code' => 200, 'message' => 'Features added sucessfully']);
        } else {
            return response()->json(['code' => 401, 'message' => 'Something went wrong']);
        }
    }
    public function submitexterior(Request $request)
    {

        // insert or  update
        $exist = DB::table('features')->where('lead_id', $request->lead_id)->first();
        $data['adjustable_head_lights'] = $request->adjustable_head_lights;
        $data['manually_adjustable_exterior_rear_view'] = $request->manually_adjustable_exterior_rear_view;
        $data['wheel_covers'] = $request->wheel_covers;
        $data['halogen_headlamps'] = $request->halogen_headlamps;
        $data['lead_id'] = $request->lead_id;

        if (!empty($exist)) {

            $exist = DB::table('features')->where('lead_id', $request->lead_id)->update($data);
        } else {
            $exist = DB::table('features')->insert($data);
        }




        // first delete  than insert


        if ($exist) {
            return response()->json(['code' => 200, 'message' => 'Features added sucessfully']);
        } else {
            return response()->json(['code' => 401, 'message' => 'Something went wrong']);
        }
    }
    public function submitsafety(Request $request)
    {

        // insert or  update
        $exist = DB::table('features')->where('lead_id', $request->lead_id)->first();
        $data['child_safety_locks'] = $request->child_safety_locks;
        $data['driver_air_bag'] = $request->driver_air_bag;
        $data['passenger_side_rear_view_mirror'] = $request->passenger_side_rear_view_mirror;
        $data['rear_seat_belts'] = $request->rear_seat_belts;
        $data['seat_belt_warning'] = $request->seat_belt_warning;
        $data['adjustable_seats'] = $request->adjustable_seats;
        $data['engine_immobilzer'] = $request->engine_immobilzer;
        $data['crash_sensor'] = $request->crash_sensor;
        $data['ebd'] = $request->ebd;
        $data['speed_alert'] = $request->speed_alert;
        $data['no_of_airbags'] = $request->no_of_airbags;
        $data['lead_id'] = $request->lead_id;

        if (!empty($exist)) {

            $exist = DB::table('features')->where('lead_id', $request->lead_id)->update($data);
        } else {
            $exist = DB::table('features')->insert($data);
        }




        // first delete  than insert


        if ($exist) {
            return response()->json(['code' => 200, 'message' => 'Features added sucessfully']);
        } else {
            return response()->json(['code' => 401, 'message' => 'Something went wrong']);
        }
    }

    public function webcars(Request $request)
    {
        $branchId = getlogindetail('branch_id');

        if ($request->webcars === 'assured-cars') {

            $data['leads'] = DB::table('leads as l')
                ->join('assign_lead_to_c_j_s as aucjs', 'aucjs.lead_id', '=', 'l.id')
                ->join('users as u', 'aucjs.cj_id', '=', 'u.id')
                ->join('inspect_details as dd', 'dd.lead_id', '=', 'l.id')
                ->where('l.branch_id', $branchId)
                ->where('l.website_sent_status', 1)
                ->orderBy('dd.created_at', 'desc')
                ->select('l.id', 'l.unique_id', 'l.brand', 'l.model', 'l.cli_name', 'l.mobile', 'l.source', 'l.request_for', 'l.status', 'l.created_at', 'l.updated_at', 'l.cwebsite_price', 'l.cwebsite_sent_date', 'l.website_price', 'l.website_sent_date', 'u.name')
                ->simplePaginate(25);
        } elseif ($request->webcars === 'direct-from-sellers') {

            $data['leads'] = DB::table('leads as l')
                ->join('assign_lead_to_c_j_s as aucjs', 'aucjs.lead_id', '=', 'l.id')
                ->join('users as u', 'aucjs.cj_id', '=', 'u.id')
                ->join('inspect_details as dd', 'dd.lead_id', '=', 'l.id')
                ->where('l.branch_id', $branchId)
                ->where('l.cwebsite_sent_status', 1)
                ->whereIn('l.status', [
                    'inventory',
                    'Auction',
                    'In Negotitation',
                    'inspected',
                    'Precured',
                    'sold'
                ])
                ->orderBy('dd.created_at', 'desc')
                ->select('l.id', 'l.unique_id', 'l.brand', 'l.model', 'l.cli_name', 'l.mobile', 'l.source', 'l.request_for', 'l.status', 'l.created_at', 'l.updated_at', 'l.cwebsite_price', 'l.cwebsite_sent_date', 'l.website_price', 'l.website_sent_date', 'u.name')
                ->simplePaginate(10);
        }

        $data['staff'] = Cache::remember("manager_staff_$branchId", 600, function () use ($branchId) {
            return U::where('role', 'Manager')
                ->where('branch_id', $branchId)
                ->where('team_id', '!=', 1)
                ->select('id', 'name')
                ->get();
        });

        return view('admin.leads.status.manager_inspection', $data);
    }


    public function webcarsfeatures(Request $request)
    {

        $data['lead_id'] = $request->lead_id;

        $data['features'] = DB::table('features')->where('lead_id', $request->lead_id)->first();
        return view('admin.leads.specification', $data);
    }

    public function submitengineandtransmission(Request $request)
    {

        // insert or  update
        $exist = DB::table('specification')->where('lead_id', $request->lead_id)->first();
        $data['engine_type'] = $request->engine_type;
        $data['displacement'] = $request->displacement;
        $data['cylinder'] = $request->cylinder;
        $data['turbo_charger'] = $request->turbo_charger;
        $data['super_charger'] = $request->super_charger;

        $data['lead_id'] = $request->lead_id;

        if (!empty($exist)) {

            $exist = DB::table('specification')->where('lead_id', $request->lead_id)->update($data);
        } else {
            $exist = DB::table('specification')->insert($data);
        }




        // first delete  than insert


        if ($exist) {
            return response()->json(['code' => 200, 'message' => 'Specification added sucessfully']);
        } else {
            return response()->json(['code' => 401, 'message' => 'Something went wrong']);
        }
    }
    public function submitDimension(Request $request)
    {

        // insert or  update
        $exist = DB::table('specification')->where('lead_id', $request->lead_id)->first();
        $data['length'] = $request->length;
        $data['width'] = $request->width;
        $data['height'] = $request->height;
        $data['wheel_base'] = $request->wheel_base;
        $data['front_tread'] = $request->front_tread;
        $data['rear_tread'] = $request->rear_tread;
        $data['kerb_weight'] = $request->kerb_weight;

        $data['lead_id'] = $request->lead_id;

        if (!empty($exist)) {

            $exist = DB::table('specification')->where('lead_id', $request->lead_id)->update($data);
        } else {
            $exist = DB::table('specification')->insert($data);
        }




        // first delete  than insert


        if ($exist) {
            return response()->json(['code' => 200, 'message' => 'Specification added sucessfully']);
        } else {
            return response()->json(['code' => 401, 'message' => 'Something went wrong']);
        }
    }
    public function misinieus(Request $request)
    {

        // insert or  update
        $exist = DB::table('specification')->where('lead_id', $request->lead_id)->first();
        $data['gear_box'] = $request->gear_box;
        $data['seatin_capacity'] = $request->seatin_capacity;
        $data['front_break_type'] = $request->front_break_type;
        $data['doors'] = $request->doors;
        $data['lead_id'] = $request->lead_id;

        if (!empty($exist)) {

            $exist = DB::table('specification')->where('lead_id', $request->lead_id)->update($data);
        } else {
            $exist = DB::table('specification')->insert($data);
        }




        // first delete  than insert


        if ($exist) {
            return response()->json(['code' => 200, 'message' => 'Specification added sucessfully']);
        } else {
            return response()->json(['code' => 401, 'message' => 'Something went wrong']);
        }
    }

    public function importexcel(Request $request)
    {
        $request->validate([
            'import' => 'required|mimes:xlsx'
        ]);
        $data = Excel::toArray([], $request->file('import'));
        unset($data[0][0]);
        //  here i need to check the  exisitence of product  and then import th products
        $message = [];
        $productid = [];
        foreach ($data as $product) {
            foreach ($product as $list) {
                if ($list[1] != '') {
                    $data1['cli_name'] = $list[1];
                    $data1['email'] = $list[2];
                    $data1['mobile'] = $list[3];
                    $data1['request_for'] = ucwords($list[5]) ?? '';
                    $data1['source'] = $list[4];
                    $data1['add_by'] = getlogindetail('id');
                    $data1['created_at'] = now();
                    $getlastid = DB::table('leads')->where('pdi', 0)->orderBy('id', 'desc')->where('unique_id', '!=', null)->select('id', 'unique_id')->first();
                    if (!empty($getlastid->unique_id)) {
                        $unique_id = str_replace("UNC-", "", $getlastid->unique_id);
                        $data1['unique_id'] = "UNC-" . ($unique_id + 1);
                    } else {
                        $data1['unique_id'] = "UNC-100";
                    }
                    $query = DB::table('leads')->insertGetId($data1);

                    $getuserid = DB::table('users')->where('role', 'Manager')->where('name', 'Saiyad Cj and Ce')->first();


                    Assign_lead::insert(['lead_id' => $query, 'user_id' => $getuserid->id, 'team_id' => 1, 'created_at' => now(), 'asigned_by' => getlogindetail('id')]);
                }
            }
        }
        $message = ['Lead assigned and alloted Successsfully!'];

        return back()->with('message', $message);
    }


    public function submitremarks(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'remarks' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {

            $data['enquiry_id'] = $request->r_id;
            $data['remarks'] = $request->remarks;
            $data['add_by'] = getlogindetail('id');

            $query = DB::table('web_remarks')->insert($data);

            if ($query) {
                return response()->json(['code' => 200, 'message' => 'Remark added successfully']);
            } else {
                return response()->json(['code' => 400, 'message' => 'Something went wrong']);
            }
        }
    }

    public function statusupdate(Request $request)
    {
        if (!empty($request->status)) {
            $data['status'] = $request->status;
            $query = DB::table("user_webisterequestforsellcars")->where('id', $request->id)->update($data);

            if ($query) {
                return response()->json(['code' => 200, 'message' => 'Status Update successfully', 'webstatus' => $request->status]);
            } else {
                return response()->json(['code' => 400, 'message' => 'Something went wrong']);
            }
        } else {
            return response()->json(['code' => 400, 'message' => 'Something went wrong']);
        }
    }

    public function assigntoce(Request $request)
    {
        if (!empty($request->assignid)) {
            $data['assign_to'] = $request->assignid;
            $data['assign_by'] = getlogindetail('id') ?? '';
            $query = DB::table("user_webisterequestforsellcars")->where('id', $request->listid)->update($data);

            if ($query) {
                return response()->json(['code' => 200, 'message' => 'Assigning successfully']);
            } else {
                return response()->json(['code' => 400, 'message' => 'Something went wrong']);
            }
        } else {
            return response()->json(['code' => 400, 'message' => 'Something went wrong']);
        }
    }
    public function checkremarks(Request $request)
    {
        $data['remarks'] = DB::table("web_remarks")->where('enquiry_id', $request->post('id'))->join('users', 'web_remarks.add_by', 'users.id')->select('web_remarks.*', 'users.name')->get();
        return view('admin.webenquiries.listremarks', $data);
    }

    public function carsettlement(Request $request)
    {
        // get auction detail
        $data['auction_id'] = $auctiondetail = DB::table('auctions')->where('id', $request->id)->first();
        $data['lead_id'] = $leadid = $auctiondetail->lead_id;
        $data['tp'] = DB::table('vahaan_details')->where('lead_id', $leadid)->select(['id', 'pd_tcp', 'lead_id'])->first();
        $data['leadinfo'] = DB::table('leads')->where('id', $leadid)->first();
        $data['vahan_detail'] = DB::table('inspect_details')->where('lead_id', $leadid)->select(['id', 'varient']);

        $data['highestbid'] = DB::table('bid_amounts')->join('delears', 'bid_amounts.dealer_id', 'delears.id')->where('auction_id', $request->id)->select('bid_amounts.*', 'delears.name_of_dealership', 'delears.name')->orderby('bid_amounts.id', 'desc')->first();

        $data['vehicallist'] = VehicalchallanModel::where('lead_id', $leadid)->first();
        $data['tokenconfirmation'] = DB::table('tokenconfirmation')->where('lead_id', $leadid)->first();
        $data['carsettlement'] = DB::table('car_settlement')->where('lead_id', $leadid)->first();

        return view('admin.auction.car-settlement', $data);
    }

    public function realeasecustomerprice(Request $request)
    {
        $leadid = $request->id;
        $data['leadinfo'] = DB::table('leads')->where('id', $leadid)->first();

        $data['previousprice'] = DB::table('releasedPrices')->where('lead_id', $request->id)->orderby('id', 'desc')->get();
        return view('admin.auction.customerfinalprice', $data);
    }


    public function raleads($slug)
    {
        $data['leads'] = DB::table('raleadremarks')
            ->join('leads', 'raleadremarks.lead_id', '=', 'leads.id')
            ->where('raleadremarks.add_by', getlogindetail('id'))
            ->orderBy('raleadremarks.id', 'desc')
            ->where('raleadremarks.status', $slug)
            ->select('leads.*', 'raleadremarks.status')
            ->get();

        return view('admin.leads.status.raleadstatus', $data);
    }

    public function raisedlegalcheck(Request $request)
    {

        $check = DB::table('legalcheckrequest')
            ->insert(['lead_id' => $request->lead_id, 'raised_by' => getlogindetail('id'), 'created_at' => now()]);



        if ($check) {
            return response()->json(['code' => 200, 'message' => 'Legal Request raised  successfully!']);
        } else {
            return response()->json(['code' => 400, 'message' => 'Something went wrong']);
        }
    }


    public function legalrequest(Request $request)
    {
        if (getlogindetail('role') == 'admin' || getlogindetail('role') == 'Legal Check') {
            if ($request->status == 'today') {
                $qeuery = DB::table('legalcheckrequest')->join('leads', 'leads.id', 'legalcheckrequest.lead_id')->join('users', 'users.id', 'legalcheckrequest.raised_by')->whereDate('legalcheckrequest.created_at', now())->select('legalcheckrequest.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('id', 'desc')->paginate(40);
            }
            if ($request->status == 'all') {
                $qeuery = DB::table('legalcheckrequest')->join('leads', 'leads.id', 'legalcheckrequest.lead_id')->join('users', 'users.id', 'legalcheckrequest.raised_by')->select('legalcheckrequest.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('id', 'desc')->paginate(40);
            }
        }
        if (getlogindetail('role') == 'Retail Associate' || getlogindetail('role') == 'Manager') {
            if ($request->status == 'today') {
                $qeuery = DB::table('legalcheckrequest')->join('leads', 'leads.id', 'legalcheckrequest.lead_id')->join('users', 'users.id', 'legalcheckrequest.raised_by')->whereDate('legalcheckrequest.created_at', now())->where('legalcheckrequest.raised_by', getlogindetail('id'))->select('legalcheckrequest.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('id', 'desc')->paginate(40);
            }
            if ($request->status == 'all') {
                $qeuery = DB::table('legalcheckrequest')->join('leads', 'leads.id', 'legalcheckrequest.lead_id')->join('users', 'users.id', 'legalcheckrequest.raised_by')->where('legalcheckrequest.raised_by', getlogindetail('id'))->select('legalcheckrequest.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('id', 'desc')->paginate(40);
            }
        }

        $data['request'] = $qeuery;
        return view('admin.legal.list', $data);
    }


    // ra deals
    public function raDeals(Request $request)
    {


        // if (getlogindetail('role') == 'admin' ||  getlogindetail('role') == 'Legal Check') {
        //     if ($request->status == 'today') {
        //         $qeuery =  DB::table('legalcheckrequest')->join('leads', 'leads.id', 'legalcheckrequest.lead_id')->join('users', 'users.id', 'legalcheckrequest.raised_by')->whereDate('legalcheckrequest.created_at', now())->select('legalcheckrequest.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('id', 'desc')->paginate(40);
        //     }
        //     if ($request->status == 'all') {
        //         $qeuery =  DB::table('legalcheckrequest')->join('leads', 'leads.id', 'legalcheckrequest.lead_id')->join('users', 'users.id', 'legalcheckrequest.raised_by')->select('legalcheckrequest.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('id', 'desc')->paginate(40);
        //     }
        // }
        if (getlogindetail('role') == 'Retail Associate' || getlogindetail('role') == 'Manager') {
            // if ($request->status == 'today') {
            //     $qeuery =  DB::table('legalcheckrequest')->join('leads', 'leads.id', 'legalcheckrequest.lead_id')->join('users', 'users.id', 'legalcheckrequest.raised_by')->whereDate('legalcheckrequest.created_at', now())->where('legalcheckrequest.raised_by', getlogindetail('id'))->select('legalcheckrequest.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('id', 'desc')->paginate(40);
            // }
            if ($request->status == 'all') {
                $qeuery = DB::table('radeals')->join('leads', 'leads.id', 'radeals.lead_id')->join('users', 'users.id', 'radeals.user_id')->where('radeals.user_id', getlogindetail('id'))->select('radeals.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('id', 'desc')->paginate(40);
            }
        }

        $data['request'] = $qeuery;
        return view('admin.radeals.list', $data);
    }

    public function submitcarsettlement(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'servicecharege' => 'required',
        ]);
        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {

            $data['lead_id'] = $request->lead_id;
            $data['settlement_amount'] = $request->settlement_amount;
            $data['remaining_balance'] = $request->remaining_amount;
            $data['service_charge'] = $request->servicecharege;
            $data['lead_id'] = $request->lead_id;
            $data['add_by'] = getlogindetail('id');
            $match = DB::table('car_settlement')->where('lead_id', $request->lead_id)->first();

            if (!empty($match)) {
                $query = DB::table('car_settlement')->where('lead_id', $request->lead_id)->update($data);
            } else {
                $query = DB::table('car_settlement')->insert($data);
            }

            if ($query) {
                return response()->json(['code' => 200, 'message' => 'Data insert Successfully']);
            } else {
                return response()->json(['code' => 400, 'message' => 'Something went wrong']);
            }
            // return view('admin.vehicalchallan.list');
        }

        // return $responseData;
    }


    public function requestforclienttoken(Request $request)
    {
        $data['lead_info'] = DB::table('leads')->where('id', $request->lead_id)->first();
        $data['clientinfo'] = DB::table('vehiclechallan')->where('lead_id', $request->lead_id)->first();
        $data['deals'] = DB::table('vehiclechallan')->join('leads', 'leads.id', 'vehiclechallan.lead_id')->where('lead_id', $request->lead_id)->get();
        return view('admin.clienttoken.list', $data);
    }
    public function notifiedcustomer(Request $request)
    {
        // get the vehicle  no first
        $registration = DB::table('inspect_details')->where('lead_id', $request->leadid)->select('registration_number')->first();
        $getleadid = DB::table('leads')->where('id', $request->leadid)->first();

        // Example usage:
        $mobile = "918595529873"; // Replace this with the recipient's mobile number
        $var1 = $registration->registration_number; // Replace this with your first dynamic variable
        $arr = explode('-', $getleadid->unique_id);
        $number = $arr[1];
        $var2 = "https://www.unificars.com/docsform?unc=$number"; // Replace this with your second dynamic variable

        $result = $this->sendFlowMessage($mobile, $var1, $var2);


        $query = DB::table('documentnotified')->insert(['lead_id' => $request->leadid, 'created_at' => now()]);

        if ($query) {
            return response()->json(['code' => 200, 'message' => 'Notfied Succussfully']);
        } else {
            return response()->json(['code' => 400, 'message' => 'Something went wrong']);
        }
    }



    // notifiy customer sms message
    function sendFlowMessage($mobile, $var1, $var2)
    {
        $curl = curl_init();

        $data = [
            "template_id" => "6602c0fbd6fc0540094ac3f2",
            "short_url" => "1",
            "recipients" => [
                [
                    "mobiles" => $mobile,
                    "var1" => $var1,
                    "var2" => $var2
                ]
            ]
        ];

        $payload = json_encode($data);

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://control.msg91.com/api/v5/flow/",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => [
                "authkey: 386982AXMqYu972F63a0091fP1",
                "content-type: application/JSON"
            ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            return "cURL Error #:" . $err;
        } else {
            return $response;
        }
    }

    public function latestnotifiedcustomer(Request $request)
    {
        $data['notification'] = DB::table('documentnotified')->orderby('id', 'desc')->get();
        return view('admin.clienttoken.notification', $data);
    }

    public function testnotifications()
    {
        $fetchdata = DB::table('bid_amounts')->join('auctions', 'auctions.id', 'bid_amounts.auction_id')->join('leads', 'leads.id', 'auctions.lead_id')->select('bid_amounts.*', 'auctions.auction_id', 'leads.unique_id', 'leads.brand', 'auctions.id as auid')->latest()->first();

        //   get lead id 
        $leadid = DB::table('auctions')->where('id', $fetchdata->auid)->select('lead_id')->first();

        if ($fetchdata->auction_amount > 0 && $fetchdata->auction_amount <= 100000) {
            $marginamount1 = 10000;
        }
        if ($fetchdata->auction_amount > 100000 && $fetchdata->auction_amount <= 300000) {
            $marginamount1 = 25000;
        }
        if ($fetchdata->auction_amount > 300000 && $fetchdata->auction_amount <= 500000) {
            $marginamount1 = 35000;
        }
        if ($fetchdata->auction_amount > 500000 && $fetchdata->auction_amount <= 1000000) {
            $marginamount1 = 45000;
        }
        if ($fetchdata->auction_amount > 1000000) {
            $marginamount1 = 1000000;
        }

        $raamount = $fetchdata->auction_amount + $marginamount1;

        $bidData = [
            'auction_amount' => $fetchdata->auction_amount ?? '',
            'unique_id' => $fetchdata->unique_id ?? '',
            'brand' => $fetchdata->brand ?? '',
            'auction_id' => strtolower($fetchdata->auction_id) ?? '',
            'raamount' => $raamount ?? 0,
            'lead_id' => $leadid->lead_id ?? ''

            // other bid data...
        ];


        return event(new LatestAuctionBid($bidData));
    }

    public function testpusher()
    {
        return view('admin.pusher');
    }


    public function getstatusdata(Request $request)
    {
        if (getlogindetail('role') == 'Customer Executive') {
            $data['enquires'] = DB::table("user_webisterequestforsellcars")->where('assign_to', getlogindetail('id'))->where('status', $request->value)->orderby('id', 'desc')->paginate(20);
        } else {
            $data['enquires'] = DB::table("user_webisterequestforsellcars")->where('status', $request->value)->orderby('id', 'desc')->paginate(20);
        }
        $data['customerexc'] = DB::table("users")->where('role', '=', 'Customer Executive')->where('flag', '=', '0')->get();
        return view('admin.webenquiries.search', $data);
    }

    public function getassigntostatus(Request $request)
    {
        if (getlogindetail('role') == 'Customer Executive') {
            $data['enquires'] = DB::table("user_webisterequestforsellcars")->where('assign_to', getlogindetail('id'))->where('status', $request->value)->orderby('id', 'desc')->paginate(20);
        } else {
            $data['enquires'] = DB::table("user_webisterequestforsellcars")->where('assign_to', $request->value)->orderby('id', 'desc')->paginate(20);
        }
        $data['customerexc'] = DB::table("users")->where('role', '=', 'Customer Executive')->where('flag', '=', '0')->get();
        return view('admin.webenquiries.search', $data);
    }

    public function loginhistory(Request $request)
    {
        $data['users'] = DB::table("trace_users")->join('users', 'users.id', 'trace_users.user_id')->orderby('trace_users.id', 'desc')->select('trace_users.*', 'users.name', 'users.role')->paginate(400);
        return view('admin.technician.loginhistory', $data);
    }
    public function takeimagetoaws()
    {

        $leads = Lead::where('status', 'Auction')
            ->orderBy('id', 'desc')
            ->get();



        // get the data 
        if (!empty($leads)) {
            foreach ($leads as $value) {
                $inspect = InspectDetail::where('lead_id', $value->id)
                    ->select('id', 'engine_rating', 'car_type', 'structural_damage', 'varient')
                    ->first();
                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', '!=', 'Engine Video')

                    ->get();
                foreach ($images as $newimageslist) {
                    // Check if the image is already stored in S3
                    if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') === false) {
                        if ($newimageslist->image != '94101714219140049579617676662876802.jpg') {
                            $localPath = 'uploads/inpectedImages/' . $newimageslist->image;
                            // file_get_contents(public_path($localPath));

                            $s3Path = 'inspectionapp/' . $newimageslist->image;

                            // Upload to S3
                            if (Storage::disk('s3')->put($s3Path, file_get_contents($localPath))) {
                                // If upload successful, delete from local storage and store S3 URL
                                // now update the image babes
                                $newimage = "https://customer-docs-unifi.s3.amazonaws.com/" . $s3Path;

                                InspectedImage::where('id', $newimageslist->id)->update(['image' => $newimage]);


                                // return ;
                                unlink($localPath);
                                // $uploadedImageUrls[] = Storage::disk('s3')->url($s3Path);
                            }
                        }
                    }
                }
            }
        }
    }


    public function showuserdata(Request $request)
    {

        // get the user info first
        $id = $request->id;
        $status = $request->status;
        $getPhoneNumber = DB::table('unifiusers')->where('id', $request->id)->first();

        if ($status == 'challan') {
            $data['challans'] = DB::table('web_challans')->where('mobile', $getPhoneNumber->phone)->orderby('id', 'desc')->get();
            return view('admin.leads.challans', $data);
        }

        if ($status == 'chr') {
            $status = 'Car Health Report';
        }
        $qcdatahere = U::where('id', '!=', getlogindetail('id'))

            ->where('role', 'Car Jockey')
            ->where('is_active', 1)
            ->where('branch_id', getlogindetail('branch_id'))

            ->orderBy('id', 'desc')->get()->toarray();
        $sr = U::where('id', '!=', getlogindetail('id'))
            ->where('branch_id', getlogindetail('branch_id'))
            ->where('is_active', 1)

            ->where(function ($query) {
                $query->where('role', 'Senior Retail Associate')
                    ->orWhere('role', 'Bdm');
            })
            ->orderBy('id', 'desc')->get()->toarray();
        $data['staff'] = array_merge($sr, $qcdatahere);
        $data['staff1'] = U::where('id', '!=', getlogindetail('id'))
            ->where('role', 'Customer Executive')
            ->where('is_active', 1)

            ->where('branch_id', getlogindetail('branch_id'))

            ->orderBy('id', 'desc')->get();


        if ($getPhoneNumber->phone != '') {

            if (in_array($status, ['buy', 'sell', 'Car Health Report'])) {
                $data['leads'] = Lead::with([
                    'Assign' => function ($query) {
                        $query->select('id', 'team_id', 'user_id');
                    }
                ])->when(getlogindetail('role') == 'Customer Executive', function ($querys) use ($request) {
                    $querys->where('add_by', getlogindetail('id'));
                })
                    ->where('branch_id', getlogindetail('branch_id'))
                    ->where('request_for', $status)
                    ->where('mobile', $getPhoneNumber->phone)

                    ->orderBy('id', 'desc')->select('id', 'lead_date', 'unique_id', 'cli_name', 'request_for', 'source', 'mobile', 'status', 'created_at')->paginate(20);
            } else {
            }

            return view('admin.leads.list', $data);
        }
    }

    public function requestlocation(Request $request)
    {

        $data['leadinfo'] = $leadinfo = $linfo = DB::table('leads')->where('id', $request->id)->first();

        $accessToken = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJqdGkiOiJlNzIxMGNjNC0zYWUyLTQxMWUtYjY3NC1kODNmNmVhM2E2NTQiLCJ1bmlxdWVfbmFtZSI6ImFtaXQuZ3VwdGFAdW5pZmljYXJzLmNvbSIsIm5hbWVpZCI6ImFtaXQuZ3VwdGFAdW5pZmljYXJzLmNvbSIsImVtYWlsIjoiYW1pdC5ndXB0YUB1bmlmaWNhcnMuY29tIiwiYXV0aF90aW1lIjoiMDMvMjYvMjAyNCAwNzowODozOSIsImRiX25hbWUiOiJtdC1wcm9kLVRlbmFudHMiLCJ0ZW5hbnRfaWQiOiIzMDE0MjIiLCJodHRwOi8vc2NoZW1hcy5taWNyb3NvZnQuY29tL3dzLzIwMDgvMDYvaWRlbnRpdHkvY2xhaW1zL3JvbGUiOiJBRE1JTklTVFJBVE9SIiwiZXhwIjoyNTM0MDIzMDA4MDAsImlzcyI6IkNsYXJlX0FJIiwiYXVkIjoiQ2xhcmVfQUkifQ.ZVFl1LvTc3uPMqwwXP6uADjZmeufBQpMdwAqQtyV5Uk';

        // $number = $mobile;
        $number = $leadinfo->mobile;
        // $number = '8595529873';


        $data = [
            "template_name" => "requestlocation",
            "broadcast_name" => "Untitled_030720241323",
            "parameters" => [
                [
                    "name" => "name",
                    "value" => $leadinfo->cli_name ?? 'User',
                ],


            ]
        ];

        $data_string = json_encode($data);

        $url = 'https://live-mt-server.wati.io/301422/api/v1/sendTemplateMessage?whatsappNumber=' . $number;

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



        $phone = '91' . $linfo->mobile;
        $conversations = $this->whatsAppService->getAllConversations($phone);
        $datatobesend = [];

        if (!empty($conversations)) {

            if ($conversations['result'] == 'success') {
                if (!empty($conversations['messages']['items'])) {
                    $datatobesend = $conversations['messages']['items'];
                }
            }
        }
        $data['conversation'] = $datatobesend;
        return view('admin.leads.specificchat', $data);
    }

    public function requestfile(Request $request)
    {
        $accessToken = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJqdGkiOiJlNzIxMGNjNC0zYWUyLTQxMWUtYjY3NC1kODNmNmVhM2E2NTQiLCJ1bmlxdWVfbmFtZSI6ImFtaXQuZ3VwdGFAdW5pZmljYXJzLmNvbSIsIm5hbWVpZCI6ImFtaXQuZ3VwdGFAdW5pZmljYXJzLmNvbSIsImVtYWlsIjoiYW1pdC5ndXB0YUB1bmlmaWNhcnMuY29tIiwiYXV0aF90aW1lIjoiMDMvMjYvMjAyNCAwNzowODozOSIsImRiX25hbWUiOiJtdC1wcm9kLVRlbmFudHMiLCJ0ZW5hbnRfaWQiOiIzMDE0MjIiLCJodHRwOi8vc2NoZW1hcy5taWNyb3NvZnQuY29tL3dzLzIwMDgvMDYvaWRlbnRpdHkvY2xhaW1zL3JvbGUiOiJBRE1JTklTVFJBVE9SIiwiZXhwIjoyNTM0MDIzMDA4MDAsImlzcyI6IkNsYXJlX0FJIiwiYXVkIjoiQ2xhcmVfQUkifQ.ZVFl1LvTc3uPMqwwXP6uADjZmeufBQpMdwAqQtyV5Uk';

        $url = 'https://live-mt-server.wati.io/301422/api/v1/getMedia?fileName=' . $request->id;

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json',
        ]);

        $result = curl_exec($ch);

        // Check for errors in the cURL request
        if (curl_errno($ch)) {
            return response()->json(['error' => 'Request Error: ' . curl_error($ch)], 500);
        }

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);

        curl_close($ch);

        if ($httpCode === 200) {
            return response($result, 200)
                ->header('Content-Type', $contentType);
        } else {
            return response()->json(['error' => 'Failed to retrieve the file, HTTP status code: ' . $httpCode], $httpCode);
        }
    }
    // public function requestfile(Request $request)
    // {

    //     $accessToken = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJqdGkiOiJlNzIxMGNjNC0zYWUyLTQxMWUtYjY3NC1kODNmNmVhM2E2NTQiLCJ1bmlxdWVfbmFtZSI6ImFtaXQuZ3VwdGFAdW5pZmljYXJzLmNvbSIsIm5hbWVpZCI6ImFtaXQuZ3VwdGFAdW5pZmljYXJzLmNvbSIsImVtYWlsIjoiYW1pdC5ndXB0YUB1bmlmaWNhcnMuY29tIiwiYXV0aF90aW1lIjoiMDMvMjYvMjAyNCAwNzowODozOSIsImRiX25hbWUiOiJtdC1wcm9kLVRlbmFudHMiLCJ0ZW5hbnRfaWQiOiIzMDE0MjIiLCJodHRwOi8vc2NoZW1hcy5taWNyb3NvZnQuY29tL3dzLzIwMDgvMDYvaWRlbnRpdHkvY2xhaW1zL3JvbGUiOiJBRE1JTklTVFJBVE9SIiwiZXhwIjoyNTM0MDIzMDA4MDAsImlzcyI6IkNsYXJlX0FJIiwiYXVkIjoiQ2xhcmVfQUkifQ.ZVFl1LvTc3uPMqwwXP6uADjZmeufBQpMdwAqQtyV5Uk';

    //     $url = 'https://live-mt-server.wati.io/301422/api/v1/getMedia?fileName=' . $request->id;

    //     $ch = curl_init($url);
    //     curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
    //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //     curl_setopt(
    //         $ch,
    //         CURLOPT_HTTPHEADER,
    //         array(
    //             'Authorization: Bearer ' . $accessToken,
    //             'Content-Type: application/json',
    //         )
    //     );

    //    return  $result = curl_exec($ch);
    //    return  curl_close($ch);



    //     $phone = '91'.$linfo->mobile;
    //     $conversations = $this->whatsAppService->getAllConversations($phone);
    //     $datatobesend = [];

    //     if (!empty($conversations)) {

    //         if ($conversations['result'] == 'success') {
    //             if (!empty($conversations['messages']['items'])) {
    //                 $datatobesend= $conversations['messages']['items'];
    //             }
    //         }
    //     }
    //      $data['conversation'] = $datatobesend;
    //      return view('admin.leads.specificchat',$data);

    // }


    public function requestdocuments(Request $request)
    {

        $data['leadinfo'] = $leadinfo = $linfo = DB::table('leads')->where('id', $request->id)->first();

        // return ;
        $accessToken = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJqdGkiOiJlNzIxMGNjNC0zYWUyLTQxMWUtYjY3NC1kODNmNmVhM2E2NTQiLCJ1bmlxdWVfbmFtZSI6ImFtaXQuZ3VwdGFAdW5pZmljYXJzLmNvbSIsIm5hbWVpZCI6ImFtaXQuZ3VwdGFAdW5pZmljYXJzLmNvbSIsImVtYWlsIjoiYW1pdC5ndXB0YUB1bmlmaWNhcnMuY29tIiwiYXV0aF90aW1lIjoiMDMvMjYvMjAyNCAwNzowODozOSIsImRiX25hbWUiOiJtdC1wcm9kLVRlbmFudHMiLCJ0ZW5hbnRfaWQiOiIzMDE0MjIiLCJodHRwOi8vc2NoZW1hcy5taWNyb3NvZnQuY29tL3dzLzIwMDgvMDYvaWRlbnRpdHkvY2xhaW1zL3JvbGUiOiJBRE1JTklTVFJBVE9SIiwiZXhwIjoyNTM0MDIzMDA4MDAsImlzcyI6IkNsYXJlX0FJIiwiYXVkIjoiQ2xhcmVfQUkifQ.ZVFl1LvTc3uPMqwwXP6uADjZmeufBQpMdwAqQtyV5Uk';

        // $number = $mobile;
        $number = $leadinfo->mobile;
        // $number = '8595529873';


        $data = [
            "template_name" => "requestfordocument",
            "broadcast_name" => "Untitled_090720241425",
            "parameters" => [
                [
                    "name" => "name",
                    "value" => $leadinfo->cli_name ?? 'User',
                ],
                [
                    "name" => "attribute_1",
                    "value" => getlogindetail('name') ?? 'User',
                ],
                [
                    "name" => "attribute_2",
                    "value" => getlogindetail('name') ?? 'User',
                ],


            ]
        ];

        $data_string = json_encode($data);

        $url = 'https://live-mt-server.wati.io/301422/api/v1/sendTemplateMessage?whatsappNumber=' . $number;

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



        $phone = '91' . $linfo->mobile;
        $conversations = $this->whatsAppService->getAllConversations($phone);
        $datatobesend = [];

        if (!empty($conversations)) {

            if ($conversations['result'] == 'success') {
                if (!empty($conversations['messages']['items'])) {
                    $datatobesend = $conversations['messages']['items'];
                }
            }
        }
        $data['conversation'] = $datatobesend;
        return view('admin.leads.specificchat', $data);
    }

    public function requestavailibility(Request $request)
    {

        $data['leadinfo'] = $leadinfo = $linfo = DB::table('leads')->where('id', $request->id)->first();

        // return ;
        $accessToken = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJqdGkiOiJlNzIxMGNjNC0zYWUyLTQxMWUtYjY3NC1kODNmNmVhM2E2NTQiLCJ1bmlxdWVfbmFtZSI6ImFtaXQuZ3VwdGFAdW5pZmljYXJzLmNvbSIsIm5hbWVpZCI6ImFtaXQuZ3VwdGFAdW5pZmljYXJzLmNvbSIsImVtYWlsIjoiYW1pdC5ndXB0YUB1bmlmaWNhcnMuY29tIiwiYXV0aF90aW1lIjoiMDMvMjYvMjAyNCAwNzowODozOSIsImRiX25hbWUiOiJtdC1wcm9kLVRlbmFudHMiLCJ0ZW5hbnRfaWQiOiIzMDE0MjIiLCJodHRwOi8vc2NoZW1hcy5taWNyb3NvZnQuY29tL3dzLzIwMDgvMDYvaWRlbnRpdHkvY2xhaW1zL3JvbGUiOiJBRE1JTklTVFJBVE9SIiwiZXhwIjoyNTM0MDIzMDA4MDAsImlzcyI6IkNsYXJlX0FJIiwiYXVkIjoiQ2xhcmVfQUkifQ.ZVFl1LvTc3uPMqwwXP6uADjZmeufBQpMdwAqQtyV5Uk';

        // $number = $mobile;
        $number = $leadinfo->mobile;
        // $number = '8595529873';


        $data = [
            "template_name" => "callback",
            "broadcast_name" => "callback_070820241607",
            "parameters" => [
                [
                    "name" => "name",
                    "value" => $leadinfo->cli_name ?? 'User',
                ]



            ]
        ];

        $data_string = json_encode($data);

        $url = 'https://live-mt-server.wati.io/301422/api/v1/sendTemplateMessage?whatsappNumber=' . $number;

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



        $phone = '91' . $linfo->mobile;
        $conversations = $this->whatsAppService->getAllConversations($phone);
        $datatobesend = [];

        if (!empty($conversations)) {

            if ($conversations['result'] == 'success') {
                if (!empty($conversations['messages']['items'])) {
                    $datatobesend = $conversations['messages']['items'];
                }
            }
        }
        $data['conversation'] = $datatobesend;
        return view('admin.leads.specificchat', $data);
    }

    public function bookinspectionwatimessage($mobile, $name, $cjname, $date, $time)
    {


        $accessToken = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJqdGkiOiJlNzIxMGNjNC0zYWUyLTQxMWUtYjY3NC1kODNmNmVhM2E2NTQiLCJ1bmlxdWVfbmFtZSI6ImFtaXQuZ3VwdGFAdW5pZmljYXJzLmNvbSIsIm5hbWVpZCI6ImFtaXQuZ3VwdGFAdW5pZmljYXJzLmNvbSIsImVtYWlsIjoiYW1pdC5ndXB0YUB1bmlmaWNhcnMuY29tIiwiYXV0aF90aW1lIjoiMDMvMjYvMjAyNCAwNzowODozOSIsImRiX25hbWUiOiJtdC1wcm9kLVRlbmFudHMiLCJ0ZW5hbnRfaWQiOiIzMDE0MjIiLCJodHRwOi8vc2NoZW1hcy5taWNyb3NvZnQuY29tL3dzLzIwMDgvMDYvaWRlbnRpdHkvY2xhaW1zL3JvbGUiOiJBRE1JTklTVFJBVE9SIiwiZXhwIjoyNTM0MDIzMDA4MDAsImlzcyI6IkNsYXJlX0FJIiwiYXVkIjoiQ2xhcmVfQUkifQ.ZVFl1LvTc3uPMqwwXP6uADjZmeufBQpMdwAqQtyV5Uk';

        $number = $mobile;
        // $number = '8595529873';

        $shootmessage = BookInspection::join('leads', 'book_inspections.lead_id', 'leads.id')->orderBy('book_inspections.id', 'desc')->select('book_inspections.*', 'leads.cli_name', 'leads.unique_id')->first();

        $data = [
            "template_name" => "cjassignedwithunc",
            "broadcast_name" => "cjassignedwithunc_170820241607",
            "parameters" => [
                [
                    "name" => "name",
                    "value" => $name ?? '',
                ],
                [
                    "name" => "allowsms",
                    "value" => $cjname ?? '',
                ],
                [
                    "name" => "attribute_1",
                    "value" => $date,
                ],
                [
                    "name" => "attribute_2",
                    "value" => $time,
                ],
                [
                    "name" => "attribute",
                    "value" => $shootmessage->unique_id,
                ],

            ]
        ];

        $data_string = json_encode($data);

        $url = 'https://live-mt-server.wati.io/301422/api/v1/sendTemplateMessage?whatsappNumber=' . $number;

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


    public function bookinspectionwatimessage2($mobile, $name, $cjname)
    {


        $accessToken = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJqdGkiOiJlNzIxMGNjNC0zYWUyLTQxMWUtYjY3NC1kODNmNmVhM2E2NTQiLCJ1bmlxdWVfbmFtZSI6ImFtaXQuZ3VwdGFAdW5pZmljYXJzLmNvbSIsIm5hbWVpZCI6ImFtaXQuZ3VwdGFAdW5pZmljYXJzLmNvbSIsImVtYWlsIjoiYW1pdC5ndXB0YUB1bmlmaWNhcnMuY29tIiwiYXV0aF90aW1lIjoiMDMvMjYvMjAyNCAwNzowODozOSIsImRiX25hbWUiOiJtdC1wcm9kLVRlbmFudHMiLCJ0ZW5hbnRfaWQiOiIzMDE0MjIiLCJodHRwOi8vc2NoZW1hcy5taWNyb3NvZnQuY29tL3dzLzIwMDgvMDYvaWRlbnRpdHkvY2xhaW1zL3JvbGUiOiJBRE1JTklTVFJBVE9SIiwiZXhwIjoyNTM0MDIzMDA4MDAsImlzcyI6IkNsYXJlX0FJIiwiYXVkIjoiQ2xhcmVfQUkifQ.ZVFl1LvTc3uPMqwwXP6uADjZmeufBQpMdwAqQtyV5Uk';

        $number = $mobile;
        // $number = '8595529873';

        $shootmessage = BookInspection::join('leads', 'book_inspections.lead_id', 'leads.id')->orderBy('book_inspections.id', 'desc')->select('book_inspections.*', 'leads.cli_name')->first();

        $data = [
            "template_name" => "cjasssignednewlatest",
            "broadcast_name" => "Untitled_140520241508",
            "parameters" => [
                [
                    "name" => "name",
                    "value" => $name ?? '',
                ],
                [
                    "name" => "attribute_1",
                    "value" => $cjname ?? '',
                ]


            ]
        ];

        $data_string = json_encode($data);

        $url = 'https://live-mt-server.wati.io/301422/api/v1/sendTemplateMessage?whatsappNumber=' . $number;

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

    public function testingevent()
    {
        $fetchdata = DB::table('auctions')->join('leads', 'leads.id', 'auctions.lead_id')->select('winner', 'winner_amount', 'leads.*', 'auction_id')->where('auctions.winner_amount', '!=', 0)->first();

        // $fetchdata =  DB::table('bid_amounts')->join('auctions', 'auctions.id', 'bid_amounts.auction_id')->join('leads', 'leads.id', 'auctions.lead_id')->select('bid_amounts.*', 'auctions.auction_id', 'leads.unique_id', 'leads.brand', 'auctions.id as auid')->latest()->first();

        //   get lead id 

        // if ($fetchdata->auction_amount > 0 && $fetchdata->auction_amount <= 100000) {
        //     $marginamount1 = 10000;
        // }
        // if ($fetchdata->auction_amount > 100000 && $fetchdata->auction_amount <= 300000) {
        //     $marginamount1 = 25000;
        // }
        // if ($fetchdata->auction_amount > 300000 && $fetchdata->auction_amount <= 500000) {
        //     $marginamount1 = 35000;
        // }
        // if ($fetchdata->auction_amount > 500000 && $fetchdata->auction_amount <= 1000000) {
        //     $marginamount1 = 45000;
        // }
        // if ($fetchdata->auction_amount > 1000000) {
        //     $marginamount1 = 1000000;
        // }



        $raamount = $fetchdata->winner_amount;

        $bidData = [
            'ocb' => true,
            'auction_amount' => $raamount ?? '',
            'unique_id' => $fetchdata->unique_id ?? '',
            'brand' => $fetchdata->brand ?? '',
            'auction_id' => strtolower($fetchdata->auction_id) ?? '',
            'raamount' => $raamount ?? 0,
            'lead_id' => $fetchdata->id ?? ''

            // other bid data...
        ];



        return event(new LatestAuctionBid($bidData));
    }
    public function storeCustomerPriceOffer(Request $request)
    {
        $validated = $request->validate([
            'customer_offer_price' => 'required',
        ]);
        $accessToken = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJqdGkiOiJlNzIxMGNjNC0zYWUyLTQxMWUtYjY3NC1kODNmNmVhM2E2NTQiLCJ1bmlxdWVfbmFtZSI6ImFtaXQuZ3VwdGFAdW5pZmljYXJzLmNvbSIsIm5hbWVpZCI6ImFtaXQuZ3VwdGFAdW5pZmljYXJzLmNvbSIsImVtYWlsIjoiYW1pdC5ndXB0YUB1bmlmaWNhcnMuY29tIiwiYXV0aF90aW1lIjoiMDMvMjYvMjAyNCAwNzowODozOSIsImRiX25hbWUiOiJtdC1wcm9kLVRlbmFudHMiLCJ0ZW5hbnRfaWQiOiIzMDE0MjIiLCJodHRwOi8vc2NoZW1hcy5taWNyb3NvZnQuY29tL3dzLzIwMDgvMDYvaWRlbnRpdHkvY2xhaW1zL3JvbGUiOiJBRE1JTklTVFJBVE9SIiwiZXhwIjoyNTM0MDIzMDA4MDAsImlzcyI6IkNsYXJlX0FJIiwiYXVkIjoiQ2xhcmVfQUkifQ.ZVFl1LvTc3uPMqwwXP6uADjZmeufBQpMdwAqQtyV5Uk';
        $leaddata = DB::table('leads')->where('id', $request->lead_id)->first();

        $query = DB::table('leads')->where('id', $request->lead_id)->update(['customer_offer_date' => now(), 'finalpriceoffer' => $request->customer_offer_price]);


        // stored as a history
        // check if their is alread old price or not 
        $oldprice = 'NA';
        $checkoldprice = DB::table('releasedPrices')->where('lead_id', $request->lead_id)->orderby('id', 'desc')->first();

        if (!empty($checkoldprice)) {
            $oldprice = '₹ ' . $checkoldprice->finalpriceoffer;
        }


        if ($query) {
            $data = [
                "template_name" => "pricereleased",
                "broadcast_name" => "Untitled_090720241732",
                "parameters" => [
                    [
                        "name" => "name",
                        "value" => $leaddata->cli_name ?? '',
                    ],
                    [
                        "name" => "attribute_1",
                        "value" => $leaddata->brand ?? '',
                    ],
                    [
                        "name" => "total_price",
                        "value" => $oldprice ?? '',
                    ],
                    [
                        "name" => "attribute",
                        "value" => $request->customer_offer_price ?? '',
                    ],



                ]
            ];

            $data_string = json_encode($data);
            $number = $leaddata->mobile;

            $url = 'https://live-mt-server.wati.io/301422/api/v1/sendTemplateMessage?whatsappNumber=' . $number;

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
            DB::table('leads')->where('id', $request->lead_id)->update(['customer_acceptence' => 0, 'customer_acceptence_date' => '']);
            DB::table('releasedPrices')->insert(['lead_id' => $request->lead_id, 'finalpriceoffer' => $request->customer_offer_price, 'customer_offer_date' => now(), 'add_by' => getlogindetail('id'), 'created_at' => now()]);

            curl_close($ch);

            // Assuming you have a model named `LeadInfo` and you want to update the price offer
            // $leadInfo = LeadInfo::find($request->id); // Or however you identify the record
            // $leadInfo->finalpriceoffer = $request->customer_offer_price;
            // $leadInfo->save();

            // return response()->json(['message' => 'Offer submitted successfully!'], 200);
        }
    }
}
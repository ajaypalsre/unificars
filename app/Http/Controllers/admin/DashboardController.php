<?php

namespace App\Http\Controllers\admin;
// use Notification;
use App\Notifications\AssignedLead;
use Illuminate\Support\Facades\Notification;

use App\Http\Controllers\Controller;
use App\Http\Traits\DataTrait;
use App\Models\Common;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\models\Car;

class DashboardController extends Controller
{
    use DataTrait;
    // index function
    public function index()
    {

        $data['teamsroles'] = $this->getRolesCount();
        $data['retail'] = Common::getCountCondition('users', 'role', 'Retail Associate', 'branch');
        $data['cj'] = Common::getCountCondition('users', 'role', 'Car Jockey', 'branch');
        $data['users'] = Common::getCount1('users');
        $data['manager'] = Common::getCountCondition('users', 'role', 'Manager', 'branch');
        $data['DE'] = Common::getCountCondition('users', 'role', 'DE', 1);
        $data['todayleads'] = DB::table('leads')->select('id')->where('branch_id', getlogindetail('branch_id'))->whereDate('created_at', now())->count();
        $data['todayinspection'] = DB::table('book_inspections')->whereDate('inspection_date', now())
            ->distinct('lead_id')
            ->count('lead_id');

        if (in_array(getlogindetail('role'), ['Manager', 'Customer Associate', 'Customer Executive', 'Retail Associate', 'Drm'])) {
            $missedCount = 0;
            $userphone = DB::table('users')->where('id', getlogindetail('id'))->first();
            $userPhoneNumber = $userphone->phone;
            $missedcalls = DB::table('messed_calls')->whereDate('created_at', now())->get();
            if (!empty($missedcalls)) {
                foreach ($missedcalls as $listing) {
                    $decodedJson = json_decode($listing->json_data);
                    if (isset($decodedJson->missed_agent)) {
                        if ($decodedJson->missed_agent[0]->number == '91' . $userPhoneNumber) {
                            $missedCount++;
                        }
                    }
                }
            }

            $data['missedcalls'] = $missedCount;

        } else {
            $data['missedcalls'] = DB::table('messed_calls')->whereDate('created_at', now())->count();

        }


        // DB::table('leads')->select('id')->whereDate('created_at', now())
        //     ->where(function ($query) {
        //         $query->where('status', 'In Negotitation')
        //             ->orWhere('status', 'Precured')
        //             ->orWhere('status', 'inspection')
        //             ->orWhere('status', 'inspected');
        //     })->where('branch_id', getlogindetail('branch_id'))->count();



        $data['compltedinspection'] = DB::table('inspect_details')->join('leads', 'leads.id', 'inspect_details.lead_id')->where('leads.branch_id', getlogindetail('branch_id'))->whereDate('inspect_details.created_at', now())->where('inspect_details.final_submission', 1)->count();

        // $data['compltedinspection'] = DB::table('inspect_details')->whereDate('updated_at', now())->count();
        $data['pdrealseddate'] = DB::table('vahaan_details')->join('leads', 'leads.id', 'vahaan_details.lead_id')->where('leads.branch_id', getlogindetail('branch_id'))->whereDate('pdrealseddate', now())->select('id')->count();
        $data['leads'] = $this->getCount1(new Lead);
        $data['declinedLeads'] = $this->getCount1(new Lead, 'status', 'declined');
        $getinspectedCount = DB::table('inspect_details')->count();
        $inspectionCount = DB::table('leads')->where('status', 'inspection')->count();
        $data['inspectionleads'] = $getinspectedCount + $inspectionCount;
        $this->getCount1(new Lead, 'status', 'inspection');
        $data['inspectedleads'] = $getinspectedCount;
        $data['sellleads'] = DB::table('leads')->whereDate('created_at', now())->where('request_for', 'Sell')->count();
        $data['buyleads'] = DB::table('leads')->whereDate('created_at', now())->where('request_for', 'Buy')->count();
        $data['webenquiries'] = DB::table('leads')->whereDate('created_at', now())->where('source', 'Web Enquiry')->count();


        $data['notAction'] = $this->getCount1(new Lead, 'status', '');

        // Fetch monthly data
        $monthlyData = DB::table('leads')
            ->selectRaw('DATE_FORMAT(created_at, "%b") as month, COUNT(*) as count')
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->orderBy(DB::raw('MONTH(created_at)'))
            ->get();




        //  drm and accounts
        $data['alldeals'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->count();
        $data['pendingdeals'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 0)->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->count();
        $data['declinedtoken'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 3)->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->count();
        $data['confirmed'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 1)->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->count();
        $data['notified'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 2)->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->count();
        $data['remaingdeals'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 4)->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->count();
        $data['declinedreaminigaccount'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 5)->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->count();
        $data['confirmedremaining'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 6)->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->count();
        $data['client_token'] = DB::table('vehiclechallan')->where('notify', '=', '1')->count();
        $data['monthlyData'] = $monthlyData;

        //  RA and accounts
        $data['allcustomerdeals'] = DB::table('vehiclechallan')->join('users', 'vehiclechallan.token_raised_by', '=', 'users.id')->join('leads', 'leads.id', 'vehiclechallan.lead_id')->where('vehiclechallan.notify', '!=', '0')->select('vehiclechallan.*', 'leads.unique_id', 'users.name')->count();


        $data['releasedtokenrequest'] = DB::table('vehiclechallan')->join('users', 'vehiclechallan.token_raised_by', '=', 'users.id')->join('leads', 'leads.id', 'vehiclechallan.lead_id')->where('vehiclechallan.notify', '1')->select('vehiclechallan.*', 'leads.unique_id', 'users.name')->count();
        $data['releasedtoken'] = DB::table('vehiclechallan')->join('users', 'vehiclechallan.token_raised_by', '=', 'users.id')->join('leads', 'leads.id', 'vehiclechallan.lead_id')->where('vehiclechallan.notify', '2')->select('vehiclechallan.*', 'leads.unique_id', 'users.name')->count();

        $data['requestforremainingamounclients'] = DB::table('vehiclechallan')->join('users', 'vehiclechallan.token_raised_by', '=', 'users.id')->join('leads', 'leads.id', 'vehiclechallan.lead_id')->where('vehiclechallan.notify', '3')->select('vehiclechallan.*', 'leads.unique_id', 'users.name')->count();


        $data['releasedclientpayment'] = DB::table('vehiclechallan')->join('users', 'vehiclechallan.token_raised_by', '=', 'users.id')->join('leads', 'leads.id', 'vehiclechallan.lead_id')->where('vehiclechallan.notify', '4')->select('vehiclechallan.*', 'leads.unique_id', 'users.name')->count();






        return view('admin/dashboard', $data);
    }




    public function carStats(Request $request)
    {
        $query = Car::query();

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('details->regNo', 'LIKE', "%{$search}%")
                    ->orWhere('details->rc_data->regNo', 'LIKE', "%{$search}%")
                    ->orWhere('details->model', 'LIKE', "%{$search}%")
                    ->orWhere('details->rc_data->model', 'LIKE', "%{$search}%")
                    ->orWhere('details->rc_data->vehicleManufacturerName', 'LIKE', "%{$search}%")
                    ->orWhereHas('customer', function ($cq) use ($search) {
                        $cq->where('name', 'LIKE', "%{$search}%")
                            ->orWhere('phone', 'LIKE', "%{$search}%");
                    });
            });
        }

        // Date Filter
        if ($request->has('start_date') && !empty($request->start_date)) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Stats based on the (possibly filtered) query
        $total_cars = (clone $query)->count();
        $sold_cars = (clone $query)->where('is_sold', 1)->count();
        $active_cars = (clone $query)->where('status', 'approved')->where(function ($q) {
            $q->where('is_sold', 0)->orWhereNull('is_sold');
        })->count();
        $pending_cars = (clone $query)->where('status', 'pending')->where(function ($q) {
            $q->where('is_sold', 0)->orWhereNull('is_sold');
        })->count();
        $rejected_cars = (clone $query)->where('status', 'rejected')->where(function ($q) {
            $q->where('is_sold', 0)->orWhereNull('is_sold');
        })->count();

        // Independent Global Stats
        $total_leads = \App\Models\CarLead::count();
        $total_wishlists = \App\Models\Wishlist::count();

        // Customer Stats (Global)
        $recurring_customers = \App\Models\Customer::has('cars', '>', 1)->count();
        $loyal_customers = \App\Models\Customer::withCount('cars')->orderByDesc('cars_count')->take(5)->get();

        // Monthly Stats (Filtered by Created At)
        $monthlyStats = (clone $query)->selectRaw('
            MONTH(created_at) as month,
            SUM(CASE WHEN is_sold = 1 THEN 1 ELSE 0 END) as sold,
            SUM(CASE WHEN status = "approved" AND (is_sold = 0 OR is_sold IS NULL) THEN 1 ELSE 0 END) as active,
            SUM(CASE WHEN status = "pending" AND (is_sold = 0 OR is_sold IS NULL) THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status = "rejected" AND (is_sold = 0 OR is_sold IS NULL) THEN 1 ELSE 0 END) as rejected
        ')
            ->when(!$request->has('start_date') && !$request->has('end_date'), function ($q) {
                return $q->whereYear('created_at', date('Y'));
            })
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $months = [];
        $dataSold = array_fill(1, 12, 0);
        $dataActive = array_fill(1, 12, 0);
        $dataPending = array_fill(1, 12, 0);
        $dataRejected = array_fill(1, 12, 0);

        foreach ($monthlyStats as $stat) {
            $dataSold[$stat->month] = (int) $stat->sold;
            $dataActive[$stat->month] = (int) $stat->active;
            $dataPending[$stat->month] = (int) $stat->pending;
            $dataRejected[$stat->month] = (int) $stat->rejected;
        }

        $salesCounts = []; // Keeping this if needed or as dummy
        for ($i = 1; $i <= 12; $i++) {
            $months[] = date('M', mktime(0, 0, 0, $i, 1));
            // We can just use dataSold as salesCounts if we want to keep that variable compatible
            $salesCounts[] = $dataSold[$i];
        }

        // Re-index for JSON array (0-11)
        $dataSold = array_values($dataSold);
        $dataActive = array_values($dataActive);
        $dataPending = array_values($dataPending);
        $dataRejected = array_values($dataRejected);

        // Recent Cars (Filtered) with Pagination
        $recent_cars = (clone $query)->with('customer')->orderByDesc('created_at')->paginate(10);

        // Transform images for recent cars (S3 URLs)
        $recent_cars->getCollection()->transform(function ($car) {
            if ($car->images && is_array($car->images)) {
                $car->images = collect($car->images)->map(function ($img) {
                    // Check if $img is already an array/object or just a string path
                    $path = is_array($img) ? ($img['path'] ?? $img) : $img;
                    return \Illuminate\Support\Facades\Storage::disk('s3')->temporaryUrl($path, now()->addMinutes(60));
                })->toArray();
            }
            return $car;
        });

        return view('admin.car_stats', compact(
            'total_cars',
            'sold_cars',
            'total_leads',
            'total_wishlists',
            'active_cars',
            'pending_cars',
            'rejected_cars',
            'recurring_customers',
            'loyal_customers',
            'months',
            'salesCounts',
            'dataSold',
            'dataActive',
            'dataPending',
            'dataRejected',
            'recent_cars'
        ));
    }

    public static function change_password()
    {
        return view('admin/change_password');
    }
    public static function webhook(Request $request)
    {
        return view('admin.webhook');
    }


    public static function update_password(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'current_password' => 'required|min:6',
            'new_password' => 'required|min:6',
            'confirm_password' => 'required|min:6'
        ]);

        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {

            $exist = Common::getlistcommon('users', 'id', getlogindetail('id'));

            if (Hash::check($request->current_password, $exist->password)) {

                if ($request->new_password == $request->confirm_password) {

                    $savedata['password'] = Hash::make($request->new_password);
                    $id = getlogindetail('id');

                    $query = DB::table('users')->where('id', $id)->update($savedata);

                    if ($query) {
                        return response()->json(['code' => 200, 'message' => 'Password Updated Successfully']);
                    } else {
                        return response()->json(['code' => 400, 'message' => 'Something went wrong']);
                    }
                } else {
                    return response()->json(['code' => 400, 'message' => 'Password & Confirm Password must be same']);
                }
            } else {
                return response()->json(['code' => 400, 'message' => 'Current Password not matched']);
            }
        }
    }


    //     public function adminIndex()
// {
//     $cars = Car::with('customer')
//         ->orderByDesc('id')
//         ->get()
//         ->map(function ($car) {

    //             $car->images = collect($car->images ?? [])->map(function ($img) {

    //                 $img = trim(urldecode($img));

    //                 if (!str_starts_with($img, 'cars/')) {
//                     $img = 'cars/' . basename($img);
//                 }

    //                 return Storage::disk('s3')->temporaryUrl(
//                     $img,
//                     now()->addMinutes(2),
//                     [
//                         'ResponseContentDisposition' => 'inline',
//                         'Cache-Control' => 'no-store'
//                     ]
//                 );
//             });

    //             return $car;
//         });

    //     // same as API response fields
//     $success = true;
//     $count   = $cars->count();
//     $cardata    = $cars;

    //     // ✅ Send everything to Blade
//     return view('admin.dashboard', compact('success', 'count', 'cardata'));
// }

}

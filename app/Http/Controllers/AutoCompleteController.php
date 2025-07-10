<?php

namespace App\Http\Controllers;

use App\Models\AllotedChamber;
use App\Models\Assign_lead;
use App\Models\Lead;
use App\Models\UserTable;
use App\Models\User;
// AllotedChamber
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class AutoCompleteController extends Controller
{
    public function autocompleteSearch(Request $request)
    {





        $query = $request->get('query');

        if (getlogindetail('role') == 'admin' || getlogindetail('role') == 'Senior Manager' ||getlogindetail('role') == 'subadmin' ||getlogindetail('role') == 'Admin Support' || getlogindetail('role') =='Digital Maketer' ) {

            $filterResult = Lead::where('mobile', 'LIKE', '%' . $query . '%')->orWhere('unique_id', 'LIKE', '%' . $query . '%')->orWhere('cli_name', 'LIKE', '%' . $query . '%')->get();


            $dataModified = [];
            foreach ($filterResult as $data) {
                $dataModified[] = $data->mobile . ' ( ' . $data->cli_name . ') ' . ' ( ' . $data->unique_id . ') ' . ' ( TAT-' . $data->id . ')';
            }

            
        } else {


            // if role is drm

            if(getlogindetail('role')=='Drm'){
                $filterResult = DB::table('leads')->join('assign_lead_to_drm', 'assign_lead_to_drm.lead_id', 'leads.id')->where('assign_lead_to_drm.drm_id', getlogindetail('id'))

                ->where(function ($orm) use($query){
                    $orm->orwhere('leads.mobile', 'LIKE', '%' . $query . '%')
                        ->orWhere('leads.unique_id', 'LIKE', '%' . $query . '%')->orWhere('leads.cli_name', 'LIKE', '%' . $query . '%')->get();
                })->select('leads.*')->get();

                $dataModified = [];
                foreach ($filterResult as $data) {
                    // $dataModified[] = $data->mobile . ' ( ' . $data->cli_name . ') ' . ' ( ' . $data->unique_id . ') ' . ' ( TAT-' . $data->id . ')';
                    $dataModified[] =' ( ' . $data->cli_name . ') ' . ' ( ' . $data->unique_id . ') ' . ' ( TAT-' . $data->id . ')';


                }
            }else{

                $filterResult = DB::table('leads')->join('assign_leads', 'assign_leads.lead_id', 'leads.id')->where('assign_leads.user_id', getlogindetail('id'))

                ->where(function ($orm) use($query){
                    $orm->orwhere('leads.mobile', 'LIKE', '%' . $query . '%')
                        ->orWhere('leads.unique_id', 'LIKE', '%' . $query . '%')->orWhere('leads.cli_name', 'LIKE', '%' . $query . '%')->get();
                })->select('leads.*')->get();



                $dataModified = [];
                foreach ($filterResult as $data) {
                    // $dataModified[] = $data->mobile . ' ( ' . $data->cli_name . ') ' . ' ( ' . $data->unique_id . ') ' . ' ( TAT-' . $data->id . ')';
                    $dataModified[] =' ( ' . $data->cli_name . ') ' . ' ( ' . $data->unique_id . ') ' . ' ( TAT-' . $data->id . ')';


                }


            }
                
                // ->where('leads.mobile', 'LIKE', '%' . $query . '%')->orWhere('leads.unique_id', 'LIKE', '%' . $query . '%')->orWhere('leads.cli_name', 'LIKE', '%' . $query . '%')->get();
        }

        return response()->json($dataModified);
    }
}

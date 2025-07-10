<?php

namespace App\Http\Controllers;

use App\Models\AllotedChamber;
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
        $filterResult = User::where('first_name', 'LIKE', '%' . $query . '%')->pluck('first_name');
        return response()->json($filterResult);
    }
    public function chamber(Request $request)
    {
        $query = $request->get('query');
        $filterResult = DB::table('chamber')->where('name', 'LIKE', '%' . $query . '%')->pluck('name');
        return response()->json($filterResult);
    }
    public function doctors(Request $request){
        $filterResult =  AllotedChamber::with('Doctors')->where('chamberId', $request->get('id'))->where('first_name', 'LIKE', '%' . $request->get('query') . '%')->get();
        return response()->json($filterResult);


    }
}

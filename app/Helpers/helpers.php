<?php

use App\Models\Dashboard;
use App\Models\User;

use Illuminate\Support\Facades\DB;
// get login details
if (!function_exists('getlogindetail')) {
    function getlogindetail($string)
    {
        $sess = session('session_admin');

        // if($string == 'role') {
        //     return "Manager";
        // }

        // if($string == 'id') {
        //     return "2";
        // }

        return $sess[$string] ?? '';
    }
}
if(!function_exists('getmissedcalls')){
    function getmissedcalls(){
        if(in_array(getlogindetail('role'),['Manager','Customer Associate','Customer Executive' ,'Retail Associate','Drm','Accounts','Legal Check'])){
            $missedCount =0;
            $userphone =  DB::table('users')->where('id',getlogindetail('id'))->first();
            $userPhoneNumber  =  $userphone->phone;
            $missedcalls= DB::table('messed_calls')->whereDate('created_at',now())->get();
            if(!empty($missedcalls)){
                foreach($missedcalls as $listing){
                    $decodedJson = json_decode($listing->json_data);
                    if(isset($decodedJson->missed_agent)){
                    if($decodedJson->missed_agent[0]->number =='91'.$userPhoneNumber){
                        $missedCount++;
                    }
                }
                }
            }

           return $missedCount;

    }else{
        return   DB::table('messed_calls')->whereDate('created_at',now())->count();

    }
    }
}
if (!function_exists('drmaccess')) {
    function drmaccess()
    {
        $loginUserId = getlogindetail('id');

        
        $conditions = [
            ['tokenconfirmation.raisedby', $loginUserId]
        ];

        $data['alldeals'] = countDeals($conditions);
        $data['pendingdeals'] = countDeals(array_merge($conditions, [['confirm_by', 0]]));
        $data['declinedtokendeals'] = countDeals(array_merge($conditions, [['confirm_by', 3]]));
        $data['confirmeddeals'] = countDeals(array_merge($conditions, [['confirm_by', 1]]));
        $data['notifieddeals'] = countDeals(array_merge($conditions, [['confirm_by', 2]]));
        $data['remainingamountdeals'] = countDeals(array_merge($conditions, [['confirm_by', 4]]));
        $data['declinedremainingamountdeals'] = countDeals(array_merge($conditions, [['confirm_by', 5]]));
        $data['confirmedremainingamountdeals'] = countDeals(array_merge($conditions, [['confirm_by', 6]]));

        return $data;
    }

    function countDeals($conditions)
    {
        return DB::table('tokenconfirmation')
        ->join('leads', 'leads.id', 'tokenconfirmation.lead_id')
        ->join('users', 'users.id', 'tokenconfirmation.raisedby')
        ->where($conditions)
        ->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')
        ->orderBy('tokenconfirmation.id', 'desc')
        ->count();
        
    }
    function countDeals3($status)
    {
        if ($status == 'all') {
            $data['name'] = 'Payments Records';
            return DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->count();
        }
        if ($status == 'pending') {
            $data['name'] = 'Pending Token confirmation Request';
            return DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 0)->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->count();
        }
        if ($status == 'declinedtoken') {
            $data['name'] = 'Declined Token confirmation Request';
            return DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 3)->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->count();
        }
        if ($status == 'confirmed') {
            $data['name'] = 'Confirmed Tokens';
            return DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 1)->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->count();
        }
        if ($status == 'notified') {
            $data['name'] = 'Notified Drm for remaining amount!';
            return DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 2)->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->count();
        }
        if ($status == 'remaining-amount') {
            $data['name'] = 'Confirmed Token confirmation Request';
            return DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 4)->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->count();
        }
        if ($status == 'declinedremaining-amount') {
            $data['name'] = 'Confirmed Token confirmation Request';
            return DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 5)->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->count();
        }
        if ($status == 'confirmedremaining-amount') {
            $data['name'] = 'Confirmed Token confirmation Request';
            return DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 6)->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->count();
        }
        
    }
    function countDeals4($status)
    {
        if ($status == 'all') {
            return DB::table('vehiclechallan')->join('users', 'vehiclechallan.token_raised_by', '=', 'users.id')->join('leads','leads.id','vehiclechallan.lead_id')->where('vehiclechallan.notify', '!=', '0')->select('vehiclechallan.*','leads.unique_id','users.name')->count();
        }
        if ($status == 'clienttoken') {
            return DB::table('vehiclechallan')->join('users', 'vehiclechallan.token_raised_by', '=', 'users.id')->join('leads','leads.id','vehiclechallan.lead_id')->where('vehiclechallan.notify', '=', '1')->select('vehiclechallan.*','leads.unique_id','users.name')->count();
        }
        if ($status == 'released') {
            return DB::table('vehiclechallan')->join('users', 'vehiclechallan.token_raised_by', '=', 'users.id')->join('leads','leads.id','vehiclechallan.lead_id')->where('vehiclechallan.notify', '=', '2')->select('vehiclechallan.*','leads.unique_id','users.name')->count();
        }

        if ($status == 'pendingreleased') {
            return DB::table('vehiclechallan')->join('users', 'vehiclechallan.token_raised_by', '=', 'users.id')->join('leads','leads.id','vehiclechallan.lead_id')->where('vehiclechallan.notify', '=', '3')->select('vehiclechallan.*','leads.unique_id','users.name')->count();
        }
        if ($status == 'remainingrelased') {
            return DB::table('vehiclechallan')->join('users', 'vehiclechallan.token_raised_by', '=', 'users.id')->join('leads','leads.id','vehiclechallan.lead_id')->where('vehiclechallan.notify', '=', '4')->select('vehiclechallan.*','leads.unique_id','users.name')->count();
        }
    }
}



if (!function_exists('accountsdrmaccess')) {
    function accountsdrmaccess()
    {
      
        
        $data['alldeals'] = countDeals2([]);
        $data['pendingdeals'] = countDeals2(array_merge( [['confirm_by', 0]]));
        $data['declinedtokendeals'] = countDeals2(array_merge( [['confirm_by', 3]]));
        $data['confirmeddeals'] = countDeals2(array_merge( [['confirm_by', 1]]));
        $data['notifieddeals'] = countDeals2(array_merge( [['confirm_by', 2]]));
        $data['remainingamountdeals'] = countDeals2(array_merge( [['confirm_by', 4]]));
        $data['declinedremainingamountdeals'] = countDeals2(array_merge( [['confirm_by', 5]]));
        $data['confirmedremainingamountdeals'] = countDeals2(array_merge( [['confirm_by', 6]]));

        return $data;
    }


    function countDeals2($conditions)
    {
        
        return DB::table('tokenconfirmation')
            ->join('leads', 'leads.id', 'tokenconfirmation.lead_id')
            ->join('users', 'users.id', 'tokenconfirmation.raisedby')
            ->where($conditions)
            ->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')
            ->orderBy('tokenconfirmation.id', 'desc')
            ->count();
    }
}
if (!function_exists('get_remote_macaddr')) {

    function get_remote_macaddr()
    {
        if($_SERVER['REMOTE_ADDR'] == '205.254.167.113'){

        }else{
            // dd('404 page not found!');
        }
    }
}
if (!function_exists('getall')) {
    function getcustomdetails($table)
    {
        Dashboard::getall($table);
    }
}

// get team id
if (!function_exists('getteamId')) {
    function getteamId($userid)
    {
        return  DB::table('users')->where('id', $userid)->first(['team_id', 'id']);
    }
}


// get vendor details
if (!function_exists('getvendordetail')) {
    function getvendordetail($string)
    {
        $result = Dashboard::getvendordetail($string, getlogindetail('id'));
        return $result->$string ?? '';
    }
}
if (!function_exists('maskingNumber')) {

    function maskingNumber($num)
    {
        if ($num != '') {
            if (strlen($num > 0)) {
                return    substr($num, 0, 2) // Get the first two digits
                    . str_repeat('*', (strlen($num) - 1)) // Apply enough asterisks to cover the middle numbers
                    . substr($num, -2); // Get the last two digits

            }
        } else {
            return 'No Number added yet';
        }
    }
}


if (!function_exists('getwebdetail')) {
    function  getwebdetail($string)
    {
        $result = Dashboard::getwebdetail($string);

        return $result->$string ?? '';
    }
}



if (!function_exists('sendmsg')) {
    function sendmsg($code, $msg)
    {
        return response()->json(['message' => $msg, 'code' => $code,], '200', ['Content-Type' => 'application/json;'], JSON_UNESCAPED_UNICODE);
    }
}



if (!function_exists('getUserSession')) {
    function getUserSession($string)
    {
        $sess = session('userSession');
        return $sess[$string] ?? '';
    }
}
if (!function_exists('selectedOption')) {
    function selectedOption($string, $option)
    {
        return ($string == $option) ? 'selected' : '';
    }
}

if (!function_exists('getuserinfo')) {
    function getuserinfo($string)
    {
        if (getUserSession($string) != '') {
            $email = getUserSession($string);
            $id =  User::where('email', $email)->get();
            return $id[0]['id'];
        } else {
            return  '';
        }
    }
}


if (!function_exists('comman')) {
    function  comman($table, $product_id)
    {
        return   DB::table($table)->where('process_id', $product_id)->get();
    }
}

if (!function_exists('getFeilds')) {
    function  getFeilds($table, $column, $value)
    {
        return   DB::table($table)->where($column, $value)->get();
    }
}

if (!function_exists('particularCount')) {
    function  particularCount($table, $where, $id)
    {
        return   DB::table($table)->where($where, $id)->count();
    }
}

function getUserIP()
{
    // Get real visitor IP behind CloudFlare network
    if (isset($_SERVER["HTTP_CF_CONNECTING_IP"])) {
        $_SERVER['REMOTE_ADDR'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
        $_SERVER['HTTP_CLIENT_IP'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
    }
    $client  = @$_SERVER['HTTP_CLIENT_IP'];
    $forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
    $remote  = $_SERVER['REMOTE_ADDR'];

    if (filter_var($client, FILTER_VALIDATE_IP)) {
        $ip = $client;
    } elseif (filter_var($forward, FILTER_VALIDATE_IP)) {
        $ip = $forward;
    } else {
        $ip = $remote;
    }

    return $ip;
}


if (!function_exists('ip')) {
    function ip()
    {





        //  return      file_get_contents('https://ipinfo.io/?token=c7268b550e91a5');


        // $ip = file_get_contents('https://api.ipify.org');


        // return $ip;
        // if($ip =='164.52.201.103'){




        // }else{
        //     dd('Crm has been  removed!');
        // }



    }
}
if (!function_exists('fmvamount')) {
    function fmvamount($tpamount, $percenrtage)
    {
        $total = $tpamount + ($tpamount * $percenrtage) / 100;
        return $total;
    }
}


function getMAcAddressExec()
{
    return substr(exec('getmac'), 0, 17);
}


function getMAcAddressShellExec()
{
    return substr(shell_exec('getmac'), 159, 20);
}
if (!function_exists('StrinImplode')) {
    function StrinImplode($str)
    {
        $arrs = explode(', ', $str);
        return $arrs;
    }
}

if (!function_exists('getimagesonedit')) {
    function getimagesonedit($inspectedid, $imagetitle)
    {
        $imagedata = DB::table('inspected_images')->where('inspect_detail_id', $inspectedid)->where('title', $imagetitle)->get();
        $output = '';

        if (!empty($imagedata)) {
            foreach ($imagedata as $showinspectedimage) {
                $imagePath = $showinspectedimage->image;

                // Check the URL condition
                if (strpos($imagePath, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {
                    $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $imagePath);
                } else {
                    $url = asset('uploads/inpectedImages/' . $imagePath);
                }

                $output .= '<img src="';
                $output .= $url;
                $output .= '" width=100 height=100><a class="btn btn-danger btn-sm" data-bs-target="#deletepopup" data-bs-toggle="modal"';
                $output .= ' onclick="deletepopup(' . $showinspectedimage->id . ', \'inspected_images\', \'delete\')"><i class="ri-delete-bin-5-line"></i></a></br>';
            }
            return $output;
        } else {
            return $output;
        }
    }
}


function dateDiffInDays($date1, $date2)
{ {
        // Calculating the difference in timestamps
        $diff = strtotime($date2) - strtotime($date1);

        // 1 day = 24 hours
        // 24 * 60 * 60 = 86400 seconds
        return abs(round($diff / 86400));
    }
}

if (!function_exists('IND_money_format')) {

    function IND_money_format($number)
    {
        $decimal = (string)($number - floor($number));
        $money = floor($number);
        $length = strlen($money);
        $delimiter = '';
        $money = strrev($money);

        for ($i = 0; $i < $length; $i++) {
            if (($i == 3 || ($i > 3 && ($i - 1) % 2 == 0)) && $i != $length) {
                $delimiter .= ',';
            }
            $delimiter .= $money[$i];
        }

        $result = strrev($delimiter);
        $decimal = preg_replace("/0\./i", ".", $decimal);
        $decimal = substr($decimal, 0, 3);

        if ($decimal != '0') {
            $result = $result . $decimal;
        }

        return $result;
    }


}

<?php

namespace App\Http\Traits;

use App\Models\InspectDetail;
use App\Models\InspectedImage;
use Illuminate\Support\Facades\DB;
use App\Models\Website;
use Intervention\Image\ImageManager;

trait DataTrait
{

    public static function getData($model, $relation = '')
    {
        return ($relation === '') ?  $model::orderby('id','desc')->get() : $model::with($relation)->orderby('id','desc')->get();
    }
    public static function getConditionalData($model, $where, $value, $where1 = '', $value1 = '')
    {

        return ($where1 != '') ? $model::where($where, $value)->where($where1, $value1)->get() : $model::where($where, $value)->get();
    }

    public  static function callprocedeure($procedurename)
    {
        return  DB::select('CALL  ' . $procedurename . '()');
    }


    public static function getDistinctData($team_id)
    {
        return $users = DB::table('users')
            ->selectRaw('count(*) as rolescount, role')
            ->where('team_id',  $team_id)
            ->groupBy('role')
            ->get();
    }
    public static function getRolesCount()
    {
        return $users = DB::table('users')
            ->selectRaw('count(*) as rolescount, role')
            ->where('role', '!=', 'admin')
            ->where('is_active', 1)
            ->where('branch_id', getlogindetail('branch_id'))
            ->groupBy('role')
            ->get();
    }

    public function dataInsert($model, $insertedarray)
    {
        return  $model::insert($insertedarray);
    }
    public function leadsAssigned($model, $status, $qc = '')
    {
        $compare = ($qc == '') ? 'assigned_user' : $qc;
        return $model::with(['lead' => function ($q) use ($status) {
            return $q->where('status', $status);
        }])->where($compare, getlogindetail('id'))->orderby('id', 'desc')->get();
    }
    public function leadsAssigned1($model, $status, $qc = '')
    {
        $compare = ($qc == '') ? 'assigned_user' : $qc;
        return $model::with('lead')->where('status', $status)->where($compare, getlogindetail('id'))->orderby('id', 'desc')->get();
    }

    public function getCount($model, $where = '', $value = '')
    {
        return ($where === '') ? $model::count() : $model::where($where, $value)->get(['id'])->count();
    }
    public function getCount1($model, $where = '', $value = '')
    {
        return ($where === '') ? $model->where('branch_id',  getlogindetail('branch_id'))->count() : $model::where($where, $value)->where('branch_id',  getlogindetail('branch_id'))->get(['id'])->count();
    }

    public function inspectionchecked($login_id, $status, $assigned_table, $assigned_column)
    {

        return DB::table('leads as l')
            ->join('lead_assign_to_qcs as aucjs', 'aucjs.lead_id', '=', 'l.id')
            ->join("$assigned_table as fa", 'fa.lead_id', '=', 'l.id')
            ->join('users as u', 'aucjs.qc_id', '=', 'u.id')
            ->where("fa.$assigned_column", '=', $login_id)
            ->where('l.status', '=', $status)
            ->where('l.branch_id', getlogindetail('branch_id'))

            ->orderBy('l.id', 'desc')
            ->select('l.*', 'u.name')
            ->get();
    }
    public function inspectionchecked21($login_id, $assigned_table, $assigned_column)
    {

        return DB::table('leads as l')
            ->join('assign_lead_to_c_j_s as aucjs', 'aucjs.lead_id', '=', 'l.id')
            ->join("$assigned_table as fa", 'fa.lead_id', '=', 'l.id')
            ->join('users as u', 'aucjs.cj_id', '=', 'u.id')
            ->where("fa.$assigned_column", '=', $login_id)
            ->where('l.status', '=', 'Inventory')
            ->where('l.branch_id', getlogindetail('branch_id'))

            ->orwhere('l.status', '=', 'Auction')
            ->orwhere('l.status', '=', 'inspected')
            ->orderBy('l.id', 'desc')
            ->select('l.*', 'u.name')
            ->get();
    }
    public function pdreport()
    {
        return DB::table('leads as l')
            ->join('vahaan_details as vd', 'vd.lead_id', '=', 'l.id')
            ->where("vd.pd_id", getlogindetail('id'))
            ->orderBy('l.id', 'desc')
            ->select('l.*', 'vd.repair_amount', 'vd.pd_rfc', 'vd.pd_tcp', 'vd.pd_assign_date', 'vd.lead_id')
            ->distinct()->get();
    }
    public function inspectionchecked1($login_id, $status, $assigned_table, $assigned_column)
    {

        return DB::table('leads as l')
            ->join('assign_lead_to_c_j_s as aucjs', 'aucjs.lead_id', '=', 'l.id')
            ->join("$assigned_table as fa", 'fa.lead_id', '=', 'l.id')
            ->join('users as u', 'aucjs.cj_id', '=', 'u.id')
            ->where("fa.$assigned_column", '=', $login_id)
            ->where('fa.status', '=', $status)
            ->where('l.branch_id', getlogindetail('branch_id'))

            ->orderBy('l.id', 'desc')
            ->select('l.*', 'u.name')
            ->get();
    }


    public function inspectionchecked2($status)
    {

        return DB::table('leads as l')
            ->join('assign_lead_to_c_j_s as aucjs', 'aucjs.lead_id', '=', 'l.id')
            ->join('users as u', 'aucjs.cj_id', '=', 'u.id')
            ->where('l.status', '=', $status)
            ->where('l.branch_id', getlogindetail('branch_id'))

            ->orderBy('l.id', 'desc')
            ->select('l.*', 'u.name')
            ->paginate(30);
    }

    public function inspectionchecked2222($status)
    {

        return DB::table('leads as l')
            ->where('l.status', '=', $status)
            ->where('l.branch_id', getlogindetail('branch_id'))

            ->orderBy('l.id', 'desc')
            ->select('l.*')
            ->get();
    }
    public function inspectionchecked22221($status, $status1)
    {

        return DB::table('leads as l')
            ->where('l.status', '=', $status)
            ->orwhere('l.status', '=', $status1)
            ->where('l.branch_id', getlogindetail('branch_id'))

            ->orderBy('l.id', 'desc')
            ->select('l.*')
            ->get();
    }
    public function inspectionchecked222212($status)
    {

        return DB::table('leads as l')
            ->where('l.status', '=', $status)
            ->orderBy('l.id', 'desc')
            ->where('l.branch_id', getlogindetail('branch_id'))

            ->select('l.*')
            ->get();
    }
    public function inspectionchecked5()
    {
        $subquery = DB::table('inspect_details')
        ->select('lead_id', DB::raw('MAX(created_at) as latest_created_at'))
        ->groupBy('lead_id');
    
    return DB::table('leads as l')
        ->join('assign_lead_to_c_j_s as aucjs', 'aucjs.lead_id', '=', 'l.id')
        ->join('users as u', 'aucjs.cj_id', '=', 'u.id')
        ->joinSub($subquery, 'sub', function ($join) {
            $join->on('sub.lead_id', '=', 'l.id');
        })
        ->whereIn('l.status', ['inventory', 'Auction', 'In Negotitation', 'inspected', 'Precured', 'sold'])
        ->where('l.branch_id', getlogindetail('branch_id'))
        ->orderByDesc('sub.latest_created_at') // Order by latest inspection
        ->select('l.*', 'u.name')
        ->paginate(25);
    }
    public function inspectioncheckedcancelled()
    {

        $subquery = DB::table('inspect_details')
        ->select('lead_id', DB::raw('MAX(created_at) as latest_created_at'))
        ->groupBy('lead_id');
    
        $subquery = DB::table('inspect_details')
        ->select(
            'lead_id',
            'created_at',
            DB::raw('ROW_NUMBER() OVER(PARTITION BY lead_id ORDER BY created_at DESC) as row_num')
        );
    
    return DB::table('leads as l')
        ->join('assign_lead_to_c_j_s as aucjs', 'aucjs.lead_id', '=', 'l.id')
        ->join('users as u', 'aucjs.cj_id', '=', 'u.id')
        ->joinSub($subquery, 'dd', function ($join) {
            $join->on('dd.lead_id', '=', 'l.id');
        })
        ->whereIn('l.status', ['cancel' ])
        ->where('l.branch_id', getlogindetail('branch_id'))
        ->where('dd.row_num', 1)
        ->orderBy('dd.created_at', 'desc')
        ->select('l.*', 'u.name')
        ->paginate(25); 
    }
    public function inspectioncheckqced5()
    {

        return DB::table('leads as l')
            ->join('assign_lead_to_c_j_s as aucjs', 'aucjs.lead_id', '=', 'l.id')
            ->join('users as u', 'aucjs.cj_id', '=', 'u.id')
            ->join('inspect_details as dd', 'dd.lead_id', '=', 'l.id')
            ->where(function ($query) {
                return $query->orwhere('l.status', '=', 'inventory')
                    ->orwhere('l.status', '=', 'Auction')
                    ->orwhere('l.status', '=', 'In Negotitation')
                    ->orwhere('l.status', '=', 'inspected')
                    ->orwhere('l.status', '=', 'Precured')
                    ->orwhere('l.status', '=', 'sold')->get();
            })

            ->where('dd.final_submission', 1)
            ->orderBy('dd.created_at', 'desc')
            ->select('l.*', 'u.name')
            ->paginate(25);
    }

    public function inspectionchecked52222($raid)
    {

        return DB::table('leads as l')
            ->join('assign_lead_to_c_j_s as aucjs', 'aucjs.lead_id', '=', 'l.id')
            ->join('users as u', 'aucjs.cj_id', '=', 'u.id')
            ->join('inspect_details as dd', 'dd.lead_id', '=', 'l.id')
            ->where('l.branch_id', getlogindetail('branch_id'))
            ->where('dd.raid', $raid)
            ->orderBy('dd.created_at', 'desc')
            ->select('l.*', 'u.name')
            ->get();
    }


    public function inspectionchecked500($date)
    {
        return   DB::table('leads as l')
            ->join('assign_lead_to_c_j_s as aucjs', 'aucjs.lead_id', '=', 'l.id')
            ->join('users as u', 'aucjs.cj_id', '=', 'u.id')
            ->join('inspect_details as d', 'l.id', '=', 'd.lead_id')
            ->whereDate('d.created_at', $date)
            ->where('l.branch_id', getlogindetail('branch_id'))

            ->where('d.final_submission', 1)
            // ->orwhere('l.status', '=', 'Auction')
            // ->orwhere('l.status', '=', 'In Negotitation')
            // ->orwhere('l.status', '=', 'inspected')
            // ->orwhere('l.status', '=', 'Precured')
            ->orderBy('l.id', 'desc')
            ->select('l.*', 'u.name')
            ->paginate(40);
    }

    public function inspectionchecked5001($date)
    {
        return   DB::table('leads as l')
            ->join('assign_lead_to_c_j_s as aucjs', 'aucjs.lead_id', '=', 'l.id')
            ->join('users as u', 'aucjs.cj_id', '=', 'u.id')
            ->join('inspect_details as d', 'l.id', '=', 'd.lead_id')

            ->where('l.branch_id', getlogindetail('branch_id'))
            ->where('d.final_submission', 1)

            ->whereMonth('d.created_at', $date)
            ->whereYear('d.created_at', date('Y'))

            // ->where('l.status', '=', 'inventory')
            // ->orwhere('l.status', '=', 'Auction')
            // ->orwhere('l.status', '=', 'In Negotitation')
            // ->orwhere('l.status', '=', 'inspected')
            // ->orwhere('l.status', '=', 'Precured')
            ->orderBy('l.id', 'desc')
            ->select('l.*', 'u.name')
            ->paginate(40);

    }





    // Compress image
    public  function compressImage($source, $destination, $quality)
    {

        $info = getimagesize($source);

        if ($info['mime'] == 'image/jpeg')
            $image = imagecreatefromjpeg($source);


        elseif ($info['mime'] == 'image/gif')
            $image = imagecreatefromgif($source);

        elseif ($info['mime'] == 'image/png')
            $image = imagecreatefrompng($source);

        imagejpeg($image, $destination, $quality);
    }

    public function imageUpload($queryid, $titlname, $imagename, $forth = '')
    {
        if (!empty($_FILES[$imagename])) {
            if ($forth == '') {
                $full_destination_path = public_path() . '/uploads/inpectedImages/';
            } else {
                $full_destination_path = public_path() . '/uploads/website/';
            }

            $image = [];
            $myFile = $_FILES[$imagename];
            $rand = rand(1000, 9999);
            $fileCount = count($myFile["name"]);




            if ($fileCount > 0) {
                for ($j = 0; $j < $fileCount; $j++) {

                    if (!empty($_FILES[$imagename]['name'][$j])) {




                        $file = $rand . $_FILES[$imagename]['name'][$j];
                        $image = basename($file);
                        $file_extension = pathinfo($full_destination_path . $file, PATHINFO_EXTENSION);
                        $file_extension = strtolower($file_extension);


                        // image extension
                        $condition = pathinfo($_FILES[$imagename]['name'][$j], PATHINFO_EXTENSION);
                        if ($condition != 'mp4') {
                             $this->compressImageAlternative($_FILES[$imagename]['tmp_name'][$j], $full_destination_path . $file, 1024); // Adjust the size as per your requirement (1024 KB in this example)

                            // $this->compressImage($_FILES[$imagename]['tmp_name'][$j], $full_destination_path . $file, 50);
                        } else {
                            move_uploaded_file($_FILES[$imagename]['tmp_name'][$j], $full_destination_path . $file);
                        }

                        // Compress Image


                        if ($forth == '') {
                            InspectedImage::insert(['inspect_detail_id' => $queryid, 'title' => $titlname, 'image' => $image]);
                        } else {
                            Website::insert(['lead_id' => $queryid, 'title' => $titlname, 'image' => $image, 'created_at' => now()]);
                        }
                    }
                }
            }
        }
    }




    public function Allexplods($requestdata, $removed_arr, $lead_id)
    {
        if (!empty($requestdata)) {
            foreach ($requestdata as $key => $vallue) {
                if (!in_array($key, $removed_arr)) {
                    if (is_array($vallue)) {
                        $data[$key] = implode(", ", $vallue);
                    } else {
                        $data[$key] = $vallue;
                    }
                }
            }
            $query = InspectDetail::where('lead_id', $lead_id)->first();
            if (!empty($query)) {
                $resp = InspectDetail::where('lead_id', $lead_id)->update($data);
                return $query->id;
            } else {
                $data['created_at'] = now();
                $resp = InspectDetail::insert($data);
                $last =  InspectDetail::latest()->first();
                return  $last->id;
            }
            return $query->id;
        }
    }


    public function getEmployeesList(){
       return  DB::table('users')->whereIn('role',['Customer Executive','Car Jockey'])->select('name','role','id')->where('is_active',1)->orderby('id','desc')->get();
    }

    public function getStatus(){
        return DB::table('leads')->where('status','!=','')->distinct()->select('status')->get();
    }
    public function compressImageAlternative($source, $destination, $maxSizeKB)
    {
        $info = getimagesize($source);
        $imageType = $info[2];
    
        // Create image resource based on the image type
        switch ($imageType) {
            case IMAGETYPE_JPEG:
                $image = imagecreatefromjpeg($source);
                break;
            case IMAGETYPE_PNG:
                $image = imagecreatefrompng($source);
                break;
            case IMAGETYPE_GIF:
                $image = imagecreatefromgif($source);
                break;
            case IMAGETYPE_BMP:
                // Handle BMP images accordingly  
                break;
            default:
                // Unsupported image type, handle accordingly
                return;
        }
    
        $compression_quality = 90; // Initial quality
        $maxQuality = 10; // Minimum acceptable quality
    
        // Get the initial file size
        $initialSizeKB = strlen(file_get_contents($source)) / 1024;

        // Compress the image until it meets the size requirement or the quality drops below the minimum acceptable level
        while ($compression_quality > $maxQuality) {
            ob_start();
    
            switch ($imageType) {
                case IMAGETYPE_JPEG:
                    if (!imagejpeg($image, $destination, $compression_quality)) {
                        // Handle errors during saving
                        echo  "Error saving JPEG image.";
                    }
                    break;
                case IMAGETYPE_PNG:
                    if (!imagepng($image, $destination, round(9 * $compression_quality / 100))) {
                        // Handle errors during saving
                        echo  "Error saving PNG image.";
                    }
                    break;
                case IMAGETYPE_GIF:
                    if (!imagegif($image, $destination)) {
                        // Handle errors during saving
                        echo   "Error saving GIF image.";
                    }
                    break;
                case IMAGETYPE_BMP:
                    // Handle BMP images accordingly
                    break;
            }
    
            $data = ob_get_contents();
            ob_end_clean();
    
            // Recalculate the current file size
            $initialSizeKB = strlen($data) / 1024;
    
            $compression_quality -= 10; // Adjust the reduction rate as needed
        }
    }
    
}

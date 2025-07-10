<?php

namespace App\Http\Traits;

use App\Models\InspectDetail;
use App\Models\InspectedImage;
use Illuminate\Support\Facades\DB;

trait DataTrait
{

    public static function getData($model, $relation = '')
    {
        return ($relation === '') ?  $model::all() : $model::with($relation)->get();
    }
    public static function getConditionalData($model, $where, $value, $where1 = '', $value1 = '')
    {

        return ($where1 != '') ? $model::where($where, $value)->where($where1, $value1)->get() : $model::where($where, $value)->get();
    }

    public  static function callprocedeure($procedurename){
        return  DB::select('CALL  '.$procedurename.'()');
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

    public function inspectionchecked($login_id, $status, $assigned_table, $assigned_column)
    {

        return DB::table('leads as l')
            ->join('lead_assign_to_qcs as aucjs', 'aucjs.lead_id', '=', 'l.id')
            ->join("$assigned_table as fa", 'fa.lead_id', '=', 'l.id')
            ->join('users as u', 'aucjs.qc_id', '=', 'u.id')
            ->where("fa.$assigned_column", '=', $login_id)
            ->where('l.status', '=', $status)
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
            ->orderBy('l.id', 'desc')
            ->select('l.*', 'u.name')
            ->get();
    }

    public function inspectionchecked2222($status)
    {

        return DB::table('leads as l')
            ->where('l.status', '=', $status)
            ->orderBy('l.id', 'desc')
            ->select('l.*')
            ->get();
    }
    public function inspectionchecked5()
    {

        return DB::table('leads as l')
            ->join('assign_lead_to_c_j_s as aucjs', 'aucjs.lead_id', '=', 'l.id')
            ->join('users as u', 'aucjs.cj_id', '=', 'u.id')
            ->where('l.status', '=', 'inventory')
            ->orwhere('l.status', '=', 'Auction')
            ->orwhere('l.status', '=', 'inspected')
            ->orderBy('l.id', 'desc')
            ->select('l.*', 'u.name')
            ->get();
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

    public function imageUpload($queryid, $titlname, $imagename)
    {
        if (!empty($_FILES[$imagename])) {
            $full_destination_path = public_path() . '/uploads/inpectedImages/';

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
                        $condition = pathinfo($_FILES[$imagename]['name'][$j],PATHINFO_EXTENSION);
                        if($condition !='mp4'){
                        $this->compressImage($_FILES[$imagename]['tmp_name'][$j], $full_destination_path . $file, 50);
                            
                        }else{
                            move_uploaded_file($_FILES[$imagename]['tmp_name'][$j], $full_destination_path . $file);

                        }
                
                        // Compress Image




                        InspectedImage::insert(['inspect_detail_id' => $queryid, 'title' => $titlname, 'image' => $image]);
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
            } else {
                $data['created_at'] = now();
                $resp = InspectDetail::insert($data);
            }
            return $query->id;
        }
    }
}

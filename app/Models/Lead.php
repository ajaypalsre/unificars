<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;


class Lead extends Model
{
    use HasFactory;

    public function Assign()
    {
        return $this->hasMany(Assign_lead::class, 'lead_id', 'id');
    }

    // ===========================


    public function inspectDetail()
    {
        return $this->hasOne(InspectDetail::class, 'lead_id', 'id');
    }


    // ===========================
    public function Further()
    {
        return $this->hasMany(FurtherAssigned::class, 'lead_id', 'id');
    }
    public function CJ()
    {
        return $this->hasMany(AssignLeadToCJ::class, 'lead_id', 'id');
    }
    public function QC()
    {
        return $this->hasMany(LeadAssignToQc::class, 'lead_id', 'id');
    }
    public function Furtherss()
    {
        return $this->hasMany(FurtherAssigned::class, 'lead_id', 'id');
    }
    public  function Auction()
    {
        return $this->hasMany(Auction::class, 'lead_id');
    }
    public  function Vahan()
    {
        return $this->hasMany(vahanVerify::class, 'lead_id');
    }
    public  function User()
    {
        return $this->belongsTo(User::class);
    }
    public function Assigntob2b()
    {
        return $this->belongsTo(AssignToB2B::class);
    }
    public function auctions()
    {
        return $this->hasMany(Auction::class, 'lead_id');
    }

    public static function getExport($conditon)
    {

        if (getlogindetail('role') == 'Senior Retail Associate') {
            if ($conditon == 'all') {

                $res = DB::table('sra_assigns')
                    ->join('leads', 'leads.id', '=', 'sra_assigns.lead_id')
                    ->select(
                        'leads.unique_id',
                        'leads.cli_name',
                        'leads.request_for',
                        'leads.lead_date',
                        'leads.status',
                        DB::raw('(select remark from lead_statuses where lead_id  =   leads.id   order by id desc limit 1) as remark'),


                    )->where('sra_assigns.assigned_user', getlogindetail('id'))
                    ->orderby('leads.id', 'desc')->get();




                return $res;
            }
            if ($conditon == 'today') {
                $res = DB::table('sra_assigns')->join('leads', 'leads.id', '=', 'sra_assigns.lead_id')

                    ->select(
                        'leads.unique_id',
                        'leads.cli_name',
                        'leads.request_for',
                        'leads.lead_date',
                        'leads.status',
                        DB::raw('(select remark from lead_statuses where lead_id  =   leads.id   order by id desc limit 1) as remark'),



                    )->whereDate('sra_assigns.created_at', date('Y-m-d'))->where('sra_assigns.assigned_user', getlogindetail('id'))->orderby('leads.id', 'desc')->get();
                return $res;
            }
            if ($conditon == 'yesterday') {
                $yesterday = date("Y-m-d", strtotime('-1 days'));

                $res = DB::table('sra_assigns')->join('leads', 'leads.id', '=', 'sra_assigns.lead_id')

                    ->select(
                        'leads.unique_id',
                        'leads.cli_name',
                        'leads.request_for',
                        'leads.lead_date',
                        'leads.status',
                        DB::raw('(select remark from lead_statuses where lead_id  =   leads.id   order by id desc limit 1) as remark'),



                    )->whereDate('sra_assigns.created_at', $yesterday)->where('sra_assigns.assigned_user', getlogindetail('id'))->orderby('leads.id', 'desc')->get();
                return $res;
            }
            if ($conditon == 'month') {
                $res = DB::table('sra_assigns')->join('leads', 'leads.id', '=', 'sra_assigns.lead_id')->select(
                    'leads.unique_id',
                    'leads.cli_name',
                    'leads.request_for',
                    'leads.lead_date',
                    'leads.status',

                    DB::raw('(select remark from lead_statuses where lead_id  =   leads.id   order by id desc limit 1) as remark'),

                )->whereMonth('sra_assigns.created_at', date('m'))->where('sra_assigns.assigned_user', getlogindetail('id'))->orderby('leads.id', 'desc')->get();
                return $res;
            }
        }
    }
}

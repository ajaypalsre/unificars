<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class vahanVerify extends Model
{
    use HasFactory;
    protected $table = 'vahaan_details';
    public $timestamps = false;
    public  function Lead()
    {
        return $this->belongsTo(Lead::class, 'lead_id', 'id');
    }
}

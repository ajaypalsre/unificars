<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    public  function  process()
    {
        return $this->belongsTo(Process::class, 'process_id')->select(['id', 'name']);
    }
}

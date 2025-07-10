<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Modal extends Model
{
    protected $table = 'modals';
    use HasFactory;

    public function brands()
    {
        return  $this->belongsTo(Brand::class, 'brand_id');
    }
    public static function ModelLimited()
    {
        return  Modal::with(['brands' => function ($query) {
            $query->select('id', 'brand_name');
        }])->get();
    }
}

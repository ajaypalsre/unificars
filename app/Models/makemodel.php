<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MakeModel extends Model
{
    use HasFactory;

    // Use second database
    protected $connection = 'mysql2';

    // Table name
    protected $table = 'makemodels';

    // Mass assignable fields
    protected $fillable = [
        'make_id',
        'model'
    ];

    // Relationship: model belongs to a make
    public function make()
    {
        return $this->belongsTo(Make::class, 'make_id');
    }
}

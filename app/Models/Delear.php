<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Passport\HasApiTokens;
use Illuminate\Notifications\Notifiable;


class Delear extends Model
{
    use HasFactory;
    use Notifiable, HasApiTokens;

    protected $fillable = [
        'name'
    ];
}

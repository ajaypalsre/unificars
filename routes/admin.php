<?php

use App\Http\Controllers\admin\IndexController;
use Illuminate\Support\Facades\Route;

Route::get('/personalauth/{slug}', [IndexController::class, 'personalauth']);



?>
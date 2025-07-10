<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\customerappApi\UserAppController;



Route::prefix('userapp')->group(function () {

    Route::post('applecallback',[UserAppController::class,'applecallback']);
    
});



?>
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LeadController;
use App\Http\Controllers\Api\ActivityController;
use App\Http\Controllers\Api\ReportController;



Route::post(
'/login',
[AuthController::class,'login']
);



Route::middleware('auth:sanctum')
->group(function(){



Route::post(
'/logout',
[AuthController::class,'logout']
);




Route::apiResource(
'leads',
LeadController::class
);





Route::post(
'/leads/{lead}/assign',
[LeadController::class,'assign']
);





Route::post(
'/leads/{lead}/activities',
[ActivityController::class,'store']
);





Route::get(
'/reports/rep-performance',
[ReportController::class,'performance']
);



});
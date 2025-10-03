<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteInfoController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ServiceController;
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');


 

Route::get('/SiteInfo', [SiteInfoController::class, 'SiteInfo']);
Route::get('/Proj', [ProjectController::class, 'Project']);
Route::get('/Serv', [ServiceController::class, 'Serve']);
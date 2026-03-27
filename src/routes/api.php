<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/company', 'App\API\Controllers\CompanyController@store');
Route::get('/company/{id}', 'App\API\Controllers\CompanyController@show');
Route::get('/company/{edrpou}/versions', 'App\API\Controllers\CompanyController@versions');
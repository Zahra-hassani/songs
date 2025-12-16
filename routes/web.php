<?php

use App\Http\Controllers\SongsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix("song")->controller(SongsController::class)->group(function () {
    Route::get("/", 'index');
    Route::view("/add","Songs.add");
    Route::post("/insert","Create");
    Route::get("delete/{id}","destroy");
});

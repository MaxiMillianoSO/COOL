<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatCtrl;
use App\Http\Controllers\LoginCtrl;

Route::post('/login', [LoginCtrl::class, 'index']);
Route::get('/chats/{id}', [ChatCtrl::class,'show']);
Route::post('/logout', [LoginCtrl::class,'index']);


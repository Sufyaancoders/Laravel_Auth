<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\userscontroller;

Route::post('/register', [userscontroller::class, 'register']);
Route::post('/login', [userscontroller::class, 'login']);
Route::post('/logout', [userscontroller::class, 'logout']);
Route::post('/Dashboard', [userscontroller::class, 'Dashboard']);
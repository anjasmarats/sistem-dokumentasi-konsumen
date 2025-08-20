<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KosumenController;

Route::get('/',[KosumenController::class,'index']);

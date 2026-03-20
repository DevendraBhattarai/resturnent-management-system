<?php

use App\Http\Controllers\api\CategoryController;
use App\Http\Controllers\api\MenuItemController;
use Illuminate\Support\Facades\Route;


Route::apiResource('/menuItems',MenuItemController::class);
Route::apiResource('/category',CategoryController::class);
<?php

use App\Http\Controllers\ShariaStockController;
use Illuminate\Support\Facades\Route;

Route::get('/api/sharia-stocks',[ShariaStockController::class,'getShariaStockByDebtRatio']);
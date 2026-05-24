<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\InspectionController;
use App\Http\Controllers\InventoryController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/production', [ProductionController::class, 'index'])->name('production.index');
Route::get('/production/plan', [ProductionController::class, 'plan'])->name('production.plan');
Route::get('/production/record', [ProductionController::class, 'record'])->name('production.record');

Route::get('/inspection', [InspectionController::class, 'index'])->name('inspection.index');
Route::get('/inspection/incomplete', [InspectionController::class, 'incomplete'])->name('inspection.incomplete');
Route::get('/inspection/record', [InspectionController::class, 'record'])->name('inspection.record');


Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
Route::get('/inventory/list', [InventoryController::class, 'list'])->name('inventory.list');
Route::get('/inventory/shipment', [InventoryController::class, 'shipment'])->name('inventory.shipment');

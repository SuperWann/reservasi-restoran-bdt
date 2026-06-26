<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\TableController;

Route::get('/', function () {
    return redirect()->route('reservations.index');
});

Route::resource('reservations', ReservationController::class);
Route::get('menus', [MenuController::class, 'index'])->name('menus.index');
Route::get('tables', [TableController::class, 'index'])->name('tables.index');

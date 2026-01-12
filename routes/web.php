<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoomController;

Route::get('/', function () {
    return redirect('/rooms');
});

Route::resource('rooms', RoomController::class);

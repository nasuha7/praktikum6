<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\prak6Controller;

Route::get('/listbarang', [prak6Controller::class, 'index']);

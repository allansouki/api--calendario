<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FeriadoController;


Route::get('/' , [FeriadoController::class, 'feriadosNacionais']);


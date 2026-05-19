<?php
use App\Http\Controllers\PersonneController;

Route::post('/personnes', [PersonneController::class, 'store']);

Route::get('/personnes', [PersonneController::class, 'index']);
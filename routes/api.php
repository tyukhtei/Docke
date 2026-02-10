<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\OfficeController;

Route::get('/office', [OfficeController::class, 'findByCoordinates']);


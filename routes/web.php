<?php

use App\Http\Controllers\FieldController;
use Illuminate\Support\Facades\Route;

// Mengatur agar halaman utama di-handle oleh FieldController fungsi index
Route::get('/', [FieldController::class, 'index']);
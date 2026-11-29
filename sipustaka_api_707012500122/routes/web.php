<?php
use Illuminate\Support\Facades\Route;
Route::get('/', fn () => response()->json(['message' => 'REST API aktif. Gunakan endpoint /api/.']));

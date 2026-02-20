<?php

use App\Http\Controllers\Api\DocController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/documents', [DocController::class, 'getAll'])->name('api.docs.all');
Route::post('/documents/generate', [DocController::class, 'generate'])->name('api.documents.generate');

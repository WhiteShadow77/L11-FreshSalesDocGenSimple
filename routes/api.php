<?php

use App\Http\Controllers\Api\DocController;
use App\Http\Controllers\Api\TemplateController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/documents', [DocController::class, 'getAll'])->name('api.docs.all')->middleware('auth:sanctum');;
Route::post('/documents/generate', [DocController::class, 'generate'])->name('api.documents.generate')->middleware('auth:sanctum');;
Route::post('/templates', [TemplateController::class, 'update'])->name('api.docs.templates')->middleware('auth:sanctum');;
<?php

use App\Http\Controllers\DocController;
use Illuminate\Support\Facades\Route;

Route::get('/templates/setting', [DocController::class, 'index'])->name('dashboard');
Route::post('/upload-template', [DocController::class, 'uploadTemplate'])->name('upload.template');
Route::post('/generate', [DocController::class, 'generate'])->name('generate.doc');
Route::get('/documents/delete/{id}', [DocController::class, 'delete'])->name('generated-document.delete');
Route::delete('/templates', [DocController::class, 'deleteTemplate'])->name('delete.template');

Route::post('/token/generate', [DocController::class, 'generateToken'])->name('auth-token-generate');
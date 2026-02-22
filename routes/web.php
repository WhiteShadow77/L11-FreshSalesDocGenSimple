<?php

use App\Http\Controllers\ConfigPageController;
use App\Http\Controllers\TemplateController;
use Illuminate\Support\Facades\Route;

Route::get('/templates/setting', [ConfigPageController::class, 'index'])->name('dashboard');
Route::post('/templates/upload', [ConfigPageController::class, 'uploadTemplate'])->name('upload.template');
Route::delete('/templates', [TemplateController::class, 'delete'])->name('delete.template');

Route::post('/documents/generate', [ConfigPageController::class, 'generateDocument'])->name('generate.doc');
Route::get('/documents/delete/{id}', [ConfigPageController::class, 'deleteDocument'])->name('generated-document.delete');

Route::post('/tokens/generate', [ConfigPageController::class, 'generateToken'])->name('auth-token-generate');
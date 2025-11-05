<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

Route::get('/', [ContactController::class, 'index']);
Route::get('/contacts/filter', [ContactController::class, 'filter']);
Route::post('/contacts', [ContactController::class, 'store']);
// Route::post('/contacts/{id}', [ContactController::class, 'update']);
Route::delete('/contacts/{id}', [ContactController::class, 'destroy']);
Route::get('/contacts/{id}/merge-options', [ContactController::class, 'mergeOptions']);
// Route::post('/contacts/merge-confirm', [ContactController::class, 'mergeConfirm'])->name('mergeConfirm');
Route::get('/contacts/{id}/edit', [ContactController::class, 'edit'])->name('contacts.edit');
Route::put('/contacts/{id}', [ContactController::class, 'update']);

Route::post('/contacts/merge-confirms', [ContactController::class,'mergeConfirm'])->name('mergeConfirm');

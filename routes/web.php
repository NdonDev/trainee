<?php

use App\Http\Controllers\TraineeController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/trainee');

Route::controller(TraineeController::class)->prefix('trainee')->name('trainee.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/table', 'table')->name('table');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/{id}/edit', 'edit')->name('edit');
    Route::post('/update', 'update')->name('update');
    Route::get('/{id}/show', 'show')->name('show');
    Route::post('/delete', 'delete')->name('delete');
});

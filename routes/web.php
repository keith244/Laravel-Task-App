<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/',[TaskController::class, 'index'])->name('index');
Route::get('/create',[TaskController::class, 'create'])->name('create');
Route::post('/create',[TaskController::class, 'store'])->name('store');

Route::get('/edit/{task}',[TaskController::class, 'edit'])->name('edit');
Route::post('/edit/{task}',[TaskController::class, 'update'])->name('update');

Route::post('/delete{task}', [TaskController::class, 'destroy'])->name('destroy');

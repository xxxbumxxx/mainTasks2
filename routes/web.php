<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::redirect ('/','/tasks' );
Route::get('/tasks',[TaskController::class,'index'])->name('tasks');
Route::get('tasks/create',[TaskController::class,'create'])->name('tasks.create');
Route::post('tasks',[TaskController::class,'store'])->name('tasks.store');
Route::get('tasks/{tasks}',[TaskController::class,'show'])->name('tasks.show');
Route::get('tasks/{tasks}/edit',[TaskController::class,'edit'])->name('tasks.edit');
Route::put('tasks/{tasks}',[TaskController::class,'update'])->name('tasks.update');
Route::get('tasks/delete/{tasks}',[TaskController::class,'delete'])->name('tasks.delete');

route::fallback( function () {
    return 'Fallback';
});






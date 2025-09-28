<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return redirect('/add-task');
});

Route::get('/add-task', [TaskController::class, 'create'])->name('create.task');
Route::post('/store-task', [TaskController::class, 'store'])->name('store.task');




<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;


Route::get('/test', function(){
    return response()->json([
        'message' => 'Api route create successfully.',
    ]);
});

Route::prefix('v1')->group(function(){
    //URL   http://127.0.0.1:8000/api/v1/store-task
    Route::post('/store-task', [TaskController::class, 'store'])->name('store.task.api');
    //URL   http://127.0.0.1:8000/api/v1/task-list
    Route::get('/task-list', [TaskController::class, 'index'])->name('list.task.api');
});
    
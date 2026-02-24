<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

// GET    /api/todos        -> index
Route::get('/todos', [TodoController::class, 'index']);

// POST   /api/todos        -> store
Route::post('/add', [TodoController::class, 'store']);

// PATCH  /api/todos/{todo} -> update
Route::patch('/todos/{todo}', [TodoController::class, 'update']);

// DELETE /api/todos/{todo} -> destroy
Route::delete('/todos/{todo}', [TodoController::class, 'destroy']);
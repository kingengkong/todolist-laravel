<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

use App\Http\Controllers\TodoController;

Route::redirect('/', '/todos');

Route::resource('todos', TodoController::class)
    ->except(['create', 'show']);

Route::patch('todos/{todo}/toggle', [TodoController::class, 'toggle'])
    ->name('todos.toggle');
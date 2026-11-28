<?php

use App\Http\Controllers\TaskController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

Route::get('/tasks', fn () => redirect()->route('tasks.index'));
Route::resource('tasks', TaskController::class)->except(['show']);


Route::get('/', fn () => redirect()->route('menus.index'));
Route::resource('menus', MenuController::class)->except(['show']);

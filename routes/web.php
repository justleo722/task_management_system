<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

Route::get('', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login'])->name('login.post');
Route::get('register', [LoginController::class, 'showRegisterForm'])->name('register');
Route::post('register', [LoginController::class, 'register'])->name('register.post');
Route::get('home', [LoginController::class, 'home'])->name('home');
Route::get('logout', [LoginController::class, 'logout'])->name('logout');
Route::post('tasks/add', [LoginController::class, 'addTask'])->name('tasks.add');
Route::put('tasks/{id}/edit', [LoginController::class, 'editTask'])->name('tasks.edit');
Route::delete('tasks/{id}/delete', [LoginController::class, 'deleteTask'])->name('tasks.delete');

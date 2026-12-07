<?php

use App\Http\Controllers\Admin\ConferenceController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.form', ['register' => false])->name('login');
    Route::view('/register', 'auth.form', ['register' => true])->name('register');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')->name('login.store');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::get('/', [HomeController::class, 'index'])->middleware('auth')->name('home');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', CheckRole::class . ':client'])->group(function () {
    Route::get('/client', [ClientController::class, 'index'])->name('client.index');
    Route::get('/client/{id}', [ClientController::class, 'show'])->whereNumber('id')->name('client.show');
    Route::post('/client/{id}/register', [ClientController::class, 'register'])->whereNumber('id')->name('client.register');
});

Route::middleware(['auth', CheckRole::class . ':employee'])->group(function () {
    Route::get('/employee', [EmployeeController::class, 'index'])->name('employee.index');
    Route::get('/employee/{id}', [EmployeeController::class, 'show'])->whereNumber('id')->name('employee.show');
});

Route::middleware(['auth', CheckRole::class . ':admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->whereNumber('id')->name('users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->whereNumber('id')->name('users.update');
    Route::get('/conferences', [ConferenceController::class, 'index'])->name('conferences.index');
    Route::get('/conferences/create', [ConferenceController::class, 'create'])->name('conferences.create');
    Route::post('/conferences', [ConferenceController::class, 'store'])->name('conferences.store');
    Route::get('/conferences/{id}/edit', [ConferenceController::class, 'edit'])->whereNumber('id')->name('conferences.edit');
    Route::put('/conferences/{id}', [ConferenceController::class, 'update'])->whereNumber('id')->name('conferences.update');
    Route::delete('/conferences/{id}', [ConferenceController::class, 'destroy'])->whereNumber('id')->name('conferences.destroy');
});
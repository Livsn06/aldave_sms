<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Home\DashboardController;
use App\Http\Controllers\Student\StudentTableController;
use Illuminate\Support\Facades\Route;



Route::prefix('admin')->middleware('checkIfAuthenticated')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('home.dashboard-page');
    Route::get('/students', [StudentTableController::class, 'index'])->name('student.student-table-page');
    Route::get('/students/create', [StudentTableController::class, 'createIndex'])->name('student.create-student-page');
    Route::post('/students/create', [StudentTableController::class, 'store'])->name('student.store');
    Route::get('/students/edit/{id}', [StudentTableController::class, 'updateIndex'])->name('student.edit-student-page');
    Route::delete('/students/delete/{id}', [StudentTableController::class, 'delete'])->name('student.delete-student-page');
    Route::put('/students/edit', [StudentTableController::class, 'update'])->name('student.update');

    Route::post('/logout', [LoginController::class, 'logout'])->name('auth.logout');
});


Route::prefix('admin')->middleware('checkIfGuest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('auth.login-page');
    Route::post('/login', [LoginController::class, 'login'])->name('auth.login');
});

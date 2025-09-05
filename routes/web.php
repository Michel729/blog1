<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;

// صفحة البداية
Route::get('/', function () {
    return view('welcome');
});

// صفحة عرض الكاتيجوريز (Admin panel)
Route::get('/admin', [CategoryController::class, 'index'])->name('admin.categories');

// إضافة كاتيجوري جديد
Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');

// حذف كاتيجوري
Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');


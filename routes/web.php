<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DocumentController;

Route::get('/', [CategoryController::class, 'index'])->name('home');
// Route::get('/categories/{id}', [CategoryController::class, 'show'])->name('categories.show');

// Route::middleware(['auth', 'admin'])->group(function () {
//     Route::get('/admin/documents/create', [DocumentController::class, 'create'])->name('admin.documents.create');
//     Route::post('/admin/documents', [DocumentController::class, 'store'])->name('admin.documents.store');
// });

// // Pour le formulaire d'ajout de document (admin)
// Route::get('documents/create', [DocumentController::class, 'create'])->name('admin.documents.create');
// Route::post('/admin/documents', [DocumentController::class, 'store'])->name('admin.documents.store');
// // Pour le formulaire d'ajout de catégorie (admin)
// // Route::get('/admin/categories/create', [CategoryController::class, 'create'])->name('admin.categories.create');

Route::resource('documents', DocumentController::class);
Route::resource('categories', CategoryController::class);
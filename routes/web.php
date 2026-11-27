<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\PageSectionController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/import', [ProductController::class, 'import'])->name('import');
Route::get('/export', [ProductController::class, 'export'])->name('export');

// Fallback for any leftover route('contact') references —
// redirects to the Import page's Contact section.
Route::get('/contact', function () {
    return redirect(route('import').'#contact');
})->name('contact');

Route::post('/contact', function () {
    return back()->with(
        'success',
        'Thank you. Your inquiry has been received.'
    );
})->name('contact.store');
Route::get('/products', [ProductController::class, 'catalog'])->name('products.catalog');
Route::get('/products/{code}', [ProductController::class, 'show'])->name('products.show');

Route::middleware('guest')->group(function (): void {
    Route::get('/admin/login', [AuthController::class, 'create'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('admin.login.store');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/content/{division}', [PageSectionController::class, 'index'])->name('content.index');
    Route::get('/content/{division}/{section}', [PageSectionController::class, 'edit'])->name('content.edit');
    Route::put('/content/{division}/{section}', [PageSectionController::class, 'update'])->name('content.update');
    Route::resource('products', AdminProductController::class)->except('show');
    Route::get('/', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
});

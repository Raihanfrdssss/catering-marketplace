<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BusinessDocumentController;
use App\Http\Controllers\BusinessProfileController;
use App\Http\Controllers\BusinessVerificationController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerAddressController;
use App\Http\Controllers\CustomerProfileController;
use App\Http\Controllers\MerchantProfileController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PasswordResetController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1');
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
    Route::get('/forgot-password', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'send'])->middleware('throttle:6,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->middleware('throttle:6,1')->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/business-verifications/{application}/document', [BusinessDocumentController::class, 'show'])->middleware('auth')->name('business.document');
Route::middleware(['auth', 'role:customer'])->prefix('customer')->group(function (): void {
    Route::get('/profile', [CustomerProfileController::class, 'edit'])->name('customer.profile');
    Route::patch('/profile', [CustomerProfileController::class, 'update'])->name('customer.profile.update');
    Route::put('/password', [CustomerProfileController::class, 'password'])->name('customer.password.update');
    Route::get('/addresses', [CustomerAddressController::class, 'index'])->name('customer.addresses.index');
    Route::post('/addresses', [CustomerAddressController::class, 'store'])->name('customer.addresses.store');
    Route::get('/addresses/{address}/edit', [CustomerAddressController::class, 'edit'])->name('customer.addresses.edit');
    Route::patch('/addresses/{address}', [CustomerAddressController::class, 'update'])->name('customer.addresses.update');
    Route::post('/addresses/{address}/default', [CustomerAddressController::class, 'setDefault'])->name('customer.addresses.default');
    Route::get('/business-verification', [BusinessVerificationController::class, 'customerIndex'])->name('customer.business');
    Route::post('/business-verification', [BusinessVerificationController::class, 'store'])->name('customer.business.store');
    Route::get('/business-profile', [BusinessProfileController::class, 'edit'])->name('customer.business-profile');
    Route::patch('/business-profile', [BusinessProfileController::class, 'update'])->name('customer.business-profile.update');
});
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function (): void {
    Route::get('/categories', [CategoryController::class, 'index'])->name('admin.categories');
    Route::post('/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::patch('/categories/{category}', [CategoryController::class, 'update'])->name('admin.categories.update');
    Route::get('/business-verifications', [BusinessVerificationController::class, 'adminIndex'])->name('admin.business');
    Route::post('/business-verifications/{application}/approve', [BusinessVerificationController::class, 'approve'])->name('admin.business.approve');
    Route::post('/business-verifications/{application}/reject', [BusinessVerificationController::class, 'reject'])->name('admin.business.reject');
});
Route::middleware(['auth', 'role:merchant'])->prefix('merchant')->group(function (): void {
    Route::get('/packages', [PackageController::class, 'index'])->name('merchant.packages.index');
    Route::post('/packages', [PackageController::class, 'store'])->name('merchant.packages.store');
    Route::get('/packages/{package}/edit', [PackageController::class, 'edit'])->name('merchant.packages.edit');
    Route::patch('/packages/{package}', [PackageController::class, 'update'])->name('merchant.packages.update');
    Route::post('/packages/{package}/archive', [PackageController::class, 'archive'])->name('merchant.packages.archive');
    Route::get('/profile', [MerchantProfileController::class, 'edit'])->name('merchant.profile');
    Route::patch('/profile', [MerchantProfileController::class, 'update'])->name('merchant.profile.update');
    Route::put('/password', [MerchantProfileController::class, 'password'])->name('merchant.password.update');
});
foreach (['customer', 'merchant', 'admin'] as $role) {
    Route::get("/$role/dashboard", fn () => view('dashboard', ['role' => $role]))
        ->middleware(['auth', 'role:'.$role])->name($role.'.dashboard');
}

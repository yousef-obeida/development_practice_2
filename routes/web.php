<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\EmployeeAuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\SectionController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest:employee')->group(function () {
    Route::get('/employees/register', [EmployeeAuthController::class, 'showRegistrationForm'])->name('employees.register');
    Route::post('/employees/register', [EmployeeAuthController::class, 'register'])->name('employees.register.store');
    Route::get('/employees/login', [EmployeeAuthController::class, 'showLoginForm'])->name('employees.login');
    Route::post('/employees/login', [EmployeeAuthController::class, 'login'])->name('employees.login.store');
});

Route::middleware('auth:employee')->group(function () {
    Route::get('/employees/me', [EmployeeAuthController::class, 'me'])->name('employees.me');
    Route::post('/employees/logout', [EmployeeAuthController::class, 'logout'])->name('employees.logout');
    Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
    Route::get('/employees/{employee}', [EmployeeController::class, 'show'])->name('employees.show');
    Route::get('/menuitems/create', [MenuItemController::class, 'create'])->name('menuitems.create');
    Route::post('/menuitems', [MenuItemController::class, 'store'])->name('menuitems.store');
    Route::get('/menuitems/edit/{menuItem}', [MenuItemController::class, 'edit'])->name('menuitems.edit');
    Route::put('/menuitems/{menuItem}', [MenuItemController::class, 'update'])->name('menuitems.update');
    Route::delete('/menuitems/{menuItem}', [MenuItemController::class, 'destroy'])->name('menuitems.destroy');
    Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
    Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
    Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
    Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
    Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy');
    Route::resource('sections', SectionController::class)->except(['index', 'show']);
});

Route::get('/menuitems', [MenuItemController::class, 'index'])->name('menuitems.index');
Route::get('/menuitems/{menuItem}', [MenuItemController::class, 'show'])->name('menuitems.show');
Route::get('/sections', [SectionController::class, 'index'])->name('sections.index');
Route::get('/sections/{section}', [SectionController::class, 'show'])->name('sections.show');

Route::middleware('guest:customer')->group(function () {
    Route::get('/customer/register', [CustomerController::class, 'showRegistrationForm'])->name('customer.register');
    Route::post('/customer/register', [CustomerController::class, 'register'])->name('customer.register.store');
    Route::get('/customer/login', [CustomerController::class, 'showLoginForm'])->name('customer.login');
    Route::post('/customer/login', [CustomerController::class, 'login'])->name('customer.login.store');
});

Route::middleware('auth:customer')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/{menuItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{menuItem}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::get('/customer/me', [CustomerController::class, 'me'])->name('customer.me');
    Route::post('/customer/logout', [CustomerController::class, 'logout'])->name('customer.logout');
});

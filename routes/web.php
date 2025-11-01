<?php

use App\Http\Controllers\AddServiceController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\SignupController;
use App\Http\Controllers\Term_conController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\detailsController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SubcriptionController;
use App\Http\Controllers\UserController;

// ----------------- Public Routes -----------------

// Homepage
Route::get('/', [IndexController::class, 'index'])->name('home');

// Service details page
Route::get('/services/{id}', [detailsController::class, 'serviceDetalis'])->name('serviceDetails');
Route::get('servicelist',[ServiceController::class,'servicelist'])->name('servicelist');
Route::post('/service/{id}/rating', [ServiceController::class, 'storeRating'])->name('service.rating');


// Booking form
Route::get('/booking/{slug}/{id}', [BookingController::class, 'booking'])->name('booking.service');
Route::post('/booking/store', [BookingController::class, 'store'])->name('booking.store');

// Terms & Conditions
Route::get('/term_con', [Term_conController::class, 'term_con']);

// Signup/Login/Logout
Route::get('/signup', [SignupController::class, 'signup']); 
Route::post('/registersave', [SignupController::class, 'register'])->name('registerSave');
Route::view('loging','login')->name('login');
Route::post('/loginMatch', [SignupController::class, 'login'])->name('loginMatch');
Route::post('/logout', [SignupController::class, 'logout'])->name('logout'); 
Route::get('/profile', [IndexController::class,'userShow'])->name('profile')->middleware('auth');

// ----------------- Admin Routes -----------------

// Admin Login/Signup/Logout
Route::get('/adminlogIn', [AdminController::class, 'adminlogIn'])->name('adminlogIn');
Route::post('/adminloginMatch', [AdminController::class, 'login'])->name('adminloginMatch');
Route::get('/adminsignUp', [AdminController::class, 'adminsignUp'])->name('adminsignUp');
Route::post('/signup', [AdminController::class, 'signup'])->name('adminSingnUpSave');
Route::post('/adminlogout', [AdminController::class, 'logout'])->name('adminlogout');

// ✅ Single clean dashboard route (sab kaam isi me hoga)
Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard')->middleware('auth:admin');

// ----------------- Services -----------------

Route::get('/addservice', [AddServiceController::class, 'addService'])->name('addService');
Route::post('/addservice', [AddServiceController::class, 'store'])->name('addService.store');

// subscription 
Route::post('/subscribe', [SubcriptionController::class, 'subscribe'])->name('subscribe.plan');

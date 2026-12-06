<?php

use App\Http\Controllers\Admin\EquipmentController as AdminEquipmentController;
use App\Http\Controllers\Admin\StudioController as AdminStudioController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BookingAttachmentController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\FacilityController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [FacilityController::class, 'home'])->name('home');

// Route login yang sudah ada tetap dipertahankan.
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:6,1')->name('register.store');

Route::middleware('auth')->group(function () {
    Route::get('/booking', [BookingController::class, 'index'])->middleware('student')->name('booking.index');
    Route::post('/booking', [BookingController::class, 'store'])->middleware('student')->name('booking.store');
    Route::get('/booking/{booking}/success', [BookingController::class, 'success'])->name('booking.success');
    Route::get('/my-bookings', [BookingController::class, 'myBookings'])->name('booking.history');
    Route::patch('/admin/bookings/{booking}/status', [BookingController::class, 'updateStatus'])
        ->middleware('admin')
        ->name('admin.bookings.status');
    Route::get('/booking-attachments/{attachment}', [BookingAttachmentController::class, 'download'])
        ->name('booking-attachments.download');
    Route::get('/dashboard', [BookingController::class, 'dashboard'])->name('dashboard');

    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    })->name('logout');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('studios', AdminStudioController::class)->except('show');
    Route::resource('equipment', AdminEquipmentController::class)->except('show');
});

Route::get('/studios', [FacilityController::class, 'studios'])
    ->name('studios.index');

Route::get('/equipment', [FacilityController::class, 'equipment'])
    ->name('equipment.index');

Route::get('/help', [FacilityController::class, 'help'])
    ->name('help.index');

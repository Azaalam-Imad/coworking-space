<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingCancelledMailController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EmailTestController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SpaceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/dashboard', [SpaceController::class, 'dashboard'])->middleware(['auth', 'verified'])->name('dashboard');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

Route::get('/payment/success/{id}', [PaymentController::class, 'success'])
    ->name('payment.success')->withoutMiddleware(['auth']);;
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard')->middleware('role:admin');
    Route::post('/admin/filter-bookings', [AdminController::class, 'filterBookings'])->name('admin.filter-bookings')->middleware('role:admin');
    Route::put('/admin/bookings/{id}/status', [AdminController::class, 'updateBookingStatus'])->name('admin.update-booking-status');
    Route::delete('/admin/bookings/{id}', [AdminController::class, 'deleteBooking'])->name('admin.delete-booking')->middleware('role:admin');
    Route::get('/spaces/{space}', [SpaceController::class, 'show'])->name('spaces.show');

    Route::resource('spaces', SpaceController::class);



Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
Route::get('/spaces/{space}/available-times', [BookingController::class, 'getAvailableSlots']);
Route::get('/dashboard/{booking}/checkout', [PaymentController::class, 'checkout'])->name('payment.checkout');
// Route::get('/dashboard/{booking}', [PaymentController::class, 'success'])->name('payment.success');



// Route pour l'aide admin
Route::get('/admin/help', function () {
    return view('admin.help');
})->name('admin.help');

});


require __DIR__.'/auth.php';

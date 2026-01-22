<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReserveController;
use App\Models\Booking;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => view('home'));
Route::get('/rooms', fn () => view('rooms'));

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (WAJIB DI LUAR GROUP ADMIN)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| USER RESERVE (LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/reserve/{room}', [ReserveController::class, 'create'])
        ->name('reserve.create');

    Route::post('/reserve', [ReserveController::class, 'store'])
        ->name('reserve.store');

    // 🔹 USER: LIHAT STATUS RESERVASI
    Route::get('/my-reservations', function () {
        $bookings = Booking::where('user_id', auth()->id())->get();
        return view('reservations.my', compact('bookings'));
    })->name('my.reservations');
});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','admin'])->group(function () {

    Route::get('/admin/reservations', function () {
        $bookings = Booking::with('user')->get();
        return view('admin.reservations', compact('bookings'));
    });

    Route::post('/admin/reservations/{id}/approve', function ($id) {
        Booking::findOrFail($id)->update(['status'=>'approved']);
        return back();
    });

    Route::post('/admin/reservations/{id}/reject', function ($id) {
        Booking::findOrFail($id)->update(['status'=>'rejected']);
        return back();
    });
});

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::latest()->get();
        return view('admin.reservations', compact('reservations'));
    }

    public function approve(Reservation $reservation)
    {
        $reservation->update(['status' => 'approved']);
        return back();
    }

    public function reject(Reservation $reservation)
    {
        $reservation->update(['status' => 'rejected']);
        return back();
    }
}

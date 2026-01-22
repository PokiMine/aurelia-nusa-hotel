<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class ReserveController extends Controller
{
    public function create($room)
    {
        return view('reserve.create', compact('room'));
    }

    public function store(Request $request)
    {
        Booking::create([
            'user_id'   => auth()->id(),
            'room'      => $request->room,
            'check_in'  => $request->check_in,
            'check_out' => $request->check_out,
            'status'    => 'pending',
        ]);

        return redirect('/')
            ->with('success','Reservation submitted successfully');
    }
}

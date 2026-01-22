<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Guest;
use App\Models\Booking;

class HotelController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function rooms()
    {
        $rooms = Room::all();
        return view('rooms', compact('rooms'));
    }

    public function booking($id)
    {
        $room = Room::findOrFail($id);
        return view('booking', compact('room'));
    }

    public function storeBooking(Request $request)
    {
        $guest = Guest::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        Booking::create([
            'guest_id' => $guest->id,
            'room_id' => $request->room_id,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'total_price' => 0,
            'status' => 'Confirmed'
        ]);

        return redirect('/rooms')->with('success', 'Booking berhasil!');
    }
}

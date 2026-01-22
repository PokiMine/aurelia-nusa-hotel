@extends('layouts.app')

@section('content')

<section style="padding:140px 40px;max-width:600px;margin:auto;">
    <h2>Booking Room</h2>

    <p><strong>{{ $room->room_name }}</strong></p>
    <p>Price: Rp {{ number_format($room->price) }}</p>

    <form>
        <label>Check-in</label><br>
        <input type="date"><br><br>

        <label>Check-out</label><br>
        <input type="date"><br><br>

        <button>Confirm Booking</button>
    </form>
</section>

@endsection

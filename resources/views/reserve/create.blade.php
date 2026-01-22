@extends('layouts.app')

@section('title','Reserve Room')

@section('content')

<div style="
    margin-top:120px;
    max-width:600px;
    margin-left:auto;
    margin-right:auto;
    background:#fff;
    padding:40px;
    border-radius:8px;
    color:#000;
">

    <h2 style="margin-bottom:30px;">
        Reserve: {{ $room }}
    </h2>

    <form method="POST" action="{{ route('reserve.store') }}">
        @csrf

        <!-- ROOM -->
        <input type="hidden" name="room" value="{{ $room }}">

        <!-- CHECK IN -->
        <div style="margin-bottom:20px;">
            <label>Check In</label>
            <input
                type="date"
                name="check_in"
                required
                style="width:100%;padding:10px;"
            >
        </div>

        <!-- CHECK OUT -->
        <div style="margin-bottom:30px;">
            <label>Check Out</label>
            <input
                type="date"
                name="check_out"
                required
                style="width:100%;padding:10px;"
            >
        </div>

        <button type="submit"
            style="
                width:100%;
                padding:14px;
                background:#000;
                color:#bfa76f;
                border:none;
                cursor:pointer;
            ">
            Confirm Reservation
        </button>
    </form>

</div>

@endsection

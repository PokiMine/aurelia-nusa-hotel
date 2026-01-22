@extends('layouts.app')

@section('title','Admin Dashboard')

@section('content')
<div style="padding:120px 80px;">
    <h1>Admin Dashboard</h1>

    <p>Welcome, {{ auth()->user()->name }}</p>

    <hr>

    <ul style="margin-top:30px;">
        <li><a href="#">Manage Rooms</a></li>
        <li><a href="#">Manage Bookings</a></li>
        <li><a href="#">Manage Users</a></li>
    </ul>
</div>
@endsection

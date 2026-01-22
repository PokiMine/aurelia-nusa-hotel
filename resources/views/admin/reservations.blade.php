@extends('layouts.app')

@section('title','Admin Reservations')

@section('content')

<div style="margin-top:120px;padding:40px;">

    <h2 style="margin-bottom:30px;">Reservation Management</h2>

    <table border="1" cellpadding="12" cellspacing="0" width="100%">
        <thead>
            <tr style="background:#000;color:#fff;">
                <th>User</th>
                <th>Room</th>
                <th>Check In</th>
                <th>Check Out</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        @forelse($bookings as $booking)
            <tr>
                <td>{{ $booking->user->name ?? '-' }}</td>
                <td>{{ $booking->room }}</td>
                <td>{{ $booking->check_in }}</td>
                <td>{{ $booking->check_out }}</td>
                <td>{{ ucfirst($booking->status) }}</td>
                <td>
                    @if($booking->status === 'pending')
                        <form method="POST"
                              action="/admin/reservations/{{ $booking->id }}/approve"
                              style="display:inline;">
                            @csrf
                            <button style="background:green;color:#fff;border:none;padding:6px 12px;">
                                Approve
                            </button>
                        </form>

                        <form method="POST"
                              action="/admin/reservations/{{ $booking->id }}/reject"
                              style="display:inline;">
                            @csrf
                            <button style="background:red;color:#fff;border:none;padding:6px 12px;">
                                Reject
                            </button>
                        </form>
                    @else
                        —
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" style="text-align:center;padding:20px;">
                    No reservations yet.
                </td>
            </tr>
        @endforelse
        </tbody>

    </table>

</div>

@endsection

@extends('layouts.app')

@section('content')
<div style="max-width:1000px;margin:100px auto;padding:40px;">

    <h2 style="margin-bottom:30px;">My Reservations</h2>

    <table width="100%" border="1" cellpadding="12" cellspacing="0">
        <thead>
            <tr>
                <th>Room</th>
                <th>Check In</th>
                <th>Check Out</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($bookings as $booking)
                <tr>
                    <td>{{ $booking->room }}</td>
                    <td>{{ $booking->check_in }}</td>
                    <td>{{ $booking->check_out }}</td>
                    <td>
                        @if($booking->status === 'approved')
                            🟢 Approved
                        @elseif($booking->status === 'rejected')
                            🔴 Rejected
                        @else
                            🟡 Pending
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;">
                        No reservations yet.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>
@endsection

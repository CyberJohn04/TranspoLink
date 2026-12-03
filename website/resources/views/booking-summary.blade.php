@extends('booking-pass-shell')

@section('title', 'Booking details')

@section('content')
    @if(
        $role === 'passenger'
        && $booking->payment_status === 'paid'
        && in_array(
            $booking->status,
            ['confirmed', 'checked_in'],
            true
        )
    )
        @include('partials.booking-confirmed')
    @else
        @include('partials.booking-details')
    @endif
@endsection
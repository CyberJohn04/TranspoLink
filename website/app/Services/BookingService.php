<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public static function fail(string $message): never
    {
        throw ValidationException::withMessages([
            'operation' => $message,
        ]);
    }

    public static function audit(
        string $action,
        string $subject,
        string $details = ''
    ): void {
        DB::table('audit_logs')->insert([
            'user_id' => auth()->id(),
            'action' => $action,
            'subject' => $subject,
            'details' => $details,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public static function expire(int $trip): void
    {
        DB::table('bookings')
            ->where('trip_id', $trip)
            ->where('status', 'pending')
            ->where('expires_at', '<=', now())
            ->update([
                'status' => 'expired',
                'payment_status' => DB::raw(
                    "CASE WHEN payment_status='submitted' " .
                    "THEN 'review_required' ELSE payment_status END"
                ),
                'updated_at' => now(),
            ]);
    }

    public static function used(int $trip): int
    {
        return (int) DB::table('bookings')
            ->where('trip_id', $trip)
            ->where(function ($query) {
                $query->whereIn('status', ['confirmed', 'checked_in'])
                    ->orWhere(function ($pending) {
                        $pending->where('status', 'pending')
                            ->where('expires_at', '>', now());
                    });
            })
            ->sum('passengers');
    }

    public static function create(
        int $tripId,
        int $userId,
        int $pax,
        array $details
    ): int {
        return DB::transaction(function () use (
            $tripId,
            $userId,
            $pax,
            $details
        ) {
            $trip = DB::table('trips')
                ->where('id', $tripId)
                ->lockForUpdate()
                ->first();

            if (
                !$trip ||
                !$trip->is_published ||
                $trip->status !== 'scheduled' ||
                !$trip->vehicle_id ||
                !$trip->driver_id ||
                strtotime($trip->scheduled_departure) <=
                    now()->addMinutes(
                        config('transpolink.cutoff_minutes')
                    )->timestamp
            ) {
                self::fail('Booking is closed for this trip.');
            }

            $vehicle = DB::table('vehicles')->find($trip->vehicle_id);
            $driver = DB::table('users')->find($trip->driver_id);

            if (
                !$vehicle ||
                $vehicle->status !== 'active' ||
                !$driver ||
                $driver->status !== 'active'
            ) {
                self::fail('Trip assignment is unavailable.');
            }

            self::expire($tripId);

            if (
                $pax < 1 ||
                $pax > $trip->booking_capacity - self::used($tripId)
            ) {
                self::fail('Not enough booking slots.');
            }

            
            $deadline = min(
                now()->addMinutes(
                    config('transpolink.hold_minutes')
                )->timestamp,
                strtotime($trip->scheduled_departure) -
                    config('transpolink.cutoff_minutes') * 60
            );

            $discounted = $details['fare_type'] !== 'regular';

            $unitFare = $discounted
                ? round((float) $trip->fare * 0.8, 0)
                : (float) $trip->fare;

            $id = DB::table('bookings')->insertGetId([
                'reference' =>
                    'SMT-' .
                    now()->format('ymd') .
                    '-' .
                    strtoupper(bin2hex(random_bytes(5))),

                'trip_id' => $tripId,
                'user_id' => $userId,
                'passengers' => $pax,

                'passenger_name' => $details['passenger_name'],
                'passenger_contact' => $details['passenger_contact'],
                'fare_type' => $details['fare_type'],
                'discount_id' => $discounted
                    ? $details['discount_id']
                    : null,

                'amount' => round($unitFare * $pax, 2),
                'status' => 'pending',
                'expires_at' => date('Y-m-d H:i:s', $deadline),
                'payment_status' => 'unpaid',
                'refund_status' => 'none',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            self::audit('booking.created', "booking:$id");

            return $id;
        }, 3);
    }

    public static function change(int $id, callable $operation)
    {
        return DB::transaction(function () use ($id, $operation) {
            $booking = DB::table('bookings')->find($id);
            abort_unless($booking, 404);

            $trip = DB::table('trips')
                ->where('id', $booking->trip_id)
                ->lockForUpdate()
                ->first();

            self::expire($trip->id);

            $booking = DB::table('bookings')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            return $operation($booking, $trip);
        }, 3);
    }
}
<?php

namespace App\Http\Controllers;

use App\Services\BookingService as B;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BookingReviewController extends Controller
{
    public static function reviewQuery()
    {
        return DB::table('bookings')
            ->whereIn('payment_status', [
                'submitted',
                'review_required',
            ])
            ->where('refund_status', '!=', 'refunded');
    }

    public static function snapshot(): array
    {
        $totals = self::reviewQuery()
            ->selectRaw(
                'COUNT(*) as total,
                 MAX(id) as newest,
                 MAX(submitted_at) as latest'
            )
            ->first();

        return [
            'count' => (int) $totals->total,
            'version' => ($totals->newest ?? 0)
                . ':'
                . ($totals->latest ?? ''),
        ];
    }

    private function rows()
    {
        return DB::table('bookings as b')
            ->join('users as u', 'u.id', '=', 'b.user_id')
            ->join('trips as t', 't.id', '=', 'b.trip_id')
            ->join(
                'bus_routes as r',
                'r.id',
                '=',
                't.bus_route_id'
            )
            ->leftJoin(
                'booking_manifests as m',
                'm.booking_id',
                '=',
                'b.id'
            )
            ->select(
                'b.*',
                'u.name as account_name',
                'u.email',
                't.scheduled_departure',
                't.status as trip_status',
                'r.origin',
                'r.destination',
                'm.receipt_path',
                'm.passengers_json'
            );
    }

    public function index(Request $request)
    {
        $data = $request->validate([
            'tab' => 'nullable|in:review,confirmed,all',
            'q' => 'nullable|string|max:80',
        ]);

        $tab = $data['tab'] ?? 'review';
        $q = trim($data['q'] ?? '');

        $rows = $this->rows();

        if ($tab === 'review') {
            $rows
                ->whereIn('b.payment_status', [
                    'submitted',
                    'review_required',
                ])
                ->where('b.refund_status', '!=', 'refunded')
                ->orderByRaw(
                    "CASE
                        WHEN b.status = 'pending'
                        AND b.expires_at > ?
                        AND t.status = 'scheduled'
                        THEN 0
                        ELSE 1
                    END",
                    [now()]
                )
                ->orderBy('b.expires_at')
                ->orderBy('b.submitted_at');
        } elseif ($tab === 'confirmed') {
            $rows
                ->whereIn('b.status', [
                    'confirmed',
                    'checked_in',
                ])
                ->orderByDesc('b.id');
        } else {
            $rows->orderByDesc('b.id');
        }

        if ($q !== '') {
            $rows->where(function ($query) use ($q) {
                $query
                    ->where(
                        'b.reference',
                        'like',
                        '%' . $q . '%'
                    )
                    ->orWhere(
                        'b.payment_reference',
                        'like',
                        '%' . $q . '%'
                    )
                    ->orWhere(
                        'u.name',
                        'like',
                        '%' . $q . '%'
                    );
            });
        }

        return view('booking-review', [
            'page' => 'bookings',
            'role' => 'admin',
            'selected' => null,
            'rows' => $rows
                ->paginate(20)
                ->withQueryString(),
            'reviewCount' => self::reviewQuery()->count(),
            'tab' => $tab,
            'q' => $q,
        ]);
    }

    public function show(int $id)
    {
        B::change(
            $id,
            static fn ($booking, $trip) => null
        );

        $booking = $this->rows()
            ->where('b.id', $id)
            ->first();

        abort_unless($booking, 404);

        $canApprove =
            $booking->status === 'pending'
            && $booking->payment_status === 'submitted'
            && $booking->trip_status === 'scheduled'
            && strtotime($booking->expires_at) > time()
            && strtotime($booking->scheduled_departure)
                > now()->addMinutes(
                    (int) config(
                        'transpolink.cutoff_minutes',
                        30
                    )
                )->timestamp;

        return view('booking-review', [
            'page' => 'bookings',
            'role' => 'admin',
            'selected' => $booking,
            'canApprove' => $canApprove,
            'members' => json_decode(
                $booking->passengers_json ?? '[]',
                true
            ) ?: [],
            'reviewCount' => self::reviewQuery()->count(),
        ]);
    }

    public function notifications()
    {
        return response()
            ->json(self::snapshot())
            ->header('Cache-Control', 'private, no-store');
    }

    public function decision(Request $request, int $id)
    {
        $request->validate([
            'action' =>
                'required|in:approve,reject,refund,checkin,noshow',

            'payment_verified' =>
                'exclude_unless:action,approve|required|accepted',

            'note' =>
                'nullable|required_if:action,reject|string|max:500',
        ]);

        app(PortalController::class)->review(
            $request,
            $id
        );

        return redirect('/admin/bookings/' . $id)
            ->with('success', 'Booking review saved.');
    }

    public function proof(Request $request, int $id)
    {
        $booking = DB::table('bookings')->find($id);

        abort_unless($booking, 404);

        abort_unless(
            $request->user()->role === 'admin'
            || (int) $booking->user_id
                === (int) $request->user()->id,
            403
        );

        $path = DB::table('booking_manifests')
            ->where('booking_id', $id)
            ->value('receipt_path');

        abort_unless(
            is_string($path)
            && preg_match(
                '#^booking-receipts/[A-Za-z0-9_.-]+$#',
                $path
            )
            && Storage::disk('local')->exists($path),
            404
        );

        $mime = Storage::disk('local')->mimeType($path);

        abort_unless(
            in_array(
                $mime,
                ['image/jpeg', 'image/png'],
                true
            ),
            415
        );

        return Storage::disk('local')->response(
            $path,
            'payment-proof',
            [
                'Content-Type' => $mime,
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
                'Content-Security-Policy' =>
                    "default-src 'none'; sandbox",
            ],
            'inline'
        );
    }
}
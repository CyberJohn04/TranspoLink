<?php

namespace App\Http\Controllers;

use App\Services\BookingService as B;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class XenditCheckoutController extends Controller
{
    private function bookingFor(Request $request, int $id)
    {
        $booking = DB::table('bookings')->find($id);

        abort_unless(
            $booking &&
            (int) $booking->user_id === (int) $request->user()->id,
            404
        );

        return $booking;
    }

    private function apiKey(): string
    {
        $key = trim((string) config('transpolink.xendit_secret_key'));

        if ($key === '') {
            abort(503, 'GCash checkout is not configured.');
        }

        return $key;
    }

    private function siteUrl(string $path): string
    {
        $base = rtrim((string) config('app.url'), '/');

        if (
            !filter_var($base, FILTER_VALIDATE_URL) ||
            strtolower((string) parse_url($base, PHP_URL_SCHEME)) !== 'https'
        ) {
            abort(503, 'The checkout return URL must use HTTPS.');
        }

        return $base . $path;
    }

    public function start(Request $request, int $id)
    {
        $key = $this->apiKey();

        /*
         * Lock the trip first, following BookingService::change().
         * A repeat click reuses the same active Xendit checkout.
         */
        $checkoutUrl = DB::transaction(function () use ($request, $id, $key) {
            $owner = $this->bookingFor($request, $id);

            $trip = DB::table('trips')
                ->where('id', $owner->trip_id)
                ->lockForUpdate()
                ->first();

            abort_unless($trip, 404);

            B::expire((int) $trip->id);

            $booking = DB::table('bookings')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (
                !$booking ||
                $booking->status !== 'pending' ||
                !in_array($booking->payment_status, ['unpaid', 'rejected'], true) ||
                $trip->status !== 'scheduled' ||
                strtotime($booking->expires_at) <= time()
            ) {
                B::fail('This booking is no longer available for payment.');
            }

            if ($booking->xendit_session_id) {
                /*
                 * Verify the saved session before reusing its link.
                 * Do not create a second payment while an active one exists.
                 */
                $existing = Http::withBasicAuth($key, '')
                    ->acceptJson()
                    ->timeout(12)
                    ->get(
                        'https://api.xendit.co/sessions/' .
                        rawurlencode($booking->xendit_session_id)
                    );

                if (!$existing->successful()) {
                    B::fail(
                        'Unable to check the existing checkout. Please try again.'
                    );
                }

                $session = $existing->json();

                if (
                    ($session['payment_session_id'] ?? null) !==
                        $booking->xendit_session_id ||
                    ($session['reference_id'] ?? null) !==
                        $booking->xendit_reference
                ) {
                    B::fail('Checkout verification failed.');
                }

                if (($session['status'] ?? null) === 'ACTIVE') {
                    $url = (string) $booking->xendit_checkout_url;

                    if (filter_var($url, FILTER_VALIDATE_URL)) {
                        return $url;
                    }

                    B::fail('Checkout link is unavailable.');
                }

                if (($session['status'] ?? null) === 'COMPLETED') {
                    B::fail(
                        'Payment was received. Open the payment status page to verify it.'
                    );
                }

                /*
                 * Only EXPIRED or CANCELED sessions may be replaced.
                 * The booking itself must still have enough hold time.
                 */
                if (
                    !in_array(
                        $session['status'] ?? null,
                        ['EXPIRED', 'CANCELED'],
                        true
                    )
                ) {
                    B::fail('Checkout status is unavailable. Please try again.');
                }
            }

            $secondsLeft = strtotime($booking->expires_at) - time();

            // Allow a buffer beyond Xendit's 10-minute minimum.
            if ($secondsLeft < 11 * 60) {
                B::fail(
                    'Not enough time remains on this reservation to start ' .
                    'GCash checkout. Please choose an available trip again.'
                );
            }

            $reference = substr(
                $booking->reference . '-' . strtoupper(bin2hex(random_bytes(3))),
                0,
                64
            );

            $payload = [
                'reference_id' => $reference,
                'session_type' => 'PAY',
                'mode' => 'PAYMENT_LINK',
                'amount' => (float) $booking->amount,
                'currency' => 'PHP',
                'country' => 'PH',
                'description' => 'TranspoLink booking ' . $booking->reference,
                'allowed_payment_channels' => ['GCASH'],
                'expires_at' => date(
                    DATE_ATOM,
                    strtotime($booking->expires_at)
                ),
                'success_return_url' => $this->siteUrl(
                    '/bookings/' . $id . '/xendit/status'
                ),
                'cancel_return_url' => $this->siteUrl(
                    '/bookings/' . $id . '/xendit/status'
                ),
            ];

            $response = Http::withBasicAuth($key, '')
                ->acceptJson()
                ->asJson()
                ->timeout(12)
                ->post('https://api.xendit.co/sessions', $payload);

            if (!$response->successful()) {
                Log::warning('Xendit session creation failed', [
                    'booking_id' => $id,
                    'http_status' => $response->status(),
                    'error_code' => $response->json('error_code'),
                ]);

                B::fail(
                    'GCash checkout is temporarily unavailable. Please try again.'
                );
            }

            $sessionId = (string) $response->json('payment_session_id');
            $url = (string) $response->json('payment_link_url');

            if (
                !str_starts_with($sessionId, 'ps-') ||
                !filter_var($url, FILTER_VALIDATE_URL) ||
                strtolower((string) parse_url($url, PHP_URL_SCHEME)) !== 'https' ||
                $response->json('reference_id') !== $reference
            ) {
                B::fail('Incomplete checkout response. Please contact SMTC.');
            }

            DB::table('bookings')->where('id', $id)->update([
                'xendit_session_id' => $sessionId,
                'xendit_reference' => $reference,
                'xendit_checkout_url' => $url,
                'payment_method' => 'GCash',
                'updated_at' => now(),
            ]);

            B::audit('payment.checkout_started', 'booking:' . $id);

            return $url;
        }, 3);

        return redirect()->away($checkoutUrl);
    }

    public function status(Request $request, int $id)
    {
        $booking = $this->bookingFor($request, $id);

        if (!$booking->xendit_session_id) {
            return redirect('/bookings/' . $id . '/payment')
                ->with('error', 'No GCash checkout was started.');
        }

        $response = Http::withBasicAuth($this->apiKey(), '')
            ->acceptJson()
            ->timeout(12)
            ->get(
                'https://api.xendit.co/sessions/' .
                rawurlencode($booking->xendit_session_id)
            );

        if (!$response->successful()) {
            return redirect('/bookings/' . $id . '/payment')
                ->with(
                    'error',
                    'Could not verify payment yet. Please check again shortly.'
                );
        }

        $session = $response->json();

        $matches =
            ($session['payment_session_id'] ?? null) ===
                $booking->xendit_session_id &&
            ($session['reference_id'] ?? null) ===
                $booking->xendit_reference &&
            ($session['currency'] ?? null) === 'PHP' &&
            ($session['session_type'] ?? null) === 'PAY' &&
            ($session['mode'] ?? null) === 'PAYMENT_LINK' &&
            isset($session['amount']) &&
            (int) round(((float) $session['amount']) * 100) ===
                (int) round(((float) $booking->amount) * 100);

        if (!$matches) {
            Log::error('Xendit session mismatch', [
                'booking_id' => $id,
                'session_id' => $booking->xendit_session_id,
            ]);

            abort(409, 'Payment details did not match the booking.');
        }

        if (($session['status'] ?? null) !== 'COMPLETED') {
            return redirect('/bookings/' . $id . '/payment')
                ->with(
                    'error',
                    'Payment is not confirmed yet. If you paid, check again shortly.'
                );
        }

        B::change($id, function ($locked, $trip) use ($request, $session) {
            abort_unless(
                (int) $locked->user_id === (int) $request->user()->id,
                403
            );

            if (
                $locked->xendit_session_id !==
                    ($session['payment_session_id'] ?? null) ||
                $locked->xendit_reference !==
                    ($session['reference_id'] ?? null)
            ) {
                abort(409, 'Checkout session changed. Please contact SMTC.');
            }

            if (
                $locked->status === 'confirmed' &&
                $locked->payment_status === 'paid'
            ) {
                return;
            }

            $canConfirm =
                $locked->status === 'pending' &&
                strtotime($locked->expires_at) > time() &&
                $trip->status === 'scheduled' &&
                strtotime($trip->scheduled_departure) >
                    now()->addMinutes(
                        (int) config('transpolink.cutoff_minutes')
                    )->timestamp;

            DB::table('bookings')
                ->where('id', $locked->id)
                ->update([
                    'status' => $canConfirm
                        ? 'confirmed'
                        : $locked->status,
                    'payment_status' => $canConfirm
                        ? 'paid'
                        : 'review_required',
                    'payment_method' => 'GCash',
                    'payment_reference' =>
                        $session['payment_session_id'],
                    'paid_at' => now(),
                    'refund_status' => $canConfirm
                        ? $locked->refund_status
                        : 'requested',
                    'updated_at' => now(),
                ]);

            B::audit(
                $canConfirm
                    ? 'payment.xendit_confirmed'
                    : 'payment.xendit_requires_review',
                'booking:' . $locked->id
            );
        });

        $fresh = DB::table('bookings')->find($id);

        return redirect('/bookings/' . $id)->with(
            $fresh->status === 'confirmed' ? 'success' : 'error',
            $fresh->status === 'confirmed'
                ? 'GCash payment verified. Your booking is confirmed.'
                : 'GCash payment was received, but the reservation is no ' .
                  'longer valid. Contact SMTC for seat or refund review.'
        );
    }
}
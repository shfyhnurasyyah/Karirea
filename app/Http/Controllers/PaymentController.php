<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;

class PaymentController extends Controller
{
    public function __construct()
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized  = config('midtrans.is_sanitized');
        Config::$is3ds        = config('midtrans.is_3ds');
    }

    // Halaman checkout (view dibuat di Langkah 7)
    public function checkout()
    {
        return view('payment.checkout', [
            'clientKey' => config('midtrans.client_key'),
        ]);
    }

    // Membuat order + Snap token
    public function createToken(Request $request)
    {
        $request->validate([
            'amount' => 'required|integer|min:1000',
        ]);

        $orderId = 'KRR-' . time() . '-' . Str::upper(Str::random(5));
        $user    = $request->user();

        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => (int) $request->amount,
            ],
            'customer_details' => [
                'first_name' => $user->name ?? 'Guest',
                'email'      => $user->email ?? 'guest@example.com',
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        Payment::create([
            'order_id'     => $orderId,
            'gross_amount' => (int) $request->amount,
            'status'       => 'pending',
            'snap_token'   => $snapToken,
        ]);

        return response()->json([
            'snap_token' => $snapToken,
            'order_id'   => $orderId,
        ]);
    }

    // Notifikasi dari Midtrans (webhook)
    public function callback(Request $request)
    {
        $serverKey = config('midtrans.server_key');
        $signature = hash(
            'sha512',
            $request->order_id . $request->status_code . $request->gross_amount . $serverKey
        );

        if ($signature !== $request->signature_key) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $payment = Payment::where('order_id', $request->order_id)->first();

        if (! $payment) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $transaction = $request->transaction_status;
        $fraud       = $request->fraud_status;

        if ($transaction === 'capture') {
            $status = $fraud === 'accept' ? 'paid' : 'pending';
        } elseif ($transaction === 'settlement') {
            $status = 'paid';
        } elseif ($transaction === 'pending') {
            $status = 'pending';
        } elseif (in_array($transaction, ['deny', 'cancel'])) {
            $status = 'failed';
        } elseif ($transaction === 'expire') {
            $status = 'expired';
        } else {
            $status = $payment->status;
        }

        $payment->update(['status' => $status]);

        return response()->json(['message' => 'OK']);
    }
}
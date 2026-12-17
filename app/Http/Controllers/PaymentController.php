<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\CoreApi;
use Midtrans\Snap;
use Midtrans\Transaction;

class PaymentController extends Controller
{
    private const HARGA_CV = 19000;

    public function __construct()
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized  = config('midtrans.is_sanitized');
        Config::$is3ds        = config('midtrans.is_3ds');
    }

    public function checkout()
    {
        return view('payment.checkout', ['clientKey' => config('midtrans.client_key')]);
    }

    public function createToken(Request $request)
    {
        $request->validate(['amount' => 'required|integer|min:1000']);

        $orderId = 'KRR-' . time() . '-' . Str::upper(Str::random(5));
        $user    = $request->user();

        $snapToken = Snap::getSnapToken([
            'transaction_details' => ['order_id' => $orderId, 'gross_amount' => (int) $request->amount],
            'customer_details'    => [
                'first_name' => $user->name ?? 'Guest',
                'email'      => $user->email ?? 'guest@example.com',
            ],
        ]);

        Payment::create([
            'order_id'     => $orderId,
            'gross_amount' => (int) $request->amount,
            'status'       => 'pending',
            'snap_token'   => $snapToken,
        ]);

        return response()->json(['snap_token' => $snapToken, 'order_id' => $orderId]);
    }

    public function qris(Cv $cv)
    {
        $payments = Payment::where('cv_id', $cv->getKey());

        // Sudah lunas: jangan tagih lagi
        if ((clone $payments)->where('status', 'paid')->exists()) {
            return response()->json(['status' => 'paid']);
        }

        // Pakai QR yang masih aktif supaya refresh tidak membuat transaksi baru
        $payment = $payments->where('status', 'pending')
            ->where('created_at', '>', now()->subMinutes(14))
            ->latest()->first();

        if (! $payment) {
            $orderId = 'KRR-' . time() . '-' . Str::upper(Str::random(5));

            $res = CoreApi::charge([
                'payment_type'        => 'qris',
                'transaction_details' => ['order_id' => $orderId, 'gross_amount' => self::HARGA_CV],
                'custom_expiry'       => ['expiry_duration' => 15, 'unit' => 'minute'],
            ]);

            $payment = Payment::create([
                'cv_id'        => $cv->getKey(),
                'order_id'     => $orderId,
                'gross_amount' => self::HARGA_CV,
                'status'       => 'pending',
                'snap_token'   => $res->actions[0]->url, // URL gambar QR
            ]);
        }

        return response()->json([
            'status'   => 'pending',
            'qr_url'   => $payment->snap_token,
            'order_id' => $payment->order_id,
        ]);
    }

    public function status(string $orderId)
    {
        $payment = Payment::where('order_id', $orderId)->firstOrFail();
        $status  = $this->petakan(Transaction::status($orderId)->transaction_status);
        $payment->update(['status' => $status]);

        return response()->json(['status' => $status]);
    }

    // Notifikasi dari Midtrans (webhook)
    public function callback(Request $request)
    {
        $signature = hash('sha512',
            $request->order_id . $request->status_code . $request->gross_amount . config('midtrans.server_key'));

        if (! hash_equals($signature, (string) $request->signature_key)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $payment = Payment::where('order_id', $request->order_id)->firstOrFail();
        $payment->update(['status' => $request->transaction_status === 'capture' && $request->fraud_status === 'accept'
            ? 'paid' : $this->petakan($request->transaction_status)]);

        return response()->json(['message' => 'OK']);
    }

    private function petakan(string $transaction): string
    {
        return match ($transaction) {
            'settlement'     => 'paid',
            'expire'         => 'expired',
            'deny', 'cancel' => 'failed',
            default          => 'pending',
        };
    }
}
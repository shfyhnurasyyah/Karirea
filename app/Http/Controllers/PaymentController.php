<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
        if (! in_array($cv->status, ['selesai', 'dibayar'], true)) {
            return response()->json(['message' => 'CV belum siap untuk pembayaran.'], 422);
        }

        if ($cv->status === 'dibayar') {
            return response()->json(['status' => 'paid']);
        }

        if (blank($cv->email) || blank($cv->no_hp)) {
            return response()->json(['message' => 'Simpan kontak sebelum membuat pembayaran.'], 422);
        }

        $payments = Payment::where('cv_id', $cv->getKey());

        // Sudah lunas: jangan tagih lagi
        $paidPayment = (clone $payments)->where('status', 'paid')->first();
        if ($paidPayment) {
            $this->syncPaymentStatus($paidPayment, 'paid');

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
        $transaction = Transaction::status($orderId);

        if (
            (string) $transaction->order_id !== $payment->order_id
            || number_format((float) $transaction->gross_amount, 2, '.', '') !== number_format((float) $payment->gross_amount, 2, '.', '')
        ) {
            abort(422, 'Data transaksi tidak cocok.');
        }

        $status = $transaction->transaction_status === 'capture' && $transaction->fraud_status === 'accept'
            ? 'paid'
            : $this->petakan($transaction->transaction_status);
        $this->syncPaymentStatus($payment, $status);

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
        if (number_format((float) $request->gross_amount, 2, '.', '') !== number_format((float) $payment->gross_amount, 2, '.', '')) {
            return response()->json(['message' => 'Nominal transaksi tidak cocok'], 422);
        }

        $status = $request->transaction_status === 'capture' && $request->fraud_status === 'accept'
            ? 'paid'
            : $this->petakan($request->transaction_status);
        $this->syncPaymentStatus($payment, $status);

        return response()->json(['message' => 'OK']);
    }

    private function syncPaymentStatus(Payment $payment, string $status): void
    {
        DB::transaction(function () use ($payment, $status): void {
            $payment->refresh();

            if ($payment->status === 'paid' && $status !== 'paid') {
                return;
            }

            $payment->update(['status' => $status]);

            if ($status !== 'paid' || ! $payment->cv_id) {
                return;
            }

            $cv = Cv::query()->lockForUpdate()->find($payment->cv_id);
            if ($cv && $cv->status === 'selesai') {
                $cv->update([
                    'status' => 'dibayar',
                    'paid_at' => $cv->paid_at ?? now(),
                ]);
            }
        });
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
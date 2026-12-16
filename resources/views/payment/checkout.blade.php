<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Checkout - Karirea</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f8; display: flex; justify-content: center; padding-top: 60px; }
        .card { background: #fff; padding: 32px; border-radius: 12px; width: 360px; box-shadow: 0 2px 10px rgba(0,0,0,.08); }
        h2 { margin-top: 0; }
        label { display: block; margin-bottom: 6px; font-size: 14px; }
        input { width: 100%; padding: 10px; margin-bottom: 16px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #2563eb; color: #fff; border: 0; border-radius: 6px; font-size: 16px; cursor: pointer; }
        button:disabled { background: #93a8d8; cursor: not-allowed; }
        #pesan { margin-top: 14px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Checkout</h2>
        <label for="amount">Nominal (Rp)</label>
        <input type="number" id="amount" value="10000" min="1000">
        <button id="pay-button">Bayar Sekarang</button>
        <div id="pesan"></div>
    </div>

    <script
        src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
        data-client-key="{{ $clientKey }}"></script>

    <script>
        const tombol = document.getElementById('pay-button');
        const pesan  = document.getElementById('pesan');

        tombol.addEventListener('click', async function () {
            tombol.disabled = true;
            pesan.textContent = 'Menyiapkan pembayaran...';

            try {
                const res = await fetch("{{ route('payment.token') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ amount: document.getElementById('amount').value })
                });

                if (!res.ok) throw new Error('Gagal membuat transaksi (' + res.status + ')');
                const data = await res.json();

                window.snap.pay(data.snap_token, {
                    onSuccess: function () { pesan.textContent = 'Pembayaran berhasil.'; tombol.disabled = false; },
                    onPending: function () { pesan.textContent = 'Menunggu pembayaran.'; tombol.disabled = false; },
                    onError:   function () { pesan.textContent = 'Pembayaran gagal.'; tombol.disabled = false; },
                    onClose:   function () { pesan.textContent = 'Popup ditutup sebelum selesai.'; tombol.disabled = false; }
                });
            } catch (e) {
                pesan.textContent = e.message;
                tombol.disabled = false;
            }
        });
    </script>
</body>
</html>
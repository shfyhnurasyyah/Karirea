<!DOCTYPE html>
<html lang="id" class="theme-cv">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#f4f8f8" />
    <title>Checkout CV — KARIREA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>
  <body class="theme-cv min-h-screen bg-muted antialiased">
    <header class="border-b border-border bg-background">
      <div class="mx-auto flex max-w-5xl items-center justify-between px-5 py-3 sm:px-6 sm:py-4">
        <a href="{{ route('landing') }}" class="flex items-center gap-2 font-heading text-lg font-bold text-foreground" aria-label="KARIREA, kembali ke beranda">
          <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary text-primary-foreground" aria-hidden="true">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="m12 3 1.9 5.8L20 11l-6.1 2.2L12 19l-2-5.8L4 11l6-2.2L12 3Z" />
              <path d="m19 14 1 2.5 2.5 1-2.5 1L19 21l-1-2.5-2.5-1 2.5-1 1-2.5Z" />
            </svg>
          </span>
          KARIREA
        </a>
        <span class="text-sm text-muted-foreground">Checkout aman</span>
      </div>
    </header>

    <main class="mx-auto w-full max-w-md space-y-5 px-4 py-7 sm:py-10">
      <section class="rounded-xl bg-card p-5 shadow-sm sm:p-6">
        <div class="flex items-center justify-between gap-3">
          <h1 class="font-heading text-lg font-semibold text-card-foreground">Ringkasan pesanan</h1>
          <span class="rounded-full bg-secondary px-3 py-1 text-xs font-semibold text-primary">CV ATS</span>
        </div>
        <p class="mt-1 text-sm text-muted-foreground">{{ $cv->target_posisi ?: 'Optimasi CV' }}</p>
        <div class="mt-5 space-y-3 border-b border-border pb-5 text-sm">
          <div class="flex justify-between gap-4"><span class="text-muted-foreground">Optimasi isi CV</span><span class="font-medium text-card-foreground">Rp19.000</span></div>
          <div class="flex justify-between gap-4"><span class="text-muted-foreground">Skor ATS &amp; rekomendasi</span><span class="font-medium text-card-foreground">Termasuk</span></div>
          <div class="flex justify-between gap-4"><span class="text-muted-foreground">Unduh PDF</span><span class="font-medium text-card-foreground">Termasuk</span></div>
        </div>
        <div class="mt-4 flex justify-between font-heading text-lg font-bold text-card-foreground">
          <span>Total</span><span class="text-primary">Rp19.000</span>
        </div>
      </section>

      <section class="rounded-xl bg-card p-5 text-center shadow-sm sm:p-6">
        <h2 class="font-heading font-semibold text-card-foreground">Pembayaran QRIS</h2>
        <p class="text-sm text-muted-foreground">Scan dengan e-wallet atau m-banking</p>
        <img id="qris" alt="Kode QRIS" class="mx-auto mt-5 hidden w-56 rounded-lg bg-white p-2" />
        <p id="payment-status" role="status" class="mt-4 rounded-lg bg-accent p-3 text-sm text-accent-foreground">Membuat QRIS...</p>
        <a href="{{ route('cv.result', $cv) }}" class="mt-4 inline-block font-semibold text-primary underline">Kembali ke hasil CV</a>
      </section>
    </main>

    <script>
      (async () => {
        const qris = document.getElementById('qris');
        const teks = document.getElementById('payment-status');
        const lunas = () => { qris.classList.add('hidden'); teks.textContent = 'Pembayaran berhasil ✅'; };

        try {
          const res = await fetch("{{ route('cv.qris', $cv) }}", {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}", 'Accept': 'application/json' }
          });
          if (!res.ok) throw new Error();
          const data = await res.json();

          if (data.status === 'paid') return lunas();

          qris.src = data.qr_url;
          qris.classList.remove('hidden');
          teks.textContent = 'Menunggu pembayaran...';
          console.log('URL QR:', data.qr_url);

          const cek = setInterval(async () => {
            const r = await fetch("{{ url('/payment/status') }}/" + data.order_id);
            if (!r.ok) return;
            const { status } = await r.json();
            if (status === 'pending') return;

            clearInterval(cek);
            if (status === 'paid') return lunas();
            qris.classList.add('hidden');
            teks.textContent = 'QRIS tidak berlaku. Muat ulang halaman.';
          }, 5000);
        } catch (e) {
          teks.textContent = 'Gagal membuat QRIS. Muat ulang halaman.';
        }
      })();
    </script>
  </body>
</html>
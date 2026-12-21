@php
  $contact = is_array(data_get($cv->feedback_ai, 'cv.contact')) ? data_get($cv->feedback_ai, 'cv.contact') : [];
  $email = old('email', $cv->email ?? data_get($contact, 'email', ''));
  $phone = old('phone', $cv->no_hp ?? data_get($contact, 'phone', ''));
  $isPaid = $cv->status === 'dibayar';
  $hasContact = filled($cv->email) && filled($cv->no_hp);
@endphp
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
        <a href="{{ route('cv.result', $cv) }}" class="text-sm font-semibold text-primary hover:underline">Kembali ke hasil CV</a>
      </div>
    </header>

    <main class="mx-auto w-full max-w-5xl px-4 py-7 sm:px-6 sm:py-10">
      @if (session('checkout_notice'))
        <div class="mb-6 rounded-xl border border-amber-300 bg-amber-50 p-4 text-sm text-amber-900" role="status">
          <p class="font-semibold">{{ session('checkout_notice') }}</p>
        </div>
      @endif

      @if ($isPaid)
        <div class="mb-6 flex flex-col gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-5 text-sm text-emerald-900 sm:flex-row sm:items-center sm:justify-between" role="status">
          <div>
            <p class="font-semibold">Pembayaran sudah dikonfirmasi</p>
            <p class="mt-0.5 text-emerald-800">CV PDF kamu sudah terbuka dan dapat langsung diunduh.</p>
          </div>
          <div class="flex flex-wrap gap-2">
            <a href="{{ route('cv.download', $cv) }}" class="inline-flex min-h-10 items-center justify-center rounded-lg bg-primary px-4 text-sm font-semibold text-primary-foreground shadow-sm transition hover:brightness-95">
              Unduh PDF
            </a>
            <a href="{{ route('cv.result', $cv) }}" class="inline-flex min-h-10 items-center justify-center rounded-lg border border-emerald-300 bg-white px-4 text-sm font-semibold text-emerald-900 hover:bg-emerald-100">
              Lihat hasil CV
            </a>
          </div>
        </div>
      @endif

      <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-2">
        <section class="rounded-xl bg-card p-5 shadow-sm sm:p-7">
          <p class="text-sm font-semibold text-primary">LANGKAH TERAKHIR</p>
          <h1 class="mt-2 font-heading text-2xl font-bold text-foreground sm:text-3xl">Siapkan hasil terbaikmu</h1>
          <p class="mt-2 text-sm leading-6 text-muted-foreground">Masukkan kontak untuk menerima pembaruan pesanan dan akses unduhan CV.</p>

          @if ($errors->any())
            <div class="mt-5 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800" role="alert">
              <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form id="checkout-form" action="{{ route('cv.checkout.store', $cv) }}" method="POST" class="mt-7 space-y-5">
            @csrf
            <div>
              <label for="phone" class="text-sm font-semibold text-foreground">Nomor WhatsApp</label>
              <input id="phone" name="phone" type="tel" autocomplete="tel" value="{{ $phone }}" placeholder="Contoh: 0812 3456 7890" required class="mt-2 min-h-11 w-full rounded-lg border border-input bg-background px-3 text-sm text-foreground placeholder:text-muted-foreground focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20" />
              @error('phone')
                <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
              @enderror
            </div>
            <div>
              <label for="email" class="text-sm font-semibold text-foreground">Email</label>
              <input id="email" name="email" type="email" autocomplete="email" value="{{ $email }}" placeholder="kamu@email.com" required class="mt-2 min-h-11 w-full rounded-lg border border-input bg-background px-3 text-sm text-foreground placeholder:text-muted-foreground focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20" />
              @error('email')
                <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
              @enderror
            </div>
            <label class="flex gap-3 rounded-lg bg-secondary p-4 text-sm leading-5 text-secondary-foreground">
              <input type="checkbox" name="contact_consent" value="1" required @checked(old('contact_consent', $hasContact)) class="mt-1 h-4 w-4 shrink-0 accent-primary" />
              <span>Saya setuju data kontak digunakan untuk pembaruan pesanan dan akses unduhan CV ini.</span>
            </label>
            <button type="submit" class="min-h-11 w-full rounded-lg bg-primary px-5 font-semibold text-primary-foreground transition hover:brightness-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
              {{ $isPaid ? 'Perbarui kontak' : 'Simpan kontak & lanjut ke pembayaran' }}
            </button>
          </form>
        </section>

        <aside class="space-y-5">
          <section class="rounded-xl bg-card p-5 shadow-sm sm:p-6">
            <div class="flex items-center justify-between gap-3">
              <h2 class="font-heading text-lg font-semibold text-card-foreground">Ringkasan pesanan</h2>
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
            <img id="qris" alt="Kode QRIS pembayaran" class="mx-auto mt-5 hidden w-56 rounded-lg bg-white p-2" />
            <p id="payment-status" role="status" aria-live="polite" class="mt-4 rounded-lg bg-accent p-3 text-sm text-accent-foreground">
              {{ $isPaid ? 'Pembayaran sudah dikonfirmasi.' : ($hasContact ? 'Membuat QRIS...' : 'Simpan kontak terlebih dahulu untuk membuat QRIS.') }}
            </p>
          </section>

          <section class="rounded-xl bg-secondary p-5">
            <p class="text-sm leading-6 text-secondary-foreground">Status pembayaran diperiksa langsung ke Midtrans. Unduhan PDF baru terbuka setelah pembayaran berhasil dikonfirmasi.</p>
          </section>
        </aside>
      </div>
    </main>

    <script>
      (() => {
        const hasContact = @json($hasContact);
        const isPaid = @json($isPaid);
        const qris = document.getElementById('qris');
        const statusText = document.getElementById('payment-status');
        let polling;

        if (!hasContact || isPaid) return;

        const checkPayment = async (orderId) => {
          try {
            const response = await fetch(@json(url('/payment/status')) + '/' + encodeURIComponent(orderId), {
              headers: { 'Accept': 'application/json' }
            });
            if (!response.ok) return 'unknown';

            const data = await response.json();
            if (data.status === 'paid') {
              statusText.textContent = 'Pembayaran berhasil dikonfirmasi. Memuat akses unduhan...';
              window.location.reload();
              return 'paid';
            } else if (data.status === 'expired' || data.status === 'failed') {
              statusText.textContent = 'QRIS sudah tidak berlaku. Muat ulang halaman untuk membuat QRIS baru.';
              qris.classList.add('hidden');
              clearInterval(polling);
              return data.status;
            }

            return data.status;
          } catch {
            statusText.textContent = 'Status pembayaran belum dapat diperiksa. Halaman akan mencoba kembali.';
            return 'unknown';
          }
        };

        (async () => {
          try {
            const response = await fetch(@json(route('cv.qris', $cv)), {
              method: 'POST',
              headers: {
                'X-CSRF-TOKEN': @json(csrf_token()),
                'Accept': 'application/json'
              }
            });
            const data = await response.json();
            if (!response.ok) {
              throw new Error(data.message || 'QRIS tidak dapat dibuat. Coba muat ulang halaman.');
            }

            if (data.status === 'paid') {
              window.location.reload();
              return;
            }

            if (!data.qr_url || !data.order_id) {
              throw new Error('Respons pembayaran tidak lengkap. Coba muat ulang halaman.');
            }

            qris.src = data.qr_url;
            qris.classList.remove('hidden');
            statusText.textContent = 'Menunggu pembayaran QRIS...';
            const initialStatus = await checkPayment(data.order_id);
            if (initialStatus !== 'paid' && initialStatus !== 'expired' && initialStatus !== 'failed') {
              polling = setInterval(() => checkPayment(data.order_id), 5000);
            }
          } catch (error) {
            statusText.textContent = error instanceof Error ? error.message : 'QRIS gagal dibuat. Coba muat ulang halaman.';
          }
        })();
      })();
    </script>
  </body>
</html>

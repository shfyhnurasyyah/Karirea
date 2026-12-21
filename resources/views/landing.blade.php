<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>KARIREA — Asisten Karier AI untuk Indonesia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet" />
    @vite('resources/css/app.css')
    <script src="https://code.iconify.design/iconify-icon/3.0.0/iconify-icon.min.js"></script>
  </head>
  <body class="theme-landing">
    <div class="min-h-screen w-full bg-background flex flex-col relative">
      <header class="border-b border-border bg-background">
        <div class="mx-auto flex w-full max-w-7xl items-center justify-between px-6 py-4">
          <div class="flex items-center gap-2 font-heading text-xl font-bold">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-primary text-primary-foreground">
              <iconify-icon icon="lucide:sparkles" class="text-lg"></iconify-icon>
            </span>KARIREA
          </div>
          <nav class="hidden items-center gap-7 text-sm font-medium lg:flex">
            <a href="#cara">Cara kerja</a>
            <a href="#template">Template</a>
            <a href="#faq">FAQ</a>
            <a href="{{ route('admin.login') }}" class="min-h-11 rounded-lg px-3 flex items-center">Masuk Admin</a>
            <a href="{{ route('mulai') }}" class="min-h-11 rounded-lg bg-primary px-5 font-semibold text-primary-foreground shadow-md flex items-center">Mulai gratis</a>
          </nav>
          <div class="flex items-center gap-2 lg:hidden">
            <a href="{{ route('mulai') }}" class="inline-flex min-h-10 items-center rounded-lg bg-primary px-4 text-sm font-semibold text-primary-foreground shadow-sm">Mulai gratis</a>
            <button
              id="mobileMenuToggle"
              type="button"
              aria-expanded="false"
              aria-controls="mobileMenu"
              aria-label="Buka menu navigasi"
              class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-border bg-card text-foreground"
            >
              <iconify-icon id="mobileMenuIcon" icon="lucide:menu" class="text-xl"></iconify-icon>
            </button>
          </div>
        </div>
        <nav id="mobileMenu" aria-label="Navigasi mobile" class="hidden border-t border-border bg-background px-6 py-4 lg:hidden">
          <div class="flex flex-col gap-3 text-sm font-medium">
            <a href="#cara" class="py-1.5">Cara kerja</a>
            <a href="#template" class="py-1.5">Template</a>
            <a href="#faq" class="py-1.5">FAQ</a>
            <a href="{{ route('admin.login') }}" class="py-1.5 text-primary font-semibold">Masuk Admin</a>
            <a href="{{ route('mulai') }}" class="mt-1 inline-flex min-h-11 items-center justify-center rounded-lg bg-primary px-5 font-semibold text-primary-foreground shadow-sm">Mulai gratis</a>
          </div>
        </nav>
      </header>
      <main>
        <section class="mx-auto grid w-full max-w-7xl grid-cols-1 items-center gap-12 px-6 py-16 lg:grid-cols-2 lg:py-24">
          <div>
            <div class="mb-5 inline-flex items-center gap-2 rounded-full bg-secondary px-4 py-2 text-sm font-semibold text-primary">
              <iconify-icon icon="lucide:zap"></iconify-icon>Asisten karier AI untuk Indonesia
            </div>
            <h1 class="font-heading text-4xl font-bold leading-tight lg:text-6xl">CV yang siap dibaca ATS, lamaran yang tetap orisinal.</h1>
            <p class="mt-6 max-w-xl text-lg leading-8 text-muted-foreground">KARIREA membantu kamu merapikan CV dan mengecek kemiripan teks lamaran—tanpa membuat akun terlebih dahulu.</p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
              <a href="{{ route('cv.create') }}" class="min-h-11 rounded-lg bg-primary px-6 font-semibold text-primary-foreground shadow-md flex items-center justify-center">Perbaiki CV <iconify-icon icon="lucide:arrow-right" class="ml-2"></iconify-icon></a>
              <a href="{{ route('plagiat.create') }}" class="min-h-11 rounded-lg border border-border px-6 font-semibold flex items-center justify-center">Cek Plagiat</a>
            </div>
            <div class="mt-8 flex flex-wrap gap-5 text-sm text-muted-foreground">
              <span><iconify-icon icon="lucide:circle-check" class="mr-1 text-primary"></iconify-icon>Tanpa login</span>
              <span><iconify-icon icon="lucide:circle-check" class="mr-1 text-primary"></iconify-icon>Bahasa Indonesia</span>
              <span><iconify-icon icon="lucide:circle-check" class="mr-1 text-primary"></iconify-icon>Privasi terjaga</span>
            </div>
          </div>
          <div class="rounded-xl bg-secondary p-5 shadow-md">
            <div class="rounded-xl bg-card p-6 shadow-md">
              <div class="flex items-center justify-between border-b border-border pb-4">
                <span class="font-heading font-bold">Ringkasan kesiapan CV</span>
                <span class="rounded-full bg-secondary px-3 py-1 text-sm font-bold text-primary">ATS 86/100</span>
              </div>
              <div class="mt-6 grid grid-cols-2 gap-4">
                <div class="rounded-xl bg-muted p-4">
                  <iconify-icon icon="lucide:file-text" class="text-2xl text-primary"></iconify-icon>
                  <p class="mt-3 text-sm text-muted-foreground">Kata kunci</p>
                  <p class="font-heading text-2xl font-bold">24 cocok</p>
                </div>
                <div class="rounded-xl bg-accent p-4">
                  <iconify-icon icon="lucide:search-check" class="text-2xl text-primary"></iconify-icon>
                  <p class="mt-3 text-sm text-accent-foreground">Kemiripan</p>
                  <p class="font-heading text-2xl font-bold">3% kemiripan</p>
                </div>
              </div>
              <div class="mt-5 rounded-xl border border-border p-4">
                <div class="mb-3 flex items-center justify-between text-sm">
                  <span>Profil kandidat</span>
                  <span class="font-semibold text-primary">Lengkap</span>
                </div>
                <div class="h-3 rounded-full bg-muted">
                  <div class="h-3 w-5/6 rounded-full bg-primary"></div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <section id="cara" class="bg-muted py-16">
          <div class="mx-auto w-full max-w-7xl px-6">
            <div class="max-w-2xl">
              <p class="font-semibold text-primary">MUDAH DIMULAI</p>
              <h2 class="mt-2 font-heading text-3xl font-bold">Tiga langkah menuju lamaran yang lebih meyakinkan</h2>
            </div>
            <div class="mt-10 grid grid-cols-1 gap-5 md:grid-cols-3">
              <article class="rounded-xl bg-card p-6 shadow-md">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-secondary font-heading font-bold text-primary">01</span>
                <h3 class="mt-5 font-heading text-lg font-semibold">Masukkan bahanmu</h3>
                <p class="mt-2 text-sm leading-6 text-muted-foreground">Ketik, paste, atau unggah CV dan teks lamaran yang ingin kamu optimalkan.</p>
              </article>
              <article class="rounded-xl bg-card p-6 shadow-md">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-secondary font-heading font-bold text-primary">02</span>
                <h3 class="mt-5 font-heading text-lg font-semibold">Biarkan AI menganalisis</h3>
                <p class="mt-2 text-sm leading-6 text-muted-foreground">Kami memetakan struktur, kata kunci, keterbacaan, dan kemiripan teks.</p>
              </article>
              <article class="rounded-xl bg-card p-6 shadow-md">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-secondary font-heading font-bold text-primary">03</span>
                <h3 class="mt-5 font-heading text-lg font-semibold">Perbaiki dan unduh</h3>
                <p class="mt-2 text-sm leading-6 text-muted-foreground">Tinjau rekomendasi, pilih tampilan, lalu bawa pulang hasil terbaikmu.</p>
              </article>
            </div>
          </div>
        </section>

        <section id="template" class="mx-auto w-full max-w-7xl px-6 py-16">
          <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div class="max-w-2xl">
              <p class="font-semibold text-primary">TEMPLATE CV ATS</p>
              <h2 class="mt-2 font-heading text-3xl font-bold">Pilih gaya tampilan yang paling sesuai dengan industri</h2>
            </div>
            <a href="{{ route('cv.create') }}" class="inline-flex min-h-11 shrink-0 items-center justify-center rounded-lg border border-border px-5 text-sm font-semibold hover:bg-muted">Coba semua template</a>
          </div>
          <div class="mt-10 grid grid-cols-1 gap-5 md:grid-cols-3">
            <article class="rounded-xl border border-border bg-card p-6 shadow-sm">
              <div class="mb-4 h-24 rounded-lg bg-secondary p-4">
                <div class="h-2 w-1/2 rounded bg-primary"></div>
                <div class="mt-3 h-1.5 w-full rounded bg-border"></div>
                <div class="mt-2 h-1.5 w-4/5 rounded bg-border"></div>
              </div>
              <h3 class="font-heading text-lg font-semibold">Klasik</h3>
              <p class="mt-2 text-sm leading-6 text-muted-foreground">Tata letak bersih dan terstruktur rapi untuk korporasi, perbankan, serta posisi administrasi.</p>
            </article>
            <article class="rounded-xl border border-border bg-card p-6 shadow-sm">
              <div class="mb-4 h-24 rounded-lg border-t-4 border-primary bg-muted p-4">
                <div class="h-2 w-1/2 rounded bg-primary"></div>
                <div class="mt-3 h-1.5 w-full rounded bg-border"></div>
                <div class="mt-2 h-1.5 w-3/4 rounded bg-border"></div>
              </div>
              <h3 class="font-heading text-lg font-semibold">Modern</h3>
              <p class="mt-2 text-sm leading-6 text-muted-foreground">Aksen warna tegas di bagian atas dengan hierarki visual ringkas untuk startup dan teknologi.</p>
            </article>
            <article class="rounded-xl border border-border bg-card p-6 shadow-sm">
              <div class="mb-4 h-24 rounded-lg bg-accent p-4">
                <div class="h-2 w-1/2 rounded bg-primary"></div>
                <div class="mt-3 h-1.5 w-full rounded bg-card"></div>
                <div class="mt-2 h-1.5 w-2/3 rounded bg-card"></div>
              </div>
              <h3 class="font-heading text-lg font-semibold">Elegan</h3>
              <p class="mt-2 text-sm leading-6 text-muted-foreground">Tipografi serif klasik pada judul untuk menonjolkan kesan profesional di bidang kreatif dan manajerial.</p>
            </article>
          </div>
        </section>

        <section id="faq" class="mx-auto w-full max-w-3xl px-6 py-16">
          <p class="text-center font-semibold text-primary">PERTANYAAN UMUM</p>
          <h2 class="mt-2 text-center font-heading text-3xl font-bold">Yang perlu kamu tahu</h2>
          <div class="mt-8 space-y-3">
            <details class="rounded-xl border border-border bg-card p-5">
              <summary class="cursor-pointer font-heading font-semibold">Apakah saya harus membuat akun?</summary>
              <p class="mt-3 text-sm leading-6 text-muted-foreground">Tidak. Kamu bisa mulai menggunakan fitur publik langsung. Kontak hanya diperlukan sebelum pembayaran dan unduh.</p>
            </details>
            <details class="rounded-xl border border-border bg-card p-5">
              <summary class="cursor-pointer font-heading font-semibold">Apakah CV saya aman?</summary>
              <p class="mt-3 text-sm leading-6 text-muted-foreground">Dokumen diproses untuk memberikan analisis dan hasil yang kamu minta.</p>
            </details>
            <details class="rounded-xl border border-border bg-card p-5">
              <summary class="cursor-pointer font-heading font-semibold">Untuk siapa fitur Admin?</summary>
              <p class="mt-3 text-sm leading-6 text-muted-foreground">Area Admin disiapkan untuk tim HRD yang perlu membandingkan banyak CV dengan satu lowongan.</p>
            </details>
          </div>
        </section>
      </main>
      <footer class="border-t border-border">
        <div class="mx-auto flex w-full max-w-7xl flex-col gap-3 px-6 py-8 text-sm text-muted-foreground sm:flex-row sm:items-center sm:justify-between">
          <span>© 2026 KARIREA · Teman kariermu yang lebih siap.</span>
          <a href="{{ route('admin.login') }}" class="text-left font-semibold text-primary">Portal Admin</a>
        </div>
      </footer>
    </div>
    <script>
      const mobileMenuToggle = document.getElementById('mobileMenuToggle');
      const mobileMenu = document.getElementById('mobileMenu');
      const mobileMenuIcon = document.getElementById('mobileMenuIcon');

      if (mobileMenuToggle && mobileMenu) {
        mobileMenuToggle.addEventListener('click', () => {
          const isOpen = !mobileMenu.classList.contains('hidden');
          mobileMenu.classList.toggle('hidden', isOpen);
          mobileMenuToggle.setAttribute('aria-expanded', String(!isOpen));
          if (mobileMenuIcon) {
            mobileMenuIcon.setAttribute('icon', isOpen ? 'lucide:menu' : 'lucide:x');
          }
        });

        mobileMenu.querySelectorAll('a').forEach((link) => {
          link.addEventListener('click', () => {
            mobileMenu.classList.add('hidden');
            mobileMenuToggle.setAttribute('aria-expanded', 'false');
            if (mobileMenuIcon) {
              mobileMenuIcon.setAttribute('icon', 'lucide:menu');
            }
          });
        });
      }
    </script>
  </body>
</html>
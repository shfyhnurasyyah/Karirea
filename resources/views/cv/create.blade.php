<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Perbaiki CV — KARIREA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    @vite('resources/css/app.css')
    <script src="https://code.iconify.design/iconify-icon/3.0.0/iconify-icon.min.js"></script>
  </head>
  <body class="theme-cv">
    <div class="min-h-screen w-full bg-muted flex flex-col relative">
      <header class="bg-background border-b border-border">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
          <a href="{{ route('landing') }}" class="flex items-center gap-2 font-heading text-xl font-bold">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary text-primary-foreground">
              <iconify-icon icon="lucide:sparkles"></iconify-icon>
            </span>KARIREA
          </a>
          <span class="text-sm text-muted-foreground">Perbaiki CV</span>
        </div>
      </header>

      <main class="mx-auto w-full max-w-6xl flex-1 px-6 py-10">
        <div class="mb-8">
          <div class="flex items-center justify-between text-sm">
            <span class="font-semibold text-primary">Langkah 1 dari 3</span>
            <span class="text-muted-foreground">Data &amp; preferensi</span>
          </div>
          <div class="mt-3 flex gap-2">
            <div class="h-2 flex-1 rounded-full bg-primary"></div>
            <div class="h-2 flex-1 rounded-full bg-border"></div>
            <div class="h-2 flex-1 rounded-full bg-border"></div>
          </div>
        </div>

        <form id="cvForm" action="{{ route('cv.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 gap-6 lg:grid-cols-3">
          @csrf

          @if (session('sukses'))
            <div role="status" class="rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900 lg:col-span-3">
              <p class="font-semibold">{{ session('sukses') }}</p>
            </div>
          @endif

          @if ($errors->any())
            <div role="alert" class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800 lg:col-span-3">
              <p class="font-semibold">Periksa kembali data CV kamu:</p>
              <ul class="mt-2 list-inside list-disc">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <section class="rounded-xl bg-card p-6 shadow-md lg:col-span-2">
            <div class="flex items-start justify-between gap-4">
              <div>
                <h1 class="font-heading text-3xl font-bold text-balance">Ceritakan CV dan tujuan kariermu</h1>
                <p class="mt-2 text-muted-foreground">AI akan memakai informasi ini untuk membuat rekomendasi yang lebih relevan.</p>
              </div>
              <span class="hidden rounded-lg bg-secondary p-3 text-primary sm:block">
                <iconify-icon icon="lucide:file-text" class="text-2xl"></iconify-icon>
              </span>
            </div>

            <div class="mt-8">
              <label class="text-sm font-semibold">CV kamu</label>
              <div id="cvDropzone" class="mt-2 rounded-xl border-2 border-dashed border-input bg-muted p-8 text-center transition-colors">
                <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-xl bg-secondary text-primary">
                  <iconify-icon icon="lucide:upload" class="text-xl"></iconify-icon>
                </span>
                <p class="mt-3 font-semibold">Tarik file CV ke sini</p>
                <p class="mt-1 text-sm text-muted-foreground">PDF, TXT, atau Gambar — maksimal 10 MB</p>
                <label class="mt-4 inline-block cursor-pointer min-h-11 rounded-lg border border-border bg-card px-4 py-2.5 text-sm font-semibold">
                  Pilih file
                  <input id="fileCvInput" type="file" name="file_cv" accept=".pdf,.txt,.jpg,.jpeg,.png,.webp" class="hidden" />
                </label>
                <p id="cvFileName" class="mt-3 hidden text-xs font-semibold text-primary"></p>
              </div>
              <div class="my-5 flex items-center gap-3 text-sm text-muted-foreground">
                <div class="h-px flex-1 bg-border"></div>atau tempel teks CV<div class="h-px flex-1 bg-border"></div>
              </div>
              <textarea id="teksCvInput" name="teks_cv_asli" maxlength="4000"
                class="min-h-36 w-full rounded-xl border border-input bg-background p-4 text-sm outline-none"
                placeholder="Tempel ringkasan pengalaman, pendidikan, keahlian, dan pencapaianmu di sini..."
                oninput="document.getElementById('cvCharCount').innerText = this.value.length">{{ old('teks_cv_asli', session('prefill_cv.teks_cv_asli')) }}</textarea>
              <p class="mt-1 text-right text-xs text-muted-foreground"><span id="cvCharCount">{{ mb_strlen((string) old('teks_cv_asli', session('prefill_cv.teks_cv_asli', ''))) }}</span> / 4000 karakter</p>
            </div>

            <div class="mt-7 grid grid-cols-1 gap-5 md:grid-cols-2">
              <div>
                <label class="text-sm font-semibold">Target posisi <span class="text-red-500">*</span></label>
                <input type="text" name="target_posisi" value="{{ old('target_posisi', session('prefill_cv.target_posisi')) }}" required
                  class="mt-2 min-h-11 w-full rounded-lg border border-input bg-background px-3" placeholder="Contoh: Staff Administrasi">
              </div>
              <div>
                <label class="text-sm font-semibold">Level pengalaman</label>
                <select name="level_pengalaman" class="mt-2 min-h-11 w-full rounded-lg border border-input bg-background px-3">
                  <option value="Fresh Graduate" @selected(old('level_pengalaman', 'Fresh Graduate') === 'Fresh Graduate')>Fresh Graduate</option>
                  <option value="Career Switch" @selected(old('level_pengalaman') === 'Career Switch')>Career Switch (Pindah Karir)</option>
                  <option value="Experienced" @selected(old('level_pengalaman') === 'Experienced')>Experienced (Berpengalaman)</option>
                </select>
              </div>
              <div>
                <label class="text-sm font-semibold">Bahasa CV</label>
                <select name="bahasa_output" class="mt-2 min-h-11 w-full rounded-lg border border-input bg-background px-3">
                  <option value="Bahasa Indonesia" @selected(old('bahasa_output', 'Bahasa Indonesia') === 'Bahasa Indonesia')>Bahasa Indonesia</option>
                  <option value="English" @selected(old('bahasa_output') === 'English')>English (Internasional)</option>
                </select>
              </div>
              <div class="rounded-xl bg-secondary p-4">
                <div class="flex items-center justify-between">
                  <div>
                    <p class="text-sm font-semibold">Gunakan lowongan spesifik</p>
                    <p class="mt-1 text-xs text-secondary-foreground">Tambahkan kata kunci dari job description</p>
                  </div>
                  <label class="relative inline-flex cursor-pointer items-center">
                    <input id="pakaiLowonganToggle" type="checkbox" name="pakai_lowongan_spesifik" value="1" class="peer sr-only"
                      @checked(old('pakai_lowongan_spesifik'))
                      onchange="document.getElementById('lowonganBox').classList.toggle('hidden', !this.checked)">
                    <div class="h-6 w-11 rounded-full bg-border peer-checked:bg-primary transition-colors"></div>
                    <div class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-card transition-transform peer-checked:translate-x-5"></div>
                  </label>
                </div>
              </div>
            </div>

            <div id="lowonganBox" class="{{ old('pakai_lowongan_spesifik') || old('deskripsi_lowongan') ? '' : 'hidden' }} mt-5">
              <div class="flex items-center justify-between gap-2">
                <label class="text-sm font-semibold">Deskripsi lowongan <span class="font-normal text-muted-foreground">(opsional)</span></label>
                <label class="cursor-pointer text-xs font-semibold text-primary">
                  Upload Flyer (PDF/IMG)
                  <input id="fileLowonganInput" type="file" name="file_lowongan" accept=".pdf,image/*" class="hidden" />
                </label>
              </div>
              <p id="lowonganFileName" class="mt-1.5 hidden text-xs font-semibold text-primary"></p>
              <textarea id="deskripsiLowonganInput" name="deskripsi_lowongan" maxlength="3000"
                class="mt-2 min-h-28 w-full rounded-xl border border-input bg-background p-4 text-sm"
                placeholder="Tempel deskripsi pekerjaan untuk mencocokkan kata kunci..."
                oninput="document.getElementById('jobCharCount').innerText = this.value.length">{{ old('deskripsi_lowongan') }}</textarea>
              <p class="mt-1 text-right text-xs text-muted-foreground"><span id="jobCharCount">{{ mb_strlen((string) old('deskripsi_lowongan', '')) }}</span> / 3000 karakter</p>
            </div>
          </section>

          <aside class="space-y-6">
            <section class="rounded-xl bg-card p-6 shadow-md">
              <h2 class="font-heading text-lg font-semibold">Tampilan CV</h2>
              <p class="mt-1 text-sm text-muted-foreground">Pilih fondasi desainmu sekarang, lalu sesuaikan lagi nanti.</p>

              <div class="mt-5 grid grid-cols-3 gap-3">
                <label class="cursor-pointer">
                  <input type="radio" name="template" value="Klasik" class="peer sr-only" @checked(old('template', 'Klasik') === 'Klasik')>
                  <div class="rounded-lg border-2 border-border p-2 transition peer-checked:border-primary peer-checked:bg-secondary">
                    <div class="h-16 rounded bg-card p-2">
                      <div class="h-1 w-1/2 rounded bg-primary"></div>
                      <div class="mt-2 h-1 w-full rounded bg-border"></div>
                    </div>
                    <span class="mt-2 block text-xs font-semibold text-center">Klasik</span>
                  </div>
                </label>
                <label class="cursor-pointer">
                  <input type="radio" name="template" value="Modern" class="peer sr-only" @checked(old('template') === 'Modern')>
                  <div class="rounded-lg border-2 border-border p-2 transition peer-checked:border-primary peer-checked:bg-secondary">
                    <div class="h-16 rounded bg-muted p-2">
                      <div class="h-1 w-1/2 rounded bg-primary"></div>
                      <div class="mt-2 h-1 w-full rounded bg-border"></div>
                    </div>
                    <span class="mt-2 block text-xs font-semibold text-center">Modern</span>
                  </div>
                </label>
                <label class="cursor-pointer">
                  <input type="radio" name="template" value="Elegan" class="peer sr-only" @checked(old('template') === 'Elegan')>
                  <div class="rounded-lg border-2 border-border p-2 transition peer-checked:border-primary peer-checked:bg-secondary">
                    <div class="h-16 rounded bg-accent p-2">
                      <div class="h-1 w-1/2 rounded bg-primary"></div>
                      <div class="mt-2 h-1 w-full rounded bg-card"></div>
                    </div>
                    <span class="mt-2 block text-xs font-semibold text-center">Elegan</span>
                  </div>
                </label>
              </div>

              <div class="mt-4">
                <p class="text-sm font-semibold">Tema warna</p>
                <div class="mt-2 flex gap-2">
                  <input type="radio" name="tema_warna" value="#1D4ED8" @checked(old('tema_warna', '#1D4ED8') === '#1D4ED8') class="cv-color-biru appearance-none h-7 w-7 rounded-full border-2 border-border cursor-pointer checked:ring-2 checked:ring-offset-2 checked:ring-primary">
                  <input type="radio" name="tema_warna" value="#15803D" @checked(old('tema_warna') === '#15803D') class="cv-color-hijau appearance-none h-7 w-7 rounded-full border-2 border-border cursor-pointer checked:ring-2 checked:ring-offset-2 checked:ring-primary">
                  <input type="radio" name="tema_warna" value="#B91C1C" @checked(old('tema_warna') === '#B91C1C') class="cv-color-merah appearance-none h-7 w-7 rounded-full border-2 border-border cursor-pointer checked:ring-2 checked:ring-offset-2 checked:ring-primary">
                  <input type="radio" name="tema_warna" value="#111827" @checked(old('tema_warna') === '#111827') class="cv-color-hitam appearance-none h-7 w-7 rounded-full border-2 border-border cursor-pointer checked:ring-2 checked:ring-offset-2 checked:ring-primary">
                </div>
              </div>

              @php
                $prefillResumeId = session('prefill_resume_photo_id');
                $prefillResume = $prefillResumeId ? \App\Models\Resume::find($prefillResumeId) : null;
                $hasPrefillPhoto = $prefillResume
                    && is_string($prefillResume->foto)
                    && \Illuminate\Support\Str::startsWith($prefillResume->foto, 'foto/')
                    && \Illuminate\Support\Facades\Storage::disk('public')->exists($prefillResume->foto);
                $usePrefillPhoto = (bool) old('use_prefill_foto', $hasPrefillPhoto);
                $sertakanFotoAwal = (bool) old('sertakan_foto', $usePrefillPhoto);
              @endphp
              <input id="usePrefillFoto" type="hidden" name="use_prefill_foto" value="{{ $usePrefillPhoto ? '1' : '0' }}">
              <div class="mt-5 flex items-center justify-between rounded-lg bg-muted p-3">
                <span class="text-sm font-semibold">Sertakan foto</span>
                <label class="relative inline-flex cursor-pointer items-center">
                  <input id="sertakanFotoToggle" type="checkbox" name="sertakan_foto" value="1" class="peer sr-only"
                    @checked($sertakanFotoAwal)
                    onchange="document.getElementById('fotoBox').classList.toggle('hidden', !this.checked)">
                  <div class="h-6 w-11 rounded-full bg-border peer-checked:bg-primary transition-colors"></div>
                  <div class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-card transition-transform peer-checked:translate-x-5"></div>
                </label>
              </div>
              <div id="fotoBox" class="{{ $sertakanFotoAwal ? '' : 'hidden' }} mt-3 space-y-3">
                <div class="rounded-xl border border-border bg-background p-4">
                  <div class="flex items-center gap-4">
                    <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-full bg-secondary text-primary">
                      <img id="fotoPreview" src="{{ $usePrefillPhoto ? route('resume.prefill-photo') : '' }}" class="{{ $usePrefillPhoto ? '' : 'hidden' }} h-full w-full object-cover" alt="Preview foto profil" />
                      <iconify-icon id="fotoPlaceholder" icon="lucide:user-round" class="{{ $usePrefillPhoto ? 'hidden' : '' }} text-2xl"></iconify-icon>
                    </div>
                    <div class="min-w-0 flex-1">
                      <p class="text-sm font-semibold">Foto profil</p>
                      <p id="fotoFileName" class="mt-1 truncate text-xs text-muted-foreground">{{ $usePrefillPhoto ? 'Foto dari data pribadi' : 'Pilih foto terbaikmu untuk CV' }}</p>
                      <div class="mt-3 flex flex-wrap items-center gap-2">
                        <label for="fotoProfilInput" class="inline-flex min-h-9 cursor-pointer items-center gap-2 rounded-lg bg-primary px-3 py-2 text-xs font-semibold text-primary-foreground">
                          <iconify-icon icon="lucide:upload"></iconify-icon>
                          Pilih foto
                        </label>
                        <button id="hapusFoto" type="button" class="{{ $usePrefillPhoto ? '' : 'hidden' }} min-h-9 rounded-lg px-3 py-2 text-xs font-semibold text-muted-foreground hover:bg-muted">
                          Hapus
                        </button>
                      </div>
                    </div>
                  </div>
                  <input id="fotoProfilInput" type="file" name="foto_profil" accept="image/*" class="sr-only" aria-label="Pilih foto profil" />
                </div>
                <div class="flex gap-4 text-xs">
                  <label class="flex items-center gap-1"><input type="radio" name="bentuk_foto" value="Lingkaran" @checked(old('bentuk_foto', 'Lingkaran') === 'Lingkaran')>Lingkaran</label>
                  <label class="flex items-center gap-1"><input type="radio" name="bentuk_foto" value="Kotak" @checked(old('bentuk_foto') === 'Kotak')>Kotak (Rounded)</label>
                </div>
              </div>
            </section>

            <section class="rounded-xl bg-accent p-5">
              <iconify-icon icon="lucide:lightbulb" class="text-xl text-primary"></iconify-icon>
              <p class="mt-3 text-sm font-semibold">Tip cepat</p>
              <p class="mt-1 text-sm leading-6 text-accent-foreground">Cantumkan pencapaian terukur, misalnya "meningkatkan retensi 18%".</p>
            </section>

            <button id="cvSubmitBtn" type="submit" class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-lg bg-primary px-5 font-semibold text-primary-foreground shadow-md disabled:cursor-not-allowed disabled:opacity-75">
              Optimalkan CV saya <iconify-icon icon="lucide:arrow-right"></iconify-icon>
            </button>
          </aside>
        </form>
      </main>
    </div>
    <script>
      const fotoInput = document.getElementById('fotoProfilInput');
      const fotoPreview = document.getElementById('fotoPreview');
      const fotoPlaceholder = document.getElementById('fotoPlaceholder');
      const fotoFileName = document.getElementById('fotoFileName');
      const hapusFoto = document.getElementById('hapusFoto');
      const usePrefillFoto = document.getElementById('usePrefillFoto');
      let fotoPreviewUrl;

      fotoInput.addEventListener('change', () => {
        const foto = fotoInput.files[0];
        if (!foto) return;

        if (usePrefillFoto) usePrefillFoto.value = '0';
        if (fotoPreviewUrl) URL.revokeObjectURL(fotoPreviewUrl);
        fotoPreviewUrl = URL.createObjectURL(foto);
        fotoPreview.src = fotoPreviewUrl;
        fotoPreview.classList.remove('hidden');
        fotoPlaceholder.classList.add('hidden');
        fotoFileName.textContent = foto.name;
        hapusFoto.classList.remove('hidden');
      });

      hapusFoto.addEventListener('click', () => {
        fotoInput.value = '';
        if (usePrefillFoto) usePrefillFoto.value = '0';
        fotoPreview.removeAttribute('src');
        fotoPreview.classList.add('hidden');
        fotoPlaceholder.classList.remove('hidden');
        fotoFileName.textContent = 'Pilih foto terbaikmu untuk CV';
        hapusFoto.classList.add('hidden');
        if (fotoPreviewUrl) {
          URL.revokeObjectURL(fotoPreviewUrl);
          fotoPreviewUrl = undefined;
        }
      });
    </script>
    <script>
      if (new URLSearchParams(location.search).get('mode') === 'unggah') {
        const fileInput = document.querySelector('input[type="file"]');
        const uploadTarget = fileInput?.closest('.border-dashed') || fileInput?.parentElement || fileInput;
        uploadTarget?.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }

      const cvDropzone = document.getElementById('cvDropzone');
      const fileCvInput = document.getElementById('fileCvInput');
      const cvFileName = document.getElementById('cvFileName');

      const updateCvFileDisplay = (file) => {
        if (!cvFileName) return;
        if (!file) {
          cvFileName.textContent = '';
          cvFileName.classList.add('hidden');
          cvDropzone?.classList.remove('border-primary', 'bg-secondary/40');
          return;
        }
        const sizeKb = Math.max(1, Math.round(file.size / 1024));
        cvFileName.textContent = `File CV terpilih: ${file.name} (${sizeKb} KB)`;
        cvFileName.classList.remove('hidden');
        cvDropzone?.classList.add('border-primary', 'bg-secondary/40');
      };

      fileCvInput?.addEventListener('change', () => {
        updateCvFileDisplay(fileCvInput.files?.[0]);
      });

      if (cvDropzone && fileCvInput) {
        ['dragenter', 'dragover'].forEach((eventName) => {
          cvDropzone.addEventListener(eventName, (event) => {
            event.preventDefault();
            event.stopPropagation();
            cvDropzone.classList.add('border-primary', 'bg-secondary/40');
          });
        });

        ['dragleave', 'drop'].forEach((eventName) => {
          cvDropzone.addEventListener(eventName, (event) => {
            event.preventDefault();
            event.stopPropagation();
            if (!fileCvInput.files?.length) {
              cvDropzone.classList.remove('border-primary', 'bg-secondary/40');
            }
          });
        });

        cvDropzone.addEventListener('drop', (event) => {
          const files = event.dataTransfer?.files;
          if (!files || !files.length) return;
          const transfer = new DataTransfer();
          transfer.items.add(files[0]);
          fileCvInput.files = transfer.files;
          updateCvFileDisplay(files[0]);
        });
      }

      const fileLowonganInput = document.getElementById('fileLowonganInput');
      const lowonganFileName = document.getElementById('lowonganFileName');
      fileLowonganInput?.addEventListener('change', () => {
        const file = fileLowonganInput.files?.[0];
        if (!lowonganFileName) return;
        if (!file) {
          lowonganFileName.textContent = '';
          lowonganFileName.classList.add('hidden');
          return;
        }
        const sizeKb = Math.max(1, Math.round(file.size / 1024));
        lowonganFileName.textContent = `Flyer lowongan terpilih: ${file.name} (${sizeKb} KB)`;
        lowonganFileName.classList.remove('hidden');
      });

      const teksCvInput = document.getElementById('teksCvInput');
      const cvCharCount = document.getElementById('cvCharCount');
      const deskripsiLowonganInput = document.getElementById('deskripsiLowonganInput');
      const jobCharCount = document.getElementById('jobCharCount');

      const syncInitialFormState = () => {
        if (teksCvInput && cvCharCount) {
          cvCharCount.innerText = String(teksCvInput.value.length);
        }
        if (deskripsiLowonganInput && jobCharCount) {
          jobCharCount.innerText = String(deskripsiLowonganInput.value.length);
        }
        const pakaiLowonganToggle = document.getElementById('pakaiLowonganToggle');
        if (pakaiLowonganToggle) {
          document.getElementById('lowonganBox')?.classList.toggle('hidden', !pakaiLowonganToggle.checked);
        }
        const sertakanFotoToggle = document.getElementById('sertakanFotoToggle');
        if (sertakanFotoToggle) {
          document.getElementById('fotoBox')?.classList.toggle('hidden', !sertakanFotoToggle.checked);
        }
      };
      syncInitialFormState();

      const cvForm = document.getElementById('cvForm');
      const cvSubmitBtn = document.getElementById('cvSubmitBtn');
      const defaultCvBtnHtml = cvSubmitBtn ? cvSubmitBtn.innerHTML : '';

      if (cvForm && cvSubmitBtn) {
        cvForm.addEventListener('submit', (event) => {
          if (cvSubmitBtn.dataset.submitting === 'true') {
            event.preventDefault();
            return;
          }

          cvSubmitBtn.dataset.submitting = 'true';
          cvSubmitBtn.disabled = true;
          cvSubmitBtn.innerHTML = '<svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4Z"></path></svg><span>Sedang memproses CV...</span>';
        });

        window.addEventListener('pageshow', () => {
          cvSubmitBtn.dataset.submitting = 'false';
          cvSubmitBtn.disabled = false;
          cvSubmitBtn.innerHTML = defaultCvBtnHtml;
        });
      }
    </script>
  </body>
</html>
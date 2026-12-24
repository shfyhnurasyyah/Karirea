@php
  $initialName = trim(($resume?->nama_depan ?? '') . ' ' . ($resume?->nama_belakang ?? ''));
  $initialPosition = old('target_posisi', $resume?->posisi ?? '');
  $initialEmail = old('email', $resume?->email ?? '');
  $oldExperiences = old('experience', [['role' => '', 'company' => '', 'period' => '', 'bullets' => '']]);
  if (! is_array($oldExperiences) || $oldExperiences === []) {
      $oldExperiences = [['role' => '', 'company' => '', 'period' => '', 'bullets' => '']];
  }
  $oldEducations = old('education', [['school' => '', 'degree' => '', 'period' => '', 'notes' => '']]);
  if (! is_array($oldEducations) || $oldEducations === []) {
      $oldEducations = [['school' => '', 'degree' => '', 'period' => '', 'notes' => '']];
  }
@endphp
<!DOCTYPE html>
<html lang="id" class="theme-optimasi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>Buat CV Baru Terpandu — KARIREA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>
  <body class="theme-optimasi min-h-screen bg-[var(--surface)] text-[var(--ink)] antialiased">
    <header class="border-b border-[var(--border)] bg-white">
      <div class="mx-auto flex min-h-16 max-w-7xl items-center justify-between px-5 py-3 sm:px-7 lg:px-8">
        <a href="{{ route('landing') }}" class="flex items-center gap-2 font-heading text-base font-bold text-[var(--ink)]">
          <span class="flex h-8 w-8 items-center justify-center rounded-full bg-primary text-primary-foreground" aria-hidden="true">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="m12 3 1.9 5.8L20 11l-6.1 2.2L12 19l-2-5.8L4 11l6-2.2L12 3Z" />
            </svg>
          </span>
          KARIREA
        </a>
        <div class="flex items-center gap-4 text-sm">
          <a href="{{ route('cv.create') }}" class="font-medium text-[var(--muted)] hover:text-primary">Punya CV? Optimasi saja</a>
          <a href="{{ route('resume.create') }}" class="font-semibold text-primary hover:underline">← Data awal</a>
        </div>
      </div>
    </header>

    <main class="mx-auto max-w-7xl px-5 py-8 sm:px-7 lg:px-8">
      <div class="mb-6">
        <span class="inline-flex rounded-full bg-secondary px-3 py-1 text-xs font-semibold text-primary">Buat CV Baru · Terpandu AI</span>
        <h1 class="mt-3 font-heading text-3xl font-bold tracking-tight">Bangun struktur CV sesuai targetmu</h1>
        <p class="mt-2 max-w-2xl text-sm text-[var(--muted)]">
          AI menyusun urutan bagian, tips penulisan, dan rekomendasi kata kunci — kamu yang mengisi fakta sebenarnya agar CV bebas dari data karangan.
        </p>
      </div>

      @if (session('sukses'))
        <div role="status" class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900">
          {{ session('sukses') }}
        </div>
      @endif

      @if ($errors->any())
        <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
          <p class="font-semibold">Periksa kembali isian CV kamu:</p>
          <ul class="mt-2 list-inside list-disc space-y-1">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form id="builderForm" action="{{ route('resume.generate') }}" method="POST" class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        @csrf

        <div class="space-y-6 lg:col-span-2">
          {{-- Target & Tombol Struktur AI --}}
          <section class="rounded-2xl border border-[var(--border)] bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-4">
              <div>
                <h2 class="font-heading text-lg font-bold">1. Target Posisi &amp; Struktur AI</h2>
                <p class="mt-1 text-xs text-[var(--muted)]">Tentukan posisi dan level pengalaman, lalu minta AI menyiapkan kerangka yang paling pas.</p>
              </div>
              <button type="button" id="btnBlueprint"
                class="inline-flex min-h-10 items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground transition hover:opacity-90 disabled:opacity-60">
                <span aria-hidden="true">✦</span>
                <span id="btnBlueprintLabel">Buat Struktur dengan AI</span>
              </button>
            </div>

            <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
              <div class="sm:col-span-2">
                <label class="text-sm font-semibold" for="target_posisi">Target posisi <span class="text-red-500">*</span></label>
                <input id="target_posisi" name="target_posisi" type="text" required maxlength="120"
                  value="{{ $initialPosition }}"
                  placeholder="Contoh: Staff Administrasi, Data Analyst, Social Media Specialist"
                  class="mt-1.5 min-h-11 w-full rounded-lg border border-input bg-background px-3 text-sm" />
              </div>
              <div>
                <label class="text-sm font-semibold" for="level_pengalaman">Level pengalaman</label>
                <select id="level_pengalaman" name="level_pengalaman"
                  class="mt-1.5 min-h-11 w-full rounded-lg border border-input bg-background px-3 text-sm">
                  <option value="Fresh Graduate" @selected(old('level_pengalaman', 'Fresh Graduate') === 'Fresh Graduate')>Fresh Graduate</option>
                  <option value="Career Switch" @selected(old('level_pengalaman') === 'Career Switch')>Career Switch (Pindah Karier)</option>
                  <option value="Experienced" @selected(old('level_pengalaman') === 'Experienced')>Experienced (Berpengalaman)</option>
                </select>
              </div>
              <div>
                <label class="text-sm font-semibold" for="bahasa_output">Bahasa CV</label>
                <select id="bahasa_output" name="bahasa_output"
                  class="mt-1.5 min-h-11 w-full rounded-lg border border-input bg-background px-3 text-sm">
                  <option value="Bahasa Indonesia" @selected(old('bahasa_output', 'Bahasa Indonesia') === 'Bahasa Indonesia')>Bahasa Indonesia</option>
                  <option value="English" @selected(old('bahasa_output') === 'English')>English (Internasional)</option>
                </select>
              </div>
              <div class="sm:col-span-2">
                <label class="text-sm font-semibold" for="deskripsi_lowongan">Deskripsi lowongan (opsional)</label>
                <textarea id="deskripsi_lowongan" name="deskripsi_lowongan" rows="3" maxlength="3000"
                  placeholder="Tempel kualifikasi lowongan di sini agar AI menyesuaikan kata kunci dan tips."
                  class="mt-1.5 w-full rounded-lg border border-input bg-background p-3 text-sm">{{ old('deskripsi_lowongan') }}</textarea>
              </div>
            </div>

            <div id="blueprintStatus" class="mt-4 hidden rounded-lg px-4 py-3 text-sm" role="status" aria-live="polite"></div>

            {{-- Hasil Rekomendasi AI (Kata kunci, Skill & Pertanyaan Panduan) --}}
            <div id="blueprintPanel" class="mt-5 hidden space-y-4 rounded-xl border border-primary/20 bg-secondary/50 p-4">
              <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-primary">Kata kunci ATS yang disarankan</p>
                <div id="bpKeywords" class="mt-2 flex flex-wrap gap-2"></div>
              </div>
              <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-primary">Klik skill yang benar-benar kamu kuasai untuk menambahkan</p>
                <div id="bpSkills" class="mt-2 flex flex-wrap gap-2"></div>
              </div>
              <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-primary">Pertanyaan panduan untuk menulis poin pengalaman</p>
                <ul id="bpPrompts" class="mt-2 list-inside list-disc space-y-1 text-xs text-[var(--ink)]"></ul>
              </div>
            </div>
          </section>

          {{-- Informasi Kontak --}}
          <section class="rounded-2xl border border-[var(--border)] bg-white p-6 shadow-sm">
            <h2 class="font-heading text-lg font-bold">2. Informasi Kontak</h2>
            <p class="mt-1 text-xs text-[var(--muted)]">Domisili cukup kota/kabupaten saja (tanpa alamat lengkap atau RT/RW).</p>
            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
              <div>
                <label class="text-sm font-semibold" for="nama_lengkap">Nama lengkap <span class="text-red-500">*</span></label>
                <input id="nama_lengkap" name="nama_lengkap" type="text" required maxlength="160"
                  value="{{ old('nama_lengkap', $initialName) }}"
                  placeholder="Nama lengkap kamu"
                  class="mt-1.5 min-h-11 w-full rounded-lg border border-input bg-background px-3 text-sm" />
              </div>
              <div>
                <label class="text-sm font-semibold" for="email">Email</label>
                <input id="email" name="email" type="email" maxlength="160"
                  value="{{ $initialEmail }}"
                  placeholder="nama@email.com"
                  class="mt-1.5 min-h-11 w-full rounded-lg border border-input bg-background px-3 text-sm" />
              </div>
              <div>
                <label class="text-sm font-semibold" for="no_hp">Nomor telepon / WhatsApp</label>
                <input id="no_hp" name="no_hp" type="text" maxlength="40"
                  value="{{ old('no_hp') }}"
                  placeholder="08xxxxxxxxxx"
                  class="mt-1.5 min-h-11 w-full rounded-lg border border-input bg-background px-3 text-sm" />
              </div>
              <div>
                <label class="text-sm font-semibold" for="domisili">Domisili</label>
                <input id="domisili" name="domisili" type="text" maxlength="120"
                  value="{{ old('domisili') }}"
                  placeholder="Contoh: Bandung, Jawa Barat"
                  class="mt-1.5 min-h-11 w-full rounded-lg border border-input bg-background px-3 text-sm" />
              </div>
              <div class="sm:col-span-2">
                <label class="text-sm font-semibold" for="links">Tautan LinkedIn / Portofolio (satu per baris)</label>
                <textarea id="links" name="links" rows="2" maxlength="500"
                  placeholder="https://linkedin.com/in/username"
                  class="mt-1.5 w-full rounded-lg border border-input bg-background p-3 text-sm">{{ old('links') }}</textarea>
              </div>
            </div>
          </section>

          {{-- Kontainer Bagian CV yang Urutannya Bisa Diatur AI --}}
          <div id="sectionsContainer" class="space-y-6">
            @foreach ($defaultSections as $key => $meta)
              <section data-section-key="{{ $key }}" class="rounded-2xl border border-[var(--border)] bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                  <div>
                    <h2 data-role="title" class="font-heading text-lg font-bold">{{ $meta['title'] }}</h2>
                    <p data-role="tip" class="mt-1 text-xs leading-5 text-[var(--muted)]">{{ $meta['tip'] }}</p>
                  </div>
                  @if ($key === 'experience')
                    <button type="button" id="addExperience"
                      class="shrink-0 rounded-lg border border-primary/30 bg-secondary px-3 py-1.5 text-xs font-semibold text-primary hover:bg-primary/10">
                      + Tambah
                    </button>
                  @elseif ($key === 'education')
                    <button type="button" id="addEducation"
                      class="shrink-0 rounded-lg border border-primary/30 bg-secondary px-3 py-1.5 text-xs font-semibold text-primary hover:bg-primary/10">
                      + Tambah
                    </button>
                  @endif
                </div>

                @if ($key === 'summary')
                  <textarea id="summary" name="summary" rows="4" maxlength="1500" data-role="input"
                    placeholder="{{ $meta['placeholder'] }}"
                    class="mt-4 w-full rounded-lg border border-input bg-background p-3 text-sm">{{ old('summary') }}</textarea>
                @elseif ($key === 'experience')
                  <div id="experienceList" class="mt-4 space-y-4">
                    @foreach ($oldExperiences as $idx => $exp)
                      <div class="exp-item rounded-xl border border-[var(--border)] bg-[var(--surface)]/50 p-4">
                        <div class="mb-3 flex items-center justify-between">
                          <span class="text-xs font-semibold text-[var(--muted)]">Pengalaman</span>
                          <button type="button" class="remove-item text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                        </div>
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                          <input type="text" name="experience[{{ $idx }}][role]" value="{{ $exp['role'] ?? '' }}" maxlength="120"
                            placeholder="Posisi / Peran" class="min-h-10 rounded-lg border border-input bg-white px-3 text-sm" />
                          <input type="text" name="experience[{{ $idx }}][company]" value="{{ $exp['company'] ?? '' }}" maxlength="120"
                            placeholder="Perusahaan / Organisasi" class="min-h-10 rounded-lg border border-input bg-white px-3 text-sm" />
                          <input type="text" name="experience[{{ $idx }}][period]" value="{{ $exp['period'] ?? '' }}" maxlength="80"
                            placeholder="Mis. Jan 2023 - Des 2024" class="min-h-10 rounded-lg border border-input bg-white px-3 text-sm" />
                        </div>
                        <textarea name="experience[{{ $idx }}][bullets]" rows="3" maxlength="2000" data-role="input"
                          placeholder="{{ $meta['placeholder'] }}"
                          class="mt-3 w-full rounded-lg border border-input bg-white p-3 text-sm">{{ $exp['bullets'] ?? '' }}</textarea>
                      </div>
                    @endforeach
                  </div>
                @elseif ($key === 'education')
                  <div id="educationList" class="mt-4 space-y-4">
                    @foreach ($oldEducations as $idx => $edu)
                      <div class="edu-item rounded-xl border border-[var(--border)] bg-[var(--surface)]/50 p-4">
                        <div class="mb-3 flex items-center justify-between">
                          <span class="text-xs font-semibold text-[var(--muted)]">Pendidikan</span>
                          <button type="button" class="remove-item text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                        </div>
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                          <input type="text" name="education[{{ $idx }}][school]" value="{{ $edu['school'] ?? '' }}" maxlength="160"
                            placeholder="Nama sekolah / kampus" class="min-h-10 rounded-lg border border-input bg-white px-3 text-sm" />
                          <input type="text" name="education[{{ $idx }}][degree]" value="{{ $edu['degree'] ?? '' }}" maxlength="160"
                            placeholder="Jurusan / Gelar" class="min-h-10 rounded-lg border border-input bg-white px-3 text-sm" />
                          <input type="text" name="education[{{ $idx }}][period]" value="{{ $edu['period'] ?? '' }}" maxlength="80"
                            placeholder="Mis. 2020 - 2024" class="min-h-10 rounded-lg border border-input bg-white px-3 text-sm" />
                        </div>
                        <input type="text" name="education[{{ $idx }}][notes]" value="{{ $edu['notes'] ?? '' }}" maxlength="500" data-role="input"
                          placeholder="{{ $meta['placeholder'] }}"
                          class="mt-3 min-h-10 w-full rounded-lg border border-input bg-white px-3 text-sm" />
                      </div>
                    @endforeach
                  </div>
                @elseif ($key === 'skills')
                  <div class="mt-4 grid grid-cols-1 gap-4">
                    <div>
                      <label class="text-xs font-semibold text-[var(--ink)]" for="skills_hard">Hard Skill (pisahkan dengan koma)</label>
                      <input id="skills_hard" name="skills_hard" type="text" maxlength="600" value="{{ old('skills_hard') }}"
                        placeholder="Contoh: Analisis Data, Akuntansi Dasar, Copywriting"
                        class="mt-1.5 min-h-10 w-full rounded-lg border border-input bg-background px-3 text-sm" />
                    </div>
                    <div>
                      <label class="text-xs font-semibold text-[var(--ink)]" for="skills_soft">Soft Skill (hanya yang kamu kuasai)</label>
                      <input id="skills_soft" name="skills_soft" type="text" maxlength="600" value="{{ old('skills_soft') }}"
                        placeholder="Contoh: Komunikasi, Manajemen Waktu"
                        class="mt-1.5 min-h-10 w-full rounded-lg border border-input bg-background px-3 text-sm" />
                    </div>
                    <div>
                      <label class="text-xs font-semibold text-[var(--ink)]" for="skills_tools">Tools / Aplikasi</label>
                      <input id="skills_tools" name="skills_tools" type="text" maxlength="600" value="{{ old('skills_tools') }}"
                        placeholder="Contoh: Microsoft Excel, Canva, Google Workspace"
                        class="mt-1.5 min-h-10 w-full rounded-lg border border-input bg-background px-3 text-sm" />
                    </div>
                  </div>
                @elseif ($key === 'projects')
                  <textarea id="projects" name="projects" rows="3" maxlength="2000" data-role="input"
                    placeholder="{{ $meta['placeholder'] }}"
                    class="mt-4 w-full rounded-lg border border-input bg-background p-3 text-sm">{{ old('projects') }}</textarea>
                @elseif ($key === 'certifications')
                  <textarea id="certifications" name="certifications" rows="3" maxlength="2000" data-role="input"
                    placeholder="{{ $meta['placeholder'] }}"
                    class="mt-4 w-full rounded-lg border border-input bg-background p-3 text-sm">{{ old('certifications') }}</textarea>
                @endif
              </section>
            @endforeach
          </div>

          {{-- Template & Submit --}}
          <section class="rounded-2xl border border-[var(--border)] bg-white p-6 shadow-sm">
            <h2 class="font-heading text-lg font-bold">Tampilan &amp; Kirim ke AI</h2>
            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
              <div>
                <label class="text-sm font-semibold" for="template">Template CV</label>
                <select id="template" name="template" class="mt-1.5 min-h-11 w-full rounded-lg border border-input bg-background px-3 text-sm">
                  <option value="Klasik" @selected(old('template', 'Klasik') === 'Klasik')>Klasik (ATS Standar)</option>
                  <option value="Modern" @selected(old('template') === 'Modern')>Modern</option>
                  <option value="Elegan" @selected(old('template') === 'Elegan')>Elegan</option>
                </select>
              </div>
              <div>
                <label class="text-sm font-semibold" for="tema_warna">Warna aksen</label>
                <select id="tema_warna" name="tema_warna" class="mt-1.5 min-h-11 w-full rounded-lg border border-input bg-background px-3 text-sm">
                  <option value="#1D4ED8" @selected(old('tema_warna', '#1D4ED8') === '#1D4ED8')>Biru Profesional</option>
                  <option value="#15803D" @selected(old('tema_warna') === '#15803D')>Hijau Zamrud</option>
                  <option value="#B91C1C" @selected(old('tema_warna') === '#B91C1C')>Merah Marun</option>
                  <option value="#111827" @selected(old('tema_warna') === '#111827')>Hitam Minimalis</option>
                </select>
              </div>
            </div>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-[var(--border)] pt-5">
              <p class="text-xs text-[var(--muted)]">AI akan merapikan bahasamu sesuai aturan CV ATS dan menghitung skor ATS secara otomatis.</p>
              <button type="submit"
                class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-primary px-6 py-2.5 text-sm font-semibold text-primary-foreground shadow-sm transition hover:opacity-90">
                Poles dengan AI &amp; Hitung Skor ATS →
              </button>
            </div>
          </section>
        </div>

        {{-- Live Preview Sidebar --}}
        <aside class="space-y-5">
          <div class="sticky top-6 rounded-2xl border border-[var(--border)] bg-white p-6 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">Pratinjau langsung</p>
            <h3 id="pvName" class="mt-3 font-heading text-xl font-bold text-[var(--ink)]">{{ $initialName ?: 'Nama Lengkap' }}</h3>
            <p id="pvPosition" class="mt-0.5 text-sm font-semibold text-primary">{{ $initialPosition ?: 'Target Posisi' }}</p>
            <p id="pvContact" class="mt-2 text-xs leading-5 text-[var(--muted)]">{{ $initialEmail ?: 'email@contoh.com' }}</p>
            <hr class="my-4 border-[var(--border)]" />
            <div>
              <p class="text-[11px] font-bold uppercase tracking-wide text-primary">Ringkasan</p>
              <p id="pvSummary" class="mt-1.5 text-xs leading-5 text-[var(--ink)]">Ringkasan profilmu akan tampil di sini.</p>
            </div>
            <div class="mt-4">
              <p class="text-[11px] font-bold uppercase tracking-wide text-primary">Urutan bagian CV</p>
              <ol id="pvOrder" class="mt-1.5 list-inside list-decimal space-y-1 text-xs text-[var(--muted)]">
                @foreach ($defaultSections as $meta)
                  <li>{{ $meta['title'] }}</li>
                @endforeach
              </ol>
            </div>
          </div>
        </aside>
      </form>
    </main>

    <script>
      (() => {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const sectionsContainer = document.getElementById('sectionsContainer');
        const btnBlueprint = document.getElementById('btnBlueprint');
        const btnBlueprintLabel = document.getElementById('btnBlueprintLabel');
        const blueprintStatus = document.getElementById('blueprintStatus');
        const blueprintPanel = document.getElementById('blueprintPanel');

        const updatePreview = () => {
          const name = document.getElementById('nama_lengkap').value.trim();
          const pos = document.getElementById('target_posisi').value.trim();
          const email = document.getElementById('email').value.trim();
          const phone = document.getElementById('no_hp').value.trim();
          const city = document.getElementById('domisili').value.trim();
          const summary = document.getElementById('summary')?.value.trim() || '';

          document.getElementById('pvName').textContent = name || 'Nama Lengkap';
          document.getElementById('pvPosition').textContent = pos || 'Target Posisi';
          document.getElementById('pvContact').textContent = [email, phone, city].filter(Boolean).join(' · ') || 'email@contoh.com';
          document.getElementById('pvSummary').textContent = summary || 'Ringkasan profilmu akan tampil di sini.';

          const orderList = document.getElementById('pvOrder');
          orderList.replaceChildren();
          sectionsContainer.querySelectorAll('[data-section-key]').forEach((sec) => {
            const li = document.createElement('li');
            li.textContent = sec.querySelector('[data-role="title"]')?.textContent || sec.dataset.sectionKey;
            orderList.appendChild(li);
          });
        };

        ['nama_lengkap', 'target_posisi', 'email', 'no_hp', 'domisili', 'summary'].forEach((id) => {
          document.getElementById(id)?.addEventListener('input', updatePreview);
        });

        const addSkillToInput = (inputId, skill) => {
          const input = document.getElementById(inputId);
          if (!input) return;
          const items = input.value.split(',').map((s) => s.trim()).filter(Boolean);
          if (!items.some((i) => i.toLowerCase() === skill.toLowerCase())) {
            items.push(skill);
            input.value = items.join(', ');
          }
        };

        const setStatus = (text, isError = false) => {
          blueprintStatus.textContent = text;
          blueprintStatus.className = isError
            ? 'mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800'
            : 'mt-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900';
        };

        btnBlueprint.addEventListener('click', async () => {
          const position = document.getElementById('target_posisi').value.trim();
          if (!position) {
            setStatus('Isi target posisi terlebih dahulu agar AI bisa membuat kerangka yang relevan.', true);
            document.getElementById('target_posisi').focus();
            return;
          }

          btnBlueprint.disabled = true;
          btnBlueprintLabel.textContent = 'Menyusun struktur...';
          setStatus('AI sedang menyiapkan urutan bagian, tips, dan kata kunci untuk posisimu...');

          try {
            const res = await fetch(@json(route('resume.blueprint')), {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
              },
              body: JSON.stringify({
                target_posisi: position,
                level_pengalaman: document.getElementById('level_pengalaman').value,
                bahasa_output: document.getElementById('bahasa_output').value,
                deskripsi_lowongan: document.getElementById('deskripsi_lowongan').value,
              }),
            });

            const data = await res.json();
            if (!res.ok || !data.ok) {
              setStatus(data.message || 'Gagal membuat struktur CV. Silakan coba lagi.', true);
              return;
            }

            const bp = data.blueprint || {};
            if (Array.isArray(bp.sections)) {
              bp.sections.forEach((item) => {
                const sec = sectionsContainer.querySelector(`[data-section-key="${CSS.escape(item.key)}"]`);
                if (!sec) return;
                const titleEl = sec.querySelector('[data-role="title"]');
                const tipEl = sec.querySelector('[data-role="tip"]');
                if (titleEl && item.title) titleEl.textContent = item.title;
                if (tipEl && item.tip) tipEl.textContent = item.tip;
                if (item.placeholder) {
                  sec.querySelectorAll('[data-role="input"]').forEach((el) => {
                    el.setAttribute('placeholder', item.placeholder);
                  });
                }
                sectionsContainer.appendChild(sec);
              });
            }

            const kwWrap = document.getElementById('bpKeywords');
            kwWrap.replaceChildren();
            (bp.role_keywords || []).forEach((kw) => {
              const span = document.createElement('span');
              span.className = 'rounded-full bg-white px-3 py-1 text-xs font-medium text-primary border border-primary/20';
              span.textContent = kw;
              kwWrap.appendChild(span);
            });

            const skillWrap = document.getElementById('bpSkills');
            skillWrap.replaceChildren();
            const groups = [
              ['hard', 'skills_hard', 'Hard'],
              ['soft', 'skills_soft', 'Soft'],
              ['tools', 'skills_tools', 'Tools'],
            ];
            groups.forEach(([key, inputId, label]) => {
              (bp.suggested_skills?.[key] || []).forEach((skill) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'rounded-full border border-primary/30 bg-white px-3 py-1 text-xs font-semibold text-[var(--ink)] transition hover:bg-primary hover:text-white';
                btn.textContent = `+ ${skill} (${label})`;
                btn.addEventListener('click', () => {
                  addSkillToInput(inputId, skill);
                  btn.classList.add('bg-primary', 'text-white');
                });
                skillWrap.appendChild(btn);
              });
            });

            const promptsWrap = document.getElementById('bpPrompts');
            promptsWrap.replaceChildren();
            (bp.bullet_prompts || []).forEach((p) => {
              const li = document.createElement('li');
              li.textContent = p;
              promptsWrap.appendChild(li);
            });

            blueprintPanel.classList.remove('hidden');
            setStatus('Struktur CV berhasil dibuat! Urutan bagian dan panduan sudah disesuaikan — sekarang isi dengan faktamu sendiri.');
            updatePreview();
          } catch (err) {
            setStatus('Koneksi bermasalah saat menghubungi AI. Kamu tetap bisa mengisi formulir di bawah.', true);
          } finally {
            btnBlueprint.disabled = false;
            btnBlueprintLabel.textContent = 'Buat Struktur dengan AI';
          }
        });

        // Repeatable Experience & Education
        let expIdx = document.querySelectorAll('#experienceList .exp-item').length;
        let eduIdx = document.querySelectorAll('#educationList .edu-item').length;

        const bindRemove = (container) => {
          container.addEventListener('click', (e) => {
            const btn = e.target.closest('.remove-item');
            if (!btn) return;
            const item = btn.closest('.exp-item, .edu-item');
            if (container.children.length > 1) {
              item.remove();
            } else {
              item.querySelectorAll('input, textarea').forEach((el) => { el.value = ''; });
            }
          });
        };

        const expList = document.getElementById('experienceList');
        const eduList = document.getElementById('educationList');
        if (expList) bindRemove(expList);
        if (eduList) bindRemove(eduList);

        document.getElementById('addExperience')?.addEventListener('click', () => {
          const idx = expIdx++;
          const clone = expList.firstElementChild.cloneNode(true);
          clone.querySelectorAll('input, textarea').forEach((el) => {
            el.value = '';
            el.name = el.name.replace(/experience\[\d+\]/, `experience[${idx}]`);
          });
          expList.appendChild(clone);
        });

        document.getElementById('addEducation')?.addEventListener('click', () => {
          const idx = eduIdx++;
          const clone = eduList.firstElementChild.cloneNode(true);
          clone.querySelectorAll('input, textarea').forEach((el) => {
            el.value = '';
            el.name = el.name.replace(/education\[\d+\]/, `education[${idx}]`);
          });
          eduList.appendChild(clone);
        });

        updatePreview();
      })();
    </script>
  </body>
</html>

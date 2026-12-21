<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Buat CV - Data pribadi | KARIREA</title>
  <style>
    :root {
      --primary: #1f8a87;
      --primary-dark: #176f6d;
      --primary-soft: #e8f3f2;
      --bg: #f4f8f8;
      --text: #0b0f0f;
      --muted: #5f7a80;
      --border: #dde7e7;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0; background: var(--bg); color: var(--text);
      font-family: "Segoe UI", Inter, system-ui, -apple-system, sans-serif;
    }
    a { text-decoration: none; color: inherit; }

    /* ===== Navbar (sama seperti landing) ===== */
    .nav { background: #fff; border-bottom: 1px solid var(--border); }
    .nav-in {
      max-width: 1240px; margin: 0 auto; padding: 14px 24px;
      display: flex; align-items: center; justify-content: space-between;
    }
    .brand { display: flex; align-items: center; gap: 12px; font-weight: 800; font-size: 20px; }
    .logo {
      width: 36px; height: 36px; border-radius: 10px; background: var(--primary);
      color: #fff; display: grid; place-items: center; font-size: 18px;
    }
    .menu { display: flex; align-items: center; gap: 28px; font-weight: 600; font-size: 15px; }
    .btn-nav {
      background: var(--primary); color: #fff; padding: 12px 20px;
      border-radius: 12px; font-weight: 600;
      box-shadow: 0 4px 12px rgba(31,138,135,.3);
    }

    /* ===== Layout ===== */
    .wrap {
      display: grid; grid-template-columns: 1fr 1fr; gap: 32px;
      max-width: 1240px; margin: 40px auto; padding: 0 24px;
    }
    .card {
      background: #fff; border-radius: 20px; padding: 36px;
      border: 1px solid var(--border); box-shadow: 0 8px 30px rgba(31,138,135,.08);
    }
    .badge {
      display: inline-block; background: var(--primary-soft); color: var(--primary);
      font-weight: 600; font-size: 13px; padding: 6px 14px; border-radius: 999px; margin-bottom: 14px;
    }
    h1 { font-size: 36px; font-weight: 800; margin: 0 0 10px; line-height: 1.2; }
    .desc { color: var(--muted); line-height: 1.7; margin: 0 0 24px; }

    label.field { display: block; font-weight: 600; margin: 20px 0 8px; }
    .input {
      width: 100%; padding: 14px 16px; background: #f7fafa;
      border: 1px solid var(--border); border-radius: 12px; font-size: 15px; font-family: inherit;
    }
    .input:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px var(--primary-soft); background: #fff; }
    .row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

    .upload {
      display: flex; gap: 14px; align-items: center; padding: 16px;
      border: 1px dashed var(--primary); background: var(--primary-soft);
      border-radius: 14px; cursor: pointer;
    }
    .upload:focus-within { outline: 2px solid var(--primary); outline-offset: 2px; }
    .upload .plus {
      width: 44px; height: 44px; border-radius: 50%; background: #fff; color: var(--primary);
      display: grid; place-items: center; font-size: 22px; font-weight: 700; flex-shrink: 0;
      overflow: hidden;
    }
    .upload .plus img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .upload .plus img[hidden], #fotoPlus[hidden], #fotoClientError[hidden] { display: none; }
    .upload .meta { min-width: 0; }
    .upload .meta strong { display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .upload small { display: block; color: var(--muted); margin-top: 2px; }
    .sr-only {
      position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px;
      overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0;
    }
    .remove-foto {
      margin-top: 8px; background: none; border: 0; padding: 0;
      color: #c0392b; font-size: 13px; font-weight: 600; cursor: pointer; font-family: inherit;
    }
    .remove-foto[hidden] { display: none; }
    .pv-head { display: flex; align-items: center; gap: 16px; margin-top: 14px; }
    .pv-foto {
      width: 64px; height: 64px; border-radius: 50%; object-fit: cover;
      border: 1px solid var(--border); flex-shrink: 0;
    }
    .pv-foto[hidden] { display: none; }

    .actions { display: flex; justify-content: flex-end; margin-top: 32px; }
    .btn {
      background: var(--primary); color: #fff; border: 0; padding: 14px 28px;
      border-radius: 12px; font-weight: 600; font-size: 15px; cursor: pointer;
      box-shadow: 0 4px 12px rgba(31,138,135,.3);
    }
    .btn:hover { background: var(--primary-dark); }

    .error { color: #c0392b; font-size: 13px; display: block; margin-top: 6px; }
    .ok { background: var(--primary-soft); color: var(--primary-dark); padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; font-weight: 600; }

    /* ===== Preview ===== */
    .preview {
      background: #fff; border-radius: 8px; min-height: 620px; padding: 44px;
      border: 1px solid var(--border); box-shadow: 0 8px 30px rgba(0,0,0,.06);
    }
    .preview small { color: var(--muted); }
    .preview h2 { margin: 14px 0 4px; font-size: 26px; }
    .preview .pos { color: var(--primary); font-weight: 600; margin: 0 0 6px; }
    .preview .mail { color: var(--muted); margin: 0; }

    @media (max-width: 900px) {
      .wrap { grid-template-columns: 1fr; }
      .menu a:not(.btn-nav) { display: none; }
    }
  </style>
</head>
<body>

<header class="nav">
  <div class="nav-in">
    <a href="{{ route('landing') }}" class="brand">
      <span class="logo">✦</span> KARIREA
    </a>
    <nav class="menu">
      <a href="{{ route('landing') }}#cara">Cara kerja</a>
      <a href="{{ route('landing') }}#template">Template</a>
      <a href="{{ route('landing') }}#faq">FAQ</a>
      <a href="{{ route('admin.login') }}">Masuk Admin</a>
      <a href="{{ route('mulai') }}" class="btn-nav">Mulai gratis</a>
    </nav>
  </div>
</header>

<main class="wrap">
  <form class="card" action="{{ route('resume.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <span class="badge">Data awal CV</span>
    <h1>Data pribadi</h1>
    <p class="desc">Isi informasi kontak dasar Anda. Setelah disimpan, Anda akan langsung diarahkan ke generator optimasi CV berbasis AI.</p>

    @if (session('sukses')) <div class="ok">{{ session('sukses') }}</div> @endif

    <label class="upload" for="fotoInput">
      <input id="fotoInput" class="sr-only" type="file" name="foto" accept="image/*">
      <span class="plus">
        <span id="fotoPlus">+</span>
        <img id="fotoThumb" alt="Preview foto yang dipilih" hidden>
      </span>
      <span class="meta">
        <strong id="fotoLabel">Tambah foto</strong>
        <small id="fotoHint">Opsional, pilih file gambar (maks. 2 MB)</small>
      </span>
    </label>
    <button id="hapusFotoBtn" class="remove-foto" type="button" hidden>Hapus foto</button>
    <span id="fotoClientError" class="error" hidden></span>
    @error('foto') <span class="error">{{ $message }}</span> @enderror

    <label class="field">Posisi yang diinginkan</label>
    <input class="input" type="text" name="posisi" value="{{ old('posisi') }}">
    @error('posisi') <span class="error">{{ $message }}</span> @enderror

    <div class="row">
      <div>
        <label class="field">Nama depan</label>
        <input class="input" type="text" name="nama_depan" value="{{ old('nama_depan') }}">
        @error('nama_depan') <span class="error">{{ $message }}</span> @enderror
      </div>
      <div>
        <label class="field">Nama belakang</label>
        <input class="input" type="text" name="nama_belakang" value="{{ old('nama_belakang') }}">
        @error('nama_belakang') <span class="error">{{ $message }}</span> @enderror
      </div>
    </div>

    <label class="field">Email</label>
    <input class="input" type="email" name="email" value="{{ old('email') }}">
    @error('email') <span class="error">{{ $message }}</span> @enderror

    <div class="actions" style="justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
      <a href="{{ route('cv.create') }}" style="font-size: 14px; font-weight: 600; color: var(--primary);">Sudah punya CV? Langsung ke Optimasi CV</a>
      <button class="btn" type="submit">Simpan &amp; Lanjut ke Optimasi CV →</button>
    </div>
  </form>

  <aside class="preview">
    <small>Detail pribadi</small>
    <div class="pv-head">
      <img id="pv-foto" class="pv-foto" alt="Preview foto profil" hidden>
      <div>
        <h2 id="pv-nama" style="margin-top:0">Nama Anda</h2>
        <p class="pos" id="pv-posisi">Posisi</p>
        <p class="mail" id="pv-email">email@contoh.com</p>
      </div>
    </div>
  </aside>
</main>

<script>
  const q = n => document.querySelector(`[name="${n}"]`);
  const set = (id, v, f) => document.getElementById(id).textContent = v || f;
  const nama = () => set('pv-nama', `${q('nama_depan').value} ${q('nama_belakang').value}`.trim(), 'Nama Anda');
  q('nama_depan').addEventListener('input', nama);
  q('nama_belakang').addEventListener('input', nama);
  q('posisi').addEventListener('input', e => set('pv-posisi', e.target.value, 'Posisi'));
  q('email').addEventListener('input', e => set('pv-email', e.target.value, 'email@contoh.com'));

  const fotoInput = document.getElementById('fotoInput');
  const fotoPlus = document.getElementById('fotoPlus');
  const fotoThumb = document.getElementById('fotoThumb');
  const fotoLabel = document.getElementById('fotoLabel');
  const fotoHint = document.getElementById('fotoHint');
  const hapusFotoBtn = document.getElementById('hapusFotoBtn');
  const fotoClientError = document.getElementById('fotoClientError');
  const pvFoto = document.getElementById('pv-foto');
  let fotoObjectUrl;

  const resetFoto = () => {
    fotoInput.value = '';
    if (fotoObjectUrl) {
      URL.revokeObjectURL(fotoObjectUrl);
      fotoObjectUrl = undefined;
    }
    fotoThumb.hidden = true;
    fotoThumb.removeAttribute('src');
    pvFoto.hidden = true;
    pvFoto.removeAttribute('src');
    fotoPlus.hidden = false;
    fotoLabel.textContent = 'Tambah foto';
    fotoHint.textContent = 'Opsional, pilih file gambar (maks. 2 MB)';
    hapusFotoBtn.hidden = true;
  };

  fotoInput.addEventListener('change', () => {
    fotoClientError.hidden = true;
    fotoClientError.textContent = '';

    const file = fotoInput.files[0];
    if (!file) {
      resetFoto();
      return;
    }

    if (!file.type.startsWith('image/')) {
      resetFoto();
      fotoClientError.textContent = 'File foto harus berupa gambar yang valid.';
      fotoClientError.hidden = false;
      return;
    }

    if (file.size > 2 * 1024 * 1024) {
      resetFoto();
      fotoClientError.textContent = 'Ukuran foto maksimal 2 MB.';
      fotoClientError.hidden = false;
      return;
    }

    if (fotoObjectUrl) URL.revokeObjectURL(fotoObjectUrl);
    fotoObjectUrl = URL.createObjectURL(file);
    fotoThumb.src = fotoObjectUrl;
    fotoThumb.hidden = false;
    pvFoto.src = fotoObjectUrl;
    pvFoto.hidden = false;
    fotoPlus.hidden = true;
    fotoLabel.textContent = file.name;
    fotoHint.textContent = 'Klik kotak ini untuk ganti foto';
    hapusFotoBtn.hidden = false;
  });

  hapusFotoBtn.addEventListener('click', () => {
    fotoClientError.hidden = true;
    fotoClientError.textContent = '';
    resetFoto();
  });
</script>
</body>
</html>
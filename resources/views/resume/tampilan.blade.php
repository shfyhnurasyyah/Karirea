<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tampilan CV | KARIREA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --teal:#1f8a8c; --teal-tua:#176f71; --bg:#f3f7f7; --garis:#dfe9e9; --teks:#102a2b; --redup:#5b7273; }
        * { box-sizing: border-box; margin: 0; }
        body { font-family: Inter, Arial, sans-serif; background: var(--bg); color: var(--teks); min-height: 100vh; }
        h1, h2, .cta { font-family: 'Plus Jakarta Sans', Inter, sans-serif; }

        .atas { max-width: 1120px; margin: 0 auto; padding: 28px 24px 0; }
        .progres { display: flex; align-items: center; gap: 12px; }
        .progres .bar { flex: 1; height: 6px; border-radius: 99px; background: #dbe5e5; }
        .progres .bar.isi { background: var(--teal); }
        .progres span { font-size: 13px; color: var(--redup); white-space: nowrap; }

        .halaman { max-width: 1120px; margin: 0 auto; padding: 24px; display: grid; grid-template-columns: minmax(0, 1fr) 340px; gap: 24px; align-items: start; }
        @media (max-width: 900px) { .halaman { grid-template-columns: 1fr; } }

        .kartu { background: #fff; border: 1px solid var(--garis); border-radius: 16px; padding: 20px; box-shadow: 0 2px 10px rgba(16,42,43,.05); }
        .kartu h2 { font-size: 18px; margin-bottom: 4px; }
        .sub { font-size: 14px; color: var(--redup); margin-bottom: 16px; line-height: 1.5; }
        .kanvas { background: #e5e7eb; border-radius: 12px; overflow: hidden; }
        .kanvas iframe { width: 794px; height: 1190px; border: 0; background: #fff; transform-origin: top left; display: block; }

        .templat { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
        .templat button { border: 1px solid var(--garis); background: #fff; border-radius: 12px; padding: 8px; cursor: pointer; font: 500 12px Inter, Arial, sans-serif; color: var(--teks); }
        .templat button:hover { border-color: var(--teal); }
        .templat button.aktif { background: #e3eeee; border-color: var(--teal); box-shadow: 0 0 0 1px var(--teal); }
        .mini { height: 56px; border-radius: 6px; margin-bottom: 8px; padding: 8px; display: flex; flex-direction: column; gap: 5px; background: #fff; border: 1px solid #e3ebeb; }
        .mini i { display: block; height: 4px; width: 40%; border-radius: 2px; background: var(--teal); }
        .mini i + i { height: 3px; width: 80%; background: #cfdcdc; }
        .mini.m2 { background: #eef3f3; }
        .mini.m3 { background: #fdf0dc; }

        .judul-kecil { font-size: 13px; font-weight: 600; margin: 18px 0 10px; }
        .warna { display: flex; gap: 12px; }
        .warna button { width: 28px; height: 28px; border-radius: 50%; border: 2px solid #fff; cursor: pointer; box-shadow: 0 0 0 1px var(--garis); }
        .warna button.aktif { box-shadow: 0 0 0 2px var(--teal); }

        .foto-baris { display: flex; align-items: center; justify-content: space-between; background: var(--bg); border-radius: 12px; padding: 12px 14px; margin-top: 18px; font-size: 13px; font-weight: 600; }
        .sakelar { position: relative; width: 44px; height: 24px; }
        .sakelar input { opacity: 0; width: 0; height: 0; position: absolute; }
        .sakelar .rel { position: absolute; inset: 0; background: #d5dede; border-radius: 99px; cursor: pointer; transition: .2s; }
        .sakelar .rel::after { content: ""; position: absolute; left: 3px; top: 3px; width: 18px; height: 18px; border-radius: 50%; background: #fff; transition: .2s; }
        .sakelar input:checked + .rel { background: var(--teal); }
        .sakelar input:checked + .rel::after { transform: translateX(20px); }

        .tip { background: #fff3df; border-radius: 16px; padding: 18px 20px; margin-top: 16px; font-size: 13px; line-height: 1.5; }
        .tip svg { color: var(--teal); }
        .tip b { display: block; margin: 8px 0 4px; }
        .tip p { color: #7a5a1e; }

        .cta { display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 16px; width: 100%; background: var(--teal); color: #fff; border: 0; border-radius: 12px; padding: 15px; font-size: 15px; font-weight: 700; text-decoration: none; box-shadow: 0 6px 14px rgba(31,138,140,.3); }
        .cta:hover { background: var(--teal-tua); }
    </style>
</head>
<body>

<div class="atas">
    <div class="progres">
        <div class="bar isi"></div>
        <div class="bar"></div>
        <span>Data &amp; preferensi</span>
    </div>
</div>

<main class="halaman">

    <section class="kartu">
        <h2>Pratinjau CV</h2>
        <p class="sub">Tampilan berubah langsung saat Anda memilih template dan warna.</p>
        <div class="kanvas" id="kanvas">
            <iframe id="bingkai" title="Pratinjau CV"></iframe>
        </div>
    </section>

    <aside>
        <div class="kartu">
            <h2>Tampilan CV</h2>
            <p class="sub">Pilih fondasi desainmu sekarang, lalu sesuaikan lagi nanti.</p>

            <div class="templat">
                <button type="button" data-templat="klasik" class="aktif">
                    <div class="mini"><i></i><i></i></div>Klasik
                </button>
                <button type="button" data-templat="modern">
                    <div class="mini m2"><i></i><i></i></div>Modern
                </button>
                <button type="button" data-templat="elegan">
                    <div class="mini m3"><i></i><i></i></div>Elegan
                </button>
            </div>

            <div class="judul-kecil">Tema warna</div>
            <div class="warna">
                <button type="button" data-tema="biru"  style="background:#1d4ed8" aria-label="Biru"></button>
                <button type="button" data-tema="hijau" style="background:#15803d" aria-label="Hijau"></button>
                <button type="button" data-tema="merah" style="background:#c62828" aria-label="Merah" class="aktif"></button>
                <button type="button" data-tema="gelap" style="background:#0f172a" aria-label="Gelap"></button>
            </div>

            <div class="foto-baris">
                <span>Sertakan foto</span>
                <label class="sakelar">
                    <input type="checkbox" id="foto" aria-label="Sertakan foto">
                    <span class="rel"></span>
                </label>
            </div>
        </div>

        <div class="tip">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.5 10.9c.6.5 1 1.2 1 2.1h5c0-.9.4-1.6 1-2.1A6 6 0 0 0 12 3z"/></svg>
            <b>Tip cepat</b>
            <p>Cantumkan pencapaian terukur, misalnya "meningkatkan retensi 18%".</p>
        </div>

        <a class="cta" id="lanjut" href="#">Optimalkan CV saya <span>→</span></a>
    </aside>

</main>

<script>
    const DATA = @json($data);

    const TEMA = {
        biru:  { aksen: '#1d4ed8', gelap: '#12264d', muda: '#e8eefb', garis: '#d3dcef' },
        hijau: { aksen: '#15803d', gelap: '#0f3d24', muda: '#e7f4ec', garis: '#d0e4d8' },
        merah: { aksen: '#c94b4b', gelap: '#5a1f1f', muda: '#fbecec', garis: '#ebd5d5' },
        gelap: { aksen: '#16313a', gelap: '#16313a', muda: '#eceff0', garis: '#d3d9db' },
    };

    const pilih = { templat: 'klasik', tema: 'merah', foto: false };
    const bingkai = document.getElementById('bingkai');
    const kanvas = document.getElementById('kanvas');

    function tandai(selector, kunci) {
        document.querySelectorAll(selector).forEach(function (el) {
            el.classList.toggle('aktif', el.dataset[kunci] === pilih[kunci]);
        });
    }

    function skala() {
        const s = kanvas.clientWidth / 794;
        bingkai.style.transform = 'scale(' + s + ')';
        kanvas.style.height = (1190 * s) + 'px';
    }

    function perbaruiLink() {
        const q = new URLSearchParams({
            template: pilih.templat,
            tema: pilih.tema,
            foto: pilih.foto ? 1 : 0,
        });
        document.getElementById('lanjut').href = "{{ route('cv.optimasi') }}?" + q.toString();
    }

    function terapkan() {
        const doc = bingkai.contentDocument;
        if (!doc || !doc.documentElement) return;

        const t = TEMA[pilih.tema];
        const root = doc.documentElement;
        root.style.setProperty('--aksen', t.aksen);
        root.style.setProperty('--sorot', t.aksen);
        root.style.setProperty('--gelap', t.gelap);
        root.style.setProperty('--muda', t.muda);
        root.style.setProperty('--garis', t.garis);

        if (DATA) {
            const h1 = doc.querySelector('h1');
            const pos = doc.querySelector('.posisi');
            if (DATA.nama && h1) h1.textContent = DATA.nama;
            if (DATA.posisi && pos) pos.textContent = DATA.posisi;
            if (DATA.email) {
                doc.querySelectorAll('li, dd').forEach(function (el) {
                    if (el.textContent.trim() === 'nama@email.com') el.textContent = DATA.email;
                });
            }
        }

        const foto = doc.querySelector('.foto');
        if (foto) {
            if (foto.dataset.asli === undefined) foto.dataset.asli = foto.innerHTML;
            foto.style.display = pilih.foto ? '' : 'none';
            if (pilih.foto && DATA && DATA.foto) {
                const img = doc.createElement('img');
                img.src = DATA.foto;
                img.alt = 'Foto profil';
                foto.replaceChildren(img);
            } else {
                foto.innerHTML = foto.dataset.asli;
            }
        }
    }

    document.querySelectorAll('[data-templat]').forEach(function (b) {
        b.addEventListener('click', function () {
            pilih.templat = b.dataset.templat;
            tandai('[data-templat]', 'templat');
            bingkai.src = '/cv-templates/cv-' + pilih.templat + '.html';
            perbaruiLink();
        });
    });

    document.querySelectorAll('[data-tema]').forEach(function (b) {
        b.addEventListener('click', function () {
            pilih.tema = b.dataset.tema;
            tandai('[data-tema]', 'tema');
            terapkan();
            perbaruiLink();
        });
    });

    document.getElementById('foto').addEventListener('change', function (e) {
        pilih.foto = e.target.checked;
        terapkan();
        perbaruiLink();
    });

    bingkai.addEventListener('load', terapkan);
    window.addEventListener('resize', skala);

    bingkai.src = '/cv-templates/cv-' + pilih.templat + '.html';
    skala();
    perbaruiLink();
</script>

</body>
</html>
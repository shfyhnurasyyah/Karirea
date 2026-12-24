<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use App\Models\Resume;
use App\Services\AtsScorer;
use App\Services\CvOptimizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class ResumeController extends Controller
{
    public function create(): View
    {
        return view('resume.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'posisi'        => 'nullable|string|max:255',
            'nama_depan'    => 'required|string|max:255',
            'nama_belakang' => 'required|string|max:255',
            'email'         => 'required|email|max:255',
            'foto'          => 'nullable|image|max:2048',
        ], [
            'posisi.max'             => 'Posisi yang diinginkan maksimal 255 karakter.',
            'nama_depan.required'    => 'Nama depan wajib diisi.',
            'nama_depan.max'         => 'Nama depan maksimal 255 karakter.',
            'nama_belakang.required' => 'Nama belakang wajib diisi.',
            'nama_belakang.max'      => 'Nama belakang maksimal 255 karakter.',
            'email.required'         => 'Alamat email wajib diisi.',
            'email.email'            => 'Format alamat email tidak valid.',
            'email.max'              => 'Alamat email maksimal 255 karakter.',
            'foto.image'             => 'File foto harus berupa gambar yang valid.',
            'foto.max'               => 'Ukuran foto maksimal 2 MB.',
        ]);

        $photoPath = null;

        try {
            if ($request->hasFile('foto')) {
                $photoPath = $request->file('foto')->store('foto', 'public');
                if (! $photoPath) {
                    throw new RuntimeException('Foto profil gagal disimpan.');
                }
                $data['foto'] = $photoPath;
            }

            $resume = Resume::create($data);
        } catch (Throwable $exception) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            Log::error('Failed to store resume data', [
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            return back()
                ->withInput()
                ->withErrors(['posisi' => 'Terjadi gangguan saat menyimpan data pribadi. Silakan coba lagi.']);
        }

        $request->session()->put('active_resume_id', $resume->id);

        return redirect()
            ->route('resume.builder')
            ->with('sukses', 'Data pribadi berhasil disimpan! Klik "Buat Struktur dengan AI" untuk mendapatkan kerangka CV yang rapi, lalu isi sesuai faktamu.');
    }

    public function builder(Request $request, CvOptimizer $optimizer): View
    {
        $resumeId = $request->session()->get('active_resume_id');
        $resume = $resumeId ? Resume::find($resumeId) : null;
        $defaultSections = $optimizer->defaultSections('Fresh Graduate');

        return view('resume.builder', compact('resume', 'defaultSections'));
    }

    public function blueprint(Request $request, CvOptimizer $optimizer): JsonResponse
    {
        $validated = $request->validate([
            'target_posisi' => ['required', 'string', 'max:120'],
            'level_pengalaman' => ['required', 'in:Fresh Graduate,Career Switch,Experienced'],
            'bahasa_output' => ['required', 'in:Bahasa Indonesia,English'],
            'deskripsi_lowongan' => ['nullable', 'string', 'max:3000'],
        ], [
            'target_posisi.required' => 'Isi target posisi terlebih dahulu agar AI bisa membuat kerangka yang relevan.',
            'target_posisi.max' => 'Target posisi maksimal 120 karakter.',
        ]);

        try {
            $blueprint = $optimizer->blueprint(
                $validated['target_posisi'],
                $validated['level_pengalaman'],
                $validated['bahasa_output'] === 'English' ? 'en' : 'id',
                $validated['deskripsi_lowongan'] ?? null,
            );
        } catch (Throwable $exception) {
            Log::warning('CV blueprint generation failed', [
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            return response()->json([
                'ok' => false,
                'message' => 'AI belum berhasil membuat kerangka CV. Periksa koneksi/konfigurasi Gemini atau langsung isi formulir di bawah.',
            ], 502);
        }

        return response()->json([
            'ok' => true,
            'blueprint' => $blueprint,
        ]);
    }

    public function generate(Request $request, CvOptimizer $optimizer, AtsScorer $scorer): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:160'],
            'email' => ['nullable', 'email', 'max:160'],
            'no_hp' => ['nullable', 'string', 'max:40'],
            'domisili' => ['nullable', 'string', 'max:120'],
            'links' => ['nullable', 'string', 'max:500'],
            'target_posisi' => ['required', 'string', 'max:120'],
            'level_pengalaman' => ['required', 'in:Fresh Graduate,Career Switch,Experienced'],
            'bahasa_output' => ['required', 'in:Bahasa Indonesia,English'],
            'deskripsi_lowongan' => ['nullable', 'string', 'max:3000'],
            'template' => ['required', 'in:Klasik,Modern,Elegan'],
            'tema_warna' => ['nullable', 'in:#1D4ED8,#15803D,#B91C1C,#111827'],
            'summary' => ['nullable', 'string', 'max:1500'],
            'experience' => ['nullable', 'array', 'max:10'],
            'experience.*.role' => ['nullable', 'string', 'max:120'],
            'experience.*.company' => ['nullable', 'string', 'max:120'],
            'experience.*.period' => ['nullable', 'string', 'max:80'],
            'experience.*.bullets' => ['nullable', 'string', 'max:2000'],
            'education' => ['nullable', 'array', 'max:6'],
            'education.*.school' => ['nullable', 'string', 'max:160'],
            'education.*.degree' => ['nullable', 'string', 'max:160'],
            'education.*.period' => ['nullable', 'string', 'max:80'],
            'education.*.notes' => ['nullable', 'string', 'max:500'],
            'skills_hard' => ['nullable', 'string', 'max:600'],
            'skills_soft' => ['nullable', 'string', 'max:600'],
            'skills_tools' => ['nullable', 'string', 'max:600'],
            'projects' => ['nullable', 'string', 'max:2000'],
            'certifications' => ['nullable', 'string', 'max:2000'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'target_posisi.required' => 'Target posisi wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $splitLines = fn (?string $text): array => array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', (string) $text) ?: []),
            fn (string $line) => $line !== ''
        ));

        $splitComma = fn (?string $text): array => array_values(array_filter(
            array_map('trim', preg_split('/[,;\r\n]+/', (string) $text) ?: []),
            fn (string $item) => $item !== ''
        ));

        $experiences = [];
        foreach ((array) ($validated['experience'] ?? []) as $item) {
            $entry = [
                'role' => trim((string) ($item['role'] ?? '')),
                'company' => trim((string) ($item['company'] ?? '')),
                'period' => trim((string) ($item['period'] ?? '')),
                'bullets' => $splitLines($item['bullets'] ?? ''),
            ];
            if ($entry['role'] !== '' || $entry['company'] !== '' || $entry['bullets'] !== []) {
                $experiences[] = $entry;
            }
        }

        $educations = [];
        foreach ((array) ($validated['education'] ?? []) as $item) {
            $entry = [
                'school' => trim((string) ($item['school'] ?? '')),
                'degree' => trim((string) ($item['degree'] ?? '')),
                'period' => trim((string) ($item['period'] ?? '')),
                'notes' => trim((string) ($item['notes'] ?? '')),
            ];
            if ($entry['school'] !== '' || $entry['degree'] !== '' || $entry['notes'] !== '') {
                $educations[] = $entry;
            }
        }

        $skills = [
            'hard' => $splitComma($validated['skills_hard'] ?? ''),
            'soft' => $splitComma($validated['skills_soft'] ?? ''),
            'tools' => $splitComma($validated['skills_tools'] ?? ''),
        ];
        $projects = $splitLines($validated['projects'] ?? '');
        $certifications = $splitLines($validated['certifications'] ?? '');
        $summary = trim((string) ($validated['summary'] ?? ''));

        $hasContent = $summary !== ''
            || $experiences !== []
            || $educations !== []
            || $skills['hard'] !== []
            || $skills['soft'] !== []
            || $skills['tools'] !== []
            || $projects !== []
            || $certifications !== [];

        if (! $hasContent) {
            return back()
                ->withInput()
                ->withErrors(['summary' => 'Isi minimal satu bagian CV (ringkasan, pengalaman, pendidikan, keahlian, proyek, atau sertifikasi) sebelum membuat CV.']);
        }

        $formPayload = [
            'name' => trim($validated['nama_lengkap']),
            'contact' => [
                'email' => trim((string) ($validated['email'] ?? '')),
                'phone' => trim((string) ($validated['no_hp'] ?? '')),
                'location' => trim((string) ($validated['domisili'] ?? '')),
                'links' => $splitLines($validated['links'] ?? ''),
            ],
            'summary' => $summary,
            'experience' => $experiences,
            'education' => $educations,
            'skills' => $skills,
            'projects' => $projects,
            'certifications' => $certifications,
        ];

        $rawJson = json_encode($formPayload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?: '';
        $jd = trim((string) ($validated['deskripsi_lowongan'] ?? ''));

        // Salin foto dari data awal resume (bila ada) ke disk privat CV
        $photoPath = null;
        $resumeId = $request->session()->get('active_resume_id');
        $resume = $resumeId ? Resume::find($resumeId) : null;
        if (
            $resume
            && is_string($resume->foto)
            && $resume->foto !== ''
            && Storage::disk('public')->exists($resume->foto)
        ) {
            $ext = pathinfo($resume->foto, PATHINFO_EXTENSION) ?: 'jpg';
            $target = 'cvs/photos/' . Str::random(24) . '.' . $ext;
            $contents = Storage::disk('public')->get($resume->foto);
            if ($contents !== null && Storage::disk('local')->put($target, $contents)) {
                $photoPath = $target;
            }
        }

        do {
            $kodePesanan = Str::upper(Str::random(32));
        } while (Cv::where('kode_pesanan', $kodePesanan)->exists());

        $cv = Cv::create([
            'kode_pesanan' => $kodePesanan,
            'teks_cv_asli' => mb_substr($rawJson, 0, 15000, 'UTF-8'),
            'target_posisi' => $validated['target_posisi'],
            'level_pengalaman' => $validated['level_pengalaman'],
            'bahasa_output' => $validated['bahasa_output'],
            'pakai_lowongan_spesifik' => $jd !== '',
            'deskripsi_lowongan' => $jd !== '' ? $jd : null,
            'template' => $validated['template'],
            'foto_path' => $photoPath,
            'pengaturan_tampilan' => [
                'tema_warna' => $validated['tema_warna'] ?? '#1D4ED8',
                'sertakan_foto' => $photoPath !== null,
                'bentuk_foto' => 'Lingkaran',
            ],
            'status' => 'diproses',
        ]);

        try {
            $result = $optimizer->run(
                $rawJson,
                $cv->target_posisi,
                $cv->level_pengalaman,
                $cv->bahasa_output === 'English' ? 'en' : 'id',
                $jd !== '' ? $jd : null,
                source: 'form',
            );

            $ats = $scorer->score(
                $result['cv'],
                $result['role_keywords'] ?? [],
                $result['keywords_matched'] ?? [],
                $result['keywords_missing'] ?? [],
                $jd !== '',
            );

            $cv->update([
                'hasil_optimasi_teks' => $optimizer->plainText($result['cv']),
                'feedback_ai' => [
                    'cv' => $result['cv'],
                    'role_keywords' => $result['role_keywords'] ?? [],
                    'keywords_matched' => $result['keywords_matched'] ?? [],
                    'keywords_missing' => $result['keywords_missing'] ?? [],
                    'suggestions' => $result['suggestions'] ?? [],
                    'ats_breakdown' => $ats,
                ],
                'skor_ats' => $ats['total'],
                'skor_kata_kunci' => $ats['keywords']['matched'],
                'status' => 'selesai',
            ]);
        } catch (Throwable $exception) {
            Log::warning('CV builder generation failed', [
                'cv_id' => $cv->id,
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            $cv->update(['status' => 'draft']);

            return redirect()
                ->route('cv.result', $cv)
                ->with('ai_error', 'Data CV sudah disimpan, tetapi optimasi AI gagal. Periksa koneksi dan konfigurasi Gemini, lalu coba lagi.');
        }

        return redirect()->route('cv.result', $cv);
    }
}

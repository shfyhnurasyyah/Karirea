<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use App\Models\Resume;
use App\Services\CvOptimizer;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class CvController extends Controller
{
    private const MAX_CV_TEXT_LENGTH = 15000;

    public function store(Request $request, CvOptimizer $optimizer): RedirectResponse
    {
        $validated = $request->validate([
            'file_cv' => ['nullable', 'required_without:teks_cv_asli', 'file', 'max:10240', 'mimetypes:application/pdf,text/plain,image/jpeg,image/png,image/webp'],
            'teks_cv_asli' => ['nullable', 'required_without:file_cv', 'string', 'max:4000'],
            'target_posisi' => ['required', 'string', 'max:120'],
            'level_pengalaman' => ['required', 'in:Fresh Graduate,Career Switch,Experienced'],
            'bahasa_output' => ['required', 'in:Bahasa Indonesia,English'],
            'pakai_lowongan_spesifik' => ['nullable', 'boolean'],
            'deskripsi_lowongan' => ['nullable', 'string', 'max:3000'],
            'file_lowongan' => ['nullable', 'file', 'max:10240', 'mimetypes:application/pdf,image/jpeg,image/png,image/webp'],
            'template' => ['required', 'in:Klasik,Modern,Elegan'],
            'tema_warna' => ['nullable', 'in:#1D4ED8,#15803D,#B91C1C,#111827'],
            'sertakan_foto' => ['nullable', 'boolean'],
            'foto_profil' => ['nullable', 'image', 'max:2048'],
            'use_prefill_foto' => ['nullable', 'boolean'],
            'bentuk_foto' => ['nullable', 'in:Lingkaran,Kotak'],
        ], [
            'file_cv.required_without' => 'Unggah file CV atau tempel teks CV terlebih dahulu.',
            'teks_cv_asli.required_without' => 'Unggah file CV atau tempel teks CV terlebih dahulu.',
            'teks_cv_asli.max' => 'Teks CV maksimal 4.000 karakter.',
            'file_cv.max' => 'Ukuran file CV maksimal 10 MB.',
            'file_cv.mimetypes' => 'Format CV harus PDF, TXT, JPG, PNG, atau WEBP.',
            'target_posisi.required' => 'Target posisi wajib diisi.',
            'target_posisi.max' => 'Target posisi maksimal 120 karakter.',
            'level_pengalaman.required' => 'Level pengalaman wajib dipilih.',
            'level_pengalaman.in' => 'Pilihan level pengalaman tidak valid.',
            'bahasa_output.required' => 'Bahasa output CV wajib dipilih.',
            'bahasa_output.in' => 'Pilihan bahasa output tidak valid.',
            'deskripsi_lowongan.max' => 'Deskripsi lowongan maksimal 3.000 karakter.',
            'file_lowongan.max' => 'Ukuran file lowongan maksimal 10 MB.',
            'file_lowongan.mimetypes' => 'Format flyer lowongan harus PDF, JPG, PNG, atau WEBP.',
            'template.required' => 'Template CV wajib dipilih.',
            'template.in' => 'Pilihan template CV tidak valid.',
            'tema_warna.in' => 'Pilihan tema warna tidak valid.',
            'foto_profil.image' => 'Foto profil harus berupa gambar yang valid.',
            'foto_profil.max' => 'Ukuran foto profil maksimal 2 MB.',
            'bentuk_foto.in' => 'Pilihan bentuk foto tidak valid.',
        ]);

        $disk = Storage::disk('local');
        $cvFile = $request->file('file_cv');
        $lowonganFile = $request->file('file_lowongan');
        $photoFile = $request->file('foto_profil');

        $storedPaths = [];
        $cvPath = null;
        $lowonganPath = null;
        $photoPath = null;
        $originalText = trim($validated['teks_cv_asli'] ?? '');
        $document = null;
        $jobDocument = null;

        try {
            if ($cvFile) {
                $cvPath = $cvFile->store('cvs/original', 'local');
                if (! $cvPath) {
                    throw new RuntimeException('File CV gagal disimpan.');
                }
                $storedPaths[] = $cvPath;

                $mime = $cvFile->getMimeType();
                $contents = $disk->get($cvPath);
                if ($contents === null) {
                    throw new RuntimeException('File CV gagal dibaca.');
                }

                if ($mime === 'text/plain') {
                    $cleanText = $this->normalizePlainText($contents);
                    if ($cleanText === '' && $originalText === '') {
                        $disk->delete($storedPaths);

                        return back()
                            ->withInput()
                            ->withErrors(['file_cv' => 'File TXT kosong atau tidak berisi teks yang dapat dibaca.']);
                    }

                    $originalText = trim(implode("\n\n", array_filter([$originalText, $cleanText])));
                    if (mb_strlen($originalText, 'UTF-8') > self::MAX_CV_TEXT_LENGTH) {
                        $originalText = mb_substr($originalText, 0, self::MAX_CV_TEXT_LENGTH, 'UTF-8');
                    }
                } else {
                    $document = ['contents' => $contents, 'mime' => $mime];
                }
            }

            if ($lowonganFile) {
                $lowonganPath = $lowonganFile->store('cvs/job-postings', 'local');
                if (! $lowonganPath) {
                    throw new RuntimeException('File lowongan gagal disimpan.');
                }
                $storedPaths[] = $lowonganPath;

                $jobContents = $disk->get($lowonganPath);
                if ($jobContents === null) {
                    throw new RuntimeException('File lowongan gagal dibaca.');
                }

                $jobDocument = [
                    'contents' => $jobContents,
                    'mime' => $lowonganFile->getMimeType() ?: 'application/octet-stream',
                ];
            }

            if ($photoFile) {
                $photoPath = $photoFile->store('cvs/photos', 'local');
                if (! $photoPath) {
                    throw new RuntimeException('Foto profil gagal disimpan.');
                }
                $storedPaths[] = $photoPath;
            } elseif ($request->boolean('use_prefill_foto') && $request->boolean('sertakan_foto')) {
                $resumeId = session('prefill_resume_photo_id');
                $resume = $resumeId ? Resume::find($resumeId) : null;
                if (
                    $resume
                    && is_string($resume->foto)
                    && Str::startsWith($resume->foto, 'foto/')
                    && Storage::disk('public')->exists($resume->foto)
                ) {
                    $photoContents = Storage::disk('public')->get($resume->foto);
                    if (is_string($photoContents) && $photoContents !== '') {
                        $ext = preg_replace('/[^a-zA-Z0-9]/', '', (string) pathinfo($resume->foto, PATHINFO_EXTENSION));
                        $ext = $ext !== '' ? strtolower($ext) : 'jpg';
                        $targetPath = 'cvs/photos/' . Str::random(40) . '.' . $ext;
                        if (! $disk->put($targetPath, $photoContents)) {
                            throw new RuntimeException('Foto profil gagal disalin.');
                        }
                        $photoPath = $targetPath;
                        $storedPaths[] = $photoPath;
                    }
                }
            }

            do {
                $kodePesanan = Str::upper(Str::random(32));
            } while (Cv::where('kode_pesanan', $kodePesanan)->exists());

            $cv = Cv::create([
                'kode_pesanan' => $kodePesanan,
                'teks_cv_asli' => $originalText,
                'file_asli_path' => $cvPath,
                'target_posisi' => $validated['target_posisi'],
                'level_pengalaman' => $validated['level_pengalaman'],
                'bahasa_output' => $validated['bahasa_output'],
                'pakai_lowongan_spesifik' => $request->boolean('pakai_lowongan_spesifik'),
                'deskripsi_lowongan' => $validated['deskripsi_lowongan'] ?? null,
                'file_lowongan_path' => $lowonganPath,
                'template' => $validated['template'],
                'foto_path' => $photoPath,
                'pengaturan_tampilan' => [
                    'tema_warna' => $validated['tema_warna'] ?? '#1D4ED8',
                    'sertakan_foto' => $request->boolean('sertakan_foto'),
                    'bentuk_foto' => $validated['bentuk_foto'] ?? 'Lingkaran',
                ],
                'status' => 'diproses',
            ]);

            session()->forget('prefill_resume_photo_id');
        } catch (Throwable $exception) {
            if ($storedPaths !== []) {
                $disk->delete($storedPaths);
            }

            Log::error('Failed to store CV submission', [
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            return back()
                ->withInput()
                ->withErrors(['file_cv' => 'Terjadi gangguan saat menyimpan file atau data CV. Silakan coba lagi.']);
        }

        try {
            $useJobContext = $cv->pakai_lowongan_spesifik || $jobDocument !== null;

            $result = $optimizer->run(
                $originalText,
                $cv->target_posisi,
                $cv->level_pengalaman,
                $cv->bahasa_output === 'Bahasa Indonesia' ? 'id' : 'en',
                $useJobContext ? $cv->deskripsi_lowongan : null,
                document: $document,
                jobDocument: $useJobContext ? $jobDocument : null
            );

            $extractedJobText = isset($result['extracted_job_text']) && is_string($result['extracted_job_text'])
                ? mb_substr(trim($result['extracted_job_text']), 0, self::MAX_CV_TEXT_LENGTH, 'UTF-8')
                : null;

            $cv->update([
                'teks_lowongan_hasil_ekstrak' => $extractedJobText ?: null,
                'hasil_optimasi_teks' => $optimizer->plainText($result['cv']),
                'feedback_ai' => [
                    'cv' => $result['cv'],
                    'keywords_matched' => $result['keywords_matched'] ?? [],
                    'keywords_missing' => $result['keywords_missing'] ?? [],
                    'suggestions' => $result['suggestions'] ?? [],
                ],
                'skor_ats' => isset($result['ats_score']) ? (int) $result['ats_score'] : null,
                'skor_kata_kunci' => count($result['keywords_matched'] ?? []),
                'status' => 'selesai',
            ]);
        } catch (Throwable $exception) {
            Log::warning('CV optimization failed', [
                'cv_id' => $cv->id,
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            try {
                $cv->update(['status' => 'draft']);
            } catch (Throwable $updateException) {
                Log::error('Failed to mark CV status as draft', [
                    'cv_id' => $cv->id,
                    'message' => $updateException->getMessage(),
                ]);
            }

            return redirect()
                ->route('cv.result', $cv)
                ->with('ai_error', 'File CV sudah disimpan, tetapi analisis AI gagal. Periksa koneksi dan konfigurasi Gemini, lalu coba lagi.');
        }

        return redirect()->route('cv.result', $cv);
    }

    public function show(Cv $cv): View
    {
        return view('cv.hasil', compact('cv'));
    }

    public function retry(Cv $cv, CvOptimizer $optimizer): RedirectResponse
    {
        if (in_array($cv->status, ['selesai', 'dibayar'], true)) {
            return redirect()->route('cv.result', $cv);
        }

        $disk = Storage::disk('local');
        $originalText = trim((string) $cv->teks_cv_asli);
        $document = null;
        $jobDocument = null;

        try {
            if (is_string($cv->file_asli_path) && $cv->file_asli_path !== '' && $disk->exists($cv->file_asli_path)) {
                $mime = $disk->mimeType($cv->file_asli_path) ?: 'application/octet-stream';
                $contents = $disk->get($cv->file_asli_path);

                if (is_string($contents) && $contents !== '') {
                    if ($mime === 'text/plain') {
                        $cleanText = $this->normalizePlainText($contents);
                        if ($cleanText !== '' && $originalText === '') {
                            $originalText = mb_substr($cleanText, 0, self::MAX_CV_TEXT_LENGTH, 'UTF-8');
                        }
                    } else {
                        $document = ['contents' => $contents, 'mime' => $mime];
                    }
                }
            }

            if ($originalText === '' && $document === null) {
                return redirect()
                    ->route('cv.result', $cv)
                    ->with('ai_error', 'Sumber CV tidak ditemukan. Silakan unggah ulang CV melalui formulir.');
            }

            $useJobContext = $cv->pakai_lowongan_spesifik
                || (is_string($cv->file_lowongan_path) && $cv->file_lowongan_path !== '');

            if (
                $useJobContext
                && empty($cv->teks_lowongan_hasil_ekstrak)
                && is_string($cv->file_lowongan_path)
                && $cv->file_lowongan_path !== ''
                && $disk->exists($cv->file_lowongan_path)
            ) {
                $jobContents = $disk->get($cv->file_lowongan_path);
                if (is_string($jobContents) && $jobContents !== '') {
                    $jobDocument = [
                        'contents' => $jobContents,
                        'mime' => $disk->mimeType($cv->file_lowongan_path) ?: 'application/octet-stream',
                    ];
                }
            }

            $jobDescription = trim(implode("\n\n", array_filter([
                $cv->deskripsi_lowongan ? trim($cv->deskripsi_lowongan) : null,
                $cv->teks_lowongan_hasil_ekstrak ? trim($cv->teks_lowongan_hasil_ekstrak) : null,
            ])));

            $result = $optimizer->run(
                $originalText,
                $cv->target_posisi,
                $cv->level_pengalaman ?: 'Fresh Graduate',
                $cv->bahasa_output === 'English' ? 'en' : 'id',
                $useJobContext && $jobDescription !== '' ? $jobDescription : null,
                document: $document,
                jobDocument: $useJobContext ? $jobDocument : null
            );

            $extractedJobText = isset($result['extracted_job_text']) && is_string($result['extracted_job_text'])
                ? mb_substr(trim($result['extracted_job_text']), 0, self::MAX_CV_TEXT_LENGTH, 'UTF-8')
                : $cv->teks_lowongan_hasil_ekstrak;

            $cv->update([
                'teks_lowongan_hasil_ekstrak' => $extractedJobText ?: null,
                'hasil_optimasi_teks' => $optimizer->plainText($result['cv']),
                'feedback_ai' => [
                    'cv' => $result['cv'],
                    'keywords_matched' => $result['keywords_matched'] ?? [],
                    'keywords_missing' => $result['keywords_missing'] ?? [],
                    'suggestions' => $result['suggestions'] ?? [],
                ],
                'skor_ats' => isset($result['ats_score']) ? (int) $result['ats_score'] : null,
                'skor_kata_kunci' => count($result['keywords_matched'] ?? []),
                'status' => 'selesai',
            ]);
        } catch (Throwable $exception) {
            Log::warning('CV retry optimization failed', [
                'cv_id' => $cv->id,
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            return redirect()
                ->route('cv.result', $cv)
                ->with('ai_error', 'Analisis ulang AI masih belum berhasil. Periksa koneksi dan konfigurasi Gemini, lalu coba lagi.');
        }

        return redirect()
            ->route('cv.result', $cv)
            ->with('status', 'Analisis ulang CV berhasil diselesaikan!');
    }

    public function photo(Cv $cv): Response
    {
        $includePhoto = (bool) data_get($cv->pengaturan_tampilan, 'sertakan_foto', false);

        if (
            ! $includePhoto
            || ! is_string($cv->foto_path)
            || ! Str::startsWith($cv->foto_path, 'cvs/photos/')
            || ! Storage::disk('local')->exists($cv->foto_path)
        ) {
            abort(404);
        }

        return Storage::disk('local')->response($cv->foto_path);
    }

    public function checkout(Cv $cv): View|RedirectResponse
    {
        if (! in_array($cv->status, ['selesai', 'dibayar'], true)) {
            return redirect()
                ->route('cv.result', $cv)
                ->with('ai_error', 'CV belum selesai dianalisis AI. Selesaikan analisis terlebih dahulu sebelum melanjutkan ke checkout.');
        }

        return view('cv.checkout', compact('cv'));
    }

    public function checkoutStore(Request $request, Cv $cv): RedirectResponse
    {
        if (! in_array($cv->status, ['selesai', 'dibayar'], true)) {
            return redirect()
                ->route('cv.result', $cv)
                ->with('ai_error', 'CV belum siap untuk checkout karena analisis AI belum selesai.');
        }

        $validated = $request->validate([
            'phone' => ['required', 'string', 'min:8', 'max:25', 'regex:/^[0-9+\-\s()]+$/'],
            'email' => ['required', 'email', 'max:255'],
            'contact_consent' => ['accepted'],
        ], [
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'phone.min' => 'Nomor WhatsApp minimal 8 digit.',
            'phone.max' => 'Nomor WhatsApp maksimal 25 karakter.',
            'phone.regex' => 'Format nomor WhatsApp tidak valid.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'contact_consent.accepted' => 'Anda harus menyetujui penggunaan data kontak untuk melanjutkan.',
        ]);

        try {
            $cv->update([
                'email' => $validated['email'],
                'no_hp' => trim($validated['phone']),
            ]);
        } catch (Throwable $exception) {
            Log::error('Failed to process CV checkout', [
                'cv_id' => $cv->id,
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            return back()
                ->withInput()
                ->withErrors(['checkout' => 'Terjadi gangguan saat memproses checkout. Silakan coba lagi.']);
        }

        return redirect()
            ->route('cv.checkout', $cv)
            ->with('checkout_notice', 'Kontak tersimpan. Pembayaran QRIS akan dibuat; unduhan terbuka setelah pembayaran dikonfirmasi.');
    }

    public function download(Cv $cv): Response|RedirectResponse
    {
        if ($cv->status !== 'dibayar') {
            return redirect()
                ->route('cv.checkout', $cv)
                ->with('checkout_notice', 'Selesaikan pembayaran terlebih dahulu untuk mengunduh CV PDF.');
        }

        $filename = 'CV-' . Str::slug($cv->target_posisi ?: 'karirea') . '-' . substr((string) $cv->kode_pesanan, 0, 8) . '.pdf';

        return Pdf::loadView('cv.pdf', compact('cv'))
            ->setPaper('a4', 'portrait')
            ->download($filename);
    }

    private function normalizePlainText(string $contents): string
    {
        $contents = preg_replace('/^\xEF\xBB\xBF/', '', $contents) ?? $contents;

        if ($contents !== '' && ! mb_check_encoding($contents, 'UTF-8')) {
            $converted = @mb_convert_encoding($contents, 'UTF-8', 'UTF-8, ISO-8859-1, Windows-1252');
            $contents = is_string($converted) ? $converted : $contents;
        }

        return trim(mb_scrub($contents, 'UTF-8'));
    }
}
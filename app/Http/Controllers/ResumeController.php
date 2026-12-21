<?php

namespace App\Http\Controllers;

use App\Models\Resume;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class ResumeController extends Controller
{
    public function create()
    {
        return view('resume.create');
    }

    public function store(Request $request)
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

        if ($photoPath) {
            session(['prefill_resume_photo_id' => $resume->id]);
        } else {
            session()->forget('prefill_resume_photo_id');
        }

        $namaLengkap = trim($data['nama_depan'] . ' ' . $data['nama_belakang']);
        $prefillLines = array_filter([
            "Nama: {$namaLengkap}",
            "Email: {$data['email']}",
            ! empty($data['posisi']) ? "Target Posisi: {$data['posisi']}" : null,
        ]);

        return redirect()
            ->route('cv.create')
            ->with('sukses', 'Data pribadi berhasil disimpan! Lengkapi pengalaman, pendidikan, dan keahlianmu di bawah untuk dioptimalkan AI.')
            ->with('prefill_cv', [
                'target_posisi' => $data['posisi'] ?? '',
                'teks_cv_asli'  => implode("\n", $prefillLines) . "\n\nPengalaman & Pendidikan:\n",
            ]);
    }

    public function prefillPhoto(): Response
    {
        $resumeId = session('prefill_resume_photo_id');
        if (! $resumeId) {
            abort(404);
        }

        $resume = Resume::find($resumeId);
        if (
            ! $resume
            || ! is_string($resume->foto)
            || ! Str::startsWith($resume->foto, 'foto/')
            || ! Storage::disk('public')->exists($resume->foto)
        ) {
            abort(404);
        }

        return Storage::disk('public')->response($resume->foto);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Resume;

class ResumeTampilanController extends Controller
{
    public function index()
    {
        $resume = Resume::latest()->first();

        $data = $resume ? [
            'nama'   => trim($resume->nama_depan . ' ' . $resume->nama_belakang),
            'posisi' => $resume->posisi,
            'email'  => $resume->email,
            'foto'   => $resume->foto ? '/storage/' . $resume->foto : null,
        ] : null;

        return view('resume.tampilan', ['data' => $data]);
    }
}
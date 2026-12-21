<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cv extends Model
{
    protected $fillable = [
        'kode_pesanan',
        'email',
        'no_hp',
        'teks_cv_asli',
        'file_asli_path',
        'target_posisi',
        'level_pengalaman',
        'bahasa_output',
        'pakai_lowongan_spesifik',
        'deskripsi_lowongan',
        'file_lowongan_path',
        'teks_lowongan_hasil_ekstrak',
        'template',
        'foto_path',
        'pengaturan_tampilan',
        'hasil_optimasi_teks',
        'hasil_optimasi_html',
        'feedback_ai',
        'skor_ats',
        'skor_kata_kunci',
        'status',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'pakai_lowongan_spesifik' => 'boolean',
            'pengaturan_tampilan' => 'array',
            'feedback_ai' => 'array',
            'paid_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'kode_pesanan';
    }
}
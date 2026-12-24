<?php

namespace Tests\Unit;

use App\Services\AtsScorer;
use Tests\TestCase;

class AtsScorerTest extends TestCase
{
    public function test_cv_lengkap_menghasilkan_skor_maksimal(): void
    {
        $cv = [
            'name' => 'Siti Rahma',
            'headline' => 'Data Analyst',
            'contact' => [
                'email' => 'siti@example.com',
                'phone' => '081234567890',
                'location' => 'Bandung',
                'links' => ['https://linkedin.com/in/siti'],
            ],
            'summary' => 'Data Analyst berpengalaman dalam analisis bisnis menggunakan SQL dan Python.',
            'experience' => [[
                'role' => 'Data Analyst',
                'company' => 'PT Nusantara',
                'period' => '2022 - 2025',
                'bullets' => [
                    'Meningkatkan efisiensi laporan sebesar 30% dengan SQL.',
                    'Menganalisis data 5000 pelanggan menggunakan Python.',
                    'Membuat dashboard Tableau untuk 12 tim operasional.',
                    'Menghemat waktu rekap 10 jam per minggu.',
                ],
            ]],
            'education' => [[
                'school' => 'ITB',
                'degree' => 'S1 Statistika',
                'period' => '2018 - 2022',
                'notes' => 'IPK 3.60',
            ]],
            'skills' => [
                'hard' => ['Analisis Data', 'Statistika'],
                'soft' => ['Komunikasi'],
                'tools' => ['SQL', 'Python', 'Tableau'],
            ],
            'certifications' => ['Google Data Analytics'],
            'projects' => [],
        ];

        $result = (new AtsScorer())->score($cv, ['SQL', 'Python', 'Tableau']);

        $this->assertSame(100, $result['total']);
        $this->assertSame(4, $result['structure']['filled']);
        $this->assertSame(3, $result['keywords']['matched']);
        $this->assertSame(3, $result['keywords']['total']);
        $this->assertSame(4, $result['impact']['quantified']);
        $this->assertSame(20, $result['impact']['score']);
        $this->assertSame(4, $result['contact']['filled']);
        $this->assertSame(10, $result['bonus']['score']);
    }

    public function test_cv_kosong_menghasilkan_skor_rendah(): void
    {
        $result = (new AtsScorer())->score([], ['SQL', 'Python']);

        $this->assertSame(0, $result['total']);
        $this->assertSame(0, $result['structure']['filled']);
        $this->assertSame(0, $result['keywords']['matched']);
        $this->assertSame(0, $result['impact']['score']);
    }

    public function test_mode_lowongan_spesifik_memakai_keywords_matched_dan_missing(): void
    {
        $cv = [
            'name' => 'Budi',
            'summary' => 'Ringkasan singkat.',
        ];

        $result = (new AtsScorer())->score(
            $cv,
            roleKeywords: ['Diabaikan'],
            keywordsMatched: ['Excel', 'SQL'],
            keywordsMissing: ['Power BI', 'Python'],
            hasJobDescription: true,
        );

        $this->assertSame(2, $result['keywords']['matched']);
        $this->assertSame(4, $result['keywords']['total']);
        $this->assertSame(18, $result['keywords']['score']);
    }

    public function test_fallback_skor_kata_kunci_jika_role_keywords_kosong(): void
    {
        $result = (new AtsScorer())->score(['name' => 'Budi']);

        $this->assertSame(20, $result['keywords']['score']);
        $this->assertSame(0, $result['keywords']['total']);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Cv;
use App\Models\Resume;
use App\Services\CvOptimizer;
use App\Services\GeminiClient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResumeBuilderTest extends TestCase
{
    use RefreshDatabase;

    public function test_simpan_data_pribadi_mengarahkan_ke_halaman_builder(): void
    {
        $response = $this->post(route('resume.store'), [
            'posisi' => 'Data Analyst',
            'nama_depan' => 'Siti',
            'nama_belakang' => 'Rahma',
            'email' => 'siti@example.com',
        ]);

        $resume = Resume::firstOrFail();
        $response->assertRedirect(route('resume.builder'));
        $response->assertSessionHas('active_resume_id', $resume->id);

        $this->get(route('resume.builder'))
            ->assertOk()
            ->assertSee('Bangun struktur CV sesuai targetmu')
            ->assertSee('Siti Rahma')
            ->assertSee('Data Analyst')
            ->assertSee('Buat Struktur dengan AI');
    }

    public function test_blueprint_mengembalikan_struktur_dan_melengkapi_bagian_yang_hilang(): void
    {
        $gemini = $this->mock(GeminiClient::class);
        $gemini->shouldReceive('generate')->once()->andReturn(json_encode([
            'sections' => [
                ['key' => 'experience', 'title' => 'Pengalaman Relevan', 'tip' => 'Tulis tugas utama', 'placeholder' => 'Satu poin per baris'],
                ['key' => 'invalid_key', 'title' => 'Abaikan', 'tip' => '', 'placeholder' => ''],
            ],
            'role_keywords' => ['SQL', 'Excel', 'Dashboard'],
            'suggested_skills' => [
                'hard' => ['Analisis Data'],
                'soft' => ['Komunikasi'],
                'tools' => ['SQL', 'Excel'],
            ],
            'bullet_prompts' => ['Apa dampak pekerjaanmu?'],
        ]));

        $response = $this->postJson(route('resume.blueprint'), [
            'target_posisi' => 'Data Analyst',
            'level_pengalaman' => 'Experienced',
            'bahasa_output' => 'Bahasa Indonesia',
        ]);

        $response->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('blueprint.sections.0.key', 'experience')
            ->assertJsonPath('blueprint.sections.0.title', 'Pengalaman Relevan')
            ->assertJsonPath('blueprint.role_keywords.0', 'SQL')
            ->assertJsonPath('blueprint.suggested_skills.tools.0', 'SQL');

        // Semua 6 bagian standar selalu tersedia meski AI hanya mengembalikan 1
        $keys = array_column($response->json('blueprint.sections'), 'key');
        $this->assertCount(6, $keys);
        $this->assertNotContains('invalid_key', $keys);
    }

    public function test_blueprint_mengembalikan_502_jika_ai_gagal(): void
    {
        $this->mock(GeminiClient::class)
            ->shouldReceive('generate')
            ->once()
            ->andThrow(new \RuntimeException('Timeout'));

        $this->postJson(route('resume.blueprint'), [
            'target_posisi' => 'Data Analyst',
            'level_pengalaman' => 'Fresh Graduate',
            'bahasa_output' => 'Bahasa Indonesia',
        ])
            ->assertStatus(502)
            ->assertJsonPath('ok', false);
    }

    public function test_generate_memanggil_optimizer_mode_form_dan_menghitung_skor_ats(): void
    {
        $optimizer = $this->mock(CvOptimizer::class);
        $optimizer->shouldReceive('run')
            ->once()
            ->withArgs(function ($text, $position, $level, $lang, $jd, $source) {
                return $source === 'form'
                    && $position === 'Staff Administrasi'
                    && $level === 'Fresh Graduate'
                    && $lang === 'id'
                    && str_contains($text, 'Siti Rahma');
            })
            ->andReturn([
                'cv' => [
                    'name' => 'Siti Rahma',
                    'headline' => 'Staff Administrasi',
                    'contact' => [
                        'email' => 'siti@example.com',
                        'phone' => '081234567890',
                        'location' => 'Bandung',
                        'links' => [],
                    ],
                    'summary' => 'Lulusan administrasi dengan pengalaman pengelolaan dokumen.',
                    'experience' => [[
                        'role' => 'Magang Administrasi',
                        'company' => 'PT Maju',
                        'period' => '2024',
                        'bullets' => ['Mengelola 100 berkas arsip per minggu menggunakan Excel.'],
                    ]],
                    'education' => [[
                        'school' => 'Universitas Padjadjaran',
                        'degree' => 'S1 Administrasi',
                        'period' => '2020 - 2024',
                        'notes' => 'IPK 3.55',
                    ]],
                    'skills' => [
                        'hard' => ['Administrasi', 'Pengarsipan'],
                        'soft' => ['Komunikasi'],
                        'tools' => ['Excel'],
                    ],
                    'certifications' => [],
                    'projects' => [],
                ],
                'role_keywords' => ['Administrasi', 'Excel'],
                'keywords_matched' => [],
                'keywords_missing' => [],
                'suggestions' => [],
            ]);
        $optimizer->shouldReceive('plainText')->once()->andReturn('Siti Rahma');

        $response = $this->post(route('resume.generate'), [
            'nama_lengkap' => 'Siti Rahma',
            'email' => 'siti@example.com',
            'no_hp' => '081234567890',
            'domisili' => 'Bandung',
            'target_posisi' => 'Staff Administrasi',
            'level_pengalaman' => 'Fresh Graduate',
            'bahasa_output' => 'Bahasa Indonesia',
            'template' => 'Klasik',
            'summary' => 'Lulusan administrasi dengan pengalaman pengelolaan dokumen.',
            'experience' => [[
                'role' => 'Magang Administrasi',
                'company' => 'PT Maju',
                'period' => '2024',
                'bullets' => 'Kelola 100 berkas arsip per minggu di Excel',
            ]],
            'education' => [[
                'school' => 'Universitas Padjadjaran',
                'degree' => 'S1 Administrasi',
                'period' => '2020 - 2024',
                'notes' => 'IPK 3.55',
            ]],
            'skills_hard' => 'Administrasi, Pengarsipan',
            'skills_soft' => 'Komunikasi',
            'skills_tools' => 'Excel',
        ]);

        $cv = Cv::firstOrFail();
        $response->assertRedirect(route('cv.result', $cv));
        $this->assertSame('selesai', $cv->status);
        $this->assertSame(97, $cv->skor_ats);
        $this->assertSame(2, $cv->skor_kata_kunci);
        $this->assertSame(97, data_get($cv->feedback_ai, 'ats_breakdown.total'));
    }

    public function test_generate_menolak_formulir_tanpa_isi_cv(): void
    {
        $response = $this->from(route('resume.builder'))->post(route('resume.generate'), [
            'nama_lengkap' => 'Siti Rahma',
            'target_posisi' => 'Staff Administrasi',
            'level_pengalaman' => 'Fresh Graduate',
            'bahasa_output' => 'Bahasa Indonesia',
            'template' => 'Klasik',
        ]);

        $response->assertRedirect(route('resume.builder'));
        $response->assertSessionHasErrors('summary');
    }
}

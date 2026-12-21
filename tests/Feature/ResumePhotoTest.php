<?php

namespace Tests\Feature;

use App\Models\Cv;
use App\Models\Resume;
use App\Services\CvOptimizer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ResumePhotoTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_resume_create_memiliki_input_dan_preview_foto(): void
    {
        $response = $this->get(route('resume.create'));

        $response->assertOk();
        $response->assertSee('for="fotoInput"', false);
        $response->assertSee('id="fotoInput"', false);
        $response->assertSee('id="fotoThumb"', false);
        $response->assertSee('id="pv-foto"', false);
        $response->assertSee('id="hapusFotoBtn"', false);
    }

    public function test_foto_dari_resume_diteruskan_ke_cv_create_dan_cv_store(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $optimizer = $this->mock(CvOptimizer::class);
        $optimizer->shouldReceive('run')->once()->andReturn(['cv' => ['name' => 'Siti Rahma']]);
        $optimizer->shouldReceive('plainText')->once()->andReturn('Siti Rahma');

        $png = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+ip1sAAAAASUVORK5CYII=',
            true
        );

        $response = $this->post(route('resume.store'), [
            'posisi' => 'Staff Administrasi',
            'nama_depan' => 'Siti',
            'nama_belakang' => 'Rahma',
            'email' => 'siti@contoh.id',
            'foto' => UploadedFile::fake()->createWithContent('profil.png', $png),
        ]);

        $resume = Resume::firstOrFail();
        $response->assertRedirect(route('cv.create'));
        $response->assertSessionHas('prefill_resume_photo_id', $resume->id);
        Storage::disk('public')->assertExists($resume->foto);

        $this->get(route('resume.prefill-photo'))->assertOk();

        $this->get(route('cv.create'))
            ->assertOk()
            ->assertSee('Foto dari data pribadi')
            ->assertSee('name="use_prefill_foto" value="1"', false);

        $storeResponse = $this->post(route('cv.store'), [
            'teks_cv_asli' => 'Nama: Siti Rahma, pengalaman administrasi.',
            'target_posisi' => 'Staff Administrasi',
            'level_pengalaman' => 'Fresh Graduate',
            'bahasa_output' => 'Bahasa Indonesia',
            'template' => 'Klasik',
            'sertakan_foto' => '1',
            'use_prefill_foto' => '1',
            'bentuk_foto' => 'Lingkaran',
        ]);

        $cv = Cv::firstOrFail();
        $storeResponse->assertRedirect(route('cv.result', $cv));
        $storeResponse->assertSessionMissing('prefill_resume_photo_id');
        $this->assertNotNull($cv->foto_path);
        $this->assertStringStartsWith('cvs/photos/', $cv->foto_path);
        Storage::disk('local')->assertExists($cv->foto_path);
        $this->get(route('cv.photo', $cv))->assertOk();
    }

    public function test_route_prefill_foto_mengembalikan_404_tanpa_session(): void
    {
        $this->get(route('resume.prefill-photo'))->assertNotFound();
    }
}

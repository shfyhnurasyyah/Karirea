<?php

namespace Tests\Feature;

use App\Models\Cv;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CvCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_submitting_contact_details_does_not_mark_the_cv_as_paid(): void
    {
        $cv = Cv::create([
            'kode_pesanan' => (string) Str::uuid(),
            'teks_cv_asli' => 'Contoh CV',
            'target_posisi' => 'Product Designer',
            'status' => 'selesai',
        ]);

        $response = $this->post(route('cv.checkout.store', $cv), [
            'phone' => '08123456789',
            'email' => 'customer@example.com',
            'contact_consent' => '1',
        ]);

        $response->assertRedirect(route('cv.checkout', $cv));
        $this->assertDatabaseHas('cvs', [
            'kode_pesanan' => $cv->kode_pesanan,
            'email' => 'customer@example.com',
            'no_hp' => '08123456789',
            'status' => 'selesai',
            'paid_at' => null,
        ]);
    }
}

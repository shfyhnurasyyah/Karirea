<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class GeminiClient
{
    /**
     * Kirim permintaan ke Gemini.
     * Bila satu model gagal, lanjut ke model cadangan di .env.
     */
    public function generate(array $parts, ?string $system = null, bool $json = false): string
    {
        if (! config('services.gemini.key')) {
            throw new RuntimeException('GEMINI_API_KEY belum dikonfigurasi.');
        }

        $payload = [
            'contents' => [['role' => 'user', 'parts' => $parts]],
            'generationConfig' => ['temperature' => 0.2],
        ];

        if ($system) {
            $payload['systemInstruction'] = ['parts' => [['text' => $system]]];
        }

        if ($json) {
            $payload['generationConfig']['responseMimeType'] = 'application/json';
        }

        $models = array_values(array_unique(array_filter([
            config('services.gemini.model'),
            ...config('services.gemini.fallbacks', []),
        ])));

        // Beri waktu cukup untuk mencoba semua model
        set_time_limit(180);

        $error = 'tidak ada model yang dikonfigurasi';

        foreach ($models as $model) {
            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

            try {
                $res = Http::withHeaders(['x-goog-api-key' => config('services.gemini.key')])
                    ->timeout(30)
                    ->post($url, $payload);
            } catch (ConnectionException $e) {
                $error = "{$model}: timeout/koneksi gagal";
                Log::warning('Gemini koneksi gagal', ['model' => $model, 'error' => $e->getMessage()]);
                continue;
            }

            if ($res->successful()) {
                $text = $this->extractText($res->json('candidates.0.content.parts', []));

                if ($text !== '') {
                    return $text;
                }
            }

            $error = "{$model}: HTTP {$res->status()}";
            Log::warning('Gemini error', [
                'model'  => $model,
                'status' => $res->status(),
                'body'   => $res->body(),
            ]);

            // 400/401/403: masalah request atau key, ganti model tidak membantu
            if (in_array($res->status(), [400, 401, 403])) {
                break;
            }
        }

        throw new RuntimeException("Layanan AI error ({$error}). Cek log untuk detail.");
    }

    /**
     * OCR untuk gambar atau PDF hasil scan.
     */
    public function ocr(string $binary, string $mime): string
    {
        return $this->generate([
            ['inline_data' => ['mime_type' => $mime, 'data' => base64_encode($binary)]],
            ['text' => 'Salin seluruh teks pada dokumen ini apa adanya. Jangan menambah komentar.'],
        ]);
    }

    /**
     * Gabungkan semua bagian teks jawaban, abaikan bagian "thought" bila ada.
     */
    private function extractText(array $parts): string
    {
        return collect($parts)
            ->reject(fn ($p) => ! empty($p['thought']))
            ->pluck('text')
            ->filter()
            ->implode('');
    }
}

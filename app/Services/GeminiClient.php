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
     * - $schema (opsional): skema ketat untuk responseSchema. Kalau sebuah model menolaknya
     *   (HTTP 400), model yang sama dicoba lagi tanpa skema sebelum pindah atau menyerah.
     * - Bila satu model gagal, lanjut ke model cadangan di .env.
     */
    public function generate(array $parts, ?string $system = null, bool $json = false, ?array $schema = null): string
    {
        if (! config('services.gemini.key')) {
            throw new RuntimeException('GEMINI_API_KEY belum dikonfigurasi.');
        }

        $base = [
            'contents' => [['role' => 'user', 'parts' => $parts]],
            'generationConfig' => ['temperature' => 0.2],
        ];

        if ($system) {
            $base['systemInstruction'] = ['parts' => [['text' => $system]]];
        }

        if ($json || $schema) {
            $base['generationConfig']['responseMimeType'] = 'application/json';
        }

        $models = array_values(array_unique(array_filter([
            config('services.gemini.model'),
            ...config('services.gemini.fallbacks', []),
        ])));

        // Beri waktu cukup untuk mencoba beberapa model
        set_time_limit(240);

        $error = 'tidak ada model yang dikonfigurasi';

        foreach ($models as $model) {
            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

            // Skema ketat dicoba dulu, lalu tanpa skema bila ditolak
            foreach ($schema ? [true, false] : [false] as $withSchema) {
                $payload = $base;

                if ($withSchema) {
                    $payload['generationConfig']['responseSchema'] = $schema;
                }

                try {
                    $res = Http::withHeaders(['x-goog-api-key' => config('services.gemini.key')])
                        ->timeout(60)
                        ->post($url, $payload);
                } catch (ConnectionException $e) {
                    $error = "{$model}: timeout/koneksi gagal";
                    Log::warning('Gemini koneksi gagal', ['model' => $model, 'error' => $e->getMessage()]);

                    continue 2; // model berikutnya
                }

                if ($res->successful()) {
                    $text = $this->extractText($res->json('candidates.0.content.parts', []));

                    if ($text !== '') {
                        return $text;
                    }
                }

                $error = "{$model}: HTTP {$res->status()}" . ($withSchema ? ' (dengan skema)' : '');
                Log::warning('Gemini error', [
                    'model'  => $model,
                    'schema' => $withSchema,
                    'status' => $res->status(),
                    'body'   => $res->body(),
                ]);

                // Skema ditolak: ulangi model yang sama tanpa skema
                if ($res->status() === 400 && $withSchema) {
                    continue;
                }

                // 400/401/403 tanpa skema: masalah request atau key, ganti model tidak membantu
                if (in_array($res->status(), [400, 401, 403])) {
                    break 2;
                }

                break; // 429/5xx/jawaban kosong: model berikutnya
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
     * Validasi finishReason / blockReason lalu gabungkan bagian teks jawaban,
     * abaikan bagian "thought" bila ada.
     */
    private function extractText(array $response): string
    {
        $blockReason = data_get($response, 'promptFeedback.blockReason');
        if (is_string($blockReason) && $blockReason !== '') {
            Log::warning('Gemini prompt blocked', ['block_reason' => $blockReason]);
            throw new RuntimeException("Permintaan diblokir oleh filter keamanan AI ({$blockReason}).");
        }

        $finishReason = data_get($response, 'candidates.0.finishReason');
        if ($finishReason === 'MAX_TOKENS') {
            Log::warning('Gemini response truncated', ['finish_reason' => $finishReason]);
            throw new RuntimeException('Respons AI terpotong karena melebihi batas token (MAX_TOKENS).');
        }

        if (is_string($finishReason) && $finishReason !== '' && $finishReason !== 'STOP') {
            Log::warning('Gemini response blocked or incomplete', ['finish_reason' => $finishReason]);
            throw new RuntimeException("Respons AI tidak selesai atau diblokir ({$finishReason}).");
        }

        $parts = data_get($response, 'candidates.0.content.parts', []);
        $text = collect(is_array($parts) ? $parts : [])
            ->reject(fn ($p) => ! empty($p['thought']))
            ->pluck('text')
            ->filter(fn ($t) => is_string($t) && $t !== '')
            ->implode('');

        if ($text === '') {
            Log::warning('Gemini returned empty text', [
                'finish_reason' => $finishReason,
                'block_reason' => $blockReason,
            ]);
            throw new RuntimeException('Respons AI kosong dan tidak menghasilkan teks.');
        }

        return $text;
    }
}

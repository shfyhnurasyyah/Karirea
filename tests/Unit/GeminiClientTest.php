<?php

namespace Tests\Unit;

use App\Services\GeminiClient;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GeminiClientTest extends TestCase
{
    public function test_generate_extracts_text_from_the_gemini_response_envelope(): void
    {
        config([
            'services.gemini.key' => 'test-key',
            'services.gemini.model' => 'test-model',
            'services.gemini.fallbacks' => [],
        ]);

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'finishReason' => 'STOP',
                    'content' => [
                        'parts' => [['text' => 'Hasil analisis CV']],
                    ],
                ]],
            ]),
        ]);

        $text = app(GeminiClient::class)->generate([['text' => 'Analisis CV']]);

        $this->assertSame('Hasil analisis CV', $text);
    }
}

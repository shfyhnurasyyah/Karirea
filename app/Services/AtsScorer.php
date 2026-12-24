<?php

namespace App\Services;

class AtsScorer
{
    /**
     * Hitung skor ATS (0-100) beserta rinciannya dari struktur CV hasil CvOptimizer.
     */
    public function score(
        array $cv,
        array $roleKeywords = [],
        array $keywordsMatched = [],
        array $keywordsMissing = [],
        bool $hasJobDescription = false,
    ): array {
        $text = mb_strtolower($this->flattenText($cv));

        // 1. Struktur (maks 25)
        $skills = (array) ($cv['skills'] ?? []);
        $hasSkills = ! empty($skills['hard']) || ! empty($skills['soft']) || ! empty($skills['tools']);
        $structureSections = count(array_filter([
            ! empty(trim((string) ($cv['summary'] ?? ''))),
            ! empty($cv['experience']),
            ! empty($cv['education']),
            $hasSkills,
        ]));
        $structureScore = (int) round(($structureSections / 4) * 25);

        // 2. Kata kunci (maks 35)
        if ($hasJobDescription && (count($keywordsMatched) + count($keywordsMissing)) > 0) {
            $matchedCount = count($keywordsMatched);
            $totalKeywords = $matchedCount + count($keywordsMissing);
        } else {
            $totalKeywords = count($roleKeywords);
            $matchedCount = 0;
            foreach ($roleKeywords as $kw) {
                if (is_string($kw) && trim($kw) !== '' && str_contains($text, mb_strtolower(trim($kw)))) {
                    $matchedCount++;
                }
            }
        }
        $keywordScore = $totalKeywords > 0
            ? (int) round(min(1, $matchedCount / $totalKeywords) * 35)
            : 20;

        // 3. Dampak / metrik (maks 20)
        $bullets = [];
        foreach ((array) ($cv['experience'] ?? []) as $exp) {
            foreach ((array) ($exp['bullets'] ?? []) as $bullet) {
                if (is_string($bullet) && trim($bullet) !== '') {
                    $bullets[] = $bullet;
                }
            }
        }
        $quantifiedCount = count(array_filter(
            $bullets,
            fn (string $b) => preg_match('/\d+\s*(%|persen|juta|ribu|rb|jt|m|orang|klien|proyek|hari|minggu|bulan|tahun|x)?\b/iu', $b) === 1
        ));
        $impactScore = count($bullets) > 0
            ? (int) round(min(1, $quantifiedCount / max(1, min(count($bullets), 4))) * 20)
            : 0;

        // 4. Kontak (maks 10)
        $contact = (array) ($cv['contact'] ?? []);
        $contactFilled = count(array_filter([
            ! empty(trim((string) ($cv['name'] ?? ''))),
            ! empty(trim((string) ($contact['email'] ?? ''))),
            ! empty(trim((string) ($contact['phone'] ?? ''))),
            ! empty(trim((string) ($contact['location'] ?? ''))) || ! empty($contact['links']),
        ]));
        $contactScore = (int) round(($contactFilled / 4) * 10);

        // 5. Kelengkapan tambahan (maks 10)
        $bonus = 0;
        if (! empty(trim((string) ($cv['headline'] ?? '')))) {
            $bonus += 4;
        }
        $skillCount = count((array) ($skills['hard'] ?? []))
            + count((array) ($skills['soft'] ?? []))
            + count((array) ($skills['tools'] ?? []));
        if ($skillCount >= 4) {
            $bonus += 3;
        }
        if (! empty($cv['projects']) || ! empty($cv['certifications'])) {
            $bonus += 3;
        }

        $total = min(100, $structureScore + $keywordScore + $impactScore + $contactScore + $bonus);

        return [
            'total' => $total,
            'structure' => ['score' => $structureScore, 'max' => 25, 'filled' => $structureSections, 'of' => 4],
            'keywords' => ['score' => $keywordScore, 'max' => 35, 'matched' => $matchedCount, 'total' => $totalKeywords],
            'impact' => ['score' => $impactScore, 'max' => 20, 'quantified' => $quantifiedCount, 'bullets' => count($bullets)],
            'contact' => ['score' => $contactScore, 'max' => 10, 'filled' => $contactFilled, 'of' => 4],
            'bonus' => ['score' => $bonus, 'max' => 10],
        ];
    }

    private function flattenText(array $data): string
    {
        $parts = [];
        array_walk_recursive($data, function ($value) use (&$parts) {
            if (is_string($value) && trim($value) !== '') {
                $parts[] = $value;
            }
        });

        return implode(' ', $parts);
    }
}

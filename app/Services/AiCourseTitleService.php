<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class AiCourseTitleService
{
    /**
     * @return list<string>
     */
    public function generateCourseTitles(string $category): array
    {
        $key = config('services.groq.key');
        if (! is_string($key) || $key === '') {
            throw new RuntimeException('GROQ_API_KEY is not set.');
        }

        $min = max(10, (int) config('services.groq.titles_min', 10));
        $max = max($min, (int) config('services.groq.titles_max', 20));
        $count = random_int($min, $max);

        $prompt = sprintf(
            'Generate exactly %d distinct educational YouTube-style course titles for the category: "%s". '.
            'Titles should sound like real playlist names. Respond with JSON only in this shape: {"titles":["title1","title2",...]}',
            $count,
            $category
        );

        $baseUrl = (string) config('services.groq.base_url', 'https://api.groq.com/openai/v1');
        $url = $baseUrl.'/chat/completions';

        $response = Http::timeout(120)
            ->withToken($key)
            ->acceptJson()
            ->post($url, [
                'model' => config('services.groq.model', 'llama-3.1-8b-instant'),
                'messages' => [
                    ['role' => 'system', 'content' => 'You output only valid JSON. No markdown.'],
                    ['role' => 'user', 'content' => $prompt],
                ],
                'temperature' => 0.75,
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Groq request failed: '.$response->body());
        }

        $content = (string) data_get($response->json(), 'choices.0.message.content', '');
        $content = $this->stripJsonFence($content);
        $decoded = json_decode($content, true);

        if (! is_array($decoded) || ! isset($decoded['titles']) || ! is_array($decoded['titles'])) {
            throw new RuntimeException('Groq returned invalid JSON for titles.');
        }

        $titles = [];
        foreach ($decoded['titles'] as $t) {
            if (is_string($t) && $t !== '') {
                $titles[] = Str::limit(trim($t), 500, '');
            }
        }

        $titles = array_values(array_unique($titles));

        if ($titles === []) {
            throw new RuntimeException('Groq returned no usable titles.');
        }

        return $titles;
    }

    private function stripJsonFence(string $content): string
    {
        $content = trim($content);
        if (str_starts_with($content, '```')) {
            $content = preg_replace('/^```(?:json)?\s*/i', '', $content) ?? $content;
            $content = preg_replace('/\s*```$/', '', $content) ?? $content;
        }

        return trim($content);
    }
}

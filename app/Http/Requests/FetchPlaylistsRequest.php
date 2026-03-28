<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class FetchPlaylistsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'categories' => ['required', 'string', 'max:20000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v): void {
            $text = $v->getData()['categories'] ?? '';
            if (! is_string($text)) {
                return;
            }

            $lines = preg_split('/\r\n|\r|\n/', $text) ?: [];
            $lines = array_values(array_filter(array_map(static function (mixed $line): string {
                return trim((string) $line);
            }, $lines), fn (string $l): bool => $l !== ''));

            if ($lines === []) {
                $v->errors()->add('categories', __('scraper.validation.categories_required'));

                return;
            }

            $maxCategories = max(1, (int) config('scraper.max_categories', 30));
            if (count($lines) > $maxCategories) {
                $v->errors()->add('categories', __('scraper.validation.too_many_categories', ['max' => $maxCategories]));

                return;
            }

            $maxLen = max(1, (int) config('scraper.max_category_line_length', 120));
            foreach ($lines as $i => $line) {
                if (mb_strlen($line) > $maxLen) {
                    $n = $i + 1;
                    $v->errors()->add('categories', __('scraper.validation.line_too_long', ['line' => $n, 'max' => $maxLen]));

                    return;
                }
            }

            $groq = config('services.groq.key');
            if (! is_string($groq) || trim($groq) === '') {
                $v->errors()->add('categories', __('scraper.validation.groq_missing'));

                return;
            }
            $groq = trim($groq);
            if (! str_starts_with($groq, 'gsk_')) {
                $v->errors()->add('categories', __('scraper.validation.groq_prefix'));

                return;
            }

            $yt = config('services.youtube.key');
            if (! is_string($yt) || trim($yt) === '') {
                $v->errors()->add('categories', __('scraper.validation.youtube_missing'));

                return;
            }
            $yt = trim($yt);
            if (strlen($yt) < 20) {
                $v->errors()->add('categories', __('scraper.validation.youtube_short'));

                return;
            }
        });
    }

    /**
     * @return list<string>
     */
    public function categoryLines(): array
    {
        $text = (string) $this->validated('categories');
        $lines = preg_split('/\r\n|\r|\n/', $text) ?: [];
        $lines = array_map(static function (string $line): string {
            return trim($line);
        }, $lines);
        $lines = array_values(array_filter($lines, fn (string $l): bool => $l !== ''));

        return $lines;
    }
}

<?php

namespace App\Services;

use App\Models\Campaign;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class CampaignAIService
{
    public function generate(Campaign $campaign, string $type): array
    {
        $prompt = $this->buildPrompt($campaign, $type);

        if ($type === 'poster') {
            return $this->generateImage($prompt);
        }

        return $this->generateText($prompt);
    }

    private function buildPrompt(
        Campaign $campaign,
        string $type
    ): string {

        $language = match ($campaign->content_language) {
            'ar' => 'Arabic only',
            'en' => 'English only',
            'both' => 'Arabic and English',
            default => 'English',
        };

        $context = "
            Museum: Children's Museum Jordan
            Campaign title: {$campaign->title}
            Campaign goal: {$campaign->campaign_goal}
            Target audience: {$campaign->target_audience}
            Description: {$campaign->description}
            Content language: {$language}
            Content style: {$campaign->content_style}
            Start date: {$campaign->start_date}
            End date: {$campaign->end_date}
        ";

        $instructions = match ($type) {

            'caption' => "
                Generate a professional social media caption.

                Include:
                - Engaging opening
                - Campaign message
                - Call to action
                - Relevant hashtags

                Make it suitable for families and children.
            ",

            'plan' => "
                Generate a complete marketing campaign plan.

                Include:
                - Campaign objectives
                - Target audience
                - Key messages
                - Marketing channels
                - Content ideas
                - Publishing schedule
                - Success metrics
            ",

            'poster' => "
    Create a beautiful promotional background illustration
    for a children's museum marketing campaign.

    Use the campaign information as visual inspiration.

    Design requirements:
    - Playful educational illustrations
    - Creative and engaging visual storytelling
    - Family-friendly atmosphere
    - Pastel blue, mint green, coral and cream
    - Professional modern illustration
    - Square composition
    - Leave empty space at the top for the campaign title
    - Leave empty space at the bottom for additional information

    Strict requirements:
    - No text
    - No letters
    - No numbers
    - No typography
    - No logos
    - No watermarks
    - No dates

    Generate only the visual artwork.
",

            default => throw new RuntimeException(
                'Invalid generation type.'
            ),
        };

        return "
            You are a professional marketing assistant
            for Children's Museum Jordan.

            Campaign information:
            {$context}

            Task:
            {$instructions}

            Do not invent ticket prices, discounts,
            opening hours or official museum events.

            Follow the requested language and content style.

            If both languages are requested for text content,
            provide a complete Arabic version and a complete
            English version.

            Return only the requested content.
        ";
    }

    // Gemini - Text Generation

    private function generateText(string $prompt): array
    {
        $model = config('services.gemini.model');
        $apiKey = config('services.gemini.api_key');

        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

        $response = Http::withHeaders([
                'x-goog-api-key' => $apiKey,
            ])
            ->acceptJson()
            ->timeout(120)
            ->post($url, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                        ],
                    ],
                ],
            ])
            ->throw()
            ->json();

        $parts = $response['candidates'][0]['content']['parts'] ?? [];

        $text = collect($parts)
            ->reject(fn ($part) => $part['thought'] ?? false)
            ->pluck('text')
            ->filter()
            ->implode("\n");

        if (trim($text) === '') {
            throw new RuntimeException(
                'No text was generated.'
            );
        }

        return [
            'prompt' => $prompt,
            'model' => $model,
            'content' => $text,
        ];
    }

    // Cloudflare FLUX - Image Generation

    private function generateImage(string $prompt): array
    {
        $accountId = config('services.cloudflare.account_id');

        $apiToken = config('services.cloudflare.api_token');

        $model = config('services.cloudflare.image_model');

        $url = "https://api.cloudflare.com/client/v4/accounts/{$accountId}/ai/run/{$model}";

        $response = Http::withToken($apiToken)
            ->acceptJson()
            ->timeout(180)
            ->post($url, [
                'prompt' => $prompt,
                'steps' => 4,
            ])
            ->throw()
            ->json();

        $base64Image = $response['result']['image'] ?? null;

        if (!$base64Image) {
            throw new RuntimeException(
                'No image was generated.'
            );
        }

        $image = base64_decode($base64Image, true);

        if ($image === false || $image === '') {
            throw new RuntimeException(
                'Invalid image data.'
            );
        }

        $mimeType = (new \finfo(FILEINFO_MIME_TYPE))
            ->buffer($image);

        $extension = match ($mimeType) {
            'image/png' => 'png',
            'image/jpeg' => 'jpg',
            'image/webp' => 'webp',
            default => throw new RuntimeException(
                'Unsupported image format.'
            ),
        };

        $path = 'campaigns/' . Str::uuid() . '.' . $extension;

        $saved = Storage::disk('public')->put($path, $image);

        if (!$saved) {
            throw new RuntimeException(
                'Failed to save generated image.'
            );
        }

        return [
            'prompt' => $prompt,
            'model' => $model,
            'content' => $path,
        ];
    }
}
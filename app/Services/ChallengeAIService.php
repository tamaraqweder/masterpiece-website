<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

class ChallengeAIService
{
    public function generate(
        int $age,
        string $language,
        array $previousQuestions = []
    ): array {

        $language = $language === 'ar' ? 'Arabic' : 'English';

        $history = json_encode(
            $previousQuestions,
            JSON_UNESCAPED_UNICODE
        );

        $prompt = "
            You are an educational assistant for Children's Museum Jordan.

            Generate one safe educational multiple-choice question
            suitable for a child aged {$age}.

            Language: {$language}.

            Choose a topic from science, nature, art,
            mathematics or general knowledge.

            Previous questions:
            {$history}

            Generate a completely different question.
            Do not repeat or rephrase previous questions.
            Vary the educational topics.

            Provide four distinct options and exactly one correct answer.

            Return a JSON object with these fields:

            category
            question
            option_one
            option_two
            option_three
            option_four
            correct_answer
            explanation

            correct_answer must be an integer from 1 to 4.

            Provide a simple and encouraging explanation.
            Do not request personal information.
            Do not suggest dangerous activities.
            Do not invent facts about the museum.
        ";

        $model = config('services.gemini.model');

        $apiKey = config('services.gemini.api_key');

        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

        $response = Http::withHeaders([
            'x-goog-api-key' => $apiKey
        ])
        ->acceptJson()
        ->timeout(120)
        ->post($url, [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ],
            'generationConfig' => [
                'responseMimeType' => 'application/json'
            ]
        ])
        ->throw()
        ->json();

        $parts = $response['candidates'][0]['content']['parts'] ?? [];

        $text = collect($parts)
            ->reject(fn($part) => $part['thought'] ?? false)
            ->pluck('text')
            ->filter()
            ->implode("\n");

        $data = json_decode($text, true);

        if (!is_array($data)) {
            throw new RuntimeException('Invalid AI response.');
        }

        $validated = Validator::make($data, [

            'category' => 'required|string|max:255',

            'question' => 'required|string|max:5000',

            'option_one' => 'required|string|max:255',

            'option_two' => 'required|string|max:255',

            'option_three' => 'required|string|max:255',

            'option_four' => 'required|string|max:255',

            'correct_answer' => 'required|integer|between:1,4',

            'explanation' => 'required|string|max:5000',

        ])->validate();

        $options = [
            $validated['option_one'],
            $validated['option_two'],
            $validated['option_three'],
            $validated['option_four'],
        ];

        if (count(array_unique(array_map('trim', $options))) !== 4) {

            throw new RuntimeException('Duplicate answer options.');

        }

        return $validated;
    }
}
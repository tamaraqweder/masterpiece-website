<?php

namespace App\Http\Controllers;

use App\Services\ChatbotAIService;
use Illuminate\Http\Request;
use Throwable;

class ChatbotController extends Controller
{
    public function chat(
        Request $request,
        ChatbotAIService $service
    ) {

        $validated = $request->validate([
            'message' => 'required|string|max:1000',
            'language' => 'required|in:ar,en',
            'history' => 'nullable|array|max:10',
            'history.*.role' => 'required|in:user,assistant',
            'history.*.content' => 'required|string|max:3000',
        ]);

        try {

            $answer = $service->chat(
                $validated['message'],
                $validated['language'],
                $validated['history'] ?? []
            );

            return response()->json([
                'success' => true,
                'answer' => $answer,
            ]);

        } catch (Throwable $e) {

            report($e);

            return response()->json([
                'success' => false,
                'message' => $validated['language'] === 'ar'
                    ? 'حدث خطأ، يرجى المحاولة مرة أخرى.'
                    : 'Something went wrong. Please try again.',
            ], 503);
        }
    }
}
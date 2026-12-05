<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use App\Models\ChildPassport;
use App\Services\ChallengeAIService;
use App\Services\RewardService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ChallengeController extends Controller
{
    private const POINTS_PER_CORRECT_ANSWER = 10;


    // Generate New Challenge

    public function generate(
        Request $request,
        $id,
        ChallengeAIService $aiService
    ) {

        $passport = ChildPassport::where('parent_id', Auth::id())
            ->findOrFail($id);

        $validated = $request->validate([
            'language' => 'required|in:ar,en'
        ]);

        $previousQuestions = $passport->aiChallenges()
            ->latest()
            ->limit(30)
            ->pluck('question')
            ->toArray();

        try {

            $challenge = $aiService->generate(
                $passport->age,
                $validated['language'],
                $previousQuestions
            );

        } catch (\Exception $e) {

            report($e);

            return back()->with(
                'error',
                'Unable to generate a challenge. Please try again.'
            );
        }

        $created = DB::transaction(function () use ($id, $challenge) {

            $passport = ChildPassport::where('parent_id', Auth::id())
                ->lockForUpdate()
                ->findOrFail($id);

            $newQuestion = $this->normalizeQuestion(
                $challenge['question']
            );

            $exists = $passport->aiChallenges()
                ->pluck('question')
                ->contains(function ($question) use ($newQuestion) {

                    return $this->normalizeQuestion($question)
                        === $newQuestion;

                });

            if ($exists) {
                return false;
            }

            $passport->aiChallenges()->create($challenge);

            return true;
        });

        if (!$created) {

            return back()->with(
                'error',
                'Repeated question. Please generate another challenge.'
            );
        }

        return redirect()
            ->route('visitor.passports.show', $id)
            ->with('success', 'New challenge generated successfully.');
    }


    // Normalize Question

    private function normalizeQuestion(string $question): string
    {
        $question = mb_strtolower($question);

        return preg_replace('/[\p{P}\s]+/u', '', $question);
    }


    // Submit Answer

    public function answer(
        Request $request,
        $id,
        $challengeId,
        RewardService $rewardService
    ) {

        $validated = $request->validate([
            'child_answer' => 'required|integer|between:1,4'
        ]);

        $message = DB::transaction(function () use (
            $id,
            $challengeId,
            $validated,
            $rewardService
        ) {

            $passport = ChildPassport::where('parent_id', Auth::id())
                ->lockForUpdate()
                ->findOrFail($id);

            $challenge = $passport->aiChallenges()
                ->lockForUpdate()
                ->findOrFail($challengeId);

            if ($challenge->child_answer !== null) {

                return 'This challenge has already been answered.';
            }

            $isCorrect = (int) $validated['child_answer']
                === (int) $challenge->correct_answer;

            $points = $isCorrect
                ? self::POINTS_PER_CORRECT_ANSWER
                : 0;

            $challenge->update([

                'child_answer' => $validated['child_answer'],

                'is_correct' => $isCorrect,

                'earned_points' => $points,

            ]);

            $passport->increment('total_points', $points);

            $rewardService->checkRewards($passport);

            if ($isCorrect) {

                return "Correct answer! You earned {$points} points.";
            }

            return 'Good try! Keep learning and exploring.';
        });

        return redirect()
            ->route('visitor.passports.show', $id)
            ->with('success', $message);
    }
}
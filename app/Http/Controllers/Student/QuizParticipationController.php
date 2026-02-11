<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentAttempt;
use App\Models\AssignmentAttemptAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuizParticipationController extends Controller
{
    public function show(Assignment $assignment)
    {
        abort_unless($assignment->type === 'quiz', 404);
        abort_unless($assignment->is_published, 404);

        $assignment->load('questions');

        $user = auth()->user();
        abort_unless($user, 403);

        $attemptCount = AssignmentAttempt::where('assignment_id', $assignment->id)
            ->where('user_id', $user->id)
            ->count();

        $latestAttempt = AssignmentAttempt::where('assignment_id', $assignment->id)
            ->where('user_id', $user->id)
            ->latest('id')
            ->first();

        return view('student.quiz.show', compact('assignment', 'attemptCount', 'latestAttempt'));
    }

    public function start(Request $request, Assignment $assignment)
    {
        abort_unless($assignment->type === 'quiz', 404);
        abort_unless($assignment->is_published, 404);

        $user = $request->user();
        abort_unless($user, 403);

        // due + late rules
        if ($assignment->due_at && now()->greaterThan($assignment->due_at) && !$assignment->allow_late) {
            return back()->with('error', 'This quiz is closed (past due).');
        }

        // attempt limit (nullable means unlimited)
        $attemptLimit = $assignment->attempt_limit;
        if (!is_null($attemptLimit)) {
            $attemptCount = AssignmentAttempt::where('assignment_id', $assignment->id)
                ->where('user_id', $user->id)
                ->count();

            if ($attemptCount >= $attemptLimit) {
                return back()->with('error', 'You have reached the attempt limit for this quiz.');
            }
        }

        // if resubmit not allowed, block if already submitted once
        if (!$assignment->allow_resubmit) {
            $submittedAlready = AssignmentAttempt::where('assignment_id', $assignment->id)
                ->where('user_id', $user->id)
                ->whereNotNull('submitted_at')
                ->exists();

            if ($submittedAlready) {
                return back()->with('error', 'Resubmission is not allowed for this quiz.');
            }
        }

        AssignmentAttempt::create([
            'assignment_id' => $assignment->id,
            'user_id' => $user->id,
            'started_at' => now(),
        ]);

        return redirect()
            ->route('student.quiz.show', $assignment)
            ->with('success', 'Quiz started.');
    }

    public function submit(Request $request, Assignment $assignment)
    {
        abort_unless($assignment->type === 'quiz', 404);
        abort_unless($assignment->is_published, 404);

        $user = $request->user();
        abort_unless($user, 403);

        $attempt = AssignmentAttempt::where('assignment_id', $assignment->id)
            ->where('user_id', $user->id)
            ->latest('id')
            ->first();

        if (!$attempt || $attempt->isSubmitted()) {
            return back()->with('error', 'No active attempt found.');
        }

        // due + late rules
        $isLate = false;
        if ($assignment->due_at && now()->greaterThan($assignment->due_at)) {
            if (!$assignment->allow_late) {
                return back()->with('error', 'This quiz is closed (past due).');
            }
            $isLate = true;
        }

        $assignment->load('questions');

        // time limit (optional)
        if ($assignment->time_limit_minutes && $attempt->started_at) {
            $deadline = $attempt->started_at->copy()->addMinutes((int) $assignment->time_limit_minutes);
            if (now()->greaterThan($deadline)) {
                // You can block or allow; here we allow submission (production-friendly)
            }
        }

        // validate payload: answers[qid] => string
        $rules = [
            'answers' => ['nullable', 'array'],
        ];
        foreach ($assignment->questions as $q) {
            $rules["answers.{$q->id}"] = ['nullable', 'string'];
        }

        $data = $request->validate($rules);
        $answers = $data['answers'] ?? [];

        DB::transaction(function () use ($assignment, $attempt, $answers, $isLate) {
            $total = 0;
            $max = 0;

            foreach ($assignment->questions as $q) {
                $max += (int) $q->points;

                $raw = $answers[$q->id] ?? null;

                $earned = 0;
                $correct = null;

                // Auto-grade if enabled
                if ($assignment->auto_grade) {
                    if ($q->type === 'mcq') {
                        // correct_answer should store the option key/index as string
                        $correctKey = (string) ($q->correct_answer ?? '');
                        $pickedKey  = (string) $raw;
                        $correct = ($pickedKey !== '' && $pickedKey === $correctKey);

                        $earned = $correct ? (int) $q->points : 0;
                    } elseif ($q->type === 'tf') {
                        // normalize common forms
                        $correctVal = strtolower((string) ($q->correct_answer ?? ''));
                        $pickedVal  = strtolower((string) ($raw ?? ''));

                        $map = function (string $v): string {
                            if (in_array($v, ['1', 'true', 'yes'], true)) {
                                return 'true';
                            }
                            if (in_array($v, ['0', 'false', 'no'], true)) {
                                return 'false';
                            }
                            return $v;
                        };

                        $correct = ($map($pickedVal) !== '' && $map($pickedVal) === $map($correctVal));
                        $earned = $correct ? (int) $q->points : 0;
                    } else {
                        // short answers are usually manual grading
                        $correct = null;
                        $earned = 0;
                    }
                }

                $total += $earned;

                AssignmentAttemptAnswer::updateOrCreate(
                    [
                        'assignment_attempt_id' => $attempt->id,
                        'assignment_question_id' => $q->id,
                    ],
                    [
                        'answer' => ($q->type === 'mcq') ? null : $raw,
                        'option_key' => ($q->type === 'mcq') ? $raw : null,
                        'is_correct' => $correct,
                        'earned_points' => $earned,
                    ]
                );
            }

            $attempt->update([
                'is_late' => $isLate,
                'score' => $total,
                'max_score' => $max,
                'submitted_at' => now(),
            ]);
        });

        return redirect()
            ->route('student.quiz.result', $attempt)
            ->with('success', 'Quiz submitted.');
    }

    public function result(AssignmentAttempt $attempt)
    {
        abort_unless($attempt->user_id === auth()->id(), 403);

        $attempt->load(['assignment.questions', 'answers']);

        return view('student.quiz.result', compact('attempt'));
    }
}

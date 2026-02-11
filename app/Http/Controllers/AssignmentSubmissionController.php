<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentAttempt;
use App\Models\AssignmentSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AssignmentSubmissionController extends Controller
{
    public function submit(Request $request, Assignment $assignment)
    {
        abort_unless($assignment->is_published, 404);

        if ($assignment->due_at && now()->gt($assignment->due_at) && !$assignment->allow_late) {
            return back()->withErrors(['due' => 'Submission closed (deadline passed).']);
        }

        // Prevent resubmit if already submitted and resubmit not allowed
        $existing = AssignmentAttempt::where('assignment_id', $assignment->id)
            ->where('student_id', Auth::id())
            ->first();

        if ($existing && $existing->submitted_at && !$assignment->allow_resubmit) {
            return back()->withErrors(['resubmit' => 'Resubmission is not allowed.']);
        }

        // ✅ QUIZ SUBMISSION -> save into assignment_attempts
        if ($assignment->type === 'quiz') {
            $assignment->load('questions');

            // Validate answers exist as array
            $rules = ['answers' => ['nullable', 'array']];
            foreach ($assignment->questions as $q) {
                $rules["answers.{$q->id}"] = ['nullable', 'string', 'max:2000'];
            }
            $validated = $request->validate($rules);

            $answers = $validated['answers'] ?? [];

            // Normalize keys to string
            $answers = collect($answers)->mapWithKeys(fn($v, $k) => [(string)$k => $v])->all();

            $score = null;
            $gradedAt = null;

            if ($assignment->auto_grade) {
                $score = 0;
                foreach ($assignment->questions as $q) {
                    $given = (string)($answers[(string)$q->id] ?? '');
                    $correct = (string)($q->correct_answer ?? '');

                    $isCorrect = $correct !== ''
                        && trim(mb_strtolower($given)) === trim(mb_strtolower($correct));

                    if ($isCorrect) {
                        $score += (int)($q->points ?? 1);
                    }
                }
                $gradedAt = now();
            }

            AssignmentAttempt::updateOrCreate(
                ['assignment_id' => $assignment->id, 'student_id' => Auth::id()],
                [
                    'answers' => $answers,        // ✅ stored
                    'submitted_at' => now(),      // ✅ submitted
                    'score' => $score,
                    'graded_at' => $gradedAt,
                ]
            );

            return back()->with('success', 'Quiz submitted.');
        }

        // AUDIO (optional: also save in attempts if you store audio attempts here)
        return back()->withErrors(['type' => 'Audio submission not configured for attempts yet.']);
    }


    public function grade(Request $request, Assignment $assignment, AssignmentSubmission $submission)
    {
        abort_unless($submission->assignment_id === $assignment->id, 404);

        $data = $request->validate([
            'score' => ['nullable', 'integer', 'min:0', 'max:' . (int) $assignment->max_score],
            'feedback' => ['nullable', 'string'],
        ]);

        if (array_key_exists('score', $data)) {
            $submission->score = $data['score'];
        }

        if (array_key_exists('feedback', $data)) {
            $submission->feedback = $data['feedback'];
        }

        $submission->graded_at = now();
        $submission->save();

        return back()->with('success', 'Submission graded.');
    }
}

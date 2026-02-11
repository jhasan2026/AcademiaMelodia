<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\LessonMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AssignmentController extends Controller
{
    public function create(LessonMaterial $lesson)
    {
        // Optional convenience: pass course too
        $course = $lesson->course ?? null;

        return view('assignments.create', [
            'lesson' => $lesson,
            'course' => $course,
        ]);
    }

    public function store(Request $request, LessonMaterial $lesson)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'in:quiz,audio'],

            'due_at' => ['nullable', 'date'],
            'max_score' => ['required', 'integer', 'min:1', 'max:1000'],
            'allow_late' => ['nullable'],
            'allow_resubmit' => ['nullable'],

            // quiz
            'auto_grade' => ['nullable'],
            'time_limit_minutes' => ['nullable', 'integer', 'min:1', 'max:300'],
            'attempt_limit' => ['nullable', 'integer', 'min:1', 'max:20'],
            'questions' => ['nullable', 'array'],
            'questions.*.id' => ['nullable', 'integer'],
            'questions.*.prompt' => ['required_with:questions', 'string', 'max:2000'],
            'questions.*.type' => ['required_with:questions', 'in:mcq,tf,short'],
            'questions.*.points' => ['required_with:questions', 'integer', 'min:1', 'max:100'],
            // Note: your AssignmentQuestion table uses `options` (json), not `options_text`
            'questions.*.options_text' => ['nullable', 'string'],
            'questions.*.correct_answer' => ['nullable', 'string', 'max:2000'],

            // audio
            'max_file_mb' => ['nullable', 'integer', 'min:1', 'max:500'],
            'allowed_mimes' => ['nullable', 'array'],
            'allowed_mimes.*' => ['string'],
        ]);

        return DB::transaction(function () use ($data, $lesson) {
            $assignment = Assignment::create([
                'lesson_id' => $lesson->id,
                'created_by' => Auth::id(),

                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'type' => $data['type'],

                'due_at' => $data['due_at'] ?? null,
                'max_score' => (int) ($data['max_score'] ?? 100),

                'allow_late' => (bool) ($data['allow_late'] ?? false),
                'allow_resubmit' => (bool) ($data['allow_resubmit'] ?? false),

                'is_published' => false,

                // quiz
                'auto_grade' => (bool) ($data['auto_grade'] ?? true),
                'time_limit_minutes' => $data['time_limit_minutes'] ?? null,
                'attempt_limit' => $data['attempt_limit'] ?? null,

                // audio
                'max_file_mb' => (int) ($data['max_file_mb'] ?? 30),
                'allowed_mimes' => $data['allowed_mimes'] ?? null,
            ]);

            if ($assignment->type === 'quiz') {
                $questions = $data['questions'] ?? [];

                $rows = [];
                foreach ($questions as $q) {
                    $options = null;

                    // If options are provided as textarea lines, convert to JSON array
                    if (!empty($q['options_text'])) {
                        $lines = preg_split("/\r\n|\n|\r/", trim((string) $q['options_text']));
                        $lines = array_values(array_filter(array_map('trim', $lines), fn ($v) => $v !== ''));
                        $options = count($lines) ? $lines : null;
                    }

                    $rows[] = [
                        'prompt' => $q['prompt'],
                        'type' => $q['type'],
                        'points' => (int) ($q['points'] ?? 1),
                        'options' => $options, // matches migration: json('options')
                        'correct_answer' => $q['correct_answer'] ?? null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                if (count($rows)) {
                    $assignment->questions()->createMany($rows);
                }
            }

            return redirect()
                ->route('assignments.show', $assignment)
                ->with('success', 'Assignment created successfully!');
        });
    }

    public function edit(Assignment $assignment)
    {
        // Ensure questions are loaded
        $assignment->load('questions', 'lesson.course');

        // Convert options(array) -> options_text(string) for textarea
        $assignment->questions->transform(function ($q) {
            $q->options_text = is_array($q->options) ? implode("\n", $q->options) : '';
            return $q;
        });

        return view('assignments.edit', compact('assignment'));
    }

    public function update(Request $request, Assignment $assignment)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:quiz,audio'],
            'description' => ['nullable', 'string'],
            'due_at' => ['nullable', 'date'],
            'max_score' => ['required', 'integer', 'min:1'],

            'allow_late' => ['sometimes', 'boolean'],
            'allow_resubmit' => ['sometimes', 'boolean'],

            'time_limit_minutes' => ['nullable', 'integer', 'min:1'],
            'attempt_limit' => ['nullable', 'integer', 'min:1'],
            'auto_grade' => ['sometimes', 'boolean'],

            'max_file_mb' => ['nullable', 'integer', 'min:1', 'max:500'],
            'allowed_mimes' => ['nullable', 'array'],
            'allowed_mimes.*' => ['string'],

            // Questions
            'questions' => ['nullable', 'array'],
            'questions.*.id' => ['nullable', 'integer'],
            'questions.*.prompt' => ['required_with:questions', 'string'],
            'questions.*.type' => ['required_with:questions', 'in:mcq,tf,short'],
            'questions.*.options_text' => ['nullable', 'string'], // textarea input
            'questions.*.correct_answer' => ['nullable', 'string'],
            'questions.*.points' => ['required_with:questions', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($assignment, $data) {

            // ✅ Assignment update payload
            $payload = [
                'title' => $data['title'],
                'type' => $data['type'],
                'description' => $data['description'] ?? null,
                'due_at' => $data['due_at'] ?? null,
                'max_score' => $data['max_score'],

                // checkboxes: unchecked => not sent => false
                'allow_late' => (bool) ($data['allow_late'] ?? false),
                'allow_resubmit' => (bool) ($data['allow_resubmit'] ?? false),
                'auto_grade' => (bool) ($data['auto_grade'] ?? false),

                'time_limit_minutes' => $data['time_limit_minutes'] ?? null,
                'attempt_limit' => $data['attempt_limit'] ?? null,

                'max_file_mb' => $data['max_file_mb'] ?? null,
                'allowed_mimes' => $data['allowed_mimes'] ?? null,
            ];

            $assignment->update($payload);

            // ✅ Questions sync only for quiz
            if ($assignment->type === 'quiz') {
                $incoming = $data['questions'] ?? [];

                // IDs to keep (existing)
                $keepIds = collect($incoming)->pluck('id')->filter()->values()->all();

                // delete removed questions
                $assignment->questions()
                    ->when(count($keepIds) > 0, fn ($q) => $q->whereNotIn('id', $keepIds))
                    ->when(count($keepIds) === 0, fn ($q) => $q)
                    ->delete();

                foreach ($incoming as $q) {
                    // ✅ Convert textarea to JSON options array (ONLY for mcq)
                    $options = null;
                    if (($q['type'] ?? '') === 'mcq') {
                        $lines = preg_split("/\r\n|\n|\r/", (string)($q['options_text'] ?? ''));
                        $options = collect($lines)
                            ->map(fn ($s) => trim($s))
                            ->filter() // remove empty
                            ->values()
                            ->all();
                    }

                    $row = [
                        'prompt' => $q['prompt'] ?? '',
                        'type' => $q['type'] ?? 'mcq',
                        'points' => (int) ($q['points'] ?? 1),
                        'correct_answer' => $q['correct_answer'] ?? null,
                        'options' => $options, // ✅ THIS IS THE FIX
                    ];

                    if (!empty($q['id'])) {
                        // update only if belongs to assignment
                        $assignment->questions()->whereKey($q['id'])->update($row);
                    } else {
                        $assignment->questions()->create($row);
                    }
                }
            } else {
                // Optional: if switching to audio, remove questions
                $assignment->questions()->delete();
            }
        });

        return back()->with('success', 'Assignment updated.');
    }

    public function publish(Assignment $assignment)
    {
        $assignment->update(['is_published' => true]);

        return back()->with('success', 'Assignment published.');
    }

    public function unpublish(Assignment $assignment)
    {
        $assignment->update(['is_published' => false]);
        return back()->with('success', 'Assignment moved to draft.');
    }


    public function show(Assignment $assignment)
    {
        // abort_unless($assignment->is_published, 404);

        $assignment->load('questions');

        // student_id in submissions refers to users.id (student user)
        $submission = $assignment->submissions()
            ->where('student_id', Auth::id())
            ->first();

        $course = $assignment->course();

        return view('assignments.show', compact('assignment', 'submission','course'));
    }

    public function submissions(Assignment $assignment)
    {
        $assignment->load([
            'attempts.user.student', // ✅ because your blade uses $s->user->student
            'questions',             // ✅ to get prompt/type/options/correct_answer
        ]);

        return view('assignments.submissions', compact('assignment'));
    }



}

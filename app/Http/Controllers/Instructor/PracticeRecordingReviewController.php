<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\PracticeRecording;
use Illuminate\Http\Request;

class PracticeRecordingReviewController extends Controller
{
    public function index(Course $course)
    {
        $items = PracticeRecording::query()
            ->where('course_id', $course->id)
            ->with(['student', 'lesson'])
            ->latest()
            ->paginate(20);

        return view('instructor.practice_recordings.index', compact('course', 'items'));
    }

    public function rate(Request $request, Course $course, PracticeRecording $recording)
    {
        abort_unless($recording->course_id === $course->id, 404);

        $data = $request->validate([
            'rating' => ['nullable', 'integer', 'min:1', 'max:10'],
            'feedback' => ['nullable', 'string'],
        ]);

        $recording->rating = $data['rating'] ?? null;
        $recording->feedback = $data['feedback'] ?? null;
        $recording->rated_by = auth()->id();
        $recording->rated_at = now();
        $recording->save();

        return back()->with('success', 'Recording rated.');
    }
}

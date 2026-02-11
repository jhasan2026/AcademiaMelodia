<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\LessonMaterial;
use App\Models\PracticeRecording;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PracticeRecordingController extends Controller
{
    public function index(Course $course)
    {
        $userId = auth()->id();
        abort_unless($userId, 403);
        $studentId = auth()->user()->student->id;


        $items = PracticeRecording::query()
            ->where('course_id', $course->id)
            ->where('student_id', $studentId)
            ->latest()
            ->paginate(12);

        $lessons = LessonMaterial::query()
            ->where('course_id', $course->id)
            ->latest()
            ->get();

        return view('student.practice_recordings.index', compact('course', 'items', 'lessons'));
    }

    public function store(Request $request, Course $course)
    {
        // Early file checks (helps detect server/php upload problems)
        if (!$request->hasFile('audio')) {
            return back()->withErrors([
                'audio' => 'No file received (可能 server/PHP upload limit, or form request too large).'
            ]);
        }

        $file = $request->file('audio');

        if (!$file->isValid()) {
            return back()->withErrors([
                'audio' => 'Upload failed. PHP error code: ' . $file->getError()
            ]);
        }

        // Validation (prefer mimes over mimetypes for mobile compatibility)
        $data = $request->validate([
            'lesson_id' => ['nullable', 'integer'],
            'title'     => ['nullable', 'string', 'max:255'],
            'notes'     => ['nullable', 'string', 'max:2000'],
            'audio'     => [
                'required',
                'file',
                'max:51200', // 50MB in KB
                'mimes:mp3,wav,m4a,mp4,aac,3gp',
            ],
        ]);

        try {
            $path = $file->store(
                "practice_recordings/{$course->id}/" . auth()->id(),
                'public'
            );

            PracticeRecording::create([
                'course_id'            => $course->id,
                'student_id'           => auth()->id(),
                'lesson_id'            => $data['lesson_id'] ?? null,
                'title'                => $data['title'] ?? null,
                'notes'                => $data['notes'] ?? null,
                'audio_path'           => $path,
                'audio_original_name'  => $file->getClientOriginalName(),
                'audio_size_bytes'     => $file->getSize(),
                'audio_mime'           => $file->getMimeType(),
                'submitted_at'         => now(),
            ]);

            return back()->with('success', 'Recording uploaded successfully!');
        } catch (\Throwable $e) {
            report($e);

            // Helpful in dev:
            if (app()->environment('local')) {
                return back()->withErrors(['audio' => $e->getMessage()]);
            }

            return back()->withErrors([
                'audio' => 'The audio failed to upload. Check storage/logs/laravel.log'
            ]);
        }
    }


    public function destroy(Course $course, PracticeRecording $recording)
    {
        $userId = auth()->id();
        abort_unless($recording->course_id === $course->id, 404);
        abort_unless($recording->student_id === $userId, 403);

        if ($recording->audio_path && Storage::disk('public')->exists($recording->audio_path)) {
            Storage::disk('public')->delete($recording->audio_path);
        }

        $recording->delete();

        return back()->with('success', 'Recording deleted.');
    }

    public function student_report(Request $request, Course $course)
    {
        $student = $request->user();

        $items = PracticeRecording::query()
            ->where('course_id', $course->id)
            ->where('student_id', $student->id)
            ->with([
                'lesson:id,title',
                'student:id,name,email',
            ])
            ->orderByDesc('submitted_at')
            ->paginate(10)
            ->withQueryString();

        return view('student.practice_recordings.student_report', [
            'course' => $course,
            'items'  => $items,
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\LessonMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LessonMaterialController extends Controller
{
    public function index(Course $course)
    {
        $materials = LessonMaterial::query()
            ->where('course_id', $course->id)
            ->with([
                'course',
                'assignments' => function ($q) {
                    $q->latest();
                }
            ])
            ->latest()
            ->paginate(12);

        return view('lesson_materials.index', compact('course', 'materials'));
    }


    public function create(Course $course)
    {
        $courses = Course::query()->orderBy('name')->get();
        return view('lesson_materials.create', compact('course', 'courses'));
    }

    public function store(Request $request, Course $course)
    {
        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],

            // Accept docs/audio/video
            'file' => [
                'required',
                'file',
                'max:51200', // 50MB
                'mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation,application/zip,application/x-zip-compressed,audio/mpeg,audio/wav,audio/mp4,audio/x-m4a,audio/m4a,video/mp4,video/quicktime'
            ],
        ]);

        abort_unless((int) $validated['course_id'] === (int) $course->id, 403);

        $file = $request->file('file');
        $path = $file->store('lesson_materials', 'public');

        $mime = $file->getMimeType();
        $category = 'document';
        if (is_string($mime) && str_starts_with($mime, 'audio/')) $category = 'audio';
        if (is_string($mime) && str_starts_with($mime, 'video/')) $category = 'video';

        LessonMaterial::create([
            'course_id' => $validated['course_id'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'file_path' => $path,

            'original_name' => $file->getClientOriginalName(),
            'size_bytes' => $file->getSize(),
            'mime' => $mime,
            'category' => $category,
        ]);

        return redirect()
            ->route('lesson_materials.index', $course)
            ->with('success', 'Material uploaded successfully.');
    }

    public function edit(Course $course, LessonMaterial $lessonMaterial)
    {
        $this->ensureCourseMaterial($course, $lessonMaterial);
        $courses = Course::query()->orderBy('name')->get();

        return view('lesson_materials.edit', compact('course', 'lessonMaterial', 'courses'));
    }

    public function update(Request $request, Course $course, LessonMaterial $lessonMaterial)
    {
        $this->ensureCourseMaterial($course, $lessonMaterial);

        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'file' => [
                'nullable',
                'file',
                'max:51200',
                'mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation,application/zip,application/x-zip-compressed,audio/mpeg,audio/wav,audio/mp4,audio/x-m4a,audio/m4a,video/mp4,video/quicktime'
            ],
        ]);

        abort_unless((int) $validated['course_id'] === (int) $course->id, 403);

        $lessonMaterial->fill([
            'course_id' => $validated['course_id'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
        ]);

        if ($request->hasFile('file')) {
            if ($lessonMaterial->file_path && Storage::disk('public')->exists($lessonMaterial->file_path)) {
                Storage::disk('public')->delete($lessonMaterial->file_path);
            }

            $file = $request->file('file');
            $lessonMaterial->file_path = $file->store('lesson_materials', 'public');
            $lessonMaterial->original_name = $file->getClientOriginalName();
            $lessonMaterial->size_bytes = $file->getSize();
            $lessonMaterial->mime = $file->getMimeType();

            $mime = $lessonMaterial->mime;
            $category = 'document';
            if (is_string($mime) && str_starts_with($mime, 'audio/')) $category = 'audio';
            if (is_string($mime) && str_starts_with($mime, 'video/')) $category = 'video';
            $lessonMaterial->category = $category;
        }

        $lessonMaterial->save();

        return redirect()
            ->route('lesson_materials.index', $course)
            ->with('success', 'Material updated successfully.');
    }

    public function destroy(Course $course, LessonMaterial $lessonMaterial)
    {
        $this->ensureCourseMaterial($course, $lessonMaterial);

        if ($lessonMaterial->file_path && Storage::disk('public')->exists($lessonMaterial->file_path)) {
            Storage::disk('public')->delete($lessonMaterial->file_path);
        }

        $lessonMaterial->delete();

        return redirect()
            ->route('lesson_materials.index', $course)
            ->with('success', 'Material deleted successfully.');
    }

    private function ensureCourseMaterial(Course $course, LessonMaterial $lessonMaterial): void
    {
        abort_unless((int) $lessonMaterial->course_id === (int) $course->id, 404);
    }
}

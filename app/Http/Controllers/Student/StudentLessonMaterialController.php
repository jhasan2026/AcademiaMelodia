<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\LessonMaterial;

class StudentLessonMaterialController extends Controller
{
    public function index(Course $course)
    {
        $userId = auth()->id();
        abort_unless($userId, 403);

        $materials = LessonMaterial::query()
            ->where('course_id', $course->id)
            ->with([
                'course',
                'assignments' => function ($q) use ($userId) {
                    $q->where('is_published', 1)
                        ->orderByDesc('created_at')
                        ->with([
                            'submissions' => function ($sq) use ($userId) {
                                $sq->where('student_id', $userId)
                                    ->orderByDesc('created_at')
                                    ->limit(1); // only the student's latest submission
                            }
                        ]);
                },
            ])
            ->withCount([
                'assignments as published_assignments_count' => function ($q) {
                    $q->where('is_published', 1);
                }
            ])
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('student.lesson_materials.index', compact('course', 'materials'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\ClassSchedule;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClassScheduleController extends Controller
{
    public function index(Course $course)
    {
        $items = ClassSchedule::query()
            ->where('course_id', $course->id)
            ->orderBy('starts_at')
            ->paginate(20);

        return view('schedules.index', compact('course', 'items'));
    }

    public function create(Course $course)
    {
        return view('schedules.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'provider' => ['nullable', 'string', 'max:50'],
            'meeting_url' => ['nullable', 'url', 'max:2000'],
            'meeting_id' => ['nullable', 'string', 'max:100'],
            'passcode' => ['nullable', 'string', 'max:100'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'notes' => ['nullable', 'string'],
        ]);

        ClassSchedule::create([
            'course_id' => $course->id,
            'created_by' => Auth::id(),
            ...$data,
        ]);

        return redirect()
            ->route('courses.schedules.index', $course)
            ->with('success', 'Schedule created.');
    }

    public function edit(Course $course, ClassSchedule $schedule)
    {
        abort_unless($schedule->course_id === $course->id, 404);
        return view('schedules.edit', compact('course', 'schedule'));
    }

    public function update(Request $request, Course $course, ClassSchedule $schedule)
    {
        abort_unless($schedule->course_id === $course->id, 404);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'provider' => ['nullable', 'string', 'max:50'],
            'meeting_url' => ['nullable', 'url', 'max:2000'],
            'meeting_id' => ['nullable', 'string', 'max:100'],
            'passcode' => ['nullable', 'string', 'max:100'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'notes' => ['nullable', 'string'],
        ]);

        $schedule->update($data);

        return back()->with('success', 'Schedule updated.');
    }

    public function destroy(Course $course, ClassSchedule $schedule)
    {
        abort_unless($schedule->course_id === $course->id, 404);
        $schedule->delete();

        return redirect()
            ->route('courses.schedules.index', $course)
            ->with('success', 'Schedule deleted.');
    }
}

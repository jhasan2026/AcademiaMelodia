<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::latest()->paginate(5);

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function show(Course $course)
    {
        $user = Auth::user();

        return view('courses.show', compact('course', 'user'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'duration_week' => ['required', 'integer', 'min:1', 'max:520'],
            'description' => ['nullable', 'string'],
            'instrument_name' => ['required', 'string', 'max:255'],
            'course_level' => ['required', 'string', 'max:50'],
            'payment' => ['required', 'integer', 'min:0'],
            'room_number' => ['nullable', 'integer', 'min:0'],
            'instrument_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],

            // optional fields added in migration
            'calendar_color' => ['nullable', 'string', 'max:20'],
            'timezone' => ['nullable', 'string', 'max:100'],
            'meeting_link' => ['nullable', 'string', 'max:500'],
        ]);

        $validated['user_id'] = Auth::id();

        if ($request->hasFile('instrument_image')) {
            $validated['instrument_image'] = $request->file('instrument_image')->store('courses', 'public');
        }

        Course::create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created successfully!');
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'duration_week' => ['required', 'integer', 'min:1', 'max:520'],
            'description' => ['nullable', 'string'],
            'instrument_name' => ['required', 'string', 'max:255'],
            'course_level' => ['required', 'string', 'max:50'],
            'payment' => ['required', 'integer', 'min:0'],
            'room_number' => ['nullable', 'integer', 'min:0'],
            'instrument_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],

            'calendar_color' => ['nullable', 'string', 'max:20'],
            'timezone' => ['nullable', 'string', 'max:100'],
            'meeting_link' => ['nullable', 'string', 'max:500'],
        ]);

        if ($request->hasFile('instrument_image')) {
            // Delete old image if exists
            if ($course->instrument_image) {
                Storage::disk('public')->delete($course->instrument_image);
            }

            $validated['instrument_image'] = $request->file('instrument_image')->store('courses', 'public');
        }

        $course->update($validated);

        return redirect()
            ->route('courses.show', $course->id)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        // Delete image file if exists
        if ($course->instrument_image) {
            Storage::disk('public')->delete($course->instrument_image);
        }

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseTopicController extends Controller
{
    public function create(Course $course)
    {
        return view('topic.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        $validated = $request->validate([
            'topic' => ['required', 'string', 'max:255'], // input name must be "topic"
        ]);

        // Course model relation is course_topics() (hasMany)
        $course->course_topics()->create($validated);

        return redirect()
            ->route('topics.create', ['course' => $course->id])
            ->with('success', 'Topic created successfully!');
    }
}

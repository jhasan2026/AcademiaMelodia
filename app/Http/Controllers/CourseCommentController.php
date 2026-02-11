<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseCommentController extends Controller
{
    /**
     * Store a new comment for a course.
     */
    public function store(Request $request, Course $course)
    {
        $validated = $request->validate([
            'comment' => ['required', 'string', 'max:1000'],
            'rating'  => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        Comment::create([
            'course_id' => $course->id,
            'user_id'   => Auth::id(),
            'comment'   => $validated['comment'],
            'rating'    => $validated['rating'],
        ]);

        return redirect()
            ->route('course-enroll.show', $course->id)
            ->with('success', 'Comment added successfully.');
    }

    /**
     * Show edit view for a comment.
     */
    public function edit(Comment $comment)
    {
        if (Auth::id() !== $comment->user_id) {
            abort(403);
        }

        // Keep your view name, just pass the correct data
        return view('courses.show', compact('comment'));
    }

    /**
     * Update an existing comment.
     */
    public function update(Request $request, Comment $comment)
    {
        if (Auth::id() !== $comment->user_id) {
            abort(403);
        }

        $validated = $request->validate([
            'comment' => ['required', 'string', 'max:2000'],
            'rating'  => ['nullable', 'integer', 'min:1', 'max:5'],
        ]);

        $update = [
            'comment' => $validated['comment'],
        ];

        // Only update rating if provided
        if (array_key_exists('rating', $validated) && $validated['rating'] !== null) {
            $update['rating'] = $validated['rating'];
        }

        $comment->update($update);

        return redirect()
            ->back()
            ->with('success', 'Comment updated successfully.');
    }

    /**
     * Delete a comment.
     */
    public function destroy(Comment $comment)
    {
        if ($comment->user_id !== Auth::id()) {
            abort(403);
        }

        $courseId = $comment->course_id;
        $comment->delete();

        return redirect()
            ->route('course-enroll.show', $courseId)
            ->with('success', 'Comment removed successfully.');
    }
}

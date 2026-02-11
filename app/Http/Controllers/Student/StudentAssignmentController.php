<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentAttempt;

class StudentAssignmentController extends Controller
{
    public function show(Assignment $assignment)
    {
        // Student should only see published assignments
        abort_unless($assignment->is_published, 404);

        $assignment->load(['lesson', 'questions']);

        $userId = auth()->id();
        abort_unless($userId, 403);

        $latestAttempt = AssignmentAttempt::where('assignment_id', $assignment->id)
            ->where('user_id', $userId)
            ->latest('id')
            ->first();

        $attemptCount = AssignmentAttempt::where('assignment_id', $assignment->id)
            ->where('user_id', $userId)
            ->count();

        return view('student.assignments.show', compact('assignment', 'latestAttempt', 'attemptCount'));
    }
}

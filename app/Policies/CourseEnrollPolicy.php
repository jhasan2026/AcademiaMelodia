<?php
//
//namespace App\Policies;
//
//use App\Models\Course;
//use App\Models\User;
//
//class CourseEnrollPolicy
//{
//    /**
//     * Determine whether the user can view any enrollments.
//     */
//    public function viewAny(User $user): bool
//    {
//        return false;
//    }
//
//    /**
//     * Determine whether the user can view a specific course enrollment.
//     */
//    public function view(User $user, Course $course): bool
//    {
//        return false;
//    }
//
//    /**
//     * Determine whether the user can create (request) an enrollment.
//     */
//    public function create(User $user, Course $course): bool
//    {
//        // Only students can enroll
//        if ($user->role !== 'student' || !$user->student) {
//            return false;
//        }
//
//        $studentId = $user->student->id;
//
//        // Prevent duplicate enrollment requests
//        return !$course->courseEnrolls()
//            ->where('student_id', $studentId)
//            ->exists();
//    }
//
//    /**
//     * Alias for create (used by some controllers/forms).
//     */
//    public function store(User $user, Course $course): bool
//    {
//        return $this->create($user, $course);
//    }
//
//    /**
//     * Determine whether the user can update enrollments.
//     */
//    public function update(User $user, Course $course): bool
//    {
//        return false;
//    }
//
//    /**
//     * Determine whether the user can delete enrollments.
//     */
//    public function delete(User $user, Course $course): bool
//    {
//        return false;
//    }
//
//    /**
//     * Determine whether the user can restore enrollments.
//     */
//    public function restore(User $user, Course $course): bool
//    {
//        return false;
//    }
//
//    /**
//     * Determine whether the user can permanently delete enrollments.
//     */
//    public function forceDelete(User $user, Course $course): bool
//    {
//        return false;
//    }
//}

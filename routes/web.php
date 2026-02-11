<?php

use App\Http\Controllers\AssignedCourseController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AssignmentSubmissionController;
use App\Http\Controllers\CourseCertificateController;
use App\Http\Controllers\CourseCommentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseEnrollController;
use App\Http\Controllers\CourseTopicController;
use App\Http\Controllers\InstructorAssignedCourse;
use App\Http\Controllers\InstructorAttendanceController;
use App\Http\Controllers\InstructorScheduleController;
use App\Http\Controllers\LessonMaterialController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterUserController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\Student\QuizParticipationController;
use App\Http\Controllers\Student\StudentAssignmentController;
use App\Http\Controllers\Student\StudentLessonMaterialController;
use App\Http\Controllers\StudentAttendanceController;
use App\Http\Controllers\StudentScheduleController;
use App\Http\Controllers\InstructorRegistrationController;
use App\Http\Controllers\AdminInstructorApprovalController;
use App\Models\Course;
use Illuminate\Support\Facades\Route;

//------------------------------------------------------------- Dashboard -------------------------------------------------------------
use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');



Route::middleware(['auth']) // add your admin middleware/guard if you have
->get('/admin/dashboard', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])
    ->name('admin.dashboard');


//------------------------------------------------------------- Courses --------------------------------------------------------------
Route::controller(CourseController::class)->group(function () {
    // 🔒 Protected routes (auth required)
    Route::middleware('auth')->group(function () {
        Route::get('/courses/create', 'create');

        Route::post('/courses', 'store');

        Route::get('/courses/{course}/edit', 'edit')
            ->name('courses.edit');


        Route::patch('/courses/{course}', 'update');
        Route::delete('/courses/{course}', 'destroy')->name('courses.destroy');
    });

    // ✅ Public routes
    Route::get('/courses', 'index')->name('courses.index');
    Route::get('/courses/{course}', 'show')->name('courses.show');
});

//------------------------------------------------------------- Comments -------------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::post('/courses/{course}/comments', [CourseCommentController::class, 'store'])
        ->name('courses.comments.store');

    Route::put('/comments/{comment}', [CourseCommentController::class, 'update'])
        ->name('comments.update');

    Route::delete('/comments/{comment}', [CourseCommentController::class, 'destroy'])
        ->name('comments.destroy');
});

//------------------------------------------------------------- Course Enroll -------------------------------------------------------------
Route::controller(CourseEnrollController::class)->group(function () {
    Route::middleware('auth')->group(function () {
        // Course Enroll
        Route::get('/courses/{course}/enroll', 'create')->name('course-enroll.create');
        Route::post('/courses/{course}/enroll', 'store')->name('course-enroll.store');

        // My Courses
        Route::get('/my_course', 'index')->name('course-enroll.index');
        Route::get('/my_course/{course}', 'show')->name('course-enroll.show');
//        Route::get('/my_course/{course}/materials', 'course_materials')->name('course-enroll.course_materials');

        // Student Enrolment (Admin/Teacher)
        Route::get('/student_enrolment', 'enroll')->name('course-enroll.enrolment');
        Route::patch('/course-enroll/{courseEnroll}/approve', 'approve')->name('course-enroll.approve');
        Route::patch('/course-enroll/{courseEnroll}/reject', 'reject')->name('course-enroll.reject');
    });
});


//--------------------------------------------------------Certificate------------------------------------------------------



Route::middleware(['auth'])->group(function () {
    Route::get('/my_course/{course}/certificate', [CourseCertificateController::class, 'show'])
        ->name('courses.certificate.show');

    Route::get('/my_course/{course}/certificate/download', [CourseCertificateController::class, 'download'])
        ->name('courses.certificate.download');
});





use App\Models\CourseEnroll;

Route::middleware(['web', 'auth'])->group(function () {
    Route::post(
        '/instructor_assigned_courses/{course}/enrolls/{enroll}/complete',
        [InstructorAssignedCourse::class, 'completeEnroll']
    )->whereNumber('enroll')
        ->name('courses.enroll.complete');
});





//------------------------------------------------------------- Student Attendance -------------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/my_course/attendance', [StudentAttendanceController::class, 'index'])
        ->name('student.attendance.index');

    Route::get('/my_course/attendance/{course}', [StudentAttendanceController::class, 'show'])
        ->name('student.attendance.show');
});

//------------------------------------------------------------- Assigned Courses (Admin) -------------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/assigned-courses', [AssignedCourseController::class, 'index'])->name('assigned-courses.index');
    Route::get('/assigned-courses/create', [AssignedCourseController::class, 'create'])->name('assigned-courses.create');
    Route::post('/assigned-courses', [AssignedCourseController::class, 'store'])->name('assigned-courses.store');
    Route::get('/assigned-courses/{assignedCourse}/edit', [AssignedCourseController::class, 'edit'])->name('assigned-courses.edit');
    Route::put('/assigned-courses/{assignedCourse}', [AssignedCourseController::class, 'update'])->name('assigned-courses.update');
    Route::delete('/assigned-courses/{assignedCourse}', [AssignedCourseController::class, 'destroy'])->name('assigned-courses.destroy');
});

//------------------------------------------------------------- Instructor Assigned Courses -------------------------------------------------------------
Route::get('/instructor_assigned_courses', [InstructorAssignedCourse::class, 'index'])
    ->middleware('auth')
    ->name('instructor_assigned_courses.index');

Route::get('/instructor_assigned_courses/{course}', [InstructorAssignedCourse::class, 'show'])
    ->middleware('auth')
    ->name('instructor_assigned_courses.show');

Route::middleware('auth')->group(function () {
    Route::get('/instructor_assigned_courses/{course}/students', [InstructorAssignedCourse::class, 'students'])
        ->name('instructor.courses.students');

    // NEW: details page for one student in that course
    Route::get('/instructor_assigned_courses/{course}/students/{student}', [InstructorAssignedCourse::class, 'studentShow'])
        ->name('instructor.courses.students.show');
});


//------------------------------------------------------------- Course Topic -------------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/courses/{course}/topics/create', [CourseTopicController::class, 'create'])->name('topics.create');
    Route::post('/courses/{course}/topics', [CourseTopicController::class, 'store'])->name('topics.store');
});

//------------------------------------------------------------- Register -------------------------------------------------------------
Route::get('/register', [RegisterUserController::class, 'create']);
Route::post('/register', [RegisterUserController::class, 'store']);

//------------------------------------------------------------- Login -------------------------------------------------------------
Route::get('/login', [SessionController::class, 'create'])->name('login');
Route::post('/login', [SessionController::class, 'store']);
Route::post('/logout', [SessionController::class, 'destroy']);


//----------------------------------------------------Instructor pending------------------------------------------------------


Route::get('/register/instructor-details', [InstructorRegistrationController::class, 'create'])
    ->name('register.instructor.details');
Route::post('/register/instructor-details', [InstructorRegistrationController::class, 'store'])
    ->name('register.instructor.details.store');

// Admin approval
Route::middleware(['auth'])->group(function () {

    Route::get('/admin/instructors/pending',
        [AdminInstructorApprovalController::class, 'index']
    )->name('admin.instructors.pending');

    Route::get('/admin/instructors/approved',
        [AdminInstructorApprovalController::class, 'approved']
    )->name('admin.instructors.approved');

    Route::get('/admin/instructors/{user}',
        [AdminInstructorApprovalController::class, 'show']
    )->name('admin.instructors.show');

    Route::post('/admin/instructors/{user}/approve',
        [AdminInstructorApprovalController::class, 'approve']
    )->name('admin.instructors.approve');

    Route::post('/admin/instructors/{user}/reject',
        [AdminInstructorApprovalController::class, 'reject']
    )->name('admin.instructors.reject');

    Route::post('/admin/instructors/{user}/disallow',
        [AdminInstructorApprovalController::class, 'disallow']
    )->name('admin.instructors.disallow');
});






//------------------------------------------------------------- Profile -------------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

//------------------------------------------------------------- Instructor Attendance -------------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/instructor_assigned_courses/{course}/attendents', [InstructorAttendanceController::class, 'index'])
        ->name('instructor.attendance.index');

    Route::post('/instructor_assigned_courses/{course}/attendents', [InstructorAttendanceController::class, 'store'])
        ->name('instructor.attendance.store');
});

//------------------------------------------------------------- Lesson Materials (Instructor) -------------------------------------------------------------
//Route::middleware('auth')->prefix('instructor_assigned_courses/{course}')->group(function () {
//    Route::get('lesson_materials', [LessonMaterialController::class, 'index'])->name('lesson_materials.index');
//    Route::get('lesson_materials/create', [LessonMaterialController::class, 'create'])->name('lesson_materials.create');
//    Route::post('lesson_materials', [LessonMaterialController::class, 'store'])->name('lesson_materials.store');
//
//    Route::get('lesson_materials/{lessonMaterial}/edit', [LessonMaterialController::class, 'edit'])->name('lesson_materials.edit');
//    Route::put('lesson_materials/{lessonMaterial}', [LessonMaterialController::class, 'update'])->name('lesson_materials.update');
//    Route::delete('lesson_materials/{lessonMaterial}', [LessonMaterialController::class, 'destroy'])->name('lesson_materials.destroy');
//});

//------------------------------------------------------------- Assignments -------------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/lessons/{lesson}/assignments/create', [AssignmentController::class, 'create'])->name('assignments.create');
    Route::post('/lessons/{lesson}/assignments', [AssignmentController::class, 'store'])->name('assignments.store');

    Route::get('/assignments/{assignment}/edit', [AssignmentController::class, 'edit'])->name('assignments.edit');
    Route::put('/assignments/{assignment}', [AssignmentController::class, 'update'])->name('assignments.update');
    Route::post('/assignments/{assignment}/publish', [AssignmentController::class, 'publish'])->name('assignments.publish');

    Route::get('/assignments/{assignment}', [AssignmentController::class, 'show'])->name('assignments.show');
    Route::post('/assignments/{assignment}/submit', [AssignmentSubmissionController::class, 'submit'])->name('assignments.submit');

    // Teacher grading dashboard
    Route::get('/assignments/{assignment}/submissions', [AssignmentController::class, 'submissions'])->name('assignments.submissions');
    Route::post('/assignments/{assignment}/submissions/{submission}/grade', [AssignmentSubmissionController::class, 'grade'])->name('assignments.grade');
});

//------------------------------------------------------------- Weekly Routine (Student + Instructor) -------------------------------------------------------------
Route::middleware('auth')->group(function () {
    // Student
    Route::get('/student/weekly-routine', [StudentScheduleController::class, 'page'])->name('student.schedule.page');
    Route::get('/api/student/schedule', [StudentScheduleController::class, 'events'])->name('student.schedule.events');

    // Instructor
    Route::get('/instructor/weekly-routine', [InstructorScheduleController::class, 'page'])->name('instructor.schedule.page');
    Route::get('/api/instructor/schedule', [InstructorScheduleController::class, 'events'])->name('instructor.schedule.events');
});

//------------------------------------------------------------- Student Quiz Participation -------------------------------------------------------------
Route::middleware('auth')->prefix('student')->name('student.')->group(function () {
    Route::get('/assignments/{assignment}/quiz', [QuizParticipationController::class, 'show'])->name('quiz.show');
    Route::post('/assignments/{assignment}/quiz/start', [QuizParticipationController::class, 'start'])->name('quiz.start');
    Route::post('/assignments/{assignment}/quiz/submit', [QuizParticipationController::class, 'submit'])->name('quiz.submit');
    Route::get('/attempts/{attempt}/quiz/result', [QuizParticipationController::class, 'result'])->name('quiz.result');

    Route::get('/assignments/{assignment}', [StudentAssignmentController::class, 'show'])
        ->name('assignments.show');
});

//------------------------------------------------------------- Static Pages -------------------------------------------------------------
use App\Http\Controllers\ChatController;

//Route::middleware(['auth'])->group(function () {
//    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
//});

use App\Http\Controllers\ConversationController;
use App\Http\Controllers\MessageController;



Route::middleware(['auth'])->group(function () {

    // ✅ Chat page
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');

    // ✅ Chat endpoints for Blade (NOT /api)
    Route::get('/chat/users', [ConversationController::class, 'searchUsers'])->name('chat.users.search');

    Route::post('/chat/conversations/direct', [ConversationController::class, 'direct'])->name('chat.conversations.direct');
    Route::get('/chat/conversations/{conversation}', [ConversationController::class, 'show'])->name('chat.conversations.show');

    Route::post('/chat/conversations/{conversation}/messages', [MessageController::class, 'store'])->name('chat.messages.store');
    Route::post('/chat/conversations/{conversation}/read', [MessageController::class, 'markRead'])->name('chat.conversations.read');
    Route::post('/chat/conversations/{conversation}/typing', [MessageController::class, 'typing'])->name('chat.conversations.typing');

    Route::delete('/chat/messages/{message}', [MessageController::class, 'destroy'])->name('chat.messages.destroy');
});





Route::get('/__where', fn () => base_path());


Route::view('/contact-us', 'contact-us');


use App\Http\Controllers\ClassScheduleController;
use App\Http\Controllers\Instructor\PracticeRecordingReviewController;


// Schedules (instructor)
Route::middleware(['auth'])->group(function () {
    Route::prefix('instructor_assigned_courses/{course}')->group(function () {
        Route::get('schedules', [ClassScheduleController::class, 'index'])->name('courses.schedules.index');
        Route::get('schedules/create', [ClassScheduleController::class, 'create'])->name('courses.schedules.create');
        Route::post('schedules', [ClassScheduleController::class, 'store'])->name('courses.schedules.store');
        Route::get('schedules/{schedule}/edit', [ClassScheduleController::class, 'edit'])->name('courses.schedules.edit');
        Route::put('schedules/{schedule}', [ClassScheduleController::class, 'update'])->name('courses.schedules.update');
        Route::delete('schedules/{schedule}', [ClassScheduleController::class, 'destroy'])->name('courses.schedules.destroy');

        // Instructor review practice recordings
        Route::get('practice-recordings', [PracticeRecordingReviewController::class, 'index'])
            ->name('instructor.practice_recordings.index');

        Route::post('practice-recordings/{recording}/rate', [PracticeRecordingReviewController::class, 'rate'])
            ->name('instructor.practice_recordings.rate');
    });
});


use App\Http\Controllers\Student\PracticeRecordingController;

// Student
Route::middleware(['auth'])->prefix('my_course')->group(function () {
    Route::get('{course}/schedules', [StudentScheduleController::class, 'index'])
        ->name('student.courses.schedules.index');

    Route::get('{course}/practice-recordings', [PracticeRecordingController::class, 'index'])
        ->name('student.practice_recordings.index');

    Route::post('{course}/practice-recordings', [PracticeRecordingController::class, 'store'])
        ->name('student.practice_recordings.store');

    Route::delete('{course}/practice-recordings/{recording}', [PracticeRecordingController::class, 'destroy'])
        ->name('student.practice_recordings.destroy');

    Route::get('{course}/practice-recordings/view-recording-report', [PracticeRecordingController::class, 'student_report'])
        ->name('view_recording_report');


});


//------------------------------------------------------------- Lesson Materials (Instructor) -------------------------------------------------------------
Route::middleware('auth')
    ->prefix('instructor_assigned_courses/{course}')
    ->group(function () {
        Route::get('lesson_materials', [LessonMaterialController::class, 'index'])
            ->name('lesson_materials.index');

        Route::get('lesson_materials/create', [LessonMaterialController::class, 'create'])
            ->name('lesson_materials.create');

        Route::post('lesson_materials', [LessonMaterialController::class, 'store'])
            ->name('lesson_materials.store');

        Route::get('lesson_materials/{lessonMaterial}/edit', [LessonMaterialController::class, 'edit'])
            ->name('lesson_materials.edit');

        Route::put('lesson_materials/{lessonMaterial}', [LessonMaterialController::class, 'update'])
            ->name('lesson_materials.update');

        Route::delete('lesson_materials/{lessonMaterial}', [LessonMaterialController::class, 'destroy'])
            ->name('lesson_materials.destroy');
    });

//------------------------------------------------------------- Assignments (Instructor + Shared submission) -------------------------------------------------------------
Route::middleware('auth')->group(function () {
    // instructor creates assignment under a lesson material
    Route::get('/lessons/{lesson}/assignments/create', [AssignmentController::class, 'create'])
        ->name('assignments.create');

    Route::post('/lessons/{lesson}/assignments', [AssignmentController::class, 'store'])
        ->name('assignments.store');

    // instructor manage
    Route::get('/assignments/{assignment}', [AssignmentController::class, 'show'])
        ->name('assignments.show');

    Route::get('/assignments/{assignment}/edit', [AssignmentController::class, 'edit'])
        ->name('assignments.edit');

    Route::put('/assignments/{assignment}', [AssignmentController::class, 'update'])
        ->name('assignments.update');

    // publish / unpublish
    Route::post('/assignments/{assignment}/publish', [AssignmentController::class, 'publish'])
        ->name('assignments.publish');

    Route::post('/assignments/{assignment}/unpublish', [AssignmentController::class, 'unpublish'])
        ->name('assignments.unpublish');

    // teacher grading dashboard
    Route::get('/assignments/{assignment}/submissions', [AssignmentController::class, 'submissions'])
        ->name('assignments.submissions');

    Route::post('/assignments/{assignment}/submissions/{submission}/grade', [AssignmentSubmissionController::class, 'grade'])
        ->name('assignments.grade');

    // shared: student audio submit + (legacy quiz submit if used)
    Route::post('/assignments/{assignment}/submit', [AssignmentSubmissionController::class, 'submit'])
        ->name('assignments.submit');
});

//------------------------------------------------------------- Student Lesson Materials + Quiz -------------------------------------------------------------
Route::middleware('auth')
    ->prefix('my_course')
    ->name('student.')
    ->group(function () {

        Route::get('/{course}/lesson-materials', [StudentLessonMaterialController::class, 'index'])
            ->name('lesson_materials.index');

        Route::get('/assignments/{assignment}', [StudentAssignmentController::class, 'show'])
            ->name('assignments.show');

        Route::get('/assignments/{assignment}/quiz', [QuizParticipationController::class, 'show'])
            ->name('quiz.show');

        Route::post('/assignments/{assignment}/quiz/start', [QuizParticipationController::class, 'start'])
            ->name('quiz.start');

        Route::post('/assignments/{assignment}/quiz/submit', [QuizParticipationController::class, 'submit'])
            ->name('quiz.submit');

        Route::get('/attempts/{attempt}/quiz/result', [QuizParticipationController::class, 'result'])
            ->name('quiz.result');
    });



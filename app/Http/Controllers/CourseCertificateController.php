<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseEnroll;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class CourseCertificateController extends Controller
{
    public function show(Request $request, Course $course)
    {
        $studentUser = $request->user();

        $this->authorizeStudentAccess($course, $studentUser);
        $this->ensureCompleted($course, $studentUser);

        $data = $this->certificateData($course, $studentUser);

        return view('certificates.show', $data);
    }

    public function download(Request $request, Course $course)
    {
        $studentUser = $request->user();

        $this->authorizeStudentAccess($course, $studentUser);
        $this->ensureCompleted($course, $studentUser);

        $data = $this->certificateData($course, $studentUser);

        $pdf = Pdf::loadView('certificates.pdf', $data)
            ->setPaper('a4', 'landscape');

        $safeCourse = Str::slug($course->title ?? $course->name ?? 'course');
        $safeName   = Str::slug($data['studentInfo']['full_name'] ?? ($studentUser->name ?? 'student'));
        $filename   = "certificate-{$safeCourse}-{$safeName}.pdf";

        return $pdf->download($filename);
    }

    private function authorizeStudentAccess(Course $course, $studentUser): void
    {
        // Optional: if you want to ensure ONLY enrolled students can view:
        // $studentId = optional($studentUser->student)->id;
        // abort_unless($studentId, 403);
        // abort_unless(
        //     CourseEnroll::where('course_id', $course->id)->where('student_id', $studentId)->exists(),
        //     403
        // );
    }

    private function ensureCompleted(Course $course, $studentUser): void
    {
        if (method_exists($course, 'isCompletedBy')) {
            abort_unless($course->isCompletedBy($studentUser), 403, 'Course not completed yet.');
            return;
        }

        abort(403, 'Completion logic not implemented. Please add Course::isCompletedBy($user).');
    }

    private function certificateData(Course $course, $studentUser): array
    {
        $studentId = optional($studentUser->student)->id;

        $enrollRow = null;
        if ($studentId) {
            $enrollRow = CourseEnroll::where('course_id', $course->id)
                ->where('student_id', $studentId)
                ->first();
        }

        $completionDate = optional($enrollRow?->completed_at)->format('d M Y') ?? now()->format('d M Y');

        // Prefer DB certificate_no, otherwise show placeholder
        $certificateId = $enrollRow?->certificate_no ?? 'PENDING';

        // Prefer issued_at if available
        $issuedAt = optional($enrollRow?->certificate_issued_at)->format('d M Y') ?? null;

        // Who completed (instructor/admin). Optional: load user if you want name.
        $completedById = $enrollRow?->completed_by;

        return [
            'student' => $studentUser,
            'studentInfo' => $this->studentDetails($studentUser), // ✅ student details for views

            'course' => $course,

            'completionDate' => $completionDate,
            'certificateId' => $certificateId,
            'certificateId' => $certificateId,
            'certificateIssuedAt' => $issuedAt,
            'completedById' => $completedById,

            'issuerName' => config('app.name') . ' (Academia Melodia)',
            'authorizedBy' => 'Course Administrator',
            'verifyUrl' => route('courses.certificate.show', $course),
        ];
    }

    private function studentDetails($user): array
    {
        $s = $user->student; // assumes User hasOne Student

        $fullName = $user->name;
        if (!$fullName) {
            $fullName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
        }
        $fullName = $fullName ?: '-';

        return [
            'full_name'  => $fullName,
            'email'      => $user->email ?? '-',

            // Student unique info
            'student_id' => $s->id ?? ($s->student_id ?? '-'),
            'gender'     => isset($s->gender) ? ucfirst($s->gender) : '-',

            // These may or may not exist in your students table; safe defaults:
            'phone'      => $s->phone ?? '+008 548646464',
            'dob'        => !empty($s?->date_of_birth) ? (optional($s->date_of_birth)->format('d M Y')) : '-',
            'address'    => $s->address ?? '23/3/A Dinnathsen Road, Dhaka 1204',
        ];
    }
}

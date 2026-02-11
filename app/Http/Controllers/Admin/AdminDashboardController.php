<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        // Date range (default: last 6 months)
        $tz = config('app.timezone', 'Asia/Dhaka');
        $to = Carbon::now($tz)->endOfDay();
        $from = Carbon::now($tz)->subMonths(6)->startOfDay();

        if ($request->filled('from')) {
            $from = Carbon::parse($request->input('from'), $tz)->startOfDay();
        }
        if ($request->filled('to')) {
            $to = Carbon::parse($request->input('to'), $tz)->endOfDay();
        }

        // --------------------------------------------------------------------
        // 1) Enrollment Trends (approved enrollments per month)
        // course_enrolls.enroll_status = approved
        // Uses created_at as "enrollment date"
        // --------------------------------------------------------------------
        $enrollmentTrend = DB::table('course_enrolls')
            ->selectRaw("strftime('%Y-%m', created_at) as ym, COUNT(*) as total")
            ->where('enroll_status', 'approved')
            ->whereBetween('created_at', [$from, $to])
            ->groupBy('ym')
            ->orderBy('ym')
            ->get();

        // SQLite strftime used. If you switch to MySQL:
        // selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym, COUNT(*) as total")

        // --------------------------------------------------------------------
        // 2) Course & Instrument Popularity
        // - approved enrolls by course
        // - approved enrolls by instrument_name
        // --------------------------------------------------------------------
        $popularCourses = DB::table('course_enrolls as ce')
            ->join('courses as c', 'c.id', '=', 'ce.course_id')
            ->select('c.id', 'c.name', 'c.instrument_name', DB::raw('COUNT(*) as total'))
            ->where('ce.enroll_status', 'approved')
            ->whereBetween('ce.created_at', [$from, $to])
            ->groupBy('c.id', 'c.name', 'c.instrument_name')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        $popularInstruments = DB::table('course_enrolls as ce')
            ->join('courses as c', 'c.id', '=', 'ce.course_id')
            ->select('c.instrument_name', DB::raw('COUNT(*) as total'))
            ->where('ce.enroll_status', 'approved')
            ->whereBetween('ce.created_at', [$from, $to])
            ->groupBy('c.instrument_name')
            ->orderByDesc('total')
            ->get();

        // --------------------------------------------------------------------
        // 3) Instructor Workload & Performance
        // workload: number of assigned courses and enrolled students (approved)
        // performance proxies:
        // - avg course rating from comments.rating
        // - avg practice recording rating from practice_recordings.rating
        //
        // assigned_courses.instructor_id points to users.id where role=instructor
        // --------------------------------------------------------------------
        $instructorStats = DB::table('users as u')
            ->leftJoin('assigned_courses as ac', 'ac.instructor_id', '=', 'u.id')
            ->leftJoin('courses as c', 'c.id', '=', 'ac.course_id')
            ->leftJoin('course_enrolls as ce', function ($join) {
                $join->on('ce.course_id', '=', 'c.id')
                    ->where('ce.enroll_status', '=', 'approved');
            })
            ->leftJoin('comments as cm', function ($join) {
                $join->on('cm.course_id', '=', 'c.id');
            })
            ->leftJoin('practice_recordings as pr', function ($join) {
                $join->on('pr.course_id', '=', 'c.id');
            })
            ->where('u.role', 'instructor')
            ->select([
                'u.id',
                DB::raw("u.first_name || ' ' || u.last_name as instructor_name"),
                DB::raw('COUNT(DISTINCT c.id) as assigned_courses'),
                DB::raw('COUNT(DISTINCT ce.student_id) as enrolled_students'),
                DB::raw('AVG(NULLIF(cm.rating, 0)) as avg_course_rating'),
                DB::raw('AVG(pr.rating) as avg_recording_rating'),
            ])
            ->groupBy('u.id', 'u.first_name', 'u.last_name')
            ->orderByDesc('enrolled_students')
            ->limit(20)
            ->get();

        // --------------------------------------------------------------------
        // 4) Attendance & Engagement
        // attendance_records.status present/late/excused count as "attended"
        // overall rate in range + per course top 10
        // --------------------------------------------------------------------
        $attendedStatuses = ['present', 'late', 'excused'];

        $attendanceTotals = DB::table('attendance_records as ar')
            ->join('attendance_sessions as s', 's.id', '=', 'ar.attendance_session_id')
            ->whereBetween('s.attendance_date', [$from->toDateString(), $to->toDateString()])
            ->selectRaw('COUNT(*) as total_records')
            ->first();

        $attendanceAttended = DB::table('attendance_records as ar')
            ->join('attendance_sessions as s', 's.id', '=', 'ar.attendance_session_id')
            ->whereBetween('s.attendance_date', [$from->toDateString(), $to->toDateString()])
            ->whereIn('ar.status', $attendedStatuses)
            ->selectRaw('COUNT(*) as attended_records')
            ->first();

        $overallAttendanceRate = 0;
        if (($attendanceTotals->total_records ?? 0) > 0) {
            $overallAttendanceRate = round(
                ($attendanceAttended->attended_records / $attendanceTotals->total_records) * 100,
                2
            );
        }

        $attendanceByCourse = DB::table('attendance_records as ar')
            ->join('attendance_sessions as s', 's.id', '=', 'ar.attendance_session_id')
            ->join('courses as c', 'c.id', '=', 's.course_id')
            ->whereBetween('s.attendance_date', [$from->toDateString(), $to->toDateString()])
            ->selectRaw("
                c.id,
                c.name,
                COUNT(*) as total,
                SUM(CASE WHEN ar.status IN ('present','late','excused') THEN 1 ELSE 0 END) as attended
            ")
            ->groupBy('c.id', 'c.name')
            ->orderByRaw('CAST(attended AS REAL) / NULLIF(total, 0) DESC')
            ->limit(10)
            ->get()
            ->map(function ($row) {
                $row->attendance_rate = $row->total > 0 ? round(($row->attended / $row->total) * 100, 2) : 0;
                return $row;
            });

        // --------------------------------------------------------------------
        // 5) Student Performance & Completion
        // - course completion count (course_enrolls.completed_at not null)
        // - certificates issued (certificate_issued_at not null)
        // - avg quiz score (assignment_attempts.score/max_score)
        // - avg recording rating
        // --------------------------------------------------------------------
        $completionCounts = DB::table('course_enrolls')
            ->whereBetween('created_at', [$from, $to])
            ->selectRaw("
                SUM(CASE WHEN enroll_status='approved' THEN 1 ELSE 0 END) as approved_enrolls,
                SUM(CASE WHEN completed_at IS NOT NULL THEN 1 ELSE 0 END) as completed_enrolls,
                SUM(CASE WHEN certificate_issued_at IS NOT NULL THEN 1 ELSE 0 END) as certificates_issued
            ")
            ->first();

        $avgQuizPercent = DB::table('assignment_attempts as aa')
            ->join('assignments as a', 'a.id', '=', 'aa.assignment_id')
            ->where('a.type', 'quiz')
            ->whereBetween('aa.created_at', [$from, $to])
            ->selectRaw('AVG(CASE WHEN aa.max_score > 0 THEN (aa.score * 100.0 / aa.max_score) ELSE NULL END) as avg_percent')
            ->value('avg_percent');

        $avgRecordingRating = DB::table('practice_recordings')
            ->whereBetween('created_at', [$from, $to])
            ->whereNotNull('rating')
            ->avg('rating');

        // --------------------------------------------------------------------
        // KPI cards (simple totals)
        // --------------------------------------------------------------------
        $kpis = [
            'students_total' => DB::table('users')->where('role', 'student')->count(),
            'instructors_total' => DB::table('users')->where('role', 'instructor')->count(),
            'courses_total' => DB::table('courses')->count(),
            'pending_accounts' => DB::table('users')->where('account_status', 'pending')->count(),
            'pending_enrollments' => DB::table('course_enrolls')->where('enroll_status', 'pending')->count(),
        ];

        // Build a single payload for your blade view
        $stats = [
            'range' => [
                'from' => $from->toDateString(),
                'to' => $to->toDateString(),
                'timezone' => $tz,
            ],

            // Graph datasets
            'enrollment_trend' => $enrollmentTrend,
            'popular_courses' => $popularCourses,
            'popular_instruments' => $popularInstruments,
            'instructor_stats' => $instructorStats,
            'overall_attendance_rate' => $overallAttendanceRate,
            'attendance_by_course' => $attendanceByCourse,

            // Performance/completion metrics
            'completion' => [
                'approved_enrolls' => (int) ($completionCounts->approved_enrolls ?? 0),
                'completed_enrolls' => (int) ($completionCounts->completed_enrolls ?? 0),
                'certificates_issued' => (int) ($completionCounts->certificates_issued ?? 0),
                'avg_quiz_percent' => $avgQuizPercent !== null ? round((float)$avgQuizPercent, 2) : null,
                'avg_recording_rating' => $avgRecordingRating !== null ? round((float)$avgRecordingRating, 2) : null,
            ],

            'kpis' => $kpis,
        ];

        return view('admin.dashboard', compact('stats'));
    }
}

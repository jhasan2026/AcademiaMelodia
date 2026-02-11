<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $tz  = config('app.timezone', 'Asia/Dhaka');
        $now = Carbon::now($tz);

        // -------------------------
        // Cards (Top KPIs)
        // -------------------------
        $totalStudents = DB::table('users')
            ->where('role', 'student')
            ->count();

        $studentsThisMonth = DB::table('users')
            ->where('role', 'student')
            ->whereBetween('created_at', [
                $now->copy()->startOfMonth(),
                $now->copy()->endOfMonth(),
            ])
            ->count();

        $activeCourses = DB::table('courses')->count();

        $newCoursesThisMonth = DB::table('courses')
            ->whereBetween('created_at', [
                $now->copy()->startOfMonth(),
                $now->copy()->endOfMonth(),
            ])
            ->count();

        // Upcoming classes "Today"
        $todayStart = $now->copy()->startOfDay();
        $todayEnd   = $now->copy()->endOfDay();

        $upcomingTodayCount = DB::table('class_schedules')
            ->whereBetween('starts_at', [$todayStart, $todayEnd])
            ->count();

        // Attendance % (last 30 days)
        $fromDate = $now->copy()->subDays(30)->toDateString();
        $toDate   = $now->toDateString();

        $totalAttendance = DB::table('attendance_records as ar')
            ->join('attendance_sessions as s', 's.id', '=', 'ar.attendance_session_id')
            ->whereBetween('s.attendance_date', [$fromDate, $toDate])
            ->count();

        $attendedAttendance = DB::table('attendance_records as ar')
            ->join('attendance_sessions as s', 's.id', '=', 'ar.attendance_session_id')
            ->whereBetween('s.attendance_date', [$fromDate, $toDate])
            ->whereIn('ar.status', ['present', 'late', 'excused'])
            ->count();

        $attendancePercent = $totalAttendance > 0
            ? (int) round(($attendedAttendance / $totalAttendance) * 100)
            : 0;

        $attendanceLabel = match (true) {
            $attendancePercent >= 90 => 'On track',
            $attendancePercent >= 75 => 'Improving',
            default => 'Needs work',
        };

        // -------------------------
        // Upcoming classes list (3 items)
        // -------------------------
        // We try to attach an instructor through assigned_courses -> instructor_id (users)
        // Note: if multiple instructors assigned, it may duplicate rows; we choose MIN(instructor) via subquery.
        $instructorSub = DB::table('assigned_courses')
            ->selectRaw('course_id, MIN(instructor_id) as instructor_id')
            ->groupBy('course_id');

        $upcomingRows = DB::table('class_schedules as cs')
            ->join('courses as c', 'c.id', '=', 'cs.course_id')
            ->leftJoinSub($instructorSub, 'ac_min', function ($join) {
                $join->on('ac_min.course_id', '=', 'c.id');
            })
            ->leftJoin('users as u', 'u.id', '=', 'ac_min.instructor_id')
            ->where('cs.starts_at', '>=', $now)
            ->orderBy('cs.starts_at', 'asc')
            ->select([
                'cs.starts_at',
                'c.name as course_name',
                'c.course_level',
                'c.room_number',
                DB::raw("COALESCE(u.first_name || ' ' || u.last_name, 'TBA') as teacher_name"),
            ])
            ->limit(3)
            ->get();

        // decorate for UI (P/G/V letter, "32 min", etc.)
        $badgeStyles = [
            ['bg' => 'bg-teal-400/15',   'text' => 'text-teal-200'],
            ['bg' => 'bg-blue-400/15',   'text' => 'text-blue-200'],
            ['bg' => 'bg-purple-400/15', 'text' => 'text-purple-200'],
        ];

        $upcomingClasses = [];
        foreach ($upcomingRows as $i => $row) {
            $start = Carbon::parse($row->starts_at, $tz);

            $diffMin = $now->diffInMinutes($start, false);
            if ($diffMin <= 0) {
                $when = 'Now';
            } elseif ($diffMin < 60) {
                $when = $diffMin . ' min';
            } elseif ($diffMin < 240) {
                $when = ceil($diffMin / 60) . 'h';
            } else {
                $when = 'Later';
            }

            // DB has room_number; your UI has Room A / Studio 2 / Hall (strings).
            // We keep "Room X" from DB, otherwise "Room TBA".
            $room = $row->room_number ? "Room {$row->room_number}" : "Room TBA";

            $upcomingClasses[] = (object) [
                'letter' => strtoupper(substr($row->course_name ?? 'C', 0, 1)),
                'title' => ($row->course_name ?? 'Class') . ' • ' . ucfirst($row->course_level ?? 'Level'),
                'subtitle' => $start->format('g:i A') . " — {$room} • Teacher: {$row->teacher_name}",
                'when' => $when,
                'style_bg' => $badgeStyles[$i % 3]['bg'],
                'style_text' => $badgeStyles[$i % 3]['text'],
            ];
        }

        // -------------------------
        // Monthly goal
        // Using attendance_sessions count as "sessions completed"
        // Goal stays 40 to match your UI text
        // -------------------------
        $goalTarget = 40;

        $sessionsThisMonth = DB::table('attendance_sessions')
            ->whereBetween('attendance_date', [
                $now->copy()->startOfMonth()->toDateString(),
                $now->copy()->endOfMonth()->toDateString(),
            ])
            ->count();

        $goalPercent = $goalTarget > 0
            ? min(100, (int) round(($sessionsThisMonth / $goalTarget) * 100))
            : 0;

        // -------------------------
        // Announcements
        // (No table in your schema; keep the same content but controller-driven)
        // -------------------------
        $announcements = [
            [
                'title' => 'Winter Recital Registration',
                'text'  => 'Deadline: Jan 15 • Submit performance pieces.',
            ],
            [
                'title' => 'New Practice Rooms',
                'text'  => 'Studio 3 renovated—book from the schedule page.',
            ],
            [
                'title' => 'Teacher Workshop',
                'text'  => 'Friday • 6 PM • Hall — pedagogy & performance tips.',
            ],
        ];

        return view('dashboard', compact(
            'totalStudents',
            'studentsThisMonth',
            'activeCourses',
            'newCoursesThisMonth',
            'upcomingTodayCount',
            'attendancePercent',
            'attendanceLabel',
            'upcomingClasses',
            'goalTarget',
            'sessionsThisMonth',
            'goalPercent',
            'announcements'
        ));
    }
}

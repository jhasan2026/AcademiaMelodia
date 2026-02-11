<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseSchedule;
use Illuminate\Database\Seeder;

class CourseScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $courses = Course::query()->orderBy('id')->get();

        if ($courses->isEmpty()) {
            return;
        }

        /**
         * ONE weekly slot per course (0=Sun..6=Sat)
         * Rotated so courses don’t overlap too much
         */
        $weeklySlots = [
            ['day' => 1, 'start' => '10:00:00', 'end' => '11:00:00'], // Mon
            ['day' => 2, 'start' => '15:00:00', 'end' => '16:30:00'], // Tue
            ['day' => 3, 'start' => '09:00:00', 'end' => '10:30:00'], // Wed
            ['day' => 4, 'start' => '18:00:00', 'end' => '19:00:00'], // Thu
            ['day' => 6, 'start' => '11:00:00', 'end' => '12:00:00'], // Sat
        ];

        foreach ($courses as $index => $course) {
            $slot = $weeklySlots[$index % count($weeklySlots)];

            // ✅ Enforce ONE schedule per course
            CourseSchedule::where('course_id', $course->id)->delete();

            CourseSchedule::create([
                'course_id'   => $course->id,
                'day_of_week' => $slot['day'],
                'start_time'  => $slot['start'],
                'end_time'    => $slot['end'],
                'starts_on'   => null,
                'ends_on'     => null,
                'timezone'    => $course->timezone ?? null,
                'note'        => 'Weekly class',
            ]);
        }
    }
}

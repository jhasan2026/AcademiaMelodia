<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

use App\Models\User;
use App\Models\Course;
use App\Models\LessonMaterial;
use App\Models\ClassSchedule;
use App\Models\PracticeRecording;

class DemoLmsSeeder extends Seeder
{
    public function run(): void
    {
        /**
         * ============================
         * USERS
         * ============================
         */
        $userCols = Schema::getColumnListing('users');

        $instructor = User::query()->firstOrCreate(
            ['email' => 'instructor@example.com'],
            array_filter([
                'first_name' => in_array('first_name', $userCols, true) ? 'Demo' : null,
                'last_name'  => in_array('last_name', $userCols, true) ? 'Instructor' : null,
                'password'   => Hash::make('password'),
                'role'       => in_array('role', $userCols, true) ? 'instructor' : null,
            ], fn ($v) => !is_null($v))
        );

        $students = collect();
        for ($i = 1; $i <= 10; $i++) {
            $email = "student{$i}@example.com";

            $students->push(
                User::query()->firstOrCreate(
                    ['email' => $email],
                    array_filter([
                        'first_name' => in_array('first_name', $userCols, true) ? 'Student' : null,
                        'last_name'  => in_array('last_name', $userCols, true) ? (string) $i : null,
                        'password'   => Hash::make('password'),
                        'role'       => in_array('role', $userCols, true) ? 'student' : null,
                    ], fn ($v) => !is_null($v))
                )
            );
        }

        /**
         * ============================
         * COURSE (matches your columns)
         * ============================
         */
        $courseCols = Schema::getColumnListing('courses');

        $coursePayload = [
            'user_id' => $instructor->id,
            'name' => 'Piano Fundamentals',
            'description' => 'Beginner piano course with theory and practice',
            'duration_week' => 8,
            'instrument_name' => 'Piano',
            'instrument_image' => 'instruments/piano.png', // dummy path
            'rating' => 4.6,
            'payment' => 0,
            'room_number' => 'Room 101',
            'course_level' => 'Beginner',
            'calendar_color' => '#4f46e5',
            'timezone' => 'Asia/Dhaka',
            'meeting_link' => 'https://zoom.us/j/123456789',
        ];

        // keep only real columns
        $coursePayload = array_filter(
            $coursePayload,
            fn ($v, $k) => in_array($k, $courseCols, true),
            ARRAY_FILTER_USE_BOTH
        );

        $course = Course::query()->firstOrCreate(
            ['name' => $coursePayload['name']],
            $coursePayload
        );

        // Create dummy instrument image for preview (optional)
        if (in_array('instrument_image', $courseCols, true) && !empty($coursePayload['instrument_image'])) {
            $this->ensurePublicFile($coursePayload['instrument_image'], 'DEMO IMAGE PLACEHOLDER');
        }

        /**
         * ============================
         * LESSON MATERIAL
         * ============================
         */
        $lmCols = Schema::getColumnListing('lesson_materials');

        $lessonData = [
            'course_id' => $course->id,
            'title' => 'Week 1 – Scales & Posture',
            'description' => 'Basic posture and C major scale',
            'file_path' => 'lesson_materials/demo_week1.pdf',
            'original_name' => 'demo_week1.pdf',
            'size_bytes' => 120000,
            'mime' => 'application/pdf',
            'category' => 'document',
        ];

        $lessonData = array_filter(
            $lessonData,
            fn ($v, $k) => in_array($k, $lmCols, true),
            ARRAY_FILTER_USE_BOTH
        );

        $lesson = LessonMaterial::query()->firstOrCreate(
            ['course_id' => $course->id, 'title' => 'Week 1 – Scales & Posture'],
            $lessonData
        );

        $this->ensurePublicFile($lesson->file_path, "DEMO PDF: {$lesson->title}");

        /**
         * ============================
         * CLASS SCHEDULE (if exists)
         * ============================
         */
        if (Schema::hasTable('class_schedules')) {
            $scCols = Schema::getColumnListing('class_schedules');

            $scheduleData = [
                'course_id' => $course->id,
                'created_by' => $instructor->id,
                'title' => 'Live Class: Week 1',
                'provider' => 'zoom',
                'meeting_url' => $course->meeting_link ?? 'https://zoom.us/j/123456789',
                'meeting_id' => '123456789',
                'passcode' => '123456',
                'starts_at' => now()->addDays(2),
                'ends_at' => now()->addDays(2)->addHour(),
                'notes' => 'Join 5 minutes early.',
            ];

            $scheduleData = array_filter(
                $scheduleData,
                fn ($v, $k) => in_array($k, $scCols, true),
                ARRAY_FILTER_USE_BOTH
            );

            ClassSchedule::query()->create($scheduleData);
        }

        /**
         * ============================
         * PRACTICE RECORDINGS (if exists)
         * ============================
         */
        if (Schema::hasTable('practice_recordings')) {
            $prCols = Schema::getColumnListing('practice_recordings');

            foreach ($students as $student) {
                $audioPath = "practice_recordings/{$course->id}/{$student->id}/demo_" . uniqid() . ".m4a";

                $recData = [
                    'course_id' => $course->id,
                    'lesson_id' => $lesson->id,
                    'student_id' => $student->id,
                    'title' => 'Practice Recording',
                    'notes' => 'My practice attempt',
                    'audio_path' => $audioPath,
                    'audio_original_name' => basename($audioPath),
                    'audio_size_bytes' => 240000,
                    'audio_mime' => 'audio/m4a',
                    'rating' => rand(6, 10),
                    'feedback' => 'Nice tempo, improve dynamics.',
                    'rated_by' => $instructor->id,
                    'rated_at' => now(),
                    'submitted_at' => now()->subDays(rand(0, 5)),
                ];

                $recData = array_filter(
                    $recData,
                    fn ($v, $k) => in_array($k, $prCols, true),
                    ARRAY_FILTER_USE_BOTH
                );

                PracticeRecording::query()->create($recData);

                if (in_array('audio_path', $prCols, true)) {
                    $this->ensurePublicFile($audioPath, "DEMO AUDIO: {$student->email}");
                }
            }
        }

        /**
         * ============================
         * PRACTICE RECORDINGS (Students)
         * ============================
         */
        if (Schema::hasTable('practice_recordings')) {
            $prCols = Schema::getColumnListing('practice_recordings');

            foreach ($students as $student) {
                // each student uploads 1–2 recordings
                $count = rand(1, 2);

                for ($i = 0; $i < $count; $i++) {
                    $audioPath = "practice_recordings/{$course->id}/{$student->id}/practice_" . uniqid() . ".m4a";

                    $recordingData = [
                        'course_id' => $course->id,
                        'lesson_id' => $lesson->id,
                        'student_id' => $student->id,

                        'title' => 'Practice Session',
                        'notes' => 'Working on scales and posture',

                        'audio_path' => $audioPath,
                        'audio_original_name' => basename($audioPath),
                        'audio_size_bytes' => rand(120000, 450000),
                        'audio_mime' => 'audio/m4a',

                        'submitted_at' => now()->subDays(rand(0, 7)),

                        // reviewed by instructor
                        'rating' => rand(6, 10),
                        'feedback' => 'Good tempo, focus on smoother transitions.',
                        'rated_by' => $instructor->id,
                        'rated_at' => now()->subDays(rand(0, 3)),
                    ];

                    // keep only existing columns
                    $recordingData = array_filter(
                        $recordingData,
                        fn ($v, $k) => in_array($k, $prCols, true),
                        ARRAY_FILTER_USE_BOTH
                    );

                    PracticeRecording::query()->create($recordingData);

                    // create dummy audio file so Storage::url() works
                    if (in_array('audio_path', $prCols, true)) {
                        $this->ensurePublicFile(
                            $audioPath,
                            "DEMO AUDIO FILE\nStudent: {$student->email}"
                        );
                    }
                }
            }
        }

    }

    private function ensurePublicFile(string $path, string $content): void
    {
        $disk = Storage::disk('public');

        if (!$disk->exists($path)) {
            $disk->put($path, $content);
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        /**
         * IMPORTANT:
         * Order matters because of foreign keys and observers.
         * - Users first (profiles auto-created by observer)
         * - Courses before enrollments, schedules, assignments
         */

        $this->call([
            UserSeeder::class,              // users + roles
            CourseSeeder::class,            // courses + topics
            InstructorCourseSeeder::class,  // course owners (user_id)
            AssignedCourseSeeder::class,    // teaching assignments
            CourseScheduleSeeder::class,    // weekly schedules
            LessonMaterialSeeder::class,    // lesson materials
            AssignmentSeeder::class,        // assignments + questions
            QuizAssignmentSeeder::class,    // guaranteed published quiz
            CourseEnrollSeeder::class,      // student enrollments
            AttendanceSeeder::class,        // attendance sessions + records
            CommentSeeder::class,           // comments & ratings
            DemoLmsSeeder::class,
            ChatSeeder::class,
        ]);
    }
}

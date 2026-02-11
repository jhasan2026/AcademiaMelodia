<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\LessonMaterial;
use App\Models\PracticeRecording;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PracticeRecordingFactory extends Factory
{
    protected $model = PracticeRecording::class;

    public function definition(): array
    {
        $fileName = $this->faker->slug() . '.m4a';

        return [
            'course_id' => Course::factory(),
            'lesson_id' => LessonMaterial::factory(),
            'student_id' => User::factory(),

            'title' => $this->faker->optional()->sentence(3),
            'notes' => $this->faker->optional()->sentence(10),

            'audio_path' => "practice_recordings/demo/{$fileName}",
            'audio_original_name' => $fileName,
            'audio_size_bytes' => $this->faker->numberBetween(50_000, 8_000_000),
            'audio_mime' => $this->faker->randomElement(['audio/m4a', 'audio/mpeg', 'audio/wav']),

            'rating' => null,
            'feedback' => null,
            'rated_by' => null,
            'rated_at' => null,

            'submitted_at' => now()->subDays($this->faker->numberBetween(0, 10)),
        ];
    }
}

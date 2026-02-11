<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\LessonMaterial;
use Illuminate\Database\Eloquent\Factories\Factory;

class LessonMaterialFactory extends Factory
{
    protected $model = LessonMaterial::class;

    public function definition(): array
    {
        $mimePool = [
            ['category' => 'document', 'mime' => 'application/pdf', 'ext' => 'pdf'],
            ['category' => 'document', 'mime' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'ext' => 'docx'],
            ['category' => 'audio',    'mime' => 'audio/mpeg', 'ext' => 'mp3'],
            ['category' => 'audio',    'mime' => 'audio/wav',  'ext' => 'wav'],
            ['category' => 'video',    'mime' => 'video/mp4',  'ext' => 'mp4'],
        ];

        $pick = $this->faker->randomElement($mimePool);
        $fileName = $this->faker->slug() . '.' . $pick['ext'];

        return [
            'course_id' => Course::factory(),
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->optional()->paragraph(),
            'file_path' => "lesson_materials/demo/{$fileName}",

            // if you added these columns
            'original_name' => $fileName,
            'size_bytes' => $this->faker->numberBetween(40_000, 5_000_000),
            'mime' => $pick['mime'],
            'category' => $pick['category'],
        ];
    }
}

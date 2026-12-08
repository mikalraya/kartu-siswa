<?php

namespace Database\Factories;

use App\Models\Grade;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Grade>
 */
class GradeFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'semester' => fake()->numberBetween(1, 6),
            'subject' => fake()->unique()->randomElement([
                'Matematika', 'Bahasa Indonesia', 'Bahasa Inggris', 'Pendidikan Pancasila',
                'Informatika', 'Projek Kreatif dan Kewirausahaan', 'Dasar-dasar Program Keahlian',
            ]),
            'score' => fake()->numberBetween(70, 98),
        ];
    }
}

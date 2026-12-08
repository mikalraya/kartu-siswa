<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nis' => (string) fake()->unique()->numberBetween(2300000, 2399999),
            'name' => fake()->name(),
            'kelas' => 'XII RPL 1',
            'jurusan' => 'Rekayasa Perangkat Lunak',
            'angkatan' => '2024',
            'is_public' => true,
            'show_grades' => false,
        ];
    }

    /** Siswa yang punya akun login (role siswa). */
    public function withAccount(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => User::factory()->siswa()->state(['name' => $attributes['name']]),
        ]);
    }
}

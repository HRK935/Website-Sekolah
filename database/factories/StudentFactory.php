<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Student;

class StudentFactory extends Factory
{
    protected $model = Student::class;

    public function definition()
    {
        return [
            'user_id' => null,
            'nisn' => $this->faker->unique()->numerify('9#####'),
            'nis' => $this->faker->unique()->numerify('1#####'),
            'nama_lengkap' => $this->faker->name(),
            'jenis_kelamin' => $this->faker->randomElement(['L', 'P']),
            'tanggal_lahir' => $this->faker->date(),
            'alamat' => $this->faker->address(),
            'class_id' => rand(1, 4),
        ];
    }
}

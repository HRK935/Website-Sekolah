<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Teacher;

class TeacherFactory extends Factory
{
    protected $model = Teacher::class;

    public function definition()
    {
        return [
            'user_id' => null,
            'nama_lengkap' => $this->faker->name(),
            'nip' => $this->faker->unique()->numerify('1987####'),
            'mapel_utama' => $this->faker->randomElement([
                'Matematika', 'IPA', 'IPS', 'Bahasa Inggris', 'Bahasa Indonesia'
            ]),
        ];
    }
}

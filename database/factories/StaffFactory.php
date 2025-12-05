<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Staff;

class StaffFactory extends Factory
{
    protected $model = Staff::class;

    public function definition()
    {
        return [
            'user_id' => null,
            'nama_lengkap' => $this->faker->name(),
            'jabatan' => $this->faker->randomElement([
                'TU', 'Satpam', 'BK', 'Kebersihan', 'Administrasi'
            ]),
        ];
    }
}

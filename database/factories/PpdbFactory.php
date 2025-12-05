<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Ppdb;

class PpdbFactory extends Factory
{
    protected $model = Ppdb::class;

    public function definition()
    {
        return [
            'nama_lengkap'   => $this->faker->name(),
            'asal_sekolah'   => $this->faker->randomElement([
                'SD Negeri 1', 'SD Negeri 2', 'SD Islam', 'SD Muhammadiyah', 'SD Swasta'
            ]),
            'alamat'         => $this->faker->address(),
            'no_hp'          => $this->faker->phoneNumber(),
            'status'         => $this->faker->randomElement(['pending', 'diterima', 'ditolak']),
        ];
    }
}

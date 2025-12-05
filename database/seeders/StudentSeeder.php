<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    public function run()
    {
        $siswaRoleId = Role::where('name', 'Siswa')->value('id');

        // contoh satu siswa
        $u = User::create([
            'username' => 'siswa1',
            'password' => Hash::make('password'),
            'role_id' => $siswaRoleId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Student::create([
            'user_id' => $u->id,
            'nisn' => '0001',
            'nis' => '1001',
            'nama_lengkap' => 'Siswa Satu',
            'jenis_kelamin' => 'L',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Staff;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class StaffSeeder extends Seeder
{
    public function run()
    {
        $staffRoleId = Role::where('name', 'Staff')->value('id');

        $u = User::create([
            'username' => 'staff1',
            'password' => Hash::make('password'),
            'role_id' => $staffRoleId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Staff::create([
            'user_id' => $u->id,
            'nama_lengkap' => 'Staff Satu',
            'jabatan' => 'TU',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}

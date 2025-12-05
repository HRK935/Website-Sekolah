<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Staff;
use App\Models\Role;
use Illuminate\Http\Request;

class AdminCreateController extends Controller
{
    // USER SECTION
    public function createUser()
    {
        $roles = Role::all();
        return view('admin.create.user', compact('roles'));
    }

    public function storeUser(Request $request)
    {
        // Basic validation
        $baseRules = [
            'username' => 'required|string|unique:users,username',
            'password' => 'required|string|min:6',
            'role_id' => 'required|exists:roles,id',
        ];

        $validatedBase = $request->validate($baseRules);

        $roleId = (int) $request->input('role_id');

        // Role-specific rules
        $roleRules = [];
        // For Admin, Guru, Siswa and Staff we want nama_lengkap and jenis_kelamin
        if (in_array($roleId, [1,2,3,4])) {
            $roleRules['nama_lengkap'] = 'required|string';
            $roleRules['jenis_kelamin'] = 'required|in:Laki-laki,Perempuan';
        } else {
            $roleRules['jenis_kelamin'] = 'nullable|in:Laki-laki,Perempuan';
        }

        if ($roleId === 2) { // Guru
            $roleRules['nip'] = 'nullable|string';
            $roleRules['mapel_utama'] = 'nullable|string';
        }

        if ($roleId === 3) { // Siswa
            $roleRules['nisn'] = 'required|string|unique:students,nisn';
            $roleRules['nis'] = 'required|string|unique:students,nis';
            $roleRules['tanggal_lahir'] = 'nullable|date';
            $roleRules['alamat'] = 'nullable|string';
        }

        if ($roleId === 4) { // Staff
            $roleRules['jabatan'] = 'nullable|string';
        }

        $validatedRole = $request->validate($roleRules);

        // Merge base + role validated data
        $validated = array_merge($validatedBase, $validatedRole);

        // Create user
        $userData = [
            'username' => $validated['username'],
            'password' => bcrypt($validated['password']),
            'role_id' => $roleId,
        ];

        if (isset($validated['jenis_kelamin'])) {
            $userData['jenis_kelamin'] = $validated['jenis_kelamin'];
        }

        // save nama_lengkap on users table for Admin/general users (migration added)
        if (isset($validated['nama_lengkap'])) {
            $userData['nama_lengkap'] = $validated['nama_lengkap'];
        }

        $user = User::create($userData);

        // Create role-specific resource/record if required
        if ($roleId === 2) { // Guru
            Teacher::create([
                'user_id' => $user->id,
                'nama_lengkap' => $validated['nama_lengkap'],
                'nip' => $validated['nip'] ?? null,
                'mapel_utama' => $validated['mapel_utama'] ?? null,
            ]);
            return redirect()->route('admin.table.index', 'teachers')->with('success', 'Guru berhasil dibuat');
        }

        if ($roleId === 3) { // Siswa
            Student::create([
                'user_id' => $user->id,
                'nama_lengkap' => $validated['nama_lengkap'],
                'nisn' => $validated['nisn'],
                'nis' => $validated['nis'],
                'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
                'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
            ]);
            return redirect()->route('admin.table.index', 'students')->with('success', 'Siswa berhasil dibuat');
        }

        if ($roleId === 4) { // Staff
            Staff::create([
                'user_id' => $user->id,
                'nama_lengkap' => $validated['nama_lengkap'],
                'jabatan' => $validated['jabatan'] ?? null,
            ]);
            return redirect()->route('admin.table.index', 'staff')->with('success', 'Staff berhasil dibuat');
        }

        // Admin or generic user
        return redirect()->route('admin.table.index', 'users')->with('success', 'User berhasil dibuat');
    }

    // STUDENT SECTION
    public function createStudent()
    {
        return view('admin.create.student');
    }

    public function storeStudent(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|unique:users,username',
            'password' => 'required|string|min:6',
            'nama_lengkap' => 'required|string',
            'nisn' => 'required|string|unique:students,nisn',
            'nis' => 'required|string|unique:students,nis',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
        ]);

        // Create user with role Siswa (ID 3)
        $user = User::create([
            'username' => $validated['username'],
            'password' => bcrypt($validated['password']),
            'role_id' => 3, // Siswa
            'jenis_kelamin' => $validated['jenis_kelamin'],
        ]);

        // Create student record
        Student::create([
            'user_id' => $user->id,
            'nama_lengkap' => $validated['nama_lengkap'],
            'nisn' => $validated['nisn'],
            'nis' => $validated['nis'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'alamat' => $validated['alamat'],
        ]);

        return redirect()->route('admin.table.index', 'students')->with('success', 'Siswa berhasil dibuat');
    }

    // TEACHER SECTION
    public function createTeacher()
    {
        return view('admin.create.teacher');
    }

    public function storeTeacher(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|unique:users,username',
            'password' => 'required|string|min:6',
            'nama_lengkap' => 'required|string',
            'nip' => 'nullable|string',
            'mapel_utama' => 'nullable|string',
        ]);

        // Create user with role Guru (ID 2)
        $user = User::create([
            'username' => $validated['username'],
            'password' => bcrypt($validated['password']),
            'role_id' => 2, // Guru
        ]);

        // Create teacher record
        Teacher::create([
            'user_id' => $user->id,
            'nama_lengkap' => $validated['nama_lengkap'],
            'nip' => $validated['nip'],
            'mapel_utama' => $validated['mapel_utama'],
        ]);

        return redirect()->route('admin.table.index', 'teachers')->with('success', 'Guru berhasil dibuat');
    }

    // STAFF SECTION
    public function createStaff()
    {
        return view('admin.create.staff');
    }

    public function storeStaff(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|unique:users,username',
            'password' => 'required|string|min:6',
            'nama_lengkap' => 'required|string',
            'jabatan' => 'nullable|string',
        ]);

        // Create user with role Staff (ID 4)
        $user = User::create([
            'username' => $validated['username'],
            'password' => bcrypt($validated['password']),
            'role_id' => 4, // Staff
        ]);

        // Create staff record
        Staff::create([
            'user_id' => $user->id,
            'nama_lengkap' => $validated['nama_lengkap'],
            'jabatan' => $validated['jabatan'],
        ]);

        return redirect()->route('admin.table.index', 'staff')->with('success', 'Staff berhasil dibuat');
    }
}

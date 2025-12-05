<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Staff;
use App\Models\Role;

class AuthController extends Controller
{
    // ============================
    // FORM LOGIN
    // ============================
    public function showLoginForm()
    {
        return view('login');
    }

    // ============================
    // PROSES LOGIN
    // ============================
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        if (Auth::attempt([
            'username' => $request->username,
            'password' => $request->password
        ])) {
            $user = Auth::user();

            // Redirect berdasarkan role
            switch ($user->role_id) {
                case 1:
                    return redirect()->route('admin.dashboard');
                case 2:
                    return redirect()->route('teacher.dashboard');
                case 3:
                    return redirect()->route('student.dashboard');
                case 4:
                    return redirect()->route('staff.dashboard');
                default:
                    Auth::logout();
                    return redirect()->back()->with('error', 'Role tidak dikenali.');
            }
        }

        return back()->with('error', 'Username atau password salah.');
    }

    // ============================
    // LOGOUT
    // ============================
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }


    // ============================
    // FORM REGISTER (HANYA ADMIN)
    // ============================
    public function showRegisterForm()
    {
        // Ensure essential roles exist so the register form has options
        $defaultRoles = ['Admin', 'Guru', 'Siswa', 'Staff'];
        foreach ($defaultRoles as $rname) {
            Role::firstOrCreate(['name' => $rname]);
        }

        $roles = Role::all();
        return view('register', compact('roles'));
    }


    // ============================
    // PROSES REGISTER
    // ============================
    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users',
            'password' => 'required',
            'role_id'  => 'required|exists:roles,id'
        ]);

        // Buat user dulu
        $user = User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role_id'  => $request->role_id
        ]);

        // Buat data tambahan berdasarkan role
        if ($request->role_id == 2) {
            // TEACHER (Guru)
            Teacher::create([
                'user_id' => $user->id,
                'nama_lengkap' => $request->nama_lengkap,
                'nip' => $request->nip,
                'mapel_utama' => $request->mapel_utama
            ]);
        }

        if ($request->role_id == 3) {
            // STUDENT (Siswa)
            Student::create([
                'user_id' => $user->id,
                'nisn' => $request->nisn,
                'nis' => $request->nis,
                'nama_lengkap' => $request->nama_lengkap,
                'jenis_kelamin' => $request->jenis_kelamin,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat' => $request->alamat,
            ]);
        }

        if ($request->role_id == 4) {
            // STAFF
            Staff::create([
                'user_id' => $user->id,
                'nama_lengkap' => $request->nama_lengkap,
                'jabatan' => $request->jabatan
            ]);
        }

        return redirect()->route('login')->with('success', 'Akun berhasil dibuat.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

/**
 * Class UserController
 * * Controller ini bertugas menangani operasi CRUD (Create, Read, Update, Delete)
 * untuk data User melalui API.
 */
class UserController extends Controller
{
    /**
     * Menampilkan daftar semua user.
     * Method: GET /api/users
     * * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        // Mengambil semua data user dari database.
        // with('role') digunakan untuk "Eager Loading".
        // Artinya: Kita mengambil data user SEKALIGUS data role-nya dalam satu query
        // supaya lebih hemat database query (menghindari masalah N+1).
        $users = User::with('role')->get();

        // Mengembalikan data dalam format JSON (standar untuk API)
        return response()->json($users);
    }

    /**
     * Menyimpan user baru ke database.
     * Method: POST /api/users  (atau route web untuk register)
     * * @param Request $request Data yang dikirim dari inputan form/API
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validasi umum (username, password, role_id) + nama_lengkap hadir di form
        $baseRules = [
            'username' => 'required|string|unique:users|max:255',
            'password' => 'required|string|min:6',
            'role_id'  => 'required|exists:roles,id',
            'nama_lengkap' => 'required|string|max:255',
        ];

        $validated = $request->validate($baseRules);

        // Tentukan role name untuk validasi role-specific
        $role = Role::find($validated['role_id']);
        $roleName = $role ? strtolower($role->name) : null;

        // Tambahkan validasi spesifik per role
        if ($roleName === 'siswa' || $roleName === 'student') {
            $request->validate([
                'nisn' => 'required|string|unique:students,nisn',
                'nis'  => 'required|string|unique:students,nis',
                'jenis_kelamin' => 'required|in:L,P',
                'tanggal_lahir' => 'nullable|date',
                'alamat' => 'nullable|string',
            ]);
        } elseif ($roleName === 'guru' || $roleName === 'teacher') {
            $request->validate([
                'nip' => 'nullable|string|unique:teachers,nip',
                'mapel_utama' => 'nullable|string',
            ]);
        } elseif ($roleName === 'staff') {
            $request->validate([
                'jabatan' => 'nullable|string',
            ]);
        }

        // Gunakan transaksi agar konsisten: user + related record dibuat bersama
        $result = DB::transaction(function () use ($request, $validated, $roleName) {
            $user = User::create([
                'username' => $validated['username'],
                'password' => Hash::make($validated['password']),
                'role_id'  => $validated['role_id'],
            ]);

            // Buat record role-specific
            if ($roleName === 'siswa' || $roleName === 'student') {
                Student::create([
                    'user_id' => $user->id,
                    'nisn' => $request->input('nisn'),
                    'nis' => $request->input('nis'),
                    'nama_lengkap' => $request->input('nama_lengkap'),
                    'jenis_kelamin' => $request->input('jenis_kelamin'),
                    'tanggal_lahir' => $request->input('tanggal_lahir'),
                    'alamat' => $request->input('alamat'),
                ]);
            } elseif ($roleName === 'guru' || $roleName === 'teacher') {
                Teacher::create([
                    'user_id' => $user->id,
                    'nama_lengkap' => $request->input('nama_lengkap'),
                    'nip' => $request->input('nip'),
                    'mapel_utama' => $request->input('mapel_utama'),
                ]);
            } elseif ($roleName === 'staff') {
                Staff::create([
                    'user_id' => $user->id,
                    'nama_lengkap' => $request->input('nama_lengkap'),
                    'jabatan' => $request->input('jabatan'),
                ]);
            } else {
                // jika role lain (mis. admin), tidak buat record tambahan
            }

            return $user->load('role');
        });

        // Jika request mengharapkan JSON, kembalikan JSON
        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => 'User created successfully',
                'data' => $result
            ], 201);
        }

        // Untuk form web: redirect kembali ke halaman login atau lainnya
        return redirect()->route('login')->with('success', 'Registrasi berhasil. Silakan login.');
    }

    /**
     * Menampilkan detail satu user spesifik.
     * Method: GET /api/users/{id}
     * * @param User $user Instance model User (otomatis dicari oleh Laravel via Route Model Binding)
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(User $user)
    {
        // Laravel otomatis mencari user berdasarkan ID di URL.
        // Jika ID tidak ditemukan, Laravel otomatis return 404 Not Found.

        // Kita hanya perlu me-load relasi 'role' dan mengembalikannya sebagai JSON.
        return response()->json($user->load('role'));
    }

    /**
     * Mengupdate data user yang sudah ada.
     * Method: PUT/PATCH /api/users/{id}
     * * @param Request $request Data baru yang dikirim
     * @param User $user Data user lama yang ingin diedit
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, User $user)
    {
        // 1. Validasi Input untuk Update
        $validated = $request->validate([
            // 'sometimes': Validasi hanya jalan jika field 'username' dikirim.
            // unique:users,username,'.$user->id:
            // Artinya: Username harus unik, TAPI kecualikan (ignore) user ini sendiri.
            // Jadi kalau user tidak ganti username, tidak akan dianggap error duplicate.
            'username' => 'sometimes|string|max:255|unique:users,username,' . $user->id,
            'password' => 'sometimes|string|min:6',
            'role_id'  => 'sometimes|exists:roles,id',
        ]);

        // 2. Cek apakah ada request penggantian password?
        if (isset($validated['password'])) {
            // Jika ada, hash password baru tersebut
            $validated['password'] = Hash::make($validated['password']);
        }

        // 3. Update data di database
        $user->update($validated);

        // 4. Mengembalikan respon sukses
        return response()->json([
            'message' => 'User updated successfully',
            // fresh('role') mengambil data user terbaru dari database beserta relasi role-nya
            // untuk memastikan data yang dikembalikan ke frontend adalah yang paling update.
            'data' => $user->fresh('role')
        ]);
    }

    /**
     * Menghapus user dari database.
     * Method: DELETE /api/users/{id}
     * * @param User $user
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(User $user)
    {
        // Menghapus data user
        $user->delete();

        // Mengembalikan pesan sukses
        return response()->json(['message' => 'User deleted']);
    }
}

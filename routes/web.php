<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminTableController;
use App\Http\Controllers\AdminCreateController;
use App\Http\Controllers\PagesController;
use App\Models\User;

// Dashboard (umum)
Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

// Pages routes
Route::get('/profil', [PagesController::class, 'profil'])->name('pages.profil');
Route::get('/fasilitas', [PagesController::class, 'fasilitas'])->name('pages.fasilitas');
Route::get('/prestasi', [PagesController::class, 'prestasi'])->name('pages.prestasi');
Route::get('/ppdb', [PagesController::class, 'ppdb'])->name('pages.ppdb');
Route::get('/kontak', [PagesController::class, 'kontak'])->name('pages.kontak');

// Login (form & proses)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// Logout (hanya untuk user yang terautentikasi)
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Register (form & proses) - sekarang bisa diakses publik
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');


// Dashboard berdasarkan role (view sudah dibuat menurut Anda)
Route::get('/admin', function () {
    $users = User::with('role')->orderBy('id')->get();
    return view('admin.dashboard', compact('users'));
})->middleware(['auth','role:1'])->name('admin.dashboard');
Route::post('/admin/profile', function () { return redirect()->back()->with('success', 'Profile updated'); })->middleware(['auth','role:1'])->name('admin.updateProfile');

// Admin user edit routes
Route::get('/admin/users/{user}/edit', [AdminController::class, 'edit'])->middleware(['auth','role:1'])->name('admin.users.edit');
Route::post('/admin/users/{user}', [AdminController::class, 'update'])->middleware(['auth','role:1'])->name('admin.users.update');
Route::delete('/admin/users/{user}', [AdminController::class, 'destroy'])->middleware(['auth','role:1'])->name('admin.users.destroy');

// Admin dedicated create routes (User, Student, Teacher, Staff)
Route::middleware(['auth','role:1'])->prefix('admin')->group(function () {
    // User create routes
    Route::get('/user/create', [AdminCreateController::class, 'createUser'])->name('admin.user.create');
    Route::post('/user', [AdminCreateController::class, 'storeUser'])->name('admin.user.store');
    
    // Student create routes
    Route::get('/student/create', [AdminCreateController::class, 'createStudent'])->name('admin.student.create');
    Route::post('/student', [AdminCreateController::class, 'storeStudent'])->name('admin.student.store');
    
    // Teacher create routes
    Route::get('/teacher/create', [AdminCreateController::class, 'createTeacher'])->name('admin.teacher.create');
    Route::post('/teacher', [AdminCreateController::class, 'storeTeacher'])->name('admin.teacher.store');
    
    // Staff create routes
    Route::get('/staff/create', [AdminCreateController::class, 'createStaff'])->name('admin.staff.create');
    Route::post('/staff', [AdminCreateController::class, 'storeStaff'])->name('admin.staff.store');
});

// Admin table CRUD routes (dynamic)
Route::middleware(['auth','role:1'])->prefix('admin/tables')->group(function () {
    Route::get('{table}', [AdminTableController::class, 'index'])->name('admin.table.index');
    Route::get('{table}/create', [AdminTableController::class, 'create'])->name('admin.table.create');
    Route::post('{table}', [AdminTableController::class, 'store'])->name('admin.table.store');
    Route::get('{table}/{id}/edit', [AdminTableController::class, 'edit'])->name('admin.table.edit');
    Route::post('{table}/{id}', [AdminTableController::class, 'update'])->name('admin.table.update');
    Route::delete('{table}/{id}', [AdminTableController::class, 'destroy'])->name('admin.table.destroy');
});

Route::get('/teacher', function () { return view('teacher.dashboard'); })->middleware(['auth','role:2'])->name('teacher.dashboard');
Route::post('/teacher/profile', function () { return redirect()->back()->with('success', 'Profile updated'); })->middleware(['auth','role:2'])->name('teacher.updateProfile');

Route::get('/student', function () { return view('student.dashboard'); })->middleware(['auth','role:3'])->name('student.dashboard');
Route::post('/student/profile', function () { return redirect()->back()->with('success', 'Profile updated'); })->middleware(['auth','role:3'])->name('student.updateProfile');

Route::get('/staff', function () { return view('staff.dashboard'); })->middleware(['auth','role:4'])->name('staff.dashboard');
Route::post('/staff/profile', function () { return redirect()->back()->with('success', 'Profile updated'); })->middleware(['auth','role:4'])->name('staff.updateProfile');

// Route::fallback(function () {
//     return redirect()->route('dashboard');
// });

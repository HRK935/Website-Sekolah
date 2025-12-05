<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\PpdbController;
use App\Http\Controllers\ClasseController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ExtracurricularController;
use App\Http\Controllers\StaffController;

Route::middleware('api')->group(function () {
	Route::apiResource('users', UserController::class);
	Route::apiResource('roles', RoleController::class);
	Route::apiResource('announcements', AnnouncementController::class);
	Route::apiResource('ppdb', PpdbController::class);
	Route::apiResource('classes', ClasseController::class);
	Route::apiResource('students', StudentController::class);
	Route::apiResource('teachers', TeacherController::class);
	Route::apiResource('subjects', SubjectController::class);
	Route::apiResource('schedules', ScheduleController::class);
	Route::apiResource('extracurriculars', ExtracurricularController::class);
	Route::apiResource('staffs', StaffController::class);
});

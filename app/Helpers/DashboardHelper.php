<?php

namespace App\Helpers;

class DashboardHelper
{
    public static function getDashboardRoute()
    {
        $user = auth()->user();
        
        if (!$user) {
            return route('home');
        }

        $roleId = $user->role_id;

        // Role mapping: Admin=1, Guru=2, Siswa=3, Staff=4
        switch ($roleId) {
            case 1:
                return route('admin.dashboard');
            case 2:
                return route('teacher.dashboard');
            case 3:
                return route('student.dashboard');
            case 4:
                return route('staff.dashboard');
            default:
                return route('home');
        }
    }

    public static function getDashboardName()
    {
        $user = auth()->user();
        
        if (!$user) {
            return 'Home';
        }

        $roleId = $user->role_id;

        switch ($roleId) {
            case 1:
                return 'Admin Dashboard';
            case 2:
                return 'Teacher Dashboard';
            case 3:
                return 'Student Dashboard';
            case 4:
                return 'Staff Dashboard';
            default:
                return 'Dashboard';
        }
    }
}

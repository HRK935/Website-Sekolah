<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeSchoolViews extends Command
{
    protected $signature = 'make:school-views';
    protected $description = 'Generate all Blade view files for the school management system';

    public function handle()
    {
        $views = [
            'dashboard.blade.php',

            'ppdb/index.blade.php',
            'ppdb/store.blade.php',

            'announcements/index.blade.php',
            'announcements/show.blade.php',

            // ADMIN RESOURCES
            'users/index.blade.php',
            'users/create.blade.php',
            'users/edit.blade.php',
            'users/show.blade.php',

            'roles/index.blade.php',
            'roles/create.blade.php',
            'roles/edit.blade.php',
            'roles/show.blade.php',

            'teachers/index.blade.php',
            'teachers/create.blade.php',
            'teachers/edit.blade.php',
            'teachers/show.blade.php',

            'students/index.blade.php',
            'students/create.blade.php',
            'students/edit.blade.php',
            'students/show.blade.php',

            'staffs/index.blade.php',
            'staffs/create.blade.php',
            'staffs/edit.blade.php',
            'staffs/show.blade.php',

            'classes/index.blade.php',
            'classes/create.blade.php',
            'classes/edit.blade.php',
            'classes/show.blade.php',

            'subjects/index.blade.php',
            'subjects/create.blade.php',
            'subjects/edit.blade.php',
            'subjects/show.blade.php',

            'schedules/index.blade.php',
            'schedules/create.blade.php',
            'schedules/edit.blade.php',
            'schedules/show.blade.php',

            'extracurriculars/index.blade.php',
            'extracurriculars/create.blade.php',
            'extracurriculars/edit.blade.php',
            'extracurriculars/show.blade.php',

            // ADMIN ANNOUNCEMENTS
            'announcements/admin/index.blade.php',
            'announcements/admin/create.blade.php',
            'announcements/admin/edit.blade.php',
            'announcements/admin/show.blade.php',
        ];

        foreach ($views as $view) {
            $path = resource_path("views/$view");

            if (!File::exists(dirname($path))) {
                File::makeDirectory(dirname($path), 0777, true);
            }

            if (!File::exists($path)) {
                File::put($path, "<!-- $view -->");
                $this->info("Created: $view");
            } else {
                $this->warn("Skipped (already exists): $view");
            }
        }

        $this->info("All view files generated successfully!");
    }
}

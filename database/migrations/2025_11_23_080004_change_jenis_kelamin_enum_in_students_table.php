<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Change enum to varchar first
        Schema::table('students', function (Blueprint $table) {
            $table->string('jenis_kelamin')->change();
        });

        // Update existing data
        DB::table('students')
            ->where('jenis_kelamin', 'L')
            ->update(['jenis_kelamin' => 'Laki-laki']);
        
        DB::table('students')
            ->where('jenis_kelamin', 'P')
            ->update(['jenis_kelamin' => 'Perempuan']);
    }

    public function down()
    {
        // Revert back to old format
        DB::table('students')
            ->where('jenis_kelamin', 'Laki-laki')
            ->update(['jenis_kelamin' => 'L']);
        
        DB::table('students')
            ->where('jenis_kelamin', 'Perempuan')
            ->update(['jenis_kelamin' => 'P']);

        Schema::table('students', function (Blueprint $table) {
            $table->enum('jenis_kelamin', ['L', 'P'])->change();
        });
    }
};

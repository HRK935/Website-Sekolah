<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('extracurriculars', function (Blueprint $table) {
            // Add pembina_id as foreign key to teachers table
            if (!Schema::hasColumn('extracurriculars', 'pembina_id')) {
                $table->foreignId('pembina_id')->nullable()->after('nama_ekskul')->constrained('teachers')->cascadeOnDelete();
            }
        });
    }

    public function down()
    {
        Schema::table('extracurriculars', function (Blueprint $table) {
            if (Schema::hasColumn('extracurriculars', 'pembina_id')) {
                $table->dropForeignIdFor('teachers');
            }
        });
    }
};

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Classe extends Model
{
    use HasFactory;

    protected $table = 'classes';
    protected $fillable = ['nama_kelas', 'tingkat', 'jurusan', 'wali_kelas'];

    public function waliKelas()
    {
        return $this->belongsTo(Teacher::class, 'wali_kelas');
    }

    public function students()
    {
        // pivot uses class_id (not classe_id) in the database
        return $this->belongsToMany(Student::class, 'class_student', 'class_id', 'student_id');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'class_id');
    }
}


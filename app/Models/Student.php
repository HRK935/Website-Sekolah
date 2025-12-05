<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'nisn', 'nis', 'nama_lengkap', 'jenis_kelamin', 'tanggal_lahir', 'alamat'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function classes()
    {
        // pivot uses class_id (classes) and student_id (students) in the database
        return $this->belongsToMany(Classe::class, 'class_student', 'student_id', 'class_id');
    }

    public function extracurriculars()
    {
        return $this->belongsToMany(Extracurricular::class, 'extracurricular_student');
    }
}


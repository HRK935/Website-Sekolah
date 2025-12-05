<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Extracurricular extends Model
{
    use HasFactory;

    protected $fillable = ['nama_ekskul', 'pembina_id', 'hari', 'jam'];

    public function pembina()
    {
        return $this->belongsTo(Teacher::class, 'pembina_id');
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'extracurricular_student');
    }
}


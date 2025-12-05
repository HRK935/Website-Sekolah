<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'nama_lengkap', 'nip', 'mapel_utama'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function classes()
    {
        return $this->hasMany(Classe::class, 'wali_kelas');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function extracurriculars()
    {
        return $this->hasMany(Extracurricular::class, 'pembina_id');
    }
}

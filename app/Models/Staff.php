<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Staff extends Model
{
    use HasFactory;

    // Tambahkan ini untuk menentukan nama tabel
    protected $table = 'staffs';

    protected $fillable = ['user_id', 'nama_lengkap', 'jabatan'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ppdb extends Model
{
    use HasFactory;

    protected $table = 'ppdb';
    protected $fillable = ['nama_lengkap', 'asal_sekolah', 'status'];
}

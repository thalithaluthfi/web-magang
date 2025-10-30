<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Magang extends Model
{
    use HasFactory;

    // Tambahkan field yang boleh diisi otomatis
    protected $fillable = [
        'nama',
        'email',
        'telepon',
        'alamat',
        'kampus',
        'jurusan',
        'surat_path',
        'status',
    ];
}

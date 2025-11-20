<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonalData extends Model
{
    use HasFactory;

    // TAMBAHKAN INI AGAR LARAVEL MENGIZINKAN DATA DISIMPAN
    protected $fillable = [
        'name',
        'title',
        'email',
        'photo_path',
        'summary',
        'phone',       // Tambahkan jika ada di migration
        'address',     // Tambahkan jika ada di migration
        'birth_date',  // Tambahkan jika ada di migration
        'nationality', // Tambahkan jika ada di migration
        'linkedin',    // Tambahkan jika ada di migration
        'github'       // Tambahkan jika ada di migration
    ];
}

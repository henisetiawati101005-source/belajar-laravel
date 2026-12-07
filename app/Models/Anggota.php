<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    // TAMBAHKAN BARIS INI
    protected $fillable = ['kode_anggota', 'nama', 'email', 'status'];
}
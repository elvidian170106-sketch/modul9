<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
    use HasFactory;

    // kolom-kolom yang boleh diisi secara massal
    protected $fillable = ['id', 'nama_lokasi', 'alamat', 'latitude', 'longitude'];
}
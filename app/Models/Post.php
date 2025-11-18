<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    // kolom-kolom yang boleh diisi secara massal
    protected $fillable = ['title', 'author', 'article'];
}
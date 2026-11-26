<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Ulasan;

class Ulasan extends Model
{
    protected $table = 'ulasans';

    protected $fillable = [
        'nama',
        'komentar',
        'created_at'
    ];
}


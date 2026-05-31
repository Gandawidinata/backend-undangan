<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Acara extends Model
{
    protected $fillable = [
    'jenis',
    'tanggal',
    'jam',
    'lokasi',
    'alamat',
    'google_maps'
];
}

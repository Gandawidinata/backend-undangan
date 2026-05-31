<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rsvp extends Model
{
   protected $fillable = [
    'tamu_id',
    'kehadiran',
    'jumlah_orang'
];

public function tamu()
{
    return $this->belongsTo(Tamu::class);
}
}

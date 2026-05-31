<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tamu extends Model
{
   public function rsvp()
{
    return $this->hasOne(Rsvp::class);
}
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rekening extends Model
{
    protected $table = 'rekenings';

    protected $guarded = [];

    public function mempelais()
    {
        return $this->belongsTo(
            Mempelai::class,
            'mempelai_id'
        );
    }
}
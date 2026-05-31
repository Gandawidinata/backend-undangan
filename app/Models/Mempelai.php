<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Rekening;

class Mempelai extends Model
{
    protected $fillable = [
        'nama_pria',
        'nama_wanita',
        'ayah_pria',
        'ibu_pria',
        'ayah_wanita',
        'ibu_wanita',
        'foto_pria',
        'foto_wanita',
        'deskripsi',

        // AKAD
        'lokasi_akad',
        'alamat_akad',
        'tanggal_akad',
        'jam_akad',

        // RESEPSI
        'lokasi_resepsi',
        'alamat_resepsi',
        'tanggal_resepsi',
        'jam_resepsi',

        // MAPS
        'google_maps',

        // KADO DIGITAL
        'nama_bank',
        'no_rekening',
        'atas_nama',
        'qris'
    ];

   public function rekenings()
{
    return $this->hasMany(
        Rekening::class,
        'mempelai_id'
    );
}
}
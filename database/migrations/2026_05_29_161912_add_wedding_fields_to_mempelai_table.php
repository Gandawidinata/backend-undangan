<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mempelais', function (Blueprint $table) {

            // TEMPAT ACARA
            $table->string('lokasi_akad')->nullable();
            $table->text('alamat_akad')->nullable();
            $table->date('tanggal_akad')->nullable();
            $table->time('jam_akad')->nullable();

            $table->string('lokasi_resepsi')->nullable();
            $table->text('alamat_resepsi')->nullable();
            $table->date('tanggal_resepsi')->nullable();
            $table->time('jam_resepsi')->nullable();

            // GOOGLE MAPS
            $table->text('google_maps')->nullable();

            // KADO DIGITAL
            $table->string('nama_bank')->nullable();
            $table->string('no_rekening')->nullable();
            $table->string('atas_nama')->nullable();
            $table->string('qris')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('mempelais', function (Blueprint $table) {

            $table->dropColumn([
                'lokasi_akad',
                'alamat_akad',
                'tanggal_akad',
                'jam_akad',

                'lokasi_resepsi',
                'alamat_resepsi',
                'tanggal_resepsi',
                'jam_resepsi',

                'google_maps',

                'nama_bank',
                'no_rekening',
                'atas_nama',
                'qris'
            ]);
        });
    }
};
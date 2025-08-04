<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('setting_id');
            $table->string('nama_masjid');
            $table->string('alamat_masjid');
            $table->string('running_teks');
            $table->string('kecepatan_teks');
            $table->string('durasi_slide');
            $table->string('koreksi_hijriah');
            $table->string('metode_perhitungan');
            $table->string('durasi_adzan');
            $table->time('shubuh');
            $table->time('dzuhur');
            $table->time('ashar');
            $table->time('maghrib');
            $table->time('isya');
            $table->string('garis_lintang');
            $table->string('garis_bujur');
            $table->string('zona_waktu');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('settings');
    }
};

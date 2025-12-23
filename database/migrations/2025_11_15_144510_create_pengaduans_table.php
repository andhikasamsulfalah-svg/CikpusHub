<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pelapor');
            $table->string('email');
            $table->string('telepon')->nullable();
            $table->string('judul_pengaduan');
            $table->text('isi_pengaduan');
            $table->string('kategori');

            // 🟢 alamat = nama desa / alamat singkat
            $table->string('alamat');

            // 🟢 lokasi = detail alamat kejadian (jalan, RT/RW, dsb)
            $table->string('lokasi');

            $table->string('bukti_foto')->nullable();
            $table->string('status')->default('belum_ditangani');
            $table->text('tindakan')->nullable();
            $table->string('kode_tracking')->unique();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pengaduans');
    }
};

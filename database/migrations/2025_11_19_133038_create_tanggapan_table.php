<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tanggapans', function (Blueprint $table) {
            $table->id();

            // foreign key ke tabel 'pengaduans'
            $table->foreignId('pengaduan_id')
                  ->constrained('pengaduans')
                  ->onDelete('cascade');

            // foreign key ke tabel 'users'
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            $table->text('isi_tanggapan');
            $table->string('lampiran')->nullable();
            $table->boolean('internal')->default(false); // true = catatan internal
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tanggapans');
    }
};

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
        Schema::create('peminjamen', function (Blueprint $table) {
            $table->id('id_peminjaman');
            $table->unsignedBigInteger('id_anggota');
            $table->date('tgl_dipinjam');
            $table->date('tgl_jatuh_tempo');
            $table->enum('status_pinjam', ['dipinjam', 'dikembalikan'])->default('dipinjam');
            $table->timestamps();

            //Relasi
            $table->foreign('id_anggota')
            ->references('id_anggota')
            ->on('anggota')
            ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('peminjamen');
    }
};

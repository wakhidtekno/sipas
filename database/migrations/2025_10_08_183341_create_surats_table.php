<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('surats', function (Blueprint $table) {
            $table->mediumIncrements('id');
            $table->string('nomor_surat', 50);
            $table->string('dari');
            $table->string('kepada');
            $table->string('perihal');
            $table->tinyInteger('lampiran');
            $table->date('tanggal_surat');
            $table->date('tanggal_diterima')->nullable();
            $table->string('file');
            $table->longText('uraian')->nullable();
            $table->enum('tembusan', ['y','n']);
            $table->enum('tipe', ['surat masuk', 'surat keluar']);
            $table->enum('jangkauan', ['internal', 'eksternal']);
            $table->enum('visibility', ['public', 'private']);
            $table->unsignedSmallInteger('jenis_id');
            $table->foreign('jenis_id')->references('id')->on('jenis')->onDelete('cascade');
            $table->unsignedTinyInteger('sifat_id');
            $table->foreign('sifat_id')->references('id')->on('sifats')->onDelete('cascade');
            $table->unsignedTinyInteger('status_id');
            $table->foreign('status_id')->references('id')->on('statuses')->onDelete('cascade');
            $table->unsignedSmallInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surats');
    }
};

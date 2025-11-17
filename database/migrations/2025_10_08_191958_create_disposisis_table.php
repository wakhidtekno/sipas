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
        Schema::create('disposisis', function (Blueprint $table) {
            $table->mediumIncrements('id');
            $table->string('dari');
            $table->string('kepada');
            $table->date('tanggal');
            $table->longText('isi');
            $table->string('catatan');
            $table->unsignedMediumInteger('surat_id');
            $table->foreign('surat_id')->references('id')->on('surats')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disposisis');
    }
};

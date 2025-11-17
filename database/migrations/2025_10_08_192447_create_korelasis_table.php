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
        Schema::create('korelasis', function (Blueprint $table) {
            $table->mediumIncrements('id');
            $table->unsignedMediumInteger('surat_id');
            $table->foreign('surat_id')->references('id')->on('surats')->onDelete('cascade');
            $table->unsignedMediumInteger('surat_korelasi_id');
            $table->foreign('surat_korelasi_id')->references('id')->on('surats')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('korelasis');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('perbaikan', function (Blueprint $table) {
            $table->id();

            // Data sesuai permintaan
            $table->date('tanggal');
            $table->string('nama_teknisi');
            $table->decimal('km_awal', 8, 2)->nullable();
            $table->decimal('km_akhir', 8, 2)->nullable();
            $table->string('lokasi');
            $table->text('deskripsi');

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('tanggal');
            $table->index('nama_teknisi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perbaikan');
    }
};

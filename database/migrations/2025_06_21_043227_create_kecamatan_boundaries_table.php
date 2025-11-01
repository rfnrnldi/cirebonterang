<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('kecamatan_boundaries', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kecamatan_id');
            $table->json('boundary_coordinates'); // Koordinat boundary dalam format Leaflet [[lat, lng], ...]
            $table->string('color')->default('#007bff'); // Warna untuk visualisasi
            $table->enum('source', ['manual', 'openstreetmap', 'generated', 'import'])->default('manual');
            $table->string('source_query')->nullable(); // Query yang digunakan untuk download
            $table->decimal('importance', 3, 2)->nullable(); // Importance score dari OSM
            $table->json('metadata')->nullable(); // Metadata tambahan
            $table->timestamp('downloaded_at')->nullable(); // Kapan di-download
            $table->timestamps();

            $table->foreign('kode_kecamatan_id')
                ->references('kode_kecamatan')
                ->on('kecamatans')
                ->onDelete('cascade');

            $table->index('kode_kecamatan_id');
            $table->index('source');
        });
    }

    public function down()
    {
        Schema::dropIfExists('kecamatan_boundaries');
    }
};

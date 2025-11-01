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
            $table->json('boundary_coordinates'); // untuk menyimpan koordinat boundary dalam format GeoJSON
            $table->string('color')->default('#3388ff'); // warna boundary untuk visualisasi
            $table->timestamps();

            $table->foreign('kode_kecamatan_id')
                ->references('kode_kecamatan')
                ->on('kecamatans')
                ->onDelete('cascade');

            $table->index('kode_kecamatan_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('kecamatan_boundaries');
    }
};

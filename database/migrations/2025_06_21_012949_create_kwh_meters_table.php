<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('kwh_meters', function (Blueprint $table) {
            $table->id();
            $table->string('idpel_kwh')->unique();
            $table->string('tempat_kwh');
            $table->string('nama_gardu')->nullable();
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->string('kode_kecamatan_id');
            $table->enum('status', ['active', 'maintenance', 'inactive'])->default('active');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->foreign('kode_kecamatan_id')
                ->references('kode_kecamatan')
                ->on('kecamatans')
                ->onDelete('cascade');

            $table->index(['latitude', 'longitude']);
            $table->index('kode_kecamatan_id');
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('kwh_meters');
    }
};

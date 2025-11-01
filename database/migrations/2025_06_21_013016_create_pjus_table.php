<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('pjus', function (Blueprint $table) {
            $table->id();

            // Field untuk data lama dan baru
            $table->string('lokasi_pju')->nullable(); // untuk data lama
            $table->string('uraian')->nullable(); // untuk data baru (lokasi)

            // Koordinat (gunakan field yang sama untuk kedua jenis data)
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();

            // Relasi kecamatan
            $table->string('kode_kecamatan_id')->nullable(); // bisa null untuk data baru yang belum dipetakan

            // Relasi KWh (hanya untuk data lama)
            $table->string('idpel_kwh_id')->nullable();

            // Field untuk data baru
            $table->string('jenis_sarana')->default('PJU');
            $table->year('tahun_pengadaan')->nullable();
            $table->string('sumber_dana')->nullable();
            $table->string('nomor_inv')->nullable();
            $table->string('f1')->nullable(); // jenis tiang
            $table->string('f10')->nullable(); // jenis lampu/watt
            $table->string('ukuran')->nullable(); // tinggi tiang
            $table->string('url_foto')->nullable();

            // Status dan kondisi
            $table->enum('status', ['active', 'maintenance', 'inactive'])->default('active');
            $table->enum('kondisi', ['baik', 'rusak', 'perbaikan'])->default('baik');

            // Field tambahan
            $table->text('description')->nullable();
            $table->date('last_maintenance')->nullable();

            // Field untuk menandai sumber data
            $table->enum('data_source', ['legacy', 'new'])->default('legacy');

            $table->timestamps();

            // Foreign keys
            $table->foreign('kode_kecamatan_id')
                ->references('kode_kecamatan')
                ->on('kecamatans')
                ->onDelete('set null'); // ubah ke set null agar data baru tidak terhapus

            $table->foreign('idpel_kwh_id')
                ->references('idpel_kwh')
                ->on('kwh_meters')
                ->onDelete('set null');

            // Indexes
            $table->index(['latitude', 'longitude']);
            $table->index('kode_kecamatan_id');
            $table->index('status');
            $table->index('kondisi');
            $table->index('data_source');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pjus');
    }
};

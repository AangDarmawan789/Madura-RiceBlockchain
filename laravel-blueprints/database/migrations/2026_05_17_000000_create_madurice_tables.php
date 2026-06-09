<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->string('id_user', 50)->primary();
            $table->string('username', 50)->unique();
            $table->string('password', 255);
            $table->enum('role', ['Petani', 'Blantik', 'Pemilik_RMU', 'Distributor', 'Regulator']);
            $table->enum('kabupaten', ['Bangkalan', 'Sampang', 'Pamekasan', 'Sumenep']);
            $table->string('x509_cert', 500)->nullable()->comment('Certificate for Fabric CA Validation (BR-01)');
            $table->timestamps();
        });

        Schema::create('hulu_panen', function (Blueprint $table) {
            $table->string('id_panen', 50)->primary();
            $table->string('id_user', 50);
            $table->string('varietas', 50);
            $table->float('berat_gabah_mentah');
            $table->date('tanggal_panen');
            $table->text('biaya_pupuk_rahasia')->comment('Data Terenkripsi (Co-use & Non-ownership)');
            $table->string('lokasi_lahan', 100);
            $table->string('hash_offchain', 64)->nullable()->comment('SHA-256 Hash of this record (BR-07)');
            $table->timestamps();

            $table->foreign('id_user')->references('id_user')->on('users')->onDelete('cascade');
        });

        Schema::create('produksi_milling', function (Blueprint $table) {
            $table->string('id_milling', 50)->primary();
            $table->string('id_panen', 50)->comment('Reference to Channel 1 (BR-03)');
            $table->string('batch_id', 50)->unique()->comment('Blockchain Key (BR-05)');
            $table->float('berat_beras_bersih');
            $table->float('kadar_air')->comment('Validation 12-14% (BR-04)');
            $table->float('broken_rice_rate');
            $table->text('biaya_operasional_rahasia')->comment('Data Terenkripsi (Co-use & Non-ownership)');
            $table->string('hash_offchain', 64)->nullable()->comment('SHA-256 Hash of this record (BR-07)');
            $table->timestamps();

            $table->foreign('id_panen')->references('id_panen')->on('hulu_panen')->onDelete('cascade');
        });

        Schema::create('distribusi_hilir', function (Blueprint $table) {
            $table->string('id_distribusi', 50)->primary();
            $table->string('batch_id', 50)->comment('Reference to Channel 2 (BR-02)');
            $table->string('no_kendaraan', 20);
            $table->string('nama_driver', 100);
            $table->date('tanggal_pengiriman');
            $table->string('kabupaten_tujuan', 50);
            $table->text('biaya_angkut_rahasia')->comment('Data Terenkripsi (Co-use & Non-ownership)');
            $table->string('hash_offchain', 64)->nullable()->comment('SHA-256 Hash of this record (BR-07)');
            $table->timestamps();

            $table->foreign('batch_id')->references('batch_id')->on('produksi_milling')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('distribusi_hilir');
        Schema::dropIfExists('produksi_milling');
        Schema::dropIfExists('hulu_panen');
        Schema::dropIfExists('users');
    }
};

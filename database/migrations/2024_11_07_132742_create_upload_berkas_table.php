<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUploadBerkasTable extends Migration
{
    public function up()
    {
        Schema::create('upload_berkas', function (Blueprint $table) {
            $table->id('id_upload');
            $table->unsignedBigInteger('id_pengupload');
            $table->unsignedBigInteger('id_user');
            $table->enum('kode_file', ['1', '2', '3']); // 1=CV, 2=F02, 3=F03
            $table->string('nama_berkas');
            $table->string('path_berkas');
            $table->string('tipe_berkas', 50);
            $table->bigInteger('ukuran_berkas');
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->text('keterangan')->nullable();
            $table->string('hash_file');
            $table->timestamp('waktu_upload')->useCurrent();
            $table->timestamp('waktu_verifikasi')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes & Foreign Keys
            $table->foreign('id_pengupload')->references('id')->on('users');
            $table->foreign('id_user')->references('id')->on('users');
            $table->index(['kode_file', 'status']);
        });
    }

    public function down()
    {
        Schema::table('upload_berkas', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
}
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $t) {
            $t->id();
            $t->string('nama_perusahaan', 150);
            $t->string('nama_pemilik', 100);
            $t->string('email')->unique();
            $t->unsignedInteger('jumlah_karyawan');
            $t->json('jenis_barang');
            $t->string('db_driver');                // sqlite | mysql | pgsql
            $t->string('db_host')->nullable();
            $t->unsignedInteger('db_port')->nullable();
            $t->string('db_database');
            $t->string('db_username')->nullable();
            $t->string('db_password')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('tenants'); }
};

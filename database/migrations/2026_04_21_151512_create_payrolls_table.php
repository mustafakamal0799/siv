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
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();

            // relasi ke users (karyawan)
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // periode gaji (contoh: 2026-01)
            $table->string('periode');

            // data kerja
            $table->integer('hari_kerja')->default(0);
            $table->integer('total_telat')->default(0);
            $table->integer('total_lembur')->default(0);

            // nominal
            $table->decimal('gaji_pokok', 15, 0)->default(0);
            $table->decimal('potongan', 15, 0)->default(0);
            $table->decimal('lembur_uang', 15, 0)->default(0);
            $table->decimal('total_gaji', 15, 0)->default(0);

            // status pembayaran
            $table->date('tanggal_bayar')->nullable();
            $table->enum('status', ['draft','dibayar'])->default('draft');

            $table->timestamps();

            // biar 1 user cuma punya 1 payroll per bulan
            $table->unique(['user_id','periode']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payrolls');
    }
};

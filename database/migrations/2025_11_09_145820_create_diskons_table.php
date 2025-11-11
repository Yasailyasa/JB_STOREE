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
        Schema::create('diskons', function (Blueprint $table) {
            $table->id();
            $table->string('nama_diskon');
            $table->text('deskripsi')->nullable();
            $table->decimal('persentase_diskon', 5, 2)->nullable(); // diskon dalam persen (0.00 - 100.00)
            $table->decimal('nilai_diskon', 10, 2)->nullable(); // diskon dalam rupiah (opsional)
            $table->date('tanggal_mulai');
            $table->date('tanggal_berakhir');
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('produk_id')->nullable(); // jika diskon spesifik produk
            $table->foreign('produk_id')->references('id')->on('produks')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diskons');
    }
};

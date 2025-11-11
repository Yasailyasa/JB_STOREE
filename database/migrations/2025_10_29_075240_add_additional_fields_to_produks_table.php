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
        Schema::table('produks', function (Blueprint $table) {
            $table->decimal('harga_jual', 10, 2)->after('harga');
            $table->decimal('diskon', 5, 2)->default(0)->after('harga_jual');
            $table->string('jenis_produk')->after('diskon');
            $table->integer('stok_awal')->after('stok');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->dropColumn(['harga_jual', 'diskon', 'jenis_produk', 'stok_awal']);
        });
    }
};

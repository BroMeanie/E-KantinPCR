<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('gambar')->nullable()->after('deskripsi');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('pembeli_no_hp', 20)->nullable();
            $table->string('bukti_pengantaran')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['pembeli_no_hp', 'bukti_pengantaran']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('gambar');
        });
    }
};

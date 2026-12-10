<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('alasan_batal', 200)->nullable()->after('catatan');
            $table->string('dibatalkan_oleh', 20)->nullable()->after('alasan_batal'); // pembeli | penjual
        });

        Schema::table('users', function (Blueprint $table) {
            // Status ketersediaan driver, tersimpan di database (bukan sesi).
            $table->boolean('driver_tersedia')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('driver_tersedia'));
        Schema::table('orders', fn (Blueprint $table) => $table->dropColumn(['alasan_batal', 'dibatalkan_oleh']));
    }
};

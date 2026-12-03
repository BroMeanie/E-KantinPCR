<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // aktif = boleh login, menunggu = menunggu persetujuan admin, ditolak = pendaftaran ditolak
            $table->string('status', 20)->default('aktif')->index();
            $table->string('nim', 20)->nullable()->unique();
            $table->string('no_hp', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['nim']);
            $table->dropIndex(['status']);
            $table->dropColumn(['status', 'nim', 'no_hp']);
        });
    }
};

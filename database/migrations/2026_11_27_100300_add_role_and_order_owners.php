<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('pembeli')->index();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('pembeli_id')->nullable()->after('stan_id')->constrained('users')->nullOnDelete();
            $table->foreignId('driver_id')->nullable()->after('pembeli_id')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pembeli_id');
            $table->dropConstrainedForeignId('driver_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};

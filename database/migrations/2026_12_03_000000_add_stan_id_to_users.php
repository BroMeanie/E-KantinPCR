<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('stan_id')->nullable()->constrained('stan')->nullOnDelete();
        });

        // Tautkan penjual lama ke stan yang namanya sama dengan nama toko mereka.
        foreach (DB::table('users')->where('role', 'penjual')->whereNotNull('nama_toko')->get() as $user) {
            $stanId = DB::table('stan')->where('nama_stan', $user->nama_toko)->value('id');

            if ($stanId) {
                DB::table('users')->where('id', $user->id)->update(['stan_id' => $stanId]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('stan_id');
        });
    }
};

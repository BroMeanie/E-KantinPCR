<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stan_id')->constrained('stan')->cascadeOnDelete();
            $table->string('nomor', 30)->unique();
            $table->string('pembeli', 100);
            $table->string('tujuan', 180);
            $table->decimal('total', 12, 2)->default(0);
            $table->decimal('biaya_antar', 12, 2)->default(4000);
            $table->string('status', 30)->default('menunggu_konfirmasi');
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

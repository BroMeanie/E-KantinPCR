<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stan_id')->constrained('stan')->cascadeOnDelete();
            $table->string('nama_produk', 120);
            $table->string('kategori', 40)->default('Makanan');
            $table->text('deskripsi')->nullable();
            $table->decimal('harga', 12, 2);
            $table->unsignedInteger('stok')->default(0);
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
            $table->index(['stan_id', 'is_aktif']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

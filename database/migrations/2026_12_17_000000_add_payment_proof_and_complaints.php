<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // belum_bayar | menunggu_verifikasi | lunas | bukti_ditolak
            $table->string('status_bayar', 24)->default('belum_bayar')->after('status');
            $table->string('bukti_pembayaran')->nullable()->after('status_bayar');
            $table->string('catatan_bayar', 200)->nullable()->after('bukti_pembayaran');
        });

        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->string('kategori', 24);
            $table->text('isi');
            $table->string('status', 16)->default('baru'); // baru | diproses | selesai
            $table->text('tanggapan')->nullable();
            $table->timestamp('ditanggapi_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduan');
        Schema::table('orders', fn (Blueprint $table) => $table->dropColumn(['status_bayar', 'bukti_pembayaran', 'catatan_bayar']));
    }
};

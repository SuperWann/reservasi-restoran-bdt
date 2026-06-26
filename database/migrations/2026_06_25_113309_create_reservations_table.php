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
    Schema::create('reservations', function (Blueprint $table) {
        $table->id();
        $table->string('nama_pelanggan');
        $table->string('no_telepon');
        $table->integer('jumlah_tamu');
        $table->dateTime('tanggal_reservasi');
        $table->foreignId('table_id')->constrained('tables');
        $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending');
        $table->text('catatan')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};

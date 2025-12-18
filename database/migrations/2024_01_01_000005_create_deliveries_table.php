<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 50)->unique();
            $table->date('tanggal');
            $table->foreignId('origin_id')->constrained('locations')->onDelete('cascade');
            $table->foreignId('destination_id')->constrained('locations')->onDelete('cascade');
            $table->foreignId('driver_id')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('status', ['pending', 'in_progress', 'delivered', 'cancelled'])->default('pending');
            $table->text('catatan')->nullable();
            $table->decimal('total_jarak', 8, 2)->nullable(); // Hasil kalkulasi Dijkstra
            $table->integer('estimasi_waktu')->nullable(); // Hasil kalkulasi Dijkstra dalam menit
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};

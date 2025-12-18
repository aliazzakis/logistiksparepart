<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel routes menyimpan jarak dan waktu tempuh antar lokasi
        // Ini digunakan sebagai graph untuk algoritma Dijkstra
        Schema::create('routes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('origin_id')->constrained('locations')->onDelete('cascade');
            $table->foreignId('destination_id')->constrained('locations')->onDelete('cascade');
            $table->decimal('jarak_km', 8, 2)->default(0); // Jarak dalam kilometer
            $table->integer('waktu_tempuh_menit')->default(0); // Waktu dalam menit
            $table->timestamps();
            
            // Unique constraint untuk kombinasi origin-destination
            $table->unique(['origin_id', 'destination_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('routes');
    }
};

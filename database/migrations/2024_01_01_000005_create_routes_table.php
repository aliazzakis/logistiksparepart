<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('routes', function (Blueprint $table) {
            $table->id();
            $table->string('origin_type', 50); // 'depot' atau 'customer'
            $table->unsignedBigInteger('origin_id');
            $table->string('destination_type', 50);
            $table->unsignedBigInteger('destination_id');
            $table->decimal('jarak_km', 8, 2);
            $table->integer('waktu_tempuh_menit');
            $table->timestamps();

            $table->index(['origin_type', 'origin_id']);
            $table->index(['destination_type', 'destination_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('routes');
    }
};

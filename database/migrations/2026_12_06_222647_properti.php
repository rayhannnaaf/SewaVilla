<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properti', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('nama', 120);
            $table->string('kota', 80);
            $table->enum('tipe', ['villa', 'rumah', 'kamar', 'apartemen'])->default('villa');
            $table->unsignedInteger('harga_malam');
            $table->unsignedTinyInteger('kapasitas')->default(2);
            $table->text('deskripsi')->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properti');
    }
};
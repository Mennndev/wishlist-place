<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama tempat
            $table->string('location'); // Lokasi (kota/negara)
            $table->text('description')->nullable(); // Deskripsi
            $table->string('image')->nullable(); // Path gambar
            $table->enum('status', ['pending', 'visited'])->default('pending'); // Status kunjungan
            $table->integer('priority')->default(0); // Urutan prioritas (opsional)
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes(); // Soft delete untuk safety

            // Index untuk performa
            $table->index('status');
            $table->index('priority');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlists');
    }
};

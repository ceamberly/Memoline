<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('memory_photos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('memory_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('path');
            $table->string('original_name')->nullable();
            $table->string('mime_type')->nullable();

            // Urutan foto di dalam slideshow.
            $table->unsignedInteger('sort_order')->default(0);

            // Tanggal dan waktu foto diambil berdasarkan EXIF.
            $table->dateTime('captured_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('memory_photos');
    }
};
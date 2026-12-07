<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carousels', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->dateTime('starts_at');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('carousel_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('carousel_id')->constrained()->cascadeOnDelete();
            $table->string('file_path');
            $table->string('original_name');
            $table->string('media_type', 10);
            $table->unsignedSmallInteger('duration_seconds');
            $table->unsignedSmallInteger('position');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carousel_items');
        Schema::dropIfExists('carousels');
    }
};

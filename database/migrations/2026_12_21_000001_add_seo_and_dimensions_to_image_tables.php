<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('images', function (Blueprint $table) {
            $table->string('alt_text')->nullable();
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->unsignedInteger('width_2')->nullable();
            $table->unsignedInteger('height_2')->nullable();
            $table->unsignedInteger('width_3')->nullable();
            $table->unsignedInteger('height_3')->nullable();
        });

        Schema::table('carousel_items', function (Blueprint $table) {
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
        });

        Schema::table('project_albums', function (Blueprint $table) {
            $table->unsignedInteger('governor_photo_width')->nullable();
            $table->unsignedInteger('governor_photo_height')->nullable();
        });

        Schema::table('project_album_images', function (Blueprint $table) {
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('project_album_images', function (Blueprint $table) {
            $table->dropColumn(['width', 'height']);
        });

        Schema::table('project_albums', function (Blueprint $table) {
            $table->dropColumn(['governor_photo_width', 'governor_photo_height']);
        });

        Schema::table('carousel_items', function (Blueprint $table) {
            $table->dropColumn(['width', 'height']);
        });

        Schema::table('images', function (Blueprint $table) {
            $table->dropColumn([
                'alt_text',
                'width',
                'height',
                'width_2',
                'height_2',
                'width_3',
                'height_3',
            ]);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_albums', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('year')->unique();
            $table->string('governor_name', 160);
            $table->string('governor_photo');
            $table->text('governor_description')->nullable();
            $table->text('corporation_description')->nullable();
            $table->text('guard_description')->nullable();
            $table->string('layout', 32)->default('editorial');
            $table->boolean('is_current')->default(false);
            $table->timestamps();
        });

        Schema::create('project_album_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_album_id')->constrained()->cascadeOnDelete();
            $table->string('section', 24);
            $table->string('file_path');
            $table->string('alt_text')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['project_album_id', 'section', 'sort_order']);
        });

        $now = now();
        $albumId = DB::table('project_albums')->insertGetId([
            'year' => 2026,
            'governor_name' => 'Jeisson Chalpartar',
            'governor_photo' => 'images/gobernador.jpeg',
            'governor_description' => 'Lideramos con responsabilidad, identidad y compromiso hacia nuestra comunidad.',
            'corporation_description' => 'Fortalecemos nuestras raíces ancestrales, promoviendo el respeto, la identidad cultural y el desarrollo integral de nuestra comunidad.',
            'guard_description' => 'Protección, autonomía y defensa del territorio.',
            'layout' => 'editorial',
            'is_current' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('project_album_images')->insert([
            [
                'project_album_id' => $albumId,
                'section' => 'corporation',
                'file_path' => 'images/corporacion.jpeg',
                'alt_text' => 'Corporación del Resguardo Indígena de Yascual',
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'project_album_id' => $albumId,
                'section' => 'guardia',
                'file_path' => 'images/guardia.jpeg',
                'alt_text' => 'Guardia Indígena protegiendo el territorio de Yascual',
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'project_album_id' => $albumId,
                'section' => 'guardia',
                'file_path' => 'images/guardia1.jpeg',
                'alt_text' => 'Integrantes de la Guardia Indígena de Yascual',
                'sort_order' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'project_album_id' => $albumId,
                'section' => 'guardia',
                'file_path' => 'images/guardia3.jpeg',
                'alt_text' => 'Autoridades y Guardia Indígena del Resguardo de Yascual',
                'sort_order' => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('project_album_images');
        Schema::dropIfExists('project_albums');
    }
};

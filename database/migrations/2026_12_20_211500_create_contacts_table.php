<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('name', 160);
            $table->string('position', 120);
            $table->string('phone', 40);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        DB::table('contacts')->insert([
            ['name' => 'Jeisson Chalpartar', 'position' => 'Gobernador', 'phone' => '310 743 4494', 'sort_order' => 1, 'is_active' => true],
            ['name' => 'Esteban Getial', 'position' => 'Secretario', 'phone' => '323 361 9773', 'sort_order' => 2, 'is_active' => true],
            ['name' => 'Willian Sanchez', 'position' => 'Tesorero', 'phone' => '312 732 5381', 'sort_order' => 3, 'is_active' => true],
            ['name' => 'Jhonatan Altamirano', 'position' => 'Secretario de Educación y Cultura', 'phone' => '315 815 8361', 'sort_order' => 4, 'is_active' => true],
            ['name' => 'Viviana Benavides', 'position' => 'Secretaria de Salud', 'phone' => '320 745 4675', 'sort_order' => 5, 'is_active' => true],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};

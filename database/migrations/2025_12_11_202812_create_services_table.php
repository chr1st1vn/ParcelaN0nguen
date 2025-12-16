<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();

            $table->string('title');                 // MATRIMONIOS, PASEOS DE CURSO, etc.
            $table->string('slug')->unique();        // matrimonios, paseos-de-curso
            $table->string('subtitle')->nullable();  // Opcional: frase cortita
            $table->text('description')->nullable(); // Descripción más larga

            $table->string('image_path');            // ruta en storage: services/...

            $table->string('link_label')->nullable(); // Ej: "Ver galería", "Cotizar"
            $table->string('link_url')->nullable();   // URL opcional

            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};

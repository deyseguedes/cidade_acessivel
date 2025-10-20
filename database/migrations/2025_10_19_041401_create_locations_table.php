<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();

            // 1. Tipo de acessibilidade
            // Sugestão: usar ENUM para tipos predefinidos.
            $table->enum('accessibility_type', ['visual', 'cadeirante', 'auditiva', 'outros'])->nullable()->comment('Tipo de acessibilidade oferecida no local.');

            // 2. Endereço da API Street View Static (URL)
            // A URL pode ser longa, então usamos text.
            $table->text('street_view_url')->nullable()->comment('URL da Street View Static API para o local.');

            // 3. Opcional: Campos de Latitude e Longitude (para facilitar a construção da URL)
            // É altamente recomendável armazenar Lat/Lng em vez de apenas a URL.
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();

            // 4. Cadastro da imagem (se você fizer upload de uma)
            $table->string('image_path')->nullable()->comment('Caminho para a imagem cadastrada (upload próprio).');

            // 5. Campo para descrição da imagem (para acessibilidade - Alt Text)
            $table->text('image_description')->nullable()->comment('Descrição da imagem para acessibilidade (alt text).');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};

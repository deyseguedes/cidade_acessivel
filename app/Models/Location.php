<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    /**
     * Os atributos que são 'mass assignable'.
     * O $fillable é NECESSÁRIO para poder usar o Location::create($request->all()) ou $location->update($data).
     * Caso contrário, o Laravel lança um MassAssignmentException.
     * * Inclua AQUI todos os campos da Migration, exceto 'id', 'created_at' e 'updated_at'.
     */
    protected $fillable = [
        'accessibility_type',
        'street_view_url',
        'latitude',
        'longitude',
        'image_path',
        'image_description',
    ];

    /**
     * Opcional: Define a conversão de tipos para os atributos.
     * Isto é útil para garantir que Lat/Lng sejam tratados como números (float/decimal).
     */
    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    /* |--------------------------------------------------------------------------
    | ACCESSOR: Método para Construir a URL da API (Melhor Prática de Segurança)
    |--------------------------------------------------------------------------
    | Se você optou por salvar apenas Lat/Lng e construir a URL dinamicamente
    | (como sugerido para manter a chave de API segura).
    */
    public function getStreetViewImageUrlAttribute()
    {
        // Pega a chave de API do arquivo .env
        $apiKey = env('GOOGLE_MAPS_STATIC_KEY');

        // Verifica se temos Lat/Lng e Chave de API
        if (!$this->latitude || !$this->longitude || !$apiKey) {
            return null;
        }

        $baseUrl = 'https://maps.googleapis.com/maps/api/streetview';

        // Define os parâmetros da imagem (ajuste conforme a necessidade)
        $params = http_build_query([
            'size' => '600x400',
            'location' => "{$this->latitude},{$this->longitude}",
            'heading' => '0',
            'pitch' => '0',
            'key' => $apiKey
        ]);

        return "{$baseUrl}?{$params}";
    }

}

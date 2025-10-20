@extends('layouts.main') {{-- Estende o layout base assistivo --}}

@section('title', 'Cadastro de Localização')

@section('content')

    <section class="form-container" role="form" aria-labelledby="form-title">
        <h2 id="form-title" style="color: var(--color-primary); margin-bottom: 25px; border-bottom: 2px solid var(--color-focus); padding-bottom: 10px;">
            Novo Cadastro de Ponto de Acessibilidade
        </h2>

        {{-- 🛑 Form com enctype para o upload de imagem --}}
        <form method="POST" action="{{ route('locations.store') }}" enctype="multipart/form-data">
            @csrf

            {{-- 1. TIPO DE ACESSIBILIDADE --}}
            <div class="form-group" style="margin-bottom: 20px;">
                <label for="accessibility_type" style="display: block; font-weight: bold; margin-bottom: 5px;">
                    Tipo de acessibilidade:
                </label>
                <select name="accessibility_type" id="accessibility_type" required
                        style="width: 100%; padding: 10px; border: 1px solid #aaa; border-radius: 4px;">
                    <option value="">Selecione...</option>
                    <option value="cadeirante" {{ old('accessibility_type') == 'cadeirante' ? 'selected' : '' }}>Cadeirante</option>
                    <option value="visual" {{ old('accessibility_type') == 'visual' ? 'selected' : '' }}>Visual</option>
                    <option value="auditiva" {{ old('accessibility_type') == 'auditiva' ? 'selected' : '' }}>Auditiva</option>
                    <option value="outros" {{ old('accessibility_type') == 'outros' ? 'selected' : '' }}>Outros</option>
                </select>
                @error('accessibility_type')
                    <div class="error-message" role="alert" style="color: red; font-size: 0.9em; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            {{-- NOVO CAMPO: Cole a URL do Google Maps --}}
<div class="form-group" style="margin-bottom: 20px;">
    <label for="google_url" style="display: block; font-weight: 600; margin-bottom: 5px;">
        URL do Google Maps (para extrair coordenadas):
    </label>
    <input type="text" id="google_url" placeholder="Cole o link de compartilhamento ou pesquisa do Google Maps aqui"
           style="width: 100%; padding: 10px; border: 1px solid #aaa; border-radius: 4px;">

    <button type="button" id="extract_coords_button"
            class="main-button" style="margin-top: 10px; width: auto; background-color: #f8b400; color: #333;">
        Extrair Coordenadas
    </button>
</div>

{{-- Campos Latitude e Longitude (Mantenha o ID e Name corretos) --}}
<div class="form-group" style="margin-bottom: 15px;">
    <label for="latitude" style="display: block; font-weight: 600; margin-bottom: 5px;">Latitude (Requerido):</label>
    <input type="text" name="latitude" id="latitude" required step="any"
           value="{{ old('latitude') }}" placeholder="-23.5505"
           style="width: 100%; padding: 10px; border: 1px solid #aaa; border-radius: 4px;">
    </div>

<div class="form-group">
    <label for="longitude" style="display: block; font-weight: 600; margin-bottom: 5px;">Longitude (Requerido):</label>
    <input type="text" name="longitude" id="longitude" required step="any"
           value="{{ old('longitude') }}" placeholder="-46.6333"
           style="width: 100%; padding: 10px; border: 1px solid #aaa; border-radius: 4px;">
    </div>

                {{-- Campo Latitude --}}
                {{-- <div class="form-group" style="margin-bottom: 15px;">
                    <label for="latitude" style="display: block; font-weight: 600; margin-bottom: 5px;">Latitude (Requerido):</label>
                    <input type="text" name="latitude" id="latitude" required step="any"
                           value="{{ old('latitude') }}" placeholder="-23.5505"
                           style="width: 100%; padding: 10px; border: 1px solid #aaa; border-radius: 4px;">
                    @error('latitude')
                        <div class="error-message" role="alert" style="color: red; font-size: 0.9em; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div> --}}

                {{-- Campo Longitude --}}
                {{-- <div class="form-group">
                    <label for="longitude" style="display: block; font-weight: 600; margin-bottom: 5px;">Longitude (Requerido):</label>
                    <input type="text" name="longitude" id="longitude" required step="any"
                           value="{{ old('longitude') }}" placeholder="-46.6333"
                           style="width: 100%; padding: 10px; border: 1px solid #aaa; border-radius: 4px;">
                    @error('longitude')
                        <div class="error-message" role="alert" style="color: red; font-size: 0.9em; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div> --}}

                <small style="display: block; color: #666; margin-top: 10px;">
                    As coordenadas definem a imagem estática do Street View.
                </small>
            </fieldset>

            {{-- 3. DESCRIÇÃO --}}
            <div class="form-group" style="margin-bottom: 20px;">
                <label for="image_description" style="display: block; font-weight: bold; margin-bottom: 5px;">
                    Descrição:
                </label>
                <textarea name="image_description" id="image_description" rows="4" required
                          style="width: 100%; padding: 10px; border: 1px solid #aaa; border-radius: 4px;"
                          aria-describedby="help-description">{{ old('image_description') }}</textarea>
                <small id="help-description" style="display: block; color: #666; margin-top: 5px; font-style: italic;">
                    Texto de descrição (Alt Text) para as imagens (Street View e Upload).
                </small>
                @error('image_description')
                    <div class="error-message" role="alert" style="color: red; font-size: 0.9em; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            {{-- 4. IMAGEM (UPLOAD) --}}
            <div class="form-group" style="margin-bottom: 25px;">
                <label for="image_file" style="display: block; font-weight: bold; margin-bottom: 5px;">
                    Imagem:
                </label>
                <input type="file" name="image_file" id="image_file"
                       style="width: 100%; padding: 10px; border: 1px solid #aaa; border-radius: 4px;">
                <small style="display: block; color: #666; margin-top: 5px;">
                    Selecione uma foto adicional do local (opcional).
                </small>
                @error('image_file')
                    <div class="error-message" role="alert" style="color: red; font-size: 0.9em; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            {{-- BOTÃO CADASTRAR --}}
            <button type="submit" class="main-button" style="width: 100%; padding: 12px; font-size: 1.1em; margin-top: 15px;">
                Cadastrar
            </button>
        </form>
    </section>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const urlInput = document.getElementById('google_url');
        const extractButton = document.getElementById('extract_coords_button');
        const latitudeField = document.getElementById('latitude');
        const longitudeField = document.getElementById('longitude');

        extractButton.addEventListener('click', extractCoordinates);

        function extractCoordinates() {
            const url = urlInput.value.trim();
            if (!url) {
                alert('Por favor, cole uma URL do Google Maps.');
                return;
            }

            let lat = null;
            let lng = null;

            // Padrão 1: Coordenadas em URLs de pesquisa (ex: @-23.5505,-46.6333,15z)
            // Este é o formato mais comum para links de compartilhamento.
            const regex1 = /@(-?\d+\.\d+),(-?\d+\.\d+)/;
            const match1 = url.match(regex1);

            if (match1) {
                lat = match1[1];
                lng = match1[2];
            }

            // Padrão 2: Coordenadas em URLs de Street View ou URLs longas (ex: 3m4!1s0x...)
            // O Street View armazena as coordenadas de forma diferente.
            const regex2 = /!3d(-?\d+\.\d+)!4d(-?\d+\.\d+)/;
            const match2 = url.match(regex2);

            if (!lat && match2) {
                lat = match2[1];
                lng = match2[2];
            }

            // Padrão 3: Coordenadas em URLs de pesquisa com vírgula e sem o @ (Menos comum)
            const regex3 = /(-?\d+\.\d+)\s*,\s*(-?\d+\.\d+)/;
            const match3 = url.match(regex3);

            if (!lat && match3) {
                 // Verifica se é uma URL longa do Google e não uma string aleatória
                if (url.includes('google.com/maps')) {
                    lat = match3[1];
                    lng = match3[2];
                }
            }


            if (lat && lng) {
                // Preenche os campos do formulário
                latitudeField.value = lat;
                longitudeField.value = lng;
                alert(`Coordenadas extraídas com sucesso! Latitude: ${lat}, Longitude: ${lng}`);

            } else {
                alert('Não foi possível extrair as coordenadas da URL fornecida. Verifique se o link está completo.');
            }
        }
    });
</script>
@endsection

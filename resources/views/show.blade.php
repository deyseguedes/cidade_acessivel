@extends('layouts.main')

@section('title', 'Detalhes da Localização')

@section('content')

    {{-- Verifica se a variável $location existe antes de usar --}}
    @if (isset($location) && $location)
        <section class="card" role="region" aria-labelledby="location-heading">
            <h2 id="location-heading" style="color: var(--color-primary);">
                Informações de Acessibilidade: {{ ucfirst($location->accessibility_type) }}
            </h2>

            <p><strong>Localização (Lat/Lng):</strong> {{ $location->latitude }}, {{ $location->longitude }}</p>

            {{-- 1. IMAGEM DO STREET VIEW STATIC --}}
            <div style="margin-top: 30px;">
                <h3 style="border-bottom: 1px dashed #ccc; padding-bottom: 5px;">
                    Vista da Rua (API de localização)
                </h3>

                @if ($location->street_view_image_url)
                    <figure>
                        {{-- O Accessor no Model constrói a URL segura aqui --}}
                        <img
                            src="{{ $location->street_view_image_url }}"
                            alt="{{ $location->image_description ?? 'Vista da rua do local, imagem estática do Google Street View.' }}"
                            title="Vista Street View"
                            style="width: 100%; max-width: 600px; height: auto; border: 4px solid var(--color-primary);"
                            loading="lazy"
                        >
                        <figcaption style="font-style: italic; margin-top: 5px; color: #555;">
                            Descrição: {{ $location->image_description }}
                        </figcaption>
                    </figure>
                @else
                    <p role="alert">🚫 Street View indisponível ou API Key faltando.</p>
                @endif
            </div>

            {{-- 2. IMAGEM PRÓPRIA (Upload) --}}
            @if ($location->image_path)
                <div style="margin-top: 30px;">
                    <h3 style="border-bottom: 1px dashed #ccc; padding-bottom: 5px;">
                        Imagem Cadastrada do Local
                    </h3>
                    <img
                        src="{{ asset($location->image_path) }}"
                        alt="Foto do problema: {{ $location->image_description ?? 'Imagem adicional.' }}"
                        style="width: 100%; max-width: 400px; height: auto; border: 1px solid #aaa;"
                    >
                </div>
            @endif
        </section>

    @else
        <div class="card" role="alert">
            <p>Localização não encontrada.</p>
        </div>
    @endif

    <a href="{{ route('locations.index') }}" class="main-button" style="margin-top: 30px;">
        ← Voltar para a Lista
    </a>

@endsection

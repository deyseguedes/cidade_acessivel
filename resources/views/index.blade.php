@extends('layouts.main')

@section('title', 'Lista de Locais de Acessibilidade')

@section('content')
    <h1 style="color: var(--color-primary); margin-bottom: 20px;">Locais de Acessibilidade Cadastrados</h1>

    <p style="margin-bottom: 30px;">
        <a href="{{ route('locations.create') }}" class="main-button">
            + Cadastrar Novo Local
        </a>
    </p>

    {{-- A variável $locations está sendo passada pelo Controller e contem todos os registros --}}
    @if ($locations->isEmpty())
        <div class="card" role="alert">
            <p style="padding: 15px; background-color: #fff3cd; color: #856404; border: 1px solid #ffeeba;">
                Nenhum local cadastrado ainda. Comece adicionando um novo!
            </p>
        </div>
    @else
        <div class="location-list" style="display: grid; gap: 20px;">
            @foreach ($locations as $location)
                <div class="card" style="border: 1px solid #ccc; padding: 20px; border-radius: 8px;">
                    <h2 style="font-size: 1.2em; color: var(--color-secondary); margin-top: 0;">
                        Tipo: {{ ucfirst($location->accessibility_type) }}
                    </h2>
                    <p>Lat/Lng: {{ $location->latitude }}, {{ $location->longitude }}</p>

                    {{-- Link para a visualização dos detalhes e Street View --}}
                    <a href="{{ route('locations.show', $location->id) }}" class="main-button" style="margin-top: 15px;">
                        Ver Detalhes (Street View)
                    </a>
                    <p style="margin-top: 10px; font-style: italic;">
    Relatos: {{ $location->image_description }}
</p>
                </div>
            @endforeach
        </div>
    @endif
@endsection

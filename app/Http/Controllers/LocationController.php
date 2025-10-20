<?php

namespace App\Http\Controllers;

use App\Models\Location; // Certifique-se de que o nome do seu Model está correto
use Illuminate\Http\Request;

class LocationController extends Controller
{
    /**
     * Exibe os detalhes de uma localização específica.
     */
    public function show(Location $location)
    {
        // Se você usou a Injeção de Modelo na rota (preferível):
        // A variável $location já está definida aqui.

        // Se você não usou Injeção de Modelo:
        // $location = Location::findOrFail($id);

        return view('show', compact('location'));
        // Aqui, a variável $location é definida e enviada para a View.
    }
    public function store(Request $request)
    {
        // 1. Validação dos Dados
        $validatedData = $request->validate([
            'accessibility_type' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'image_description' => 'required|string|min:10',

            // Regras para o campo de upload: Opcional, tipo imagem, máximo 2MB
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // 2. Lógica de Upload do Arquivo
        if ($request->hasFile('image_file')) {
            // Define o caminho onde a imagem será armazenada
            // O storage_path('public/images') mapeia para 'storage/app/public/images'
            $path = $request->file('image_file')->store('public/images');

            // O caminho armazenado no DB deve ser o caminho acessível publicamente (sem o 'public/')
            $validatedData['image_path'] = str_replace('public/', 'storage/', $path);
        } else {
            // Se nenhum arquivo foi enviado, garanta que o campo é null
            $validatedData['image_path'] = null;
        }

        // 3. Criação do Registro
        // O Laravel usa $validatedData, que agora inclui 'image_path'
        $location = Location::create($validatedData);

        // 4. Redirecionar
        return redirect()->route('locations.show', $location->id)
                         ->with('success', 'Localização e imagem cadastrada com sucesso!');
    }
    public function index()
    {
        // 1. Busca todas as localizações no banco de dados.
        $locations = Location::all();

        // 2. Retorna a view 'locations.index' passando a lista de localizações.
        return view('index', compact('locations'));
    }

    public function create()
    {
        // Retorna a view que contém o formulário de cadastro.
        // O Laravel espera que este arquivo seja resources/views/locations/create.blade.php
        return view('dashboard');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Veiculo;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class VeiculoController extends Controller
{
    /**
     * Lista todos os veículos
     */
    public function index()
    {
        $veiculos = Veiculo::all();
        return response()->json($veiculos, Response::HTTP_OK);
    }

    /**
     * Cria um novo veículo
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'modelo'      => 'required|string|max:100',
            'tipo'        => 'required|string|max:50',
            'descricao'   => 'nullable|string',
            'imagem_url'  => 'nullable|string|max:255',
            'capacidade'  => 'nullable|integer|min:1',
        ]);

        $veiculo = Veiculo::create($validated);
        return response()->json($veiculo, Response::HTTP_CREATED);
    }

    /**
     * Mostra um veículo específico
     */
    public function show(string $id)
    {
        $veiculo = Veiculo::find($id);

        if (!$veiculo) {
            return response()->json(
                ['mensagem' => 'Veículo não encontrado'],
                Response::HTTP_NOT_FOUND
            );
        }

        return response()->json($veiculo, Response::HTTP_OK);
    }

    /**
     * Atualiza um veículo existente
     */
    public function update(Request $request, string $id)
    {
        $veiculo = Veiculo::find($id);

        if (!$veiculo) {
            return response()->json(
                ['mensagem' => 'Veículo não encontrado'],
                Response::HTTP_NOT_FOUND
            );
        }

        $validated = $request->validate([
            'modelo'      => 'sometimes|required|string|max:100',
            'tipo'        => 'sometimes|required|string|max:50',
            'descricao'   => 'nullable|string',
            'imagem_url'  => 'nullable|string|max:255',
            'capacidade'  => 'nullable|integer|min:1',
        ]);

        $veiculo->update($validated);
        return response()->json($veiculo, Response::HTTP_OK);
    }

    /**
     * Remove um veículo
     */
    public function destroy(string $id)
    {
        $veiculo = Veiculo::find($id);

        if (!$veiculo) {
            return response()->json(
                ['mensagem' => 'Veículo não encontrado'],
                Response::HTTP_NOT_FOUND
            );
        }

        $veiculo->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
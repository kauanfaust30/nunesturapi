<?php

namespace App\Http\Controllers;

use App\Models\Servico;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ServicoController extends Controller
{
    /**
     * Lista todos os serviços
     */
    public function index()
    {
        $servicos = Servico::all();
        return response()->json($servicos, Response::HTTP_OK);
    }

    /**
     * Cria um novo serviço
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome'      => 'required|string|max:100',
            'descricao' => 'nullable|string',
            'icone'     => 'nullable|string|max:50',
        ]);

        $servico = Servico::create($validated);
        return response()->json($servico, Response::HTTP_CREATED);
    }

    /**
     * Mostra um serviço específico
     */
    public function show(string $id)
    {
        $servico = Servico::find($id);

        if (!$servico) {
            return response()->json(
                ['mensagem' => 'Serviço não encontrado'],
                Response::HTTP_NOT_FOUND
            );
        }

        return response()->json($servico, Response::HTTP_OK);
    }

    /**
     * Atualiza um serviço existente
     */
    public function update(Request $request, string $id)
    {
        $servico = Servico::find($id);

        if (!$servico) {
            return response()->json(
                ['mensagem' => 'Serviço não encontrado'],
                Response::HTTP_NOT_FOUND
            );
        }

        $validated = $request->validate([
            'nome'      => 'sometimes|required|string|max:100',
            'descricao' => 'nullable|string',
            'icone'     => 'nullable|string|max:50',
        ]);

        $servico->update($validated);
        return response()->json($servico, Response::HTTP_OK);
    }

    /**
     * Remove um serviço
     */
    public function destroy(string $id)
    {
        $servico = Servico::find($id);

        if (!$servico) {
            return response()->json(
                ['mensagem' => 'Serviço não encontrado'],
                Response::HTTP_NOT_FOUND
            );
        }

        $servico->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
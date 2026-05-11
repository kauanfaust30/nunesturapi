<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ClienteController extends Controller
{
    /**
     * Lista todos os clientes
     */
    public function index()
    {
        $clientes = Cliente::all();
        return response()->json($clientes, Response::HTTP_OK);
    }

    /**
     * Cria um novo cliente
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome'      => 'required|string|max:150',
            'telefone'  => 'required|string|max:20',
            'email'     => 'nullable|email|max:150',
            'tipo'      => 'nullable|string|max:50',
        ]);

        $cliente = Cliente::create($validated);
        return response()->json($cliente, Response::HTTP_CREATED);
    }

    /**
     * Mostra um cliente específico
     */
    public function show(string $id)
    {
        $cliente = Cliente::with('reservas')->find($id);

        if (!$cliente) {
            return response()->json(
                ['mensagem' => 'Cliente não encontrado'],
                Response::HTTP_NOT_FOUND
            );
        }

        return response()->json($cliente, Response::HTTP_OK);
    }

    /**
     * Atualiza um cliente
     */
    public function update(Request $request, string $id)
    {
        $cliente = Cliente::find($id);

        if (!$cliente) {
            return response()->json(
                ['mensagem' => 'Cliente não encontrado'],
                Response::HTTP_NOT_FOUND
            );
        }

        $validated = $request->validate([
            'nome'      => 'sometimes|required|string|max:150',
            'telefone'  => 'sometimes|required|string|max:20',
            'email'     => 'nullable|email|max:150',
            'tipo'      => 'nullable|string|max:50',
        ]);

        $cliente->update($validated);
        return response()->json($cliente, Response::HTTP_OK);
    }

    /**
     * Remove um cliente
     */
    public function destroy(string $id)
    {
        $cliente = Cliente::find($id);

        if (!$cliente) {
            return response()->json(
                ['mensagem' => 'Cliente não encontrado'],
                Response::HTTP_NOT_FOUND
            );
        }

        $cliente->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
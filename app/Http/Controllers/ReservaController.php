<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class ReservaController extends Controller
{
    /**
     * Lista todas as reservas, com relacionamentos
     */
    public function index()
    {
        $reservas = Reserva::with(['cliente', 'servico', 'veiculo'])->get();
        return response()->json($reservas, Response::HTTP_OK);
    }

    /**
     * Cria uma nova reserva
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cliente_id'   => 'required|integer|exists:clientes,id',
            'servico_id'   => 'required|integer|exists:servicos,id',
            'veiculo_id'   => 'nullable|integer|exists:veiculos,id',
            'data_hora'    => 'required|date',
            'origem'       => 'nullable|string|max:200',
            'destino'      => 'nullable|string|max:200',
            'observacoes'  => 'nullable|string',
            'status'       => 'nullable|string|in:pendente,confirmada,cancelada',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'mensagem' => 'Erro de validação',
                'erros'    => $validator->errors()
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $dados = $validator->validated();
        // Define status padrão se não enviado
        if (!isset($dados['status'])) {
            $dados['status'] = 'pendente';
        }

        $reserva = Reserva::create($dados);
        // Carrega os relacionamentos para retornar
        $reserva->load(['cliente', 'servico', 'veiculo']);

        return response()->json($reserva, Response::HTTP_CREATED);
    }

    /**
     * Mostra uma reserva específica
     */
    public function show(string $id)
    {
        $reserva = Reserva::with(['cliente', 'servico', 'veiculo'])->find($id);

        if (!$reserva) {
            return response()->json(
                ['mensagem' => 'Reserva não encontrada'],
                Response::HTTP_NOT_FOUND
            );
        }

        return response()->json($reserva, Response::HTTP_OK);
    }

    /**
     * Atualiza uma reserva existente
     */
    public function update(Request $request, string $id)
    {
        $reserva = Reserva::find($id);

        if (!$reserva) {
            return response()->json(
                ['mensagem' => 'Reserva não encontrada'],
                Response::HTTP_NOT_FOUND
            );
        }

        $validator = Validator::make($request->all(), [
            'cliente_id'   => 'sometimes|required|integer|exists:clientes,id',
            'servico_id'   => 'sometimes|required|integer|exists:servicos,id',
            'veiculo_id'   => 'nullable|integer|exists:veiculos,id',
            'data_hora'    => 'sometimes|required|date',
            'origem'       => 'nullable|string|max:200',
            'destino'      => 'nullable|string|max:200',
            'observacoes'  => 'nullable|string',
            'status'       => 'nullable|string|in:pendente,confirmada,cancelada',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'mensagem' => 'Erro de validação',
                'erros'    => $validator->errors()
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $reserva->update($validator->validated());
        $reserva->load(['cliente', 'servico', 'veiculo']);

        return response()->json($reserva, Response::HTTP_OK);
    }

    /**
     * Remove uma reserva
     */
    public function destroy(string $id)
    {
        $reserva = Reserva::find($id);

        if (!$reserva) {
            return response()->json(
                ['mensagem' => 'Reserva não encontrada'],
                Response::HTTP_NOT_FOUND
            );
        }

        $reserva->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
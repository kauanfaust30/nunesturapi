<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'servico_id',
        'veiculo_id',
        'data_hora',
        'origem',
        'destino',
        'observacoes',
        'status',
    ];

    /**
     * Uma reserva pertence a um cliente
     */
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    /**
     * Uma reserva pertence a um serviço
     */
    public function servico()
    {
        return $this->belongsTo(Servico::class);
    }

    /**
     * Uma reserva pode ter um veículo associado (opcional)
     */
    public function veiculo()
    {
        return $this->belongsTo(Veiculo::class);
    }
}
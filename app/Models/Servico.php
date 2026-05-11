<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Servico extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'descricao',
        'icone',
    ];

    /**
     * Um serviço pode ter várias reservas
     */
    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }
}
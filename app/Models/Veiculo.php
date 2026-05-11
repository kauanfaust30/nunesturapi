<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Veiculo extends Model
{
    use HasFactory;

    protected $fillable = [
        'modelo',
        'tipo',
        'descricao',
        'imagem_url',
        'capacidade',
    ];

    /**
     * Uma veículo pode estar em várias reservas
     */
    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }
}
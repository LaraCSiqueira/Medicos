<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medico extends Model
{
    use HasFactory;
    protected $fillable = [
        'nome_completo',
        'especialidade',
        'registro_profissional',
        'data_nascimento',
        'cpf',
        'email_telefone',
        'horarios_disponiveis'
    ];
}

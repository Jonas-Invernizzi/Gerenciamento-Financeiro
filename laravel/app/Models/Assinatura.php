<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assinatura extends Model
{
    protected $table = 'assinaturas';

    protected $fillable = ['nome', 'valor', 'dia_cobranca'];

    protected $casts = [
        'valor' => 'decimal:2',
    ];

    public function letra(): string
    {
        return mb_strtoupper(mb_substr($this->nome, 0, 1));
    }
}

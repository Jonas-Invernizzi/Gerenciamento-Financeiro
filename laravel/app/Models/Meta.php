<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meta extends Model
{
    protected $table = 'metas';

    protected $fillable = ['nome', 'descricao', 'valor_alvo', 'valor_guardado'];

    protected $attributes = ['prioridade' => 'media'];

    protected $casts = [
        'valor_alvo' => 'float',
        'valor_guardado' => 'float',
    ];

    public function porcentagem(): int
    {
        if ($this->valor_alvo <= 0) {
            return 0;
        }

        return min(100, round($this->valor_guardado / $this->valor_alvo * 100));
    }

    public function falta(): float
    {
        return max(0, $this->valor_alvo - $this->valor_guardado);
    }
}

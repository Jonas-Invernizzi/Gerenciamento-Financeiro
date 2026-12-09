<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Conta extends Model
{
    use HasFactory;

    protected $table = 'contas';

    protected $fillable = ['descricao', 'valor', 'vencimento', 'paga'];

    protected $casts = [
        'valor' => 'decimal:2',
        'vencimento' => 'date',
        'paga' => 'boolean',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class);
    }

    public function scopeEmAberto(Builder $query): void
    {
        $query->where('paga', false);
    }

    public function scopePagas(Builder $query): void
    {
        $query->where('paga', true);
    }

    public function vencida(): bool
    {
        return ! $this->paga && $this->vencimento->lt(today());
    }

    public function situacao(): string
    {
        if ($this->paga) {
            return 'Paga';
        }

        $dias = (int) today()->diffInDays($this->vencimento, false);

        if ($dias == 0) {
            return 'Vence hoje';
        }
        if ($dias == 1) {
            return 'Vence amanhã';
        }
        if ($dias > 1) {
            return 'Vence em ' . $dias . ' dias';
        }
        if ($dias == -1) {
            return 'Venceu ontem';
        }

        return 'Venceu há ' . abs($dias) . ' dias';
    }

    public function valorFormatado(): string
    {
        return 'R$ ' . number_format((float) $this->valor, 2, ',', '.');
    }
}

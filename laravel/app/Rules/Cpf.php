<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class Cpf implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! preg_match('/^\d{3}\.?\d{3}\.?\d{3}-?\d{2}$/', (string) $value)) {
            $fail('Informe o CPF no formato 000.000.000-00.');
            return;
        }

        $cpf = preg_replace('/\D/', '', $value);

        // 000.000.000-00, 111.111.111-11 e parecidos passam na conta, mas não existem
        if (preg_match('/^(\d)\1{10}$/', $cpf)) {
            $fail('Este CPF não é válido.');
            return;
        }

        for ($posicao = 9; $posicao < 11; $posicao++) {
            $soma = 0;
            for ($i = 0; $i < $posicao; $i++) {
                $soma += $cpf[$i] * ($posicao + 1 - $i);
            }
            $digito = ($soma * 10) % 11 % 10;
            if ((int) $cpf[$posicao] !== $digito) {
                $fail('Este CPF não é válido.');
                return;
            }
        }
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssinaturaRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'nome' => 'required|string|max:255',
            'valor' => 'required|numeric|min:0.01|max:99999999',
            'dia_cobranca' => 'required|integer|between:1,31',
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'Informe o nome da assinatura.',
            'nome.max' => 'O nome pode ter no máximo 255 caracteres.',
            'valor.required' => 'Informe o valor.',
            'valor.numeric' => 'Informe um valor válido.',
            'valor.min' => 'O valor precisa ser maior que zero.',
            'valor.max' => 'O valor é alto demais.',
            'dia_cobranca.required' => 'Informe o dia da cobrança.',
            'dia_cobranca.integer' => 'Informe um dia de 1 a 31.',
            'dia_cobranca.between' => 'Informe um dia de 1 a 31.',
        ];
    }
}

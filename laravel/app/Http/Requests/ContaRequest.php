<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

class ContaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'descricao' => 'required|string|max:255',
            'valor' => 'required|numeric|min:0.01|max:99999999',
            'vencimento' => 'required|date_format:d/m/Y|after_or_equal:01/01/2000|before_or_equal:31/12/2100',
        ];
    }

    public function messages(): array
    {
        return [
            'descricao.required' => 'Informe a conta.',
            'descricao.max' => 'A descrição pode ter no máximo 255 caracteres.',
            'valor.required' => 'Informe o valor.',
            'valor.numeric' => 'Informe um valor válido.',
            'valor.min' => 'O valor precisa ser maior que zero.',
            'valor.max' => 'O valor é alto demais.',
            'vencimento.required' => 'Informe o vencimento.',
            'vencimento.date_format' => 'Informe uma data válida no formato dd/mm/aaaa.',
            'vencimento.after_or_equal' => 'O vencimento precisa ser de 2000 em diante.',
            'vencimento.before_or_equal' => 'O vencimento precisa ser até 2100.',
        ];
    }

    public function dadosDaConta(): array
    {
        return [
            ...$this->validated(),
            'vencimento' => $this->vencimentoNoFormatoDoBanco(),
        ];
    }

    private function vencimentoNoFormatoDoBanco(): string
    {
        return Carbon::createFromFormat('d/m/Y', $this->validated('vencimento'))->toDateString();
    }
}

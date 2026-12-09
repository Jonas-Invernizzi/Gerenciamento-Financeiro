<?php

namespace Tests\Feature;

use App\Models\Conta;
use App\Services\ContaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContaServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_pagar_marca_a_conta_e_lanca_a_saida_do_dono(): void
    {
        $conta = Conta::factory()->create(['descricao' => 'Internet', 'valor' => 99.9]);

        $pagou = app(ContaService::class)->pagar($conta);

        $this->assertTrue($pagou);
        $this->assertTrue($conta->refresh()->paga);

        $movimentacao = $conta->usuario->movimentacoes()->sole();
        $this->assertSame('Internet', $movimentacao->descricao);
        $this->assertSame('saida', $movimentacao->tipo);
        $this->assertSame(99.9, $movimentacao->valor);
    }

    public function test_pagar_conta_ja_paga_devolve_false_e_nao_lanca_nada(): void
    {
        $conta = Conta::factory()->paga()->create();

        $this->assertFalse(app(ContaService::class)->pagar($conta));
        $this->assertSame(0, $conta->usuario->movimentacoes()->count());
    }
}

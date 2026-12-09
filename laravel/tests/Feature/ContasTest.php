<?php

namespace Tests\Feature;

use App\Models\Conta;
use App\Models\Movimentacao;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class ContasTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function usuario(string $email = 'maria@email.com'): Usuario
    {
        return Usuario::create([
            'nome' => 'Maria Souza',
            'email' => $email,
            'senha' => Hash::make('segredo123'),
        ]);
    }

    private function conta(Usuario $usuario, array $mudar = []): Conta
    {
        return $usuario->contas()->create(array_merge([
            'descricao' => 'Aluguel',
            'valor' => 1200,
            'vencimento' => now()->addDays(5)->format('Y-m-d'),
        ], $mudar));
    }

    public function test_sem_login_vai_para_o_login(): void
    {
        $this->get('/contas')->assertRedirect(route('login'));
    }

    public function test_tela_abre_e_aparece_no_menu(): void
    {
        $this->actingAs($this->usuario())
            ->get('/contas')
            ->assertOk()
            ->assertSee('Contas a pagar')
            ->assertSee('Nenhuma conta em aberto.')
            ->assertSee('href="' . route('contas') . '"', false);
    }

    public function test_cadastra_conta(): void
    {
        $usuario = $this->usuario();

        $this->actingAs($usuario)
            ->post('/contas', ['descricao' => 'Internet', 'valor' => '99.90', 'vencimento' => '15/12/2026'])
            ->assertRedirect(route('contas'))
            ->assertSessionHas('status', 'Conta adicionada.');

        $conta = $usuario->contas()->first();
        $this->assertSame('Internet', $conta->descricao);
        $this->assertSame('99.90', $conta->valor);
        $this->assertSame('2026-12-15', $conta->vencimento->format('Y-m-d'));
        $this->assertFalse($conta->paga);
    }

    public function test_campos_obrigatorios_e_invalidos(): void
    {
        $usuario = $this->usuario();

        $this->actingAs($usuario)
            ->post('/contas', ['descricao' => '', 'valor' => '0', 'vencimento' => '31/02/2026'])
            ->assertSessionHasErrors([
                'descricao' => 'Informe a conta.',
                'valor' => 'O valor precisa ser maior que zero.',
                'vencimento' => 'Informe uma data válida no formato dd/mm/aaaa.',
            ]);

        $this->assertSame(0, $usuario->contas()->count());
    }

    public function test_altera_conta(): void
    {
        $usuario = $this->usuario();
        $conta = $this->conta($usuario);

        $this->actingAs($usuario)->get('/contas/' . $conta->id . '/editar')->assertOk()->assertSee('Aluguel');

        $this->actingAs($usuario)
            ->put('/contas/' . $conta->id, ['descricao' => 'Aluguel de dezembro', 'valor' => '1250', 'vencimento' => '10/12/2026'])
            ->assertRedirect(route('contas'));

        $conta->refresh();
        $this->assertSame('Aluguel de dezembro', $conta->descricao);
        $this->assertSame('1250.00', $conta->valor);
        $this->assertSame('2026-12-10', $conta->vencimento->format('Y-m-d'));
    }

    public function test_exclui_conta(): void
    {
        $usuario = $this->usuario();
        $conta = $this->conta($usuario);

        $this->actingAs($usuario)
            ->delete('/contas/' . $conta->id)
            ->assertRedirect(route('contas'))
            ->assertSessionHas('status', 'Conta excluída.');

        $this->assertSame(0, $usuario->contas()->count());
    }

    public function test_marcar_como_paga_lanca_a_saida(): void
    {
        $usuario = $this->usuario();
        $conta = $this->conta($usuario, ['descricao' => 'Conta de luz', 'valor' => 180.5]);

        $this->actingAs($usuario)
            ->put('/contas/' . $conta->id . '/pagar')
            ->assertRedirect(route('contas'));

        $this->assertTrue($conta->refresh()->paga);

        $movimentacao = $usuario->movimentacoes()->first();
        $this->assertSame('Conta de luz', $movimentacao->descricao);
        $this->assertSame('saida', $movimentacao->tipo);
        $this->assertSame(180.5, $movimentacao->valor);
        $this->assertTrue($movimentacao->data->isToday());
    }

    public function test_pagar_de_novo_nao_lanca_outra_saida(): void
    {
        $usuario = $this->usuario();
        $conta = $this->conta($usuario);

        $this->actingAs($usuario)->put('/contas/' . $conta->id . '/pagar');
        $this->actingAs($usuario)->put('/contas/' . $conta->id . '/pagar');

        $this->assertSame(1, $usuario->movimentacoes()->count());
    }

    public function test_se_o_lancamento_falhar_a_conta_continua_em_aberto(): void
    {
        Exceptions::fake();
        Movimentacao::creating(fn () => throw new RuntimeException('Falha ao gravar a movimentação'));

        $usuario = $this->usuario();
        $conta = $this->conta($usuario);

        $this->actingAs($usuario)
            ->put('/contas/' . $conta->id . '/pagar')
            ->assertRedirect(route('contas'))
            ->assertSessionHas('status', 'Não foi possível pagar a conta. Tente de novo.');

        $this->assertFalse($conta->refresh()->paga);
        $this->assertSame(0, $usuario->movimentacoes()->count());
        Exceptions::assertReported(RuntimeException::class);
    }

    public function test_mostra_total_e_vencidas(): void
    {
        $usuario = $this->usuario();
        $this->conta($usuario, ['descricao' => 'Atrasada', 'valor' => 100, 'vencimento' => now()->subDays(3)->format('Y-m-d')]);
        $this->conta($usuario, ['descricao' => 'Futura', 'valor' => 50, 'vencimento' => now()->addDays(2)->format('Y-m-d')]);
        $this->conta($usuario, ['descricao' => 'Paga', 'valor' => 999, 'paga' => true]);

        $this->actingAs($usuario)
            ->get('/contas')
            ->assertSeeInOrder(['Total a pagar', 'R$ 150,00', 'Vencidas', '1'])
            ->assertSeeInOrder(['Atrasada', 'Venceu há 3 dias', 'Futura', 'Vence em 2 dias', 'Pagas', 'Paga']);
    }

    public function test_lista_vem_paginada(): void
    {
        $usuario = $this->usuario();
        for ($i = 1; $i <= 12; $i++) {
            $this->conta($usuario, [
                'descricao' => sprintf('Conta %02d', $i),
                'vencimento' => now()->addDays($i)->format('Y-m-d'),
            ]);
        }

        $this->actingAs($usuario)
            ->get('/contas')
            ->assertSee('Conta 10')
            ->assertDontSee('Conta 11')
            ->assertSee('Página 1 de 2')
            ->assertSeeInOrder(['R$ 14.400,00', '12 contas em aberto']);

        $this->actingAs($usuario)
            ->get('/contas?abertas=2')
            ->assertSee('Conta 11')
            ->assertSee('Conta 12')
            ->assertDontSee('Conta 01');
    }

    public function test_nao_ve_nem_mexe_na_conta_de_outro_usuario(): void
    {
        $outro = $this->usuario('outro@email.com');
        $conta = $this->conta($outro, ['descricao' => 'Conta do outro']);
        $usuario = $this->usuario();

        $this->actingAs($usuario)->get('/contas')->assertDontSee('Conta do outro');
        $this->actingAs($usuario)->get('/contas/' . $conta->id . '/editar')->assertNotFound();
        $this->actingAs($usuario)->put('/contas/' . $conta->id, ['descricao' => 'Mudei', 'valor' => '1', 'vencimento' => '01/01/2027'])->assertNotFound();
        $this->actingAs($usuario)->put('/contas/' . $conta->id . '/pagar')->assertNotFound();
        $this->actingAs($usuario)->delete('/contas/' . $conta->id)->assertNotFound();

        $conta->refresh();
        $this->assertSame('Conta do outro', $conta->descricao);
        $this->assertFalse($conta->paga);
    }
}

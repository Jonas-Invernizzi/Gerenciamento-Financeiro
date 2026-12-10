<?php

namespace Tests\Feature;

use App\Models\Conta;
use App\Models\Movimentacao;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Exceptions;
use PDOException;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class ContasTest extends TestCase
{
    use RefreshDatabase;

    private const DADOS_VALIDOS = [
        'descricao' => 'Internet',
        'valor' => '99.90',
        'vencimento' => '15/12/2026',
    ];

    private Usuario $usuario;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $this->usuario = Usuario::factory()->create();
    }

    private function conta(array $dados = []): Conta
    {
        return Conta::factory()->for($this->usuario)->create($dados);
    }

    public function test_sem_login_vai_para_o_login(): void
    {
        $this->get('/contas')->assertRedirect(route('login'));
    }

    public function test_tela_abre_e_aparece_no_menu(): void
    {
        $this->actingAs($this->usuario)
            ->get('/contas')
            ->assertOk()
            ->assertSee('Contas a pagar')
            ->assertSee('Nenhuma conta em aberto.')
            ->assertSee('href="' . route('contas') . '"', false);
    }

    public function test_cadastra_conta(): void
    {
        $this->actingAs($this->usuario)
            ->post('/contas', self::DADOS_VALIDOS)
            ->assertRedirect(route('contas'))
            ->assertSessionHas('status', 'Conta adicionada.');

        $conta = $this->usuario->contas()->first();
        $this->assertSame('Internet', $conta->descricao);
        $this->assertSame('99.90', $conta->valor);
        $this->assertSame('2026-12-15', $conta->vencimento->format('Y-m-d'));
        $this->assertFalse($conta->paga);
    }

    public static function dadosInvalidos(): array
    {
        return [
            'descrição vazia' => ['descricao', '', 'Informe a conta.'],
            'descrição longa demais' => ['descricao', str_repeat('a', 256), 'A descrição pode ter no máximo 255 caracteres.'],
            'valor vazio' => ['valor', '', 'Informe o valor.'],
            'valor com letras' => ['valor', 'abc', 'Informe um valor válido.'],
            'valor zero' => ['valor', '0', 'O valor precisa ser maior que zero.'],
            'valor alto demais' => ['valor', '100000000', 'O valor é alto demais.'],
            'vencimento vazio' => ['vencimento', '', 'Informe o vencimento.'],
            'vencimento que não existe' => ['vencimento', '31/02/2026', 'Informe uma data válida no formato dd/mm/aaaa.'],
            'vencimento em outro formato' => ['vencimento', '2026-12-15', 'Informe uma data válida no formato dd/mm/aaaa.'],
            'vencimento antes de 2000' => ['vencimento', '31/12/1999', 'O vencimento precisa ser de 2000 em diante.'],
            'vencimento depois de 2100' => ['vencimento', '01/01/2101', 'O vencimento precisa ser até 2100.'],
        ];
    }

    #[DataProvider('dadosInvalidos')]
    public function test_nao_cadastra_com_dado_invalido(string $campo, string $valor, string $mensagem): void
    {
        $this->actingAs($this->usuario)
            ->post('/contas', [...self::DADOS_VALIDOS, $campo => $valor])
            ->assertSessionHasErrors([$campo => $mensagem]);

        $this->assertSame(0, Conta::count());
    }

    public function test_altera_conta(): void
    {
        $conta = $this->conta(['descricao' => 'Aluguel']);

        $this->actingAs($this->usuario)->get('/contas/' . $conta->id . '/editar')->assertOk()->assertSee('Aluguel');

        $this->actingAs($this->usuario)
            ->put('/contas/' . $conta->id, ['descricao' => 'Aluguel de dezembro', 'valor' => '1250', 'vencimento' => '10/12/2026'])
            ->assertRedirect(route('contas'));

        $conta->refresh();
        $this->assertSame('Aluguel de dezembro', $conta->descricao);
        $this->assertSame('1250.00', $conta->valor);
        $this->assertSame('2026-12-10', $conta->vencimento->format('Y-m-d'));
    }

    public function test_exclui_conta(): void
    {
        $conta = $this->conta();

        $this->actingAs($this->usuario)
            ->delete('/contas/' . $conta->id)
            ->assertRedirect(route('contas'))
            ->assertSessionHas('status', 'Conta excluída.');

        $this->assertModelMissing($conta);
    }

    public function test_marcar_como_paga_lanca_a_saida(): void
    {
        $conta = $this->conta(['descricao' => 'Conta de luz', 'valor' => 180.5]);

        $this->actingAs($this->usuario)
            ->put('/contas/' . $conta->id . '/pagar')
            ->assertRedirect(route('contas'));

        $this->assertTrue($conta->refresh()->paga);

        $movimentacao = $this->usuario->movimentacoes()->first();
        $this->assertSame('Conta de luz', $movimentacao->descricao);
        $this->assertSame('saida', $movimentacao->tipo);
        $this->assertSame(180.5, $movimentacao->valor);
        $this->assertTrue($movimentacao->data->isToday());
    }

    public function test_pagar_de_novo_nao_lanca_outra_saida(): void
    {
        $conta = $this->conta();

        $this->actingAs($this->usuario)->put('/contas/' . $conta->id . '/pagar');
        $this->actingAs($this->usuario)
            ->put('/contas/' . $conta->id . '/pagar')
            ->assertSessionHas('status', 'Esta conta já estava paga.');

        $this->assertSame(1, $this->usuario->movimentacoes()->count());
    }

    public function test_dois_cliques_ao_mesmo_tempo_lancam_uma_saida_so(): void
    {
        $conta = $this->conta();

        // simula o segundo clique chegando depois que a rota já carregou a conta em aberto
        $this->app['router']->bind('conta', function (string $id) {
            $conta = Conta::findOrFail($id);
            Conta::whereKey($id)->update(['paga' => true]);

            return $conta;
        });

        $this->actingAs($this->usuario)
            ->put('/contas/' . $conta->id . '/pagar')
            ->assertSessionHas('status', 'Esta conta já estava paga.');

        $this->assertSame(0, $this->usuario->movimentacoes()->count());
    }

    public function test_erro_do_banco_ao_pagar_avisa_e_deixa_a_conta_em_aberto(): void
    {
        Exceptions::fake();
        Movimentacao::creating(fn () => throw new QueryException('sqlite', 'insert into movimentacoes', [], new PDOException('Banco fora do ar')));

        $conta = $this->conta();

        $this->actingAs($this->usuario)
            ->followingRedirects()
            ->put('/contas/' . $conta->id . '/pagar')
            ->assertOk()
            ->assertSee('Não foi possível pagar a conta. Tente de novo.')
            ->assertSee('alerta--erro');

        $this->assertFalse($conta->refresh()->paga);
        $this->assertSame(0, $this->usuario->movimentacoes()->count());
        Exceptions::assertReported(QueryException::class);
    }

    public function test_erro_de_programacao_ao_pagar_nao_vira_aviso_de_tente_de_novo(): void
    {
        Exceptions::fake();
        Movimentacao::creating(fn () => throw new RuntimeException('Erro no código'));

        $conta = $this->conta();

        $this->actingAs($this->usuario)
            ->put('/contas/' . $conta->id . '/pagar')
            ->assertServerError()
            ->assertSessionMissing('erro');

        $this->assertFalse($conta->refresh()->paga);
        Exceptions::assertReported(RuntimeException::class);
    }

    public function test_mostra_total_e_vencidas(): void
    {
        $this->conta(['descricao' => 'Atrasada', 'valor' => 100, 'vencimento' => now()->subDays(3)->toDateString()]);
        $this->conta(['descricao' => 'Futura', 'valor' => 50, 'vencimento' => now()->addDays(2)->toDateString()]);
        Conta::factory()->for($this->usuario)->paga()->create(['descricao' => 'Já quitada', 'valor' => 999]);

        $this->actingAs($this->usuario)
            ->get('/contas')
            ->assertSeeInOrder(['Total a pagar', 'R$ 150,00', 'Vencidas', '1'])
            ->assertSeeInOrder(['Atrasada', 'Venceu há 3 dias', 'Futura', 'Vence em 2 dias', 'Pagas', 'Já quitada']);
    }

    public function test_lista_vem_paginada(): void
    {
        Conta::factory()->for($this->usuario)->count(12)
            ->sequence(fn (Sequence $sequencia) => [
                'descricao' => sprintf('Conta %02d', $sequencia->index + 1),
                'vencimento' => now()->addDays($sequencia->index + 1)->toDateString(),
            ])
            ->create(['valor' => 1200]);

        $this->actingAs($this->usuario)
            ->get('/contas')
            ->assertSee('Conta 10')
            ->assertDontSee('Conta 11')
            ->assertSee('Página 1 de 2')
            ->assertSeeInOrder(['R$ 14.400,00', '12 contas em aberto']);

        $this->actingAs($this->usuario)
            ->get('/contas?abertas=2')
            ->assertSee('Conta 11')
            ->assertSee('Conta 12')
            ->assertDontSee('Conta 01');
    }

    public function test_nao_ve_nem_mexe_na_conta_de_outro_usuario(): void
    {
        $conta = Conta::factory()->create(['descricao' => 'Conta do outro']);

        $this->actingAs($this->usuario)->get('/contas')->assertDontSee('Conta do outro');
        $this->actingAs($this->usuario)->get('/contas/' . $conta->id . '/editar')->assertNotFound();
        $this->actingAs($this->usuario)->put('/contas/' . $conta->id, self::DADOS_VALIDOS)->assertNotFound();
        $this->actingAs($this->usuario)->put('/contas/' . $conta->id . '/pagar')->assertNotFound();
        $this->actingAs($this->usuario)->delete('/contas/' . $conta->id)->assertNotFound();

        $conta->refresh();
        $this->assertSame('Conta do outro', $conta->descricao);
        $this->assertFalse($conta->paga);
    }
}

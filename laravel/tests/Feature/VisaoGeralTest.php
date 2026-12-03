<?php

namespace Tests\Feature;

use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class VisaoGeralTest extends TestCase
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

    private function movimentacao(Usuario $usuario, array $mudar = []): void
    {
        $usuario->movimentacoes()->create(array_merge([
            'descricao' => 'Mercado do mês',
            'tipo' => 'saida',
            'valor' => 100,
            'data' => now(),
        ], $mudar));
    }

    public function test_sem_login_vai_para_o_login(): void
    {
        $this->get('/visao-geral')->assertRedirect(route('login'));
    }

    public function test_abre_com_usuario_logado(): void
    {
        $this->actingAs($this->usuario())
            ->get('/visao-geral')
            ->assertOk()
            ->assertSee('Olá, Maria')
            ->assertSee('Saldo disponível');
    }

    public function test_login_leva_para_a_visao_geral(): void
    {
        $this->usuario();

        $this->post('/login', ['email' => 'maria@email.com', 'senha' => 'segredo123'])
            ->assertRedirect(route('visao-geral'));
        $this->assertAuthenticated();
    }

    public function test_rota_que_nao_existe_com_login_volta_para_a_visao_geral(): void
    {
        $this->actingAs($this->usuario())
            ->get('/qualquer-coisa')
            ->assertRedirect(route('visao-geral'));
    }

    public function test_logado_que_abre_login_ou_cadastro_vai_para_a_visao_geral(): void
    {
        $usuario = $this->usuario();

        $this->actingAs($usuario)->get('/login')->assertRedirect('/visao-geral');
        $this->actingAs($usuario)->get('/register')->assertRedirect('/visao-geral');
    }

    public function test_menu_leva_para_a_visao_geral(): void
    {
        $this->actingAs($this->usuario())
            ->get('/perfil')
            ->assertSee('href="' . route('visao-geral') . '"', false);
    }

    public function test_sem_movimentacoes_mostra_tudo_zerado(): void
    {
        $this->actingAs($this->usuario())
            ->get('/visao-geral')
            ->assertSeeInOrder(['Saldo disponível', 'R$ 0,00'])
            ->assertSee('Nenhuma movimentação ainda.');
    }

    public function test_calcula_saldo_entradas_e_saidas(): void
    {
        $usuario = $this->usuario();
        $this->movimentacao($usuario, ['tipo' => 'entrada', 'valor' => 1000]);
        $this->movimentacao($usuario, ['valor' => 300]);
        $this->movimentacao($usuario, ['tipo' => 'entrada', 'valor' => 500, 'data' => now()->subMonths(2)]);

        $this->actingAs($usuario)
            ->get('/visao-geral')
            ->assertSeeInOrder(['Saldo disponível', 'R$ 1.200,00', 'Entradas', 'R$ 1.000,00', 'Saídas', 'R$ 300,00']);
    }

    public function test_mostra_so_as_quatro_ultimas_movimentacoes(): void
    {
        $usuario = $this->usuario();
        $this->movimentacao($usuario, ['descricao' => 'Mais antiga', 'data' => now()->subDays(10)]);
        foreach (['Netflix', 'Uber', 'Farmácia', 'Padaria'] as $descricao) {
            $this->movimentacao($usuario, ['descricao' => $descricao]);
        }

        $this->actingAs($usuario)
            ->get('/visao-geral')
            ->assertSee('Netflix')
            ->assertSee('Padaria')
            ->assertDontSee('Mais antiga');
    }

    public function test_nao_mostra_mais_orcamento_e_insight(): void
    {
        $usuario = $this->usuario();
        $this->movimentacao($usuario, ['tipo' => 'entrada', 'valor' => 1000]);
        $this->movimentacao($usuario, ['valor' => 250]);

        $this->actingAs($usuario)
            ->get('/visao-geral')
            ->assertOk()
            ->assertDontSee('Orçamento do mês')
            ->assertDontSee('Insight da Norte');
    }

    public function test_tem_o_botao_de_ocultar_saldo(): void
    {
        $this->actingAs($this->usuario())
            ->get('/visao-geral')
            ->assertSee('aria-label="Ocultar saldo"', false);
    }

    public function test_nao_mostra_dados_de_outro_usuario(): void
    {
        $outro = $this->usuario('outro@email.com');
        $this->movimentacao($outro, ['descricao' => 'Compra do outro', 'valor' => 5000]);

        $this->actingAs($this->usuario())
            ->get('/visao-geral')
            ->assertDontSee('Compra do outro')
            ->assertDontSee('5.000')
            ->assertSee('Nenhuma movimentação ainda.');
    }
}

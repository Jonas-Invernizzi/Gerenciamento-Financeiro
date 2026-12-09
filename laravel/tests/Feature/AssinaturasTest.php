<?php

namespace Tests\Feature;

use App\Models\Assinatura;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AssinaturasTest extends TestCase
{
    use RefreshDatabase;

    private Usuario $usuario;

    private array $dados = ['nome' => 'Netflix', 'valor' => '44.90', 'dia_cobranca' => '10'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->usuario = $this->criarUsuario('maria@email.com');
    }

    private function criarUsuario(string $email): Usuario
    {
        return Usuario::create([
            'nome' => 'Maria Souza',
            'email' => $email,
            'senha' => Hash::make('segredo123'),
        ]);
    }

    public function test_sem_login_vai_para_o_login(): void
    {
        $this->get('/assinaturas')->assertRedirect(route('login'));
        $this->post('/assinaturas', $this->dados)->assertRedirect(route('login'));

        $this->assertDatabaseCount('assinaturas', 0);
    }

    public function test_lista_as_assinaturas_e_o_total(): void
    {
        $this->usuario->assinaturas()->create($this->dados);
        $this->usuario->assinaturas()->create(['nome' => 'Academia', 'valor' => 100, 'dia_cobranca' => 5]);

        $this->actingAs($this->usuario)
            ->get('/assinaturas')
            ->assertOk()
            ->assertSee('R$ 144,90')
            ->assertSeeInOrder(['Academia', 'Todo dia 5', 'Netflix', 'Todo dia 10']);
    }

    public function test_lista_tem_paginas(): void
    {
        for ($i = 1; $i <= 11; $i++) {
            $this->usuario->assinaturas()->create(['nome' => 'Serviço ' . $i, 'valor' => 10, 'dia_cobranca' => $i]);
        }

        $this->actingAs($this->usuario)->get('/assinaturas')->assertSee('Página 1 de 2')->assertDontSee('Serviço 11');
        $this->actingAs($this->usuario)->get('/assinaturas?page=2')->assertSee('Serviço 11');
    }

    public function test_cadastra_assinatura(): void
    {
        $this->actingAs($this->usuario)->get('/assinaturas/criar')->assertOk()->assertSee('Adicionar assinatura');

        $this->actingAs($this->usuario)
            ->post('/assinaturas', $this->dados)
            ->assertRedirect(route('assinaturas'))
            ->assertSessionHas('status', 'Assinatura adicionada.');

        $this->assertDatabaseHas('assinaturas', [
            'usuario_id' => $this->usuario->id,
            'nome' => 'Netflix',
            'valor' => 44.9,
            'dia_cobranca' => 10,
        ]);
    }

    public static function camposInvalidos(): array
    {
        return [
            'sem nome' => ['nome', '', 'Informe o nome da assinatura.'],
            'sem valor' => ['valor', '', 'Informe o valor.'],
            'valor zero' => ['valor', '0', 'O valor precisa ser maior que zero.'],
            'valor com letras' => ['valor', 'abc', 'Informe um valor válido.'],
            'sem dia' => ['dia_cobranca', '', 'Informe o dia da cobrança.'],
            'dia 32' => ['dia_cobranca', '32', 'Informe um dia de 1 a 31.'],
        ];
    }

    #[DataProvider('camposInvalidos')]
    public function test_nao_cadastra_com_campo_invalido(string $campo, string $valor, string $mensagem): void
    {
        $this->actingAs($this->usuario)
            ->post('/assinaturas', array_merge($this->dados, [$campo => $valor]))
            ->assertSessionHasErrors([$campo => $mensagem]);

        $this->assertDatabaseCount('assinaturas', 0);
    }

    public function test_edita_assinatura(): void
    {
        $assinatura = $this->usuario->assinaturas()->create($this->dados);

        $this->actingAs($this->usuario)
            ->get('/assinaturas/' . $assinatura->id . '/editar')
            ->assertOk()
            ->assertSee('Editar assinatura')
            ->assertSee('Netflix');

        $this->actingAs($this->usuario)
            ->put('/assinaturas/' . $assinatura->id, ['nome' => 'Spotify', 'valor' => '23.90', 'dia_cobranca' => '15'])
            ->assertRedirect(route('assinaturas'))
            ->assertSessionHas('status', 'Assinatura atualizada.');

        $this->assertDatabaseHas('assinaturas', ['id' => $assinatura->id, 'nome' => 'Spotify', 'valor' => 23.9, 'dia_cobranca' => 15]);
    }

    public function test_exclui_assinatura(): void
    {
        $assinatura = $this->usuario->assinaturas()->create($this->dados);

        $this->actingAs($this->usuario)
            ->delete('/assinaturas/' . $assinatura->id)
            ->assertRedirect(route('assinaturas'))
            ->assertSessionHas('status', 'Assinatura excluída.');

        $this->assertModelMissing($assinatura);
    }

    public function test_nao_mexe_na_assinatura_de_outro_usuario(): void
    {
        $assinatura = $this->criarUsuario('outro@email.com')->assinaturas()->create($this->dados);
        $this->actingAs($this->usuario);

        $this->get('/assinaturas')->assertDontSee('Netflix');
        $this->get('/assinaturas/' . $assinatura->id . '/editar')->assertNotFound();
        $this->put('/assinaturas/' . $assinatura->id, $this->dados)->assertNotFound();
        $this->delete('/assinaturas/' . $assinatura->id)->assertNotFound();

        $this->assertSame(1, Assinatura::count());
    }
}

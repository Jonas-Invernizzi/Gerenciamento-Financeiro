<?php

namespace Tests\Feature;

use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FaviconTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_arquivo_do_favicon_existe(): void
    {
        $this->assertFileExists(public_path('favicon.svg'));
    }

    public function test_paginas_sem_login_tem_o_favicon(): void
    {
        foreach (['/', '/login', '/register'] as $url) {
            $this->get($url)->assertSee('favicon.svg', false);
        }
    }

    public function test_paginas_com_login_tem_o_favicon(): void
    {
        $usuario = Usuario::create([
            'nome' => 'Maria Souza',
            'email' => 'maria@email.com',
            'senha' => Hash::make('segredo123'),
        ]);

        $this->actingAs($usuario)->get('/perfil')->assertSee('favicon.svg', false);
    }
}

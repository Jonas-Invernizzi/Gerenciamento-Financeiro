<?php

namespace Database\Factories;

use App\Models\Conta;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Conta>
 */
class ContaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'usuario_id' => Usuario::factory(),
            'descricao' => fake()->randomElement(['Aluguel', 'Internet', 'Conta de luz', 'Conta de água', 'Condomínio']),
            'valor' => fake()->randomFloat(2, 20, 2000),
            'vencimento' => now()->addDays(fake()->numberBetween(1, 30))->toDateString(),
            'paga' => false,
        ];
    }

    public function paga(): static
    {
        return $this->state(['paga' => true]);
    }

    public function venceEm(int $dias): static
    {
        return $this->state(['vencimento' => now()->addDays($dias)->toDateString()]);
    }
}

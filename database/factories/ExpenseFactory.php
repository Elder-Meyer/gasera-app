<?php

namespace Database\Factories;

use App\Models\Provider;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Expense>
 */
class ExpenseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'provider_id' => Provider::factory(),
            'amount' => $this->faker->randomFloat(2, 100, 5000),
            'concept' => $this->faker->randomElement(['Compra de gas', 'Mantenimiento de vehículos', 'Pago a proveedor', 'Gasto en flete', 'Compra de equipo']),  // Conceptos para gastos
            'date' => $this->faker->dateTimeBetween('-3 months', 'now')->format('Y-m-d'),
            'description' => $this->faker->sentence(10),
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Provider;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Income>
 */
class IncomeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'provider_id' => Provider::factory(),  // Crea un provider si no existe, pero usaremos IDs existentes en seeder
            'amount' => $this->faker->randomFloat(2, 100, 5000),  // Monto entre 100 y 5000 con 2 decimales
            'concept' => $this->faker->randomElement(['Venta de cilindros', 'Pago por distribución', 'Ingreso por servicio', 'Venta de gas LP', 'Cobro pendiente']),  // Conceptos coherentes
            'date' => $this->faker->dateTimeBetween('-3 months', 'now')->format('Y-m-d'),  // Fecha en últimos 3 meses
            'description' => $this->faker->sentence(10),  // Descripción breve
        ];
    }
}

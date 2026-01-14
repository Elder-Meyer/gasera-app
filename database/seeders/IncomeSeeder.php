<?php

namespace Database\Seeders;

use App\Models\Income;
use App\Models\Provider;
use Illuminate\Database\Seeder;

class IncomeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtén todos los providers existentes
        $providers = Provider::all();

        // Crea 30 incomes, asignando provider_id random
        for ($i = 0; $i < 30; $i++) {
            Income::factory()->create([
                'provider_id' => $providers->random()->id,  // Asigna un provider random existente
            ]);
        }
    }
}

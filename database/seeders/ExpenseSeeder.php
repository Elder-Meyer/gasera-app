<?php

namespace Database\Seeders;

use App\Models\Expense;
use App\Models\Provider;
use Illuminate\Database\Seeder;

class ExpenseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $providers = Provider::all();

        for ($i = 0; $i < 30; $i++) {
            Expense::factory()->create([
                'provider_id' => $providers->random()->id,
            ]);
        }
    }
}

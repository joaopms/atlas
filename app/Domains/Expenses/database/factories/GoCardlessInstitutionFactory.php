<?php

namespace App\Domains\Expenses\database\factories;

use App\Domains\Expenses\Models\GoCardlessInstitution;
use Illuminate\Database\Eloquent\Factories\Factory;

class GoCardlessInstitutionFactory extends Factory
{
    protected $model = GoCardlessInstitution::class;

    public function definition(): array
    {
        return [
            'uuid' => $this->faker->uuid(),
            'external_id' => $this->faker->word(),
            'name' => $this->faker->words(2, true),
            'bic' => $this->faker->swiftBicNumber(),
            'has_logo' => false,
            'transaction_days' => 90,
            'expiration_days' => 90,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}

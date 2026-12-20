<?php

namespace App\Domains\Expenses\database\factories;

use App\Domains\Expenses\Models\GoCardlessAccount;
use App\Domains\Expenses\Models\GoCardlessInstitution;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class GoCardlessAccountFactory extends Factory
{
    protected $model = GoCardlessAccount::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'institution_id' => GoCardlessInstitution::factory(),
            'external_id' => $this->faker->uuid(),
            'name' => $this->faker->words(2, true),
            'owner_name' => $this->faker->name(),
            'iban' => $this->faker->iban(),
            'status' => 'READY',
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}

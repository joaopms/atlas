<?php

namespace App\Domains\Expenses\database\factories;

use App\Domains\Expenses\Models\GoCardlessAgreement;
use App\Domains\Expenses\Models\GoCardlessInstitution;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class GoCardlessAgreementFactory extends Factory
{
    protected $model = GoCardlessAgreement::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'institution_id' => GoCardlessInstitution::factory(),
            'external_id' => $this->faker->uuid(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}

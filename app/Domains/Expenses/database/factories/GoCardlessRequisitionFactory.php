<?php

namespace App\Domains\Expenses\database\factories;

use App\Domains\Expenses\Models\GoCardlessAgreement;
use App\Domains\Expenses\Models\GoCardlessRequisition;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class GoCardlessRequisitionFactory extends Factory
{
    protected $model = GoCardlessRequisition::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'agreement_id' => GoCardlessAgreement::factory(),
            'external_id' => $this->faker->uuid(),
            'status' => 'CR',
            'link' => $this->faker->url(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}

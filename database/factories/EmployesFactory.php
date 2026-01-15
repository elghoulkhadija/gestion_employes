<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Employes;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employes>
 */
class EmployesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
     protected $model = Employes::class;
    public function definition(): array
    {
        return [
            'nom' => $this->faker->lastName(),
            'prenom' => $this->faker->firstName(),
            'salaire' => $this->faker->randomFloat(2, 3000, 15000),
            'poste' => $this->faker->jobTitle(),
            'date_embauche' => $this->faker->date('Y-m-d'),
        ];
    }
}

<?php

namespace Database\Factories;

use App\Enums\VisitorStatus;
use App\Models\Visitor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Visitor>
 */
class VisitorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'phone' => $this->faker->numerify('080########'),
            'email' => $this->faker->safeEmail(),
            'address' => $this->faker->address(),
            'first_visit_date' => $this->faker->dateTimeBetween('-10 weeks', 'now'),
            'is_first_timer' => true,
            'current_status' => VisitorStatus::NewAssigned,
        ];
    }
}

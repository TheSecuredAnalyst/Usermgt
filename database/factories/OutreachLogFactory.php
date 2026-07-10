<?php

namespace Database\Factories;

use App\Models\OutreachLog;
use App\Models\User;
use App\Models\Visitor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OutreachLog>
 */
class OutreachLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'visitor_id' => Visitor::factory(),
            'officer_id' => User::factory()->officer(),
            'attempt_type' => 'call',
            'attempt_date' => now(),
            'not_interested' => false,
        ];
    }
}

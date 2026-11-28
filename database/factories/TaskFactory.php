<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    public function definition(): array
    {
        $status = fake()->randomElement([
            'cancelled',
            'completed',
            'in_progress',
            'pending',
        ]);

        return [
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'department_id' => Department::factory(),
            'created_by' => User::factory(),
            'assigned_to' => fake()->boolean(80) ? User::factory() : null,
            'priority' => fake()->randomElement([
                'urgent',
                'high',
                'medium',
                'low',
            ]),
            'status' => $status,
            'due_date' => fake()->optional()->date(),
            'completed_at' => $status === 'completed'
                ? fake()->dateTimeBetween('-30 days', 'now')
                : null,
        ];
    }
}
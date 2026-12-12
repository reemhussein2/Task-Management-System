<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Department;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $companies = Company::factory(2)->create();

        $departments = collect();

        for ($i = 0; $i < 4; $i++) {
            $departments->push(
                Department::factory()->create([
                    'company_id' => $companies->random()->id,
                ])
            );
        }

        User::factory()->create([
            'name' => 'System Admin',
            'email' => 'admin@ionbit.test',
            'role' => 'admin',
            'department_id' => null,
        ]);

        $managers = collect();

        for ($i = 0; $i < 2; $i++) {
            $managers->push(
                User::factory()->create([
                    'email' => 'manager' . ($i + 1) . '@ionbit.test',
                    'role' => 'manager',
                    'department_id' => $departments->random()->id,
                ])
            );
        }

        $employees = collect();

        for ($i = 0; $i < 10; $i++) {
            $employees->push(
                User::factory()->create([
                    'email' => 'employee' . ($i + 1) . '@ionbit.test',
                    'role' => 'employee',
                    'department_id' => $departments->random()->id,
                ])
            );
        }

        User::factory()->create([
            'email' => 'inactive@ionbit.test',
            'role' => 'employee',
            'department_id' => $departments->random()->id,
            'is_active' => false,
        ]);

        for ($i = 0; $i < 30; $i++) {
            $task = Task::factory()->create([
                'department_id' => $departments->random()->id,
                'created_by' => $managers->random()->id,
                'assigned_to' => $employees->random()->id,
            ]);

            TaskComment::factory()
                ->count(rand(1, 3))
                ->create([
                    'task_id' => $task->id,
                    'user_id' => $employees->random()->id,
                ]);
        }
    }
}
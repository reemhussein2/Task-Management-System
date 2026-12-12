<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TaskAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function createDepartment(): int
    {
        $companyId = DB::table('companies')->insertGetId([
            'name' => 'Test Company',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return DB::table('departments')->insertGetId([
            'company_id' => $companyId,
            'name' => 'Test Department',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function createUser(int $departmentId, string $role, bool $active = true): User
    {
        return User::factory()->create([
            'department_id' => $departmentId,
            'role' => $role,
            'is_active' => $active,
        ]);
    }

    public function test_inactive_user_cannot_log_in(): void
    {
        $departmentId = $this->createDepartment();
        $user = $this->createUser($departmentId, 'employee', false);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_employee_cannot_view_another_employees_task(): void
    {
        $departmentId = $this->createDepartment();

        $employee1 = $this->createUser($departmentId, 'employee');
        $employee2 = $this->createUser($departmentId, 'employee');
        $manager = $this->createUser($departmentId, 'manager');

        $taskId = DB::table('tasks')->insertGetId([
            'title' => 'Private Task',
            'department_id' => $departmentId,
            'created_by' => $manager->id,
            'assigned_to' => $employee2->id,
            'priority' => 'medium',
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->actingAs($employee1)
            ->get('/tasks/' . $taskId);

        $response->assertForbidden();
    }

    public function test_manager_cannot_see_tasks_from_another_department(): void
    {
        $department1 = $this->createDepartment();
        $department2 = $this->createDepartment();

        $manager = $this->createUser($department1, 'manager');
        $otherEmployee = $this->createUser($department2, 'employee');

        DB::table('tasks')->insert([
            'title' => 'Other Department Task',
            'department_id' => $department2,
            'created_by' => $otherEmployee->id,
            'assigned_to' => $otherEmployee->id,
            'priority' => 'medium',
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->actingAs($manager)->get('/tasks');

        $response->assertOk();
        $response->assertDontSee('Other Department Task');
    }

    public function test_admin_can_access_admin_page(): void
    {
        $departmentId = $this->createDepartment();
        $admin = $this->createUser($departmentId, 'admin');

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertOk();
        $response->assertSee('Admin page');
    }
}
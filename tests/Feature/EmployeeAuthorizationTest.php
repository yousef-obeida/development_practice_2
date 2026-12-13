<?php

namespace Tests\Feature;

use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_employee_page_redirects_to_employee_login(): void
    {
        $this->get('/employees/create')
            ->assertRedirect(route('employees.login'));
    }

    public function test_guest_employee_index_redirects_to_employee_login(): void
    {
        $this->get('/employees')
            ->assertRedirect(route('employees.login'));
    }

    public function test_operation_employee_cannot_create_an_employee(): void
    {
        $operationEmployee = Employee::create([
            'name' => 'Operation',
            'email' => 'operation@example.com',
            'password' => 'password',
            'role' => 'operation',
        ]);

        $this->actingAs($operationEmployee, 'employee')
            ->post(route('employees.store'), [
                'name' => 'Another Employee',
                'email' => 'another@example.com',
                'password' => 'password',
                'password_confirmation' => 'password',
                'role' => 'operation',
            ])
            ->assertForbidden();
    }

    public function test_admin_employee_can_create_an_employee(): void
    {
        $adminEmployee = Employee::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $this->actingAs($adminEmployee, 'employee')
            ->post(route('employees.store'), [
                'name' => 'Another Employee',
                'email' => 'another@example.com',
                'password' => 'password',
                'password_confirmation' => 'password',
                'role' => 'operation',
            ])
            ->assertRedirect(route('employees.index'));

        $this->assertDatabaseHas('employees', ['email' => 'another@example.com']);
    }
}

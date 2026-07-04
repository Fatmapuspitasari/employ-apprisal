<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_redirects_to_dashboard(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/dashboard');
    }

    public function test_dashboard_returns_a_successful_response(): void
    {
        $user = User::factory()->create();

        Employee::create([
            'nip' => 'EMP-000',
            'nama' => 'Andi Pratama',
            'email' => 'andi@example.com',
            'jabatan' => 'Manager',
            'departemen' => 'HR',
            'status' => 'aktif',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Andi Pratama');
    }

    public function test_guest_is_redirected_to_login_before_dashboard(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_user_can_login_and_go_to_dashboard(): void
    {
        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }

    public function test_employee_index_returns_a_successful_response(): void
    {
        $user = User::factory()->create();

        Employee::create([
            'nip' => 'EMP-001',
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'jabatan' => 'Staff HR',
            'departemen' => 'HR',
            'status' => 'aktif',
        ]);

        $response = $this->actingAs($user)->get('/employees');

        $response
            ->assertOk()
            ->assertSee('Data Pegawai')
            ->assertSee('Budi Santoso');
    }

    public function test_employee_can_be_created(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/employees', [
            'nip' => 'EMP-002',
            'nama' => 'Sari Wijaya',
            'email' => 'sari@example.com',
            'jabatan' => 'Supervisor',
            'departemen' => 'Operasional',
            'status' => 'aktif',
        ]);

        $response->assertRedirect('/employees');

        $this->assertDatabaseHas('employees', [
            'nip' => 'EMP-002',
            'nama' => 'Sari Wijaya',
        ]);
    }

    public function test_new_menu_pages_return_successful_responses(): void
    {
        $user = User::factory()->create();

        foreach (['/departments', '/reports', '/users', '/profile', '/settings', '/appraisals'] as $path) {
            $this->actingAs($user)->get($path)->assertOk();
        }
    }

    public function test_appraisal_can_be_created(): void
    {
        $user = User::factory()->create();
        $employee = Employee::create([
            'nip' => 'EMP-003',
            'nama' => 'Dewi Lestari',
            'email' => 'dewi@example.com',
            'jabatan' => 'Analyst',
            'departemen' => 'Finance',
            'status' => 'aktif',
        ]);

        $response = $this->actingAs($user)->post('/appraisals', [
            'employee_id' => $employee->id,
            'periode' => '2026-07-01',
            'skor' => 88,
            'catatan' => 'Kinerja stabil.',
        ]);

        $response->assertRedirect('/appraisals');

        $this->assertDatabaseHas('appraisals', [
            'employee_id' => $employee->id,
            'skor' => 88,
            'predikat' => 'Baik',
        ]);
    }

    public function test_employee_export_returns_csv(): void
    {
        $user = User::factory()->create();

        Employee::create([
            'nip' => 'EMP-004',
            'nama' => 'Rama Putra',
            'email' => 'rama@example.com',
            'jabatan' => 'Staff',
            'departemen' => 'IT',
            'status' => 'aktif',
        ]);

        $response = $this->actingAs($user)->get('/employees/export');

        $response
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }
}

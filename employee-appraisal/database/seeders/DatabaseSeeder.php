<?php

namespace Database\Seeders;

use App\Models\Appraisal;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@appraisal.test'],
            [
                'name' => 'Admin Appraisal',
                'password' => Hash::make('password123'),
                'role' => 'Admin',
            ],
        );

        $employees = [
            ['nip' => 'EMP-001', 'nama' => 'Andi Pratama', 'email' => 'andi@appraisal.test', 'jabatan' => 'HR Manager', 'departemen' => 'HR', 'status' => 'aktif'],
            ['nip' => 'EMP-002', 'nama' => 'Sari Wijaya', 'email' => 'sari@appraisal.test', 'jabatan' => 'Finance Analyst', 'departemen' => 'Finance', 'status' => 'aktif'],
            ['nip' => 'EMP-003', 'nama' => 'Budi Santoso', 'email' => 'budi@appraisal.test', 'jabatan' => 'IT Support', 'departemen' => 'IT', 'status' => 'aktif'],
            ['nip' => 'EMP-004', 'nama' => 'Dewi Lestari', 'email' => 'dewi@appraisal.test', 'jabatan' => 'Supervisor Operasional', 'departemen' => 'Operasional', 'status' => 'aktif'],
            ['nip' => 'EMP-005', 'nama' => 'Rama Putra', 'email' => 'rama@appraisal.test', 'jabatan' => 'Staff Administrasi', 'departemen' => 'Administrasi', 'status' => 'nonaktif'],
        ];

        foreach ($employees as $employeeData) {
            $employee = Employee::updateOrCreate(
                ['nip' => $employeeData['nip']],
                $employeeData,
            );

            Appraisal::updateOrCreate(
                [
                    'employee_id' => $employee->id,
                    'periode' => now()->startOfMonth()->toDateString(),
                ],
                [
                    'skor' => match ($employeeData['nip']) {
                        'EMP-001' => 92,
                        'EMP-002' => 86,
                        'EMP-003' => 81,
                        'EMP-004' => 88,
                        default => 70,
                    },
                    'predikat' => match ($employeeData['nip']) {
                        'EMP-001' => 'Sangat Baik',
                        'EMP-002', 'EMP-003', 'EMP-004' => 'Baik',
                        default => 'Cukup',
                    },
                    'catatan' => 'Data contoh untuk kebutuhan demo aplikasi.',
                ],
            );
        }
    }
}

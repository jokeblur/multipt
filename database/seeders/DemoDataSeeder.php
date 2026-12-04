<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Super Admin
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@manajemenproyek.com'],
            [
                'name' => 'Super Admin',
                'username' => 'superadmin',
                'password' => bcrypt('password123'),
                'company_id' => null,
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );
        $superAdmin->assignRole('super_admin');

        // Create Demo Companies
        $companies = [
            [
                'company_code' => 'PT001',
                'company_name' => 'PT Konstruksi Indonesia',
                'npwp' => '12.345.678.9-012.345',
                'address' => 'Jl. Merdeka No. 100, Jakarta',
                'phone' => '021-123456',
                'email' => 'admin@ptkonstruksi.com',
                'director_name' => 'Budi Santoso',
                'status' => 'active',
            ],
            [
                'company_code' => 'PT002',
                'company_name' => 'PT Bangunan Maju',
                'npwp' => '23.456.789.0-123.456',
                'address' => 'Jl. Sudirman No. 50, Bandung',
                'phone' => '022-234567',
                'email' => 'admin@ptbangunan.com',
                'director_name' => 'Siti Nurhaliza',
                'status' => 'active',
            ],
        ];

        foreach ($companies as $companyData) {
            $company = Company::firstOrCreate(
                ['company_code' => $companyData['company_code']],
                $companyData
            );

            // Create Admin PT for each company
            $adminPt = User::firstOrCreate(
                ['email' => 'admin' . str_replace('PT', '', $companyData['company_code']) . '@manajemenproyek.com'],
                [
                    'name' => 'Admin ' . $companyData['company_name'],
                    'username' => 'admin_' . strtolower(str_replace('PT ', '', $companyData['company_code'])),
                    'password' => bcrypt('password123'),
                    'company_id' => $company->id,
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]
            );
            $adminPt->assignRole('admin_pt');

            // Create Staff PT for each company
            $staffPt = User::firstOrCreate(
                ['email' => 'staff' . str_replace('PT', '', $companyData['company_code']) . '@manajemenproyek.com'],
                [
                    'name' => 'Staff ' . $companyData['company_name'],
                    'username' => 'staff_' . strtolower(str_replace('PT ', '', $companyData['company_code'])),
                    'password' => bcrypt('password123'),
                    'company_id' => $company->id,
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]
            );
            $staffPt->assignRole('staff_pt');

            // Create demo projects for each company
            Project::firstOrCreate(
                ['project_code' => 'PRJ' . $companyData['company_code'] . '001'],
                [
                    'company_id' => $company->id,
                    'project_name' => 'Proyek Pembangunan Gedung A',
                    'project_location' => 'Jakarta',
                    'contract_number' => 'KTK-' . $companyData['company_code'] . '-001',
                    'contract_value' => 5000000000,
                    'start_date' => now()->subMonths(3),
                    'end_date' => now()->addMonths(6),
                    'description' => 'Pembangunan gedung perkantoran dengan 10 lantai',
                    'status' => 'berjalan',
                    'progress_percentage' => 45,
                    'created_by' => $adminPt->id,
                ]
            );

            Project::firstOrCreate(
                ['project_code' => 'PRJ' . $companyData['company_code'] . '002'],
                [
                    'company_id' => $company->id,
                    'project_name' => 'Proyek Renovasi Jembatan',
                    'project_location' => 'Bandung',
                    'contract_number' => 'KTK-' . $companyData['company_code'] . '-002',
                    'contract_value' => 3000000000,
                    'start_date' => now()->subMonth(),
                    'end_date' => now()->addMonths(8),
                    'description' => 'Renovasi dan perbaikan jembatan utama',
                    'status' => 'persiapan',
                    'progress_percentage' => 15,
                    'created_by' => $adminPt->id,
                ]
            );
        }
    }
}


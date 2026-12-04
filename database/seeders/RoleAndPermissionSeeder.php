<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()['cache']->forget('spatie.permission.cache');

        // Create roles
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $adminPt = Role::firstOrCreate(['name' => 'admin_pt', 'guard_name' => 'web']);
        $staffPt = Role::firstOrCreate(['name' => 'staff_pt', 'guard_name' => 'web']);

        // Super Admin Permissions
        $superAdminPermissions = [
            'view_dashboard',
            'manage_companies',
            'create_company',
            'edit_company',
            'delete_company',
            'manage_users',
            'create_user',
            'edit_user',
            'delete_user',
            'manage_projects',
            'create_project',
            'edit_project',
            'delete_project',
            'assign_project',
            'manage_documents',
            'upload_document',
            'delete_document',
            'download_document',
            'view_reports',
            'manage_settings',
            'view_activity_logs',
            'view_all_progress',
            'approve_progress',
        ];

        // Admin PT Permissions
        $adminPtPermissions = [
            'view_dashboard',
            'view_company_profile',
            'edit_company_profile',
            'view_projects',
            'view_project_detail',
            'download_document',
            'upload_document',
            'upload_progress_report',
            'upload_documentation',
            'view_progress_history',
            'manage_staff',
            'create_user',
            'edit_user',
            'delete_user',
        ];

        // Staff PT Permissions
        $staffPtPermissions = [
            'view_dashboard',
            'view_projects',
            'view_project_detail',
            'download_document',
            'upload_documentation',
            'view_progress_history',
        ];

        // Create permissions
        foreach (array_merge($superAdminPermissions, $adminPtPermissions, $staffPtPermissions) as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Assign permissions to roles
        $superAdmin->syncPermissions($superAdminPermissions);
        $adminPt->syncPermissions($adminPtPermissions);
        $staffPt->syncPermissions($staffPtPermissions);
    }
}


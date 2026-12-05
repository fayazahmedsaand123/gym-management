<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            'dashboard' => ['view'],
            'members' => ['view', 'create', 'update', 'delete'],
            'membership_plans' => ['view', 'create', 'update', 'delete'],
            'trainers' => ['view', 'create', 'update', 'delete'],
            'training_packages' => ['view', 'create', 'update', 'delete'],
            'classes' => ['view', 'create', 'update', 'delete'],
            'bookings' => ['view', 'create', 'update', 'delete'],
            'attendance' => ['view', 'create', 'update', 'delete'],
            'payments' => ['view', 'create', 'update', 'delete'],
            'expenses' => ['view', 'create', 'update', 'delete'],
            'equipment' => ['view', 'create', 'update', 'delete'],
            'lockers' => ['view', 'create', 'update', 'delete'],
            'diet_plans' => ['view', 'create', 'update', 'delete'],
            'measurements' => ['view', 'create', 'update', 'delete'],
            'staff' => ['view', 'create', 'update', 'delete'],
            'users' => ['view', 'create', 'update', 'delete'],
            'reports' => ['view'],
            'settings' => ['view', 'update'],
            'roles' => ['view', 'update'],
        ];

        $allSlugs = [];

        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                $slug = "{$module}.{$action}";
                $allSlugs[] = $slug;

                Permission::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'name' => str($action)->headline().' '.str($module)->headline(),
                        'module' => $module,
                    ]
                );
            }
        }

        $roleDefinitions = [
            'super-admin' => [
                'name' => 'Super Admin',
                'description' => 'Full access to every module and setting.',
                'permissions' => $allSlugs,
            ],
            'admin' => [
                'name' => 'Admin',
                'description' => 'Manages daily gym operations and staff.',
                'permissions' => array_values(array_diff($allSlugs, ['roles.update'])),
            ],
            'trainer' => [
                'name' => 'Trainer',
                'description' => 'Manages assigned members, classes, diets, and measurements.',
                'permissions' => [
                    'dashboard.view',
                    'members.view',
                    'classes.view',
                    'bookings.view',
                    'attendance.view',
                    'attendance.create',
                    'diet_plans.view',
                    'diet_plans.create',
                    'diet_plans.update',
                    'measurements.view',
                    'measurements.create',
                    'measurements.update',
                    'reports.view',
                ],
            ],
            'receptionist' => [
                'name' => 'Receptionist',
                'description' => 'Handles front desk, members, attendance, and payments.',
                'permissions' => [
                    'dashboard.view',
                    'members.view',
                    'members.create',
                    'members.update',
                    'membership_plans.view',
                    'classes.view',
                    'bookings.view',
                    'bookings.create',
                    'bookings.update',
                    'attendance.view',
                    'attendance.create',
                    'payments.view',
                    'payments.create',
                    'payments.update',
                    'expenses.view',
                    'equipment.view',
                    'lockers.view',
                    'lockers.update',
                    'reports.view',
                ],
            ],
            'member' => [
                'name' => 'Member',
                'description' => 'Member portal access.',
                'permissions' => [
                    'dashboard.view',
                    'measurements.view',
                    'payments.view',
                    'diet_plans.view',
                ],
            ],
        ];

        foreach ($roleDefinitions as $slug => $definition) {
            $role = Role::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $definition['name'],
                    'description' => $definition['description'],
                    'is_system' => true,
                ]
            );

            $role->permissions()->sync(
                Permission::whereIn('slug', $definition['permissions'])->pluck('id')
            );
        }
    }
}

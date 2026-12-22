<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'patient.view',
            'patient.create',
            'patient.update',
            'registration.view',
            'registration.create',
            'registration.update',
            'clinical.view',
            'clinical.create',
            'clinical.update',
            'clinical.vitals',
            'inpatient.view',
            'inpatient.create',
            'inpatient.update',
            'billing.view',
            'billing.create',
            'billing.update',
            'pharmacy.view',
            'pharmacy.create',
            'pharmacy.update',
            'reporting.view',
            'reporting.export',
            'user.manage',
        ];

        foreach ($permissions as $permissionName) {
            Permission::findOrCreate($permissionName, 'web');
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $rolePermissions = [
            'admin' => $permissions,
            'pendaftaran' => [
                'patient.view', 'patient.create', 'patient.update',
                'registration.view', 'registration.create', 'registration.update',
            ],
            'dokter' => [
                'patient.view', 'clinical.view', 'clinical.create', 'clinical.update', 'clinical.vitals',
                'inpatient.view', 'inpatient.create', 'inpatient.update',
            ],
            'perawat' => [
                'patient.view', 'clinical.view', 'clinical.vitals',
                'inpatient.view', 'inpatient.create', 'inpatient.update',
            ],
            'kasir' => [
                'patient.view', 'registration.view',
                'billing.view', 'billing.create', 'billing.update',
            ],
            'apoteker' => [
                'patient.view', 'clinical.view',
                'pharmacy.view', 'pharmacy.create', 'pharmacy.update',
            ],
            'manajemen' => ['reporting.view', 'reporting.export'],
        ];

        foreach ($rolePermissions as $roleName => $permissionNames) {
            $role = Role::findOrCreate($roleName, 'web');
            $role->syncPermissions($permissionNames);
        }
    }
}

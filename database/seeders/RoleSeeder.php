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

        $domains = ['patient', 'registration', 'clinical', 'billing', 'inpatient', 'pharmacy', 'reporting'];
        $actions = ['view', 'create', 'update', 'delete'];

        foreach ($domains as $d) {
            foreach ($actions as $a) {
                Permission::findOrCreate("$d.$a");
            }
        }
        Permission::findOrCreate('clinical.vitals');

        $matrix = [
            'admin'       => ['*'],
            'pendaftaran' => ['patient.*', 'registration.*'],
            'dokter'      => ['patient.view', 'clinical.*'],
            'perawat'     => ['patient.view', 'clinical.view', 'clinical.vitals'],
            'kasir'       => ['billing.*', 'registration.view'],
            'apoteker'    => ['pharmacy.*', 'clinical.view'],
            'manajemen'   => ['reporting.*'],
        ];

        foreach ($matrix as $roleName => $rules) {
            $role = Role::findOrCreate($roleName);

            $perms = Permission::all()->filter(function ($p) use ($rules) {
                foreach ($rules as $rule) {
                    if ($rule === '*') return true;
                    if (str_ends_with($rule, '.*') && str_starts_with($p->name, substr($rule, 0, -1))) return true;
                    if ($rule === $p->name) return true;
                }
                return false;
            });

            $role->syncPermissions($perms);
        }
    }
}

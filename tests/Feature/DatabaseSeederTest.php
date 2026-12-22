<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_assigns_expected_role_permissions(): void
    {
        $this->seed(DatabaseSeeder::class);

        $doctor = Role::findByName('dokter', 'web');
        $management = Role::findByName('manajemen', 'web');

        $this->assertTrue($doctor->hasPermissionTo('patient.view', 'web'));
        $this->assertFalse($management->hasPermissionTo('patient.view', 'web'));
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AksesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_patient_list(): void
    {
        $this->get('/pasien')
            ->assertRedirect('/login');
    }

    public function test_doctor_with_patient_view_permission_can_open_patient_list(): void
    {
        $this->seed(RoleSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('dokter');

        $this->actingAs($user)
            ->get('/pasien')
            ->assertOk()
            ->assertSeeText('Daftar pasien (placeholder)');
    }

    public function test_management_user_without_patient_view_permission_is_forbidden(): void
    {
        $this->seed(RoleSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('manajemen');

        $this->actingAs($user)
            ->get('/pasien')
            ->assertForbidden();
    }
}

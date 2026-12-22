<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Exceptions\RoleDoesNotExist;
use Spatie\Permission\Models\Role;

class BuatUser extends Command
{
    protected $signature = 'hs:buat-user {role=admin}';

    protected $description = 'Membuat user dan memberinya role';

    public function handle(): int
    {
        $roleName = $this->argument('role');

        try {
            $role = Role::findByName($roleName, 'web');
        } catch (RoleDoesNotExist) {
            $this->error("Role '{$roleName}' tidak ditemukan. Jalankan db:seed terlebih dahulu.");

            return self::FAILURE;
        }

        $name = $this->ask('Nama');
        $email = $this->ask('Email');

        $validated = Validator::make(
            ['name' => $name, 'email' => $email],
            ['name' => ['required', 'string', 'max:255'], 'email' => ['required', 'email', 'max:255', 'unique:users,email']],
        )->validate();

        do {
            $password = $this->secret('Password (minimal 12 karakter)');
            $validPassword = is_string($password) && mb_strlen($password) >= 12;

            if (! $validPassword) {
                $this->error('Password harus terdiri dari minimal 12 karakter.');
            }
        } while (! $validPassword);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $password,
        ]);
        $user->assignRole($role);

        $this->info("User {$user->email} berhasil dibuat dengan role {$roleName}.");

        return self::SUCCESS;
    }
}

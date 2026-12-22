<?php

namespace Tests;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Schema;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (! Schema::hasTable('roles')) {
            return;
        }

        foreach ([Role::ADMIN, Role::PETUGAS, Role::DOKTER, Role::PIMPINAN] as $roleName) {
            Role::firstOrCreate(['role_name' => $roleName]);
        }
    }

    protected function userWithRole(string $roleName, string $username, string $status = User::STATUS_AKTIF): User
    {
        return User::factory()->create([
            'role_id' => Role::where('role_name', $roleName)->value('role_id'),
            'username' => $username,
            'status' => $status,
        ]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserProvisioningTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_user_is_provisioned_from_environment_during_migration(): void
    {
        $user = User::query()
            ->where('username', config('admin.username'))
            ->firstOrFail();

        $this->assertModelExists($user);
        $this->assertTrue(Hash::check(config('admin.password'), $user->password));
    }
}

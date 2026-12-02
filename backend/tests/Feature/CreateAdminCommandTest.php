<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_account_can_be_provisioned_without_public_registration(): void
    {
        $this->artisan('admin:create')
            ->expectsQuestion('Tên quản trị viên', 'Admin Demo')
            ->expectsQuestion('Email quản trị', 'ADMIN@example.com')
            ->expectsQuestion('Mật khẩu (ít nhất 12 ký tự)', 'a-secure-admin-password')
            ->expectsQuestion('Xác nhận mật khẩu', 'a-secure-admin-password')
            ->expectsOutputToContain('Đã tạo tài khoản quản trị.')
            ->assertExitCode(0);

        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $this->assertSame('admin', $admin->role);
        $this->assertSame('active', $admin->status);
        $this->assertTrue(password_verify('a-secure-admin-password', $admin->password));
    }
}

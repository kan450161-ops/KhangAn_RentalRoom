<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdminCommand extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Create an admin account through a private console prompt';

    public function handle(): int
    {
        $name = trim($this->ask('Tên quản trị viên'));
        $email = strtolower(trim($this->ask('Email quản trị')));
        $password = $this->secret('Mật khẩu (ít nhất 12 ký tự)');
        $passwordConfirmation = $this->secret('Xác nhận mật khẩu');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $passwordConfirmation,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ], [
            'name.required' => 'Vui lòng nhập tên quản trị viên.',
            'email.required' => 'Vui lòng nhập email quản trị.',
            'email.email' => 'Email quản trị không hợp lệ.',
            'email.unique' => 'Email này đã được sử dụng.',
            'password.min' => 'Mật khẩu phải có ít nhất 12 ký tự.',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->info('Đã tạo tài khoản quản trị. Hãy đăng nhập tại /admin/login.');

        return self::SUCCESS;
    }
}

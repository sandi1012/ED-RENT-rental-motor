<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $name = config('admin.name');
        $email = config('admin.email');
        $password = config('admin.password');

        if (empty($email) || empty($password)) {
            throw new RuntimeException(
                'Email dan password admin belum dikonfigurasi.'
            );
        }

        $existingUser = User::where('email', $email)->first();

        if ($existingUser) {
            if (!$existingUser->isAdmin()) {
                throw new RuntimeException(
                    'Email tersebut sudah digunakan oleh akun non-admin.'
                );
            }

            return;
        }

        $admin = new User();

        $admin->name = $name;
        $admin->email = $email;
        $admin->password = $password;
        $admin->role = 'admin';

        $admin->save();
    }
}

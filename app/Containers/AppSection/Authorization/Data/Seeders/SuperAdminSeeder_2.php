<?php

namespace App\Containers\AppSection\Authorization\Data\Seeders;

use App\Containers\AppSection\User\Actions\CreateAdminAction;
use App\Containers\AppSection\User\Models\User;
use App\Ship\Parents\Seeders\Seeder as ParentSeeder;

final class SuperAdminSeeder_2 extends ParentSeeder
{
    public function run(CreateAdminAction $action): void
    {
        $email = config('portfolio.admin.email');
        $password = config('portfolio.admin.password');
        if (!is_string($email) || $email === '' || !is_string($password) || strlen($password) < 16) {
            return;
        }

        if (User::query()->where('email', strtolower($email))->exists()) {
            return;
        }

        $action->run([
            'email' => strtolower($email),
            'password' => $password,
            'name' => config('portfolio.admin.name') ?: 'Portfolio Admin',
        ]);
    }
}

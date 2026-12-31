<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserTableSeeder extends Seeder
{
    public function run()
    {
        $users = array(
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@mail.com',
                'password' => bcrypt('password@superadmin'),
                'foto' => '/img/user.jpg',
                'level' => 0
            ],
            [
                'name' => 'Admin',
                'email' => 'Admin@mail.com',
                'password' => bcrypt('password@admin'),
                'foto' => '/img/user.jpg',
                'level' => 1
            ],
            [
                'name' => 'Kasir',
                'email' => 'kasir@mail.com',
                'password' => bcrypt('password@kasir'),
                'foto' => '/img/user.jpg',
                'level' => 2
            ]
        );

        array_map(function (array $user) {
            User::query()->updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }, $users);
    }
}
<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = Role::where('slug', 'super-admin')->first();

        User::updateOrCreate(
            ['email' => 'admin@gym.test'],
            [
                'role_id' => $superAdmin?->id,
                'name' => 'Super Admin',
                'phone' => '03000000000',
                'password' => 'Admin@12345',
                'status' => 'active',
            ]
        );
    }
}

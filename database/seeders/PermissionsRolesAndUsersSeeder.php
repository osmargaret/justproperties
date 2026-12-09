<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PermissionsRolesAndUsersSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolesSeeder::class);

        $now = now();
        $password = Hash::make('password');
        $nigeriaId = Country::query()->where('code', 'NG')->value('id');

        $adminRoleId = Role::query()->where('slug', Role::SLUG_SUPER_ADMIN)->value('id');

        User::unguarded(function () use ($password, $now, $nigeriaId, $adminRoleId) {
            User::query()->updateOrCreate(
                ['email' => 'admin@example.com'],
                [
                    'name' => 'Admin User',
                    'password' => $password,
                    'email_verified_at' => $now,
                    'two_factor_enable' => false,
                    'role_id' => $adminRoleId,
                    'phone' => '+2348000000001',
                    'country_id' => $nigeriaId,
                ]
            );

            User::query()->updateOrCreate(
                ['email' => 'seller@example.com'],
                [
                    'name' => 'Demo Seller',
                    'password' => $password,
                    'email_verified_at' => $now,
                    'two_factor_enable' => false,
                    'role_id' => null,
                    'phone' => '+2348000000002',
                    'country_id' => $nigeriaId,
                ]
            );

            User::query()->updateOrCreate(
                ['email' => 'buyer@example.com'],
                [
                    'name' => 'Demo Buyer',
                    'password' => $password,
                    'email_verified_at' => $now,
                    'two_factor_enable' => false,
                    'role_id' => null,
                    'phone' => '+2348000000003',
                    'country_id' => $nigeriaId,
                ]
            );
        });
    }
}
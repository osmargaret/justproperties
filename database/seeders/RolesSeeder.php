<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        $all = ['browse', 'read', 'edit', 'add', 'delete'];

        $roles = [
            Role::SLUG_SUPER_ADMIN => [
                'name' => 'Super Admin',
                'users_permission' => $all,
                'promotions_permission' => $all,
                'properties_permission' => $all,
                'posts_permission' => $all,
                'payments_permission' => $all,
                'coupons_permission' => $all,
                'settings_permission' => $all,
            ],
            Role::SLUG_PROPERTY_MANAGER => [
                'name' => 'Property Manager',
                'users_permission' => ['browse', 'read'],
                'promotions_permission' => ['browse', 'read'],
                'properties_permission' => $all,
                'posts_permission' => ['browse', 'read'],
                'payments_permission' => ['browse', 'read'],
                'coupons_permission' => [],
                'settings_permission' => ['browse'],
            ],
            Role::SLUG_PROMOTION_MANAGER => [
                'name' => 'Promotion Manager',
                'users_permission' => ['browse', 'read'],
                'promotions_permission' => $all,
                'properties_permission' => ['browse', 'read'],
                'posts_permission' => ['browse', 'read'],
                'payments_permission' => ['browse', 'read', 'edit'],
                'coupons_permission' => $all,
                'settings_permission' => ['browse'],
            ],
            Role::SLUG_CONTENT_MANAGER => [
                'name' => 'Content Manager',
                'users_permission' => ['browse', 'read'],
                'promotions_permission' => ['browse', 'read'],
                'properties_permission' => ['browse', 'read'],
                'posts_permission' => $all,
                'payments_permission' => [],
                'coupons_permission' => [],
                'settings_permission' => ['browse'],
            ],
            Role::SLUG_SUPPORT => [
                'name' => 'Support',
                'users_permission' => ['browse', 'read', 'edit'],
                'promotions_permission' => ['browse', 'read'],
                'properties_permission' => ['browse', 'read'],
                'posts_permission' => ['browse', 'read'],
                'payments_permission' => ['browse', 'read', 'edit'],
                'coupons_permission' => ['browse', 'read'],
                'settings_permission' => [],
            ],
        ];

        foreach ($roles as $slug => $payload) {
            Role::query()->updateOrCreate(
                ['slug' => $slug],
                array_merge($payload, ['slug' => $slug])
            );
        }
    }
}
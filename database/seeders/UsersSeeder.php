<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');
        $countryId = Country::query()->where('code', 'NG')->value('id');
        $supportRoleId = Role::query()->where('slug', Role::SLUG_SUPPORT)->value('id');
        $propertyManagerRoleId = Role::query()->where('slug', Role::SLUG_PROPERTY_MANAGER)->value('id');

        $users = [
            [
                'email' => 'seller1@example.com',
                'name' => 'Tunde Bakare',
                'phone' => '+2348011111111',
            ],
            [
                'email' => 'seller2@example.com',
                'name' => 'Chioma Nwachukwu',
                'phone' => '+2348022222222',
            ],
            [
                'email' => 'seller3@example.com',
                'name' => 'Abubakar Musa',
                'phone' => '+2348033333333',
            ],
            [
                'email' => 'seller4@example.com',
                'name' => 'Funmi Adebayo',
                'phone' => '+2348044444444',
            ],
            [
                'email' => 'buyer1@example.com',
                'name' => 'Emeka Okafor',
                'phone' => '+2348055555555',
            ],
            [
                'email' => 'buyer2@example.com',
                'name' => 'Fatima Yusuf',
                'phone' => '+2348066666666',
            ],
            [
                'email' => 'buyer3@example.com',
                'name' => 'Kofi Mensah',
                'phone' => '+2348077777777',
            ],
            [
                'email' => 'buyer4@example.com',
                'name' => 'Yetunde Balogun',
                'phone' => '+2348088888888',
            ],
            [
                'email' => 'staff1@example.com',
                'name' => 'Staff Agent John',
                'role_id' => $propertyManagerRoleId,
                'phone' => '+2348099999999',
            ],
            [
                'email' => 'staff2@example.com',
                'name' => 'Staff Support Jane',
                'role_id' => $supportRoleId,
                'phone' => '+2348099999990',
            ],
        ];

        foreach ($users as $u) {
            User::query()->updateOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'password' => $password,
                    'email_verified_at' => now(),
                    'two_factor_enable' => false,
                    'role_id' => $u['role_id'] ?? null,
                    'phone' => $u['phone'],
                    'country_id' => $countryId,
                ]
            );
        }
    }
}
<?php

namespace Tests\Feature\Auth;

use App\Livewire\Auth\Login;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LoginRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_with_list_property_redirect_goes_to_list_property(): void
    {
        $user = User::factory()->create();

        Livewire::test(Login::class, ['redirect' => 'list-property'])
            ->set('email', $user->email)
            ->set('password', 'password')
            ->call('login')
            ->assertRedirect(route('list-property'));
    }

    public function test_login_with_invalid_redirect_uses_dashboard(): void
    {
        $user = User::factory()->create();

        Livewire::test(Login::class, ['redirect' => 'evil-url'])
            ->set('email', $user->email)
            ->set('password', 'password')
            ->call('login')
            ->assertRedirect($user->dashboard_url);
    }
}
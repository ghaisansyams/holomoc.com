<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_header_shows_the_signed_in_account_only_after_login(): void
    {
        $this->get('/')->assertOk()->assertDontSee('data-account', false);

        $user = User::create([
            'name' => 'Sari Dewi', 'email' => 'sari@example.com', 'password' => null,
            'status' => 1, 'role' => 1, 'email_verified_at' => now(),
        ]);

        $this->actingAs($user)->get('/')->assertOk()
            ->assertSee('data-account', false)
            ->assertSee('sari@example.com')
            ->assertSee(route('logout'), false)
            ->assertDontSee('href="' . route('login') . '"', false);

    }
}

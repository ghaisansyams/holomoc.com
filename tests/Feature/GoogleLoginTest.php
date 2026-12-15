<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GoogleLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_cancelling_on_google_returns_to_login_with_a_friendly_message(): void
    {
        $this->get('/google/callback?error=access_denied')
            ->assertRedirect(route('login'))
            ->assertSessionHas('error', fn ($m) => str_contains($m, 'cancelled'));
    }

    public function test_opening_the_callback_without_a_code_never_shows_a_raw_error(): void
    {
        $this->get('/google/callback')
            ->assertRedirect(route('login'))
            ->assertSessionHas('error', fn ($m) => !str_contains($m, 'googleapis') && str_contains($m, 'try again'));
    }

    public function test_redirect_to_google_carries_the_configured_callback(): void
    {
        config(['services.google.client_id' => 'x.apps.googleusercontent.com', 'services.google.client_secret' => 's',
                'services.google.redirect' => 'https://holomoc.com/google/callback']);

        $location = $this->get('/google/redirect')->assertRedirect()->headers->get('Location');
        $this->assertStringContainsString('accounts.google.com', $location);
        $this->assertStringContainsString(rawurlencode('https://holomoc.com/google/callback'), $location);
    }
}

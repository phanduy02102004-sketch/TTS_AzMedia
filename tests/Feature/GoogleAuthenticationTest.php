<?php

namespace Tests\Feature;

use Tests\TestCase;

class GoogleAuthenticationTest extends TestCase
{
    public function test_google_login_redirect_stores_oauth_state_and_type()
    {
        config([
            'services.google.client_id' => 'client-id',
            'services.google.client_secret' => 'client-secret',
            'services.google.redirect' => 'https://example.test/auth/google/callback/complete',
        ]);

        $response = $this->get(route('google.redirect', ['type' => 'intern']));
        $response->assertRedirect();
        $this->assertSessionHas('google_oauth.type', 'intern');
        $this->assertNotEmpty(session('google_oauth.state'));
    }

    public function test_google_callback_rejects_an_invalid_state_and_clears_the_flow()
    {
        session(['google_oauth' => ['state' => 'expected-state', 'type' => 'portal']]);

        $this->get(route('google.callback', ['state' => 'incorrect-state']))
            ->assertRedirect(route('azmedia.login'))
            ->assertSessionHas('error');

        $this->assertNull(session('google_oauth'));
    }
}

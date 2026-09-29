<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'hm.api_tokens' => ['test-token'],
            'hm.sites' => ['site_fr', 'site_ma'],
            'hm.mock.client_email' => 'john@doe.com',
            'hm.mock.client_key' => 'KEY_123',
        ]);
    }

    public function test_rejects_missing_or_invalid_token(): void
    {
        $this->postJson('/api/client', ['email' => 'john@doe.com'])->assertStatus(401);
        $this->postJson('/api/client', ['api_token' => 'nope', 'email' => 'john@doe.com'])->assertStatus(401);
    }

    public function test_accepts_bearer_token(): void
    {
        $this->withToken('test-token')
            ->postJson('/api/client', ['email' => 'john@doe.com', 'sites' => ['site_fr']])
            ->assertOk()
            ->assertJsonPath('site_fr.profil.email', 'john@doe.com');
    }

    public function test_client_search_defaults_to_all_configured_sites(): void
    {
        $this->postJson('/api/client', ['api_token' => 'test-token', 'key' => 'KEY_123'])
            ->assertOk()
            ->assertJsonStructure(['site_fr' => ['statuts', 'dates', 'profil'], 'site_ma' => ['profil']]);
    }

    public function test_unknown_client_returns_not_found_per_site(): void
    {
        $this->postJson('/api/client', ['api_token' => 'test-token', 'email' => 'jane@doe.com', 'sites' => ['site_fr']])
            ->assertOk()
            ->assertJsonPath('site_fr.message', 'Client non trouvé');
    }

    public function test_client_search_requires_email_or_key(): void
    {
        $this->postJson('/api/client', ['api_token' => 'test-token'])->assertStatus(422);
    }

    public function test_order_search(): void
    {
        $this->postJson('/api/orders', ['api_token' => 'test-token', 'order_ref' => 'CMD-FR-001', 'sites' => ['site_fr']])
            ->assertOk()
            ->assertJsonPath('site_fr.0.reference_interne', 'CMD-FR-001');

        $this->postJson('/api/orders', ['api_token' => 'test-token'])->assertStatus(422);
    }
}

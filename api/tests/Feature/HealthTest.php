<?php

namespace Tests\Feature;

use Tests\TestCase;

class HealthTest extends TestCase
{
    public function test_health_returns_minimal_ok_payload(): void
    {
        $response = $this->get('/health');

        $response->assertOk();
        $this->assertSame('{"status":"ok"}', $response->getContent());
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
        $response->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $response->assertCookieMissing(config('session.cookie'));
    }

    public function test_health_rejects_writes(): void
    {
        $this->post('/health')->assertStatus(405);
    }
}

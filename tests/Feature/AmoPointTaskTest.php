<?php

namespace Tests\Feature;

use App\Models\ApiRecord;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AmoPointTaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_jokes_route_returns_table_records_as_json(): void
    {
        ApiRecord::create([
            'source' => 'official-joke-api',
            'external_id' => 7,
            'type' => 'general',
            'setup' => 'Setup',
            'punchline' => 'Punchline',
            'payload' => ['id' => 7],
            'fetched_at' => now(),
        ]);

        $this->getJson('/api/jokes')
            ->assertOk()
            ->assertJsonPath('0.source', 'official-joke-api')
            ->assertJsonPath('0.setup', 'Setup');
    }

    public function test_visit_endpoint_stores_tracker_payload_without_csrf_token(): void
    {
        $this->postJson('/api/visits', [
            'visitor_uid' => 'visitor-1',
            'ip' => '127.0.0.1',
            'city' => 'Simferopol',
            'device' => 'desktop',
            'page_url' => 'https://example.com/page',
        ])->assertCreated()
            ->assertJson(['status' => 'ok']);

        $this->assertDatabaseHas('visits', [
            'visitor_uid' => 'visitor-1',
            'city' => 'Simferopol',
            'device' => 'desktop',
        ]);
    }

    public function test_stats_page_requires_password_session(): void
    {
        Visit::create([
            'visitor_uid' => 'visitor-1',
            'ip' => '127.0.0.1',
            'city' => 'Simferopol',
            'device' => 'desktop',
            'visited_at' => now(),
        ]);

        $this->get('/stats')->assertRedirect('/stats/login');

        $this->withSession(['stats_authenticated' => true])
            ->get('/stats')
            ->assertOk()
            ->assertSee('Статистика посещений');
    }
}

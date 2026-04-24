<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_service_can_be_created(): void
    {
        $response = $this->postJson('/api/services', [
            'name' => 'Window Cleaning',
            'description' => 'Window cleaning for apartments.',
            'price' => 80.50,
            'status' => Service::STATUS_DRAFT,
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.status', Service::STATUS_DRAFT);
    }

    public function test_invalid_service_status_transition_returns_conflict(): void
    {
        $service = Service::factory()->create(['status' => Service::STATUS_DRAFT]);

        $response = $this->putJson("/api/services/{$service->id}", [
            'status' => Service::STATUS_ARCHIVED,
        ]);

        $response->assertStatus(409);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_can_be_created_for_published_service(): void
    {
        $service = Service::factory()->create(['status' => Service::STATUS_PUBLISHED]);

        $response = $this->postJson('/api/booking', [
            'service_id' => $service->id,
            'customer_name' => 'Alex',
            'customer_email' => 'alex@example.com',
            'notes' => 'Please call first.',
        ]);

        $response->assertCreated()
            ->assertJsonFragment(['status' => Booking::STATUS_PENDING]);

        $this->assertDatabaseHas('bookings', [
            'service_id' => $service->id,
            'customer_email' => 'alex@example.com',
            'status' => Booking::STATUS_PENDING,
        ]);
    }

    public function test_invalid_booking_transition_returns_conflict(): void
    {
        $booking = Booking::factory()->create(['status' => Booking::STATUS_ACCEPTED]);

        $response = $this->putJson("/api/booking/{$booking->id}", [
            'status' => Booking::STATUS_REJECTED,
        ]);

        $response->assertStatus(409);
    }
}

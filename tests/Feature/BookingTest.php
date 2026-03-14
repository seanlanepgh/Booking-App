<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Client;
use App\Models\Booking;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $client;

    protected function setUp(): void
    {
        parent::setUp();

        // Create user and client
        $this->user = User::factory()->create();
        $this->client = Client::factory()->create();

        // Authenticate with Sanctum
        Sanctum::actingAs($this->user, ['*']);
    }
    
    // Need more test case for example what happens if a booking overlaps into another week. 
    // I just allowed for it be present in both weeks don't want to loss bookings if they aint fully in the week.


    /** @test */
    public function user_can_create_a_booking()
    {
        $response = $this->postJson('/api/bookings', [
            'title' => 'Test Booking',
            'description' => 'Booking description',
            'start_time' => now()->addHour()->format('Y-m-d H:i:s'),
            'end_time' => now()->addHours(2)->format('Y-m-d H:i:s'),
            'client_id' => $this->client->id,
            'user_id'=> $this->user->id
        ]);

        $response->assertStatus(201)
                 ->assertJsonFragment(['title' => 'Test Booking']);

        $this->assertDatabaseHas('bookings', [
            'title' => 'Test Booking',
            'user_id' => $this->user->id,
            'client_id' => $this->client->id,
        ]);
    }

    /** @test */
    public function user_cannot_create_overlapping_bookings()
    {
        // Existing booking
        $existingBooking = Booking::factory()->create([
            'user_id' => $this->user->id,
            'client_id' => $this->client->id,
            'start_time' => now()->addHour(),
            'end_time' => now()->addHours(2),
        ]);

        // Try to create overlapping booking
        $response = $this->postJson('/api/bookings', [
            'title' => 'Overlap Booking',
            'start_time' => now()->addHour()->addMinutes(30)->format('Y-m-d H:i:s'),
            'end_time' => now()->addHours(3)->format('Y-m-d H:i:s'),
            'client_id' => $this->client->id,
            'user_id' => $this->user->id,
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'message' => 'User already has a booking during this time.'
        ]);
    }

    /** @test */
    public function can_get_bookings_for_a_week()
    {
        // Acting as a logged-in user
    $this->actingAs($this->user, 'api'); // or 'web' if using session auth

    // Booking for this user
    $myBooking = Booking::factory()->create([
        'user_id' => $this->user->id,
        'client_id' => $this->client->id,
        'title' => 'My Booking',
        'start_time' => now()->startOfWeek()->addDay(),
        'end_time' => now()->startOfWeek()->addDay()->addHour(),
    ]);

    // Booking for another user
    $otherUser = User::factory()->create();
    $otherBooking = Booking::factory()->create([
        'user_id' => $otherUser->id,
        'client_id' => $this->client->id,
        'title' => 'Other Booking',
        'start_time' => now()->startOfWeek()->addDay(),
        'end_time' => now()->startOfWeek()->addDay()->addHour(),
    ]);

    // Pick a date within the week
    $weekDate = now()->startOfWeek()->addDay()->format('Y-m-d');

    // Call the API
    $response = $this->getJson("/api/bookings?week={$weekDate}");

    $response->assertStatus(200);

    // Assert the returned data only contains bookings for this user
    $responseData = $response->json();

    foreach ($responseData as $booking) {
        $this->assertEquals($this->user->id, $booking['user']['id'], 'Booking returned for wrong user!');
    }

    // Assert my booking is present
    $response->assertJsonFragment(['title' => $myBooking->title]);

    // Assert the other user's booking is NOT present
    $response->assertJsonMissing(['title' => $otherBooking->title]);
    }
}
<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Space;
use App\Models\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingConfirmationMail;

class CoworkingSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Créer un utilisateur de test
        $this->user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com'
        ]);

        // Créer un espace de test
        $this->space = Space::create([
            'name' => 'Test Space',
            'type' => 'meeting-room',
            'capacity' => 10,
            'price' => 25.00,
            'description' => 'Test space description',
            'adress' => '123 Test Street',
            'available' => true,
        ]);
    }

    /** @test */
    public function user_can_view_dashboard_with_spaces()
    {
        $response = $this->actingAs($this->user)->get('/dashboard');
        
        $response->assertStatus(200);
        $response->assertSee('Test Space');
        $response->assertSee('Filtrer les Espaces');
    }

    /** @test */
    public function user_can_filter_spaces_by_name()
    {
        // Créer un autre espace
        Space::create([
            'name' => 'Another Space',
            'type' => 'private-office',
            'capacity' => 5,
            'price' => 15.00,
            'description' => 'Another test space',
            'adress' => '456 Another Street',
            'available' => true,
        ]);

        $response = $this->actingAs($this->user)->get('/dashboard?name=Test');
        
        $response->assertStatus(200);
        $response->assertSee('Test Space');
        $response->assertDontSee('Another Space');
    }

    /** @test */
    public function user_can_filter_spaces_by_capacity()
    {
        $response = $this->actingAs($this->user)->get('/dashboard?capacity=6-10');
        
        $response->assertStatus(200);
        $response->assertSee('Test Space');
    }

    /** @test */
    public function user_can_filter_spaces_by_type()
    {
        $response = $this->actingAs($this->user)->get('/dashboard?type=meeting-room');
        
        $response->assertStatus(200);
        $response->assertSee('Test Space');
    }

    /** @test */
    public function user_can_create_booking_and_receive_email()
    {
        Mail::fake();

        $bookingData = [
            'space_id' => $this->space->id,
            'start_time' => now()->addDay()->setTime(10, 0)->toDateTimeString(),
            'end_time' => now()->addDay()->setTime(12, 0)->toDateTimeString(),
        ];

        $response = $this->actingAs($this->user)
            ->postJson('/bookings', $bookingData);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        // Vérifier que la réservation a été créée
        $this->assertDatabaseHas('bookings', [
            'user_id' => $this->user->id,
            'space_id' => $this->space->id,
            'payment_status' => 'pending'
        ]);

        // Vérifier que l'email a été envoyé
        Mail::assertSent(BookingConfirmationMail::class, function ($mail) {
            return $mail->booking->user_id === $this->user->id;
        });
    }

    /** @test */
    public function booking_prevents_conflicts()
    {
        // Créer une réservation existante
        Booking::create([
            'user_id' => $this->user->id,
            'space_id' => $this->space->id,
            'start_time' => now()->addDay()->setTime(10, 0),
            'end_time' => now()->addDay()->setTime(12, 0),
            'total_price' => 50.00,
            'payment_status' => 'pending'
        ]);

        $conflictingBookingData = [
            'space_id' => $this->space->id,
            'start_time' => now()->addDay()->setTime(11, 0)->toDateTimeString(),
            'end_time' => now()->addDay()->setTime(13, 0)->toDateTimeString(),
        ];

        $response = $this->actingAs($this->user)
            ->postJson('/bookings', $conflictingBookingData);

        $response->assertStatus(200);
        $response->assertJson(['success' => false]);
        $response->assertJsonFragment(['message' => 'Ce créneau est déjà réservé.']);
    }

    /** @test */
    public function admin_can_view_dashboard()
    {
        // Créer un admin
        $admin = User::factory()->create();
        $admin->assignRole('admin'); // Assuming you have roles set up

        $response = $this->actingAs($admin)->get('/admin');
        
        $response->assertStatus(200);
        $response->assertSee('Tableau de Bord');
        $response->assertSee('Gestion des Réservations');
    }

    /** @test */
    public function available_slots_are_calculated_correctly()
    {
        // Créer une réservation pour 10h-12h
        Booking::create([
            'user_id' => $this->user->id,
            'space_id' => $this->space->id,
            'start_time' => now()->addDay()->setTime(10, 0),
            'end_time' => now()->addDay()->setTime(12, 0),
            'total_price' => 50.00,
            'payment_status' => 'pending'
        ]);

        $response = $this->actingAs($this->user)
            ->get("/spaces/{$this->space->id}/available-times?date=" . now()->addDay()->toDateString());

        $response->assertStatus(200);
        
        $availableSlots = $response->json();
        
        // Vérifier que 10h-11h et 11h-12h ne sont pas disponibles
        $this->assertNotContains(['start' => '10:00', 'end' => '11:00'], $availableSlots);
        $this->assertNotContains(['start' => '11:00', 'end' => '12:00'], $availableSlots);
        
        // Vérifier que 9h-10h et 12h-13h sont disponibles
        $this->assertContains(['start' => '09:00', 'end' => '10:00'], $availableSlots);
        $this->assertContains(['start' => '12:00', 'end' => '13:00'], $availableSlots);
    }
}

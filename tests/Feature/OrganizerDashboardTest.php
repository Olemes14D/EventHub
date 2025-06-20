<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class OrganizerDashboardTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $organizer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->organizer = User::factory()->create([
            'role' => 'organizer'
        ]);
    }

    /** @test */
    public function organizer_can_access_dashboard()
    {
        $response = $this->actingAs($this->organizer)
            ->get(route('organizer.dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('organizer.dashboard');
    }

    /** @test */
    public function participant_cannot_access_organizer_dashboard()
    {
        $participant = User::factory()->create(['role' => 'participant']);
        /** @var \App\Models\User $participant */
        $response = $this->actingAs($participant)
            ->get(route('organizer.dashboard'));

        $response->assertStatus(403);
    }

    /** @test */
    public function guest_cannot_access_organizer_dashboard()
    {
        $response = $this->get(route('organizer.dashboard'));

        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function dashboard_displays_organizer_events()
    {
        $events = Event::factory()->count(3)->create([
            'organizer_id' => $this->organizer->id
        ]);

        $response = $this->actingAs($this->organizer)
            ->get(route('organizer.dashboard'));

        $response->assertStatus(200);
        foreach ($events as $event) {
            $response->assertSee($event->title);
        }
    }

    /** @test */
    public function dashboard_displays_event_statistics()
    {
        $event = Event::factory()->create([
            'organizer_id' => $this->organizer->id
        ]);

        $orders = Order::factory()->count(5)->create([
            'event_id' => $event->id,
            'status' => 'completed'
        ]);

        $response = $this->actingAs($this->organizer)
            ->get(route('organizer.dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('totalRevenue');
        $response->assertViewHas('totalTicketsSold');
        $response->assertViewHas('totalEvents');
    }

    /** @test */
    public function dashboard_displays_recent_orders()
    {
        $event = Event::factory()->create([
            'organizer_id' => $this->organizer->id
        ]);

        $recentOrders = Order::factory()->count(3)->create([
            'event_id' => $event->id,
            'created_at' => now()->subHours(2)
        ]);

        $response = $this->actingAs($this->organizer)
            ->get(route('organizer.dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('recentOrders');
    }

    /** @test */
    public function dashboard_shows_upcoming_events()
    {
        $upcomingEvent = Event::factory()->create([
            'organizer_id' => $this->organizer->id,
            'start_date' => now()->addDays(7)
        ]);

        $pastEvent = Event::factory()->create([
            'organizer_id' => $this->organizer->id,
            'start_date' => now()->subDays(7)
        ]);

        $response = $this->actingAs($this->organizer)
            ->get(route('organizer.dashboard'));

        $response->assertStatus(200);
        $response->assertSee($upcomingEvent->title);
        $response->assertDontSee($pastEvent->title);
    }

    /** @test */
    public function dashboard_displays_performance_metrics()
    {
        $event = Event::factory()->create([
            'organizer_id' => $this->organizer->id
        ]);

        $response = $this->actingAs($this->organizer)
            ->get(route('organizer.dashboard.api.metrics'));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'revenue_chart',
            'ticket_sales_chart',
            'event_performance'
        ]);
    }
}

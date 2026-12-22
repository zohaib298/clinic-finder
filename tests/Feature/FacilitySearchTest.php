<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FacilitySearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_asks_where_and_what_for(): void
    {
        Facility::factory()->create(['name' => 'Shifa Test Hospital', 'city' => 'Lahore']);

        $this->get('/')->assertOk()
            ->assertSeeInOrder(['Where are you?', 'What do you need a hospital for?', 'Emergency'])
            ->assertDontSee('Shifa Test Hospital');
        $this->get('/?city=Lahore')->assertOk()->assertSee('Shifa Test Hospital');
    }

    public function test_urgent_words_tell_the_visitor_to_call_first(): void
    {
        Facility::factory()->create(['name' => 'ER Hospital', 'emergency' => true]);
        Facility::factory()->create(['name' => 'Day Hospital', 'emergency' => false]);

        $this->get('/?need=accident')->assertSee('Call 1122')->assertSee('ER Hospital')->assertDontSee('Day Hospital');
        $this->get('/?need=chest+pain')->assertSee('Call 1122');
        $this->get('/?need=daant')->assertDontSee('This can be an emergency');
    }

    public function test_emergency_is_not_called_round_the_clock_without_proof(): void
    {
        $unknown = Facility::factory()->create(['emergency' => true, 'opening_hours' => null]);
        $always = Facility::factory()->create(['emergency' => true, 'opening_hours' => '24/7']);

        $this->get("/facilities/{$unknown->id}")->assertSee('call first')->assertDontSee('24 hours');
        $this->get("/facilities/{$always->id}")->assertSee('open 24 hours');
    }

    public function test_visitor_outside_the_five_cities_is_told_so(): void
    {
        Facility::factory()->create(['lat' => 33.6938, 'lng' => 73.0652]);

        $this->get('/?lat=30.19&lng=71.47&type=hospital')->assertSee('km from you. We only cover');
        $this->get('/?lat=33.70&lng=73.06&type=hospital')->assertDontSee('We only cover');
    }

    public function test_direction_and_distance_from_the_visitor(): void
    {
        $f = Facility::factory()->make(['lat' => 33.70, 'lng' => 73.10]);

        $this->assertSame('east', $f->compassFrom(33.70, 73.00));
        $this->assertSame('south', $f->compassFrom(33.80, 73.10));
        $this->assertSame('tel:0511234567', Facility::factory()->make(['phone' => '051 1234567; 051 7654321'])->telUrl());
    }

    public function test_roman_urdu_need_finds_the_right_department(): void
    {
        Facility::factory()->create(['name' => 'City Heart Centre', 'specialities' => 'cardiology']);
        Facility::factory()->create(['name' => 'Smile Dental', 'specialities' => 'dentistry']);

        $this->get('/?q=dil')->assertSee('City Heart Centre')->assertDontSee('Smile Dental');
        $this->get('/?q=daant')->assertSee('Smile Dental')->assertDontSee('City Heart Centre');
    }

    public function test_city_and_emergency_filters(): void
    {
        Facility::factory()->create(['name' => 'Lahore ER', 'city' => 'Lahore', 'emergency' => true]);
        Facility::factory()->create(['name' => 'Lahore Day Clinic', 'city' => 'Lahore', 'emergency' => false]);
        Facility::factory()->create(['name' => 'Karachi ER', 'city' => 'Karachi', 'emergency' => true]);

        $this->get('/?city=Lahore&emergency=1')
            ->assertSee('Lahore ER')
            ->assertDontSee('Lahore Day Clinic')
            ->assertDontSee('Karachi ER');
    }

    public function test_api_sorts_by_distance_and_reports_it(): void
    {
        Facility::factory()->create(['name' => 'Far', 'lat' => 33.80, 'lng' => 73.20]);
        Facility::factory()->create(['name' => 'Near', 'lat' => 33.6940, 'lng' => 73.0650]);

        $this->getJson('/api/facilities?lat=33.6938&lng=73.0652')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Near')
            ->assertJsonPath('data.1.name', 'Far')
            ->assertJsonPath('data.0.distance_km', 0);
    }

    public function test_api_rejects_bad_input(): void
    {
        $this->getJson('/api/facilities?city=Atlantis')->assertStatus(422);
        $this->getJson('/api/facilities?lat=33.7')->assertStatus(422);
    }

    public function test_admin_needs_login(): void
    {
        $this->get('/admin/facilities')->assertRedirect('/login');
    }

    public function test_demo_login_opens_admin(): void
    {
        User::factory()->create(['email' => 'demo@clinicfinder.test']);

        $this->post('/login/demo')->assertRedirect('/admin/facilities');
        $this->get('/admin/facilities')->assertOk();
    }

    public function test_admin_can_add_a_facility(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/admin/facilities', [
                'name' => 'New Eye Clinic', 'type' => 'clinic', 'city' => 'Islamabad',
                'lat' => 33.7, 'lng' => 73.05, 'emergency' => '0', 'specialities' => ['ophthalmology'],
            ])
            ->assertRedirect('/admin/facilities');

        $this->assertDatabaseHas('facilities', ['name' => 'New Eye Clinic', 'specialities' => 'ophthalmology', 'source' => 'manual']);
    }

    public function test_admin_validation(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/admin/facilities', ['name' => '', 'type' => 'spaceship', 'city' => 'Islamabad', 'lat' => 999, 'lng' => 73])
            ->assertSessionHasErrors(['name', 'type', 'lat']);
    }

    public function test_welcome_need_shows_nearest_places_for_that_illness(): void
    {
        Facility::factory()->create(['name' => 'Far Heart Centre', 'specialities' => 'cardiology', 'lat' => 33.80, 'lng' => 73.20]);
        Facility::factory()->create(['name' => 'Near Heart Clinic', 'specialities' => 'cardiology', 'lat' => 33.695, 'lng' => 73.066]);
        Facility::factory()->create(['name' => 'Near Eye Hospital', 'specialities' => 'ophthalmology', 'lat' => 33.694, 'lng' => 73.065]);

        $this->get('/?lat=33.6938&lng=73.0652&need=dil+ka+masla')
            ->assertOk()
            ->assertSeeInOrder(['Near Heart Clinic', 'Far Heart Centre'])
            ->assertDontSee('Near Eye Hospital')
            ->assertSee('Heart hospitals near you');
    }

    public function test_unknown_illness_falls_back_to_nearest_hospitals(): void
    {
        Facility::factory()->create(['name' => 'General Hospital', 'type' => 'hospital', 'specialities' => '']);
        Facility::factory()->create(['name' => 'Corner Clinic', 'type' => 'clinic', 'specialities' => '']);

        $this->get('/?need=sugar')
            ->assertOk()
            ->assertSee('General Hospital')
            ->assertDontSee('Corner Clinic')
            ->assertSee("couldn't match", false);
    }
}

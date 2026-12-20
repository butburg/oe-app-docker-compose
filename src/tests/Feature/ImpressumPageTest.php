<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImpressumPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_images_are_marked_as_protected(): void
    {
        $response = $this->get('/impressum');

        $response->assertStatus(200);
        $response->assertSee('width="180" data-protected>', false);
        $response->assertSee('width="200" data-protected>', false);
        $response->assertDontSee('1. Datenschutz auf einen Blick');
    }

    public function test_privacy_policy_has_its_own_page(): void
    {
        $this->get('/privacy-policy')
            ->assertOk()
            ->assertSee('Privacy policy')
            ->assertSee('1. Datenschutz auf einen Blick')
            ->assertDontSee('Impressum und Datenschutz');
    }

    public function test_guest_footer_links_to_separate_legal_pages(): void
    {
        $this->get('/login')
            ->assertSee('href="' . route('impressum') . '"', false)
            ->assertSee('href="' . route('privacy-policy') . '"', false);

        $this->get('/register')
            ->assertSee('href="' . route('privacy-policy') . '"', false);
    }

    public function test_authenticated_footer_links_to_separate_legal_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('profile.edit'))
            ->assertSee('href="' . route('impressum') . '"', false)
            ->assertSee('href="' . route('privacy-policy') . '"', false);
    }
}

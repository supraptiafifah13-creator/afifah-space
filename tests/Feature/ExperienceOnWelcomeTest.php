<?php

namespace Tests\Feature;

use App\Models\Experience;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExperienceOnWelcomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_welcome_page_renders_experience_entries_from_admin_records(): void
    {
        $experience = Experience::create([
            'role' => 'Database-managed Engineer',
            'organization' => 'Example Organization',
            'period' => '2024–2025',
            'responsibilities' => "Built the first feature.\nMaintained the second feature.\nReviewed the third feature.\nDelivered the fourth feature.",
            'sort_order' => 3,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Database-managed Engineer')
            ->assertSee('Example Organization')
            ->assertSee('2024–2025')
            ->assertSee('Built the first feature.')
            ->assertSee('Reviewed the third feature.')
            ->assertSee('Delivered the fourth feature.')
            ->assertSee('id="experience-more-' . $experience->id . '"', false)
            ->assertSee('data-target="experience-more-' . $experience->id . '"', false);
    }
}

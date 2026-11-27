<?php

namespace Tests\Feature;

use App\Models\Achievement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AchievementOnWelcomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_welcome_page_renders_achievement_types_in_separate_sections(): void
    {
        Achievement::create([
            'type' => 'achievement',
            'title' => 'Admin Achievement',
            'year_or_tag' => '2025',
            'description' => 'Achievement added from admin.',
            'sort_order' => 1,
        ]);
        Achievement::create([
            'type' => 'certification',
            'title' => 'Admin Certification',
            'year_or_tag' => '2026',
            'description' => 'Certification added from admin.',
            'sort_order' => 2,
        ]);
        Achievement::create([
            'type' => 'training',
            'title' => 'Admin Training',
            'year_or_tag' => '2024',
            'description' => 'Training added from admin.',
            'sort_order' => 3,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Achievements, Certifications & Training', false)
            ->assertSeeInOrder([
                '<div class="panel-title">Achievements</div>',
                'Admin Achievement',
                '<div class="panel-title">Certifications</div>',
                'Admin Certification',
                '<div class="panel-title">Training</div>',
                'Admin Training',
            ], false)
            ->assertSee('role="button"', false)
            ->assertSee('data-category="Achievement"', false)
            ->assertSee('data-title="Admin Achievement"', false)
            ->assertSee('data-year-or-tag="2025"', false)
            ->assertSee('data-description="Achievement added from admin."', false)
            ->assertSee('id="achievement-modal"', false)
            ->assertSee('id="achievement-modal-close"', false)
            ->assertSee('Achievement added from admin.')
            ->assertSee('Certification added from admin.')
            ->assertSee('Training added from admin.')
            ->assertDontSee('3rd Place National Winner – Software Engineering (GEMASTIK XVI)')
            ->assertDontSee('Data Science – BNSP');
    }

    public function test_welcome_page_shows_empty_states_when_admin_has_added_no_awards(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('No achievements have been added yet.')
            ->assertSee('No certifications have been added yet.')
            ->assertSee('No training has been added yet.')
            ->assertDontSee('3rd Place National Winner – Software Engineering (GEMASTIK XVI)')
            ->assertDontSee('Data Science – BNSP');
    }
}

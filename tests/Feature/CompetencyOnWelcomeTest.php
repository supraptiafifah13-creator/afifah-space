<?php

namespace Tests\Feature;

use App\Models\Competency;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompetencyOnWelcomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_welcome_page_renders_technical_and_soft_competencies_from_database(): void
    {
        Competency::create([
            'category_title' => 'Admin Technical Category',
            'type' => 'technical',
            'skills' => 'Admin Laravel, Admin PHP',
            'sort_order' => 1,
        ]);
        Competency::create([
            'category_title' => 'Admin Soft Category',
            'type' => 'soft',
            'skills' => 'Clear Communication, Teamwork',
            'sort_order' => 2,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('<h3><span class="comp-dot"></span>Admin Technical Category</h3>', false)
            ->assertSee('<span class="chip">Admin Laravel</span>', false)
            ->assertSee('<h4>Admin Soft Category</h4>', false)
            ->assertSee('<span class="chip">Clear Communication</span>', false);
    }

    public function test_welcome_page_shows_empty_states_when_admin_has_added_no_competencies(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('No technical competencies have been added yet.')
            ->assertSee('No non-technical competencies have been added yet.');
    }
}

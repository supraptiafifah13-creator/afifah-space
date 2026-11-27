<?php

namespace Tests\Feature;

use App\Models\Activity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityOnWelcomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_welcome_page_renders_activity_details_and_all_photos_from_admin_records(): void
    {
        Activity::create([
            'title' => 'Community Workshop',
            'organization' => 'Local Community',
            'year_or_date' => '2026',
            'description' => 'Hosted a learning workshop.',
            'image_path' => 'activities/legacy-photo.jpg',
            'image_paths' => [
                'activities/workshop-1.jpg',
                'activities/workshop-2.jpg',
            ],
            'sort_order' => 1,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('href="#activities">Activities</a>', false)
            ->assertSee('<section id="activities">', false)
            ->assertSee('Community Workshop')
            ->assertSee('Local Community')
            ->assertSee('2026')
            ->assertSee('Hosted a learning workshop.')
            ->assertSee('storage/activities/workshop-1.jpg', false)
            ->assertSee('storage/activities/workshop-2.jpg', false)
            ->assertSee('storage/activities/legacy-photo.jpg', false)
            ->assertSee('class="activity-grid reveal"', false)
            ->assertSee('flex-direction: row;', false)
            ->assertSee('scroll-snap-type: x mandatory;', false)
            ->assertSee('-webkit-line-clamp: 3;', false)
            ->assertSee('text-align: justify;', false)
            ->assertSee('role="button"', false)
            ->assertSee('data-number="1"', false)
            ->assertSee('data-image-urls=', false)
            ->assertSee('id="activity-modal"', false)
            ->assertSee('id="activity-modal-close"', false)
            ->assertSee('openActivityModal(card)', false)
            ->assertSee('event.key !== "Enter" && event.key !== " "', false)
            ->assertSee('event.key === "Escape" && activityModal.classList.contains("open")', false);
    }

    public function test_welcome_page_shows_an_empty_state_when_there_are_no_activities(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('No activities have been added yet.');
    }
}

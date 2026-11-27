<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\Activity;
use App\Models\Experience;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioHeroStatsTest extends TestCase
{
    use RefreshDatabase;

    public function test_hero_stats_link_to_sections_and_count_database_records(): void
    {
        foreach (range(1, 2) as $index) {
            Experience::create([
                'role' => 'Developer ' . $index,
                'organization' => 'Example Organization',
                'period' => '2025',
                'responsibilities' => 'Built an application.',
            ]);
        }

        foreach (range(1, 3) as $index) {
            Project::create([
                'title' => 'Project ' . $index,
                'subtitle' => 'Example Organization',
                'role' => 'Developer',
                'category' => 'web',
                'categories' => ['web'],
                'summary' => 'Project summary',
                'tech_stack' => 'Laravel, PHP',
                'highlights' => 'Implemented a feature.',
            ]);
        }

        foreach (range(1, 2) as $index) {
            Activity::create([
                'title' => 'Activity ' . $index,
                'description' => 'Activity description.',
            ]);
        }

        foreach ([
            ['achievement', 4],
            ['certification', 2],
            ['training', 5],
        ] as [$type, $count]) {
            foreach (range(1, $count) as $index) {
                Achievement::create([
                    'type' => $type,
                    'title' => ucfirst($type) . ' ' . $index,
                    'description' => $type . ' description',
                ]);
            }
        }

        $this->get('/')
            ->assertOk()
            ->assertSee('href="#experience" aria-label="Experience: 2"', false)
            ->assertSee('href="#projects" aria-label="Projects: 3"', false)
            ->assertSee('href="#achievements" aria-label="Achievements: 4"', false)
            ->assertSee('href="#achievements" aria-label="Certifications: 2"', false)
            ->assertSee('href="#achievements" aria-label="Training: 5"', false)
            ->assertSee('href="#activities" aria-label="Activities: 2"', false);
    }
}

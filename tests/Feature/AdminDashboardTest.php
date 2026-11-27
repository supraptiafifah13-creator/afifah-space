<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Competency;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_admin_dashboard_renders_its_forms_with_valid_routes(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee(route('admin.analytics.index'), false);
        $response->assertSee('Activity', false);
        $response->assertSeeInOrder([
            'href="' . route('admin.activities.index') . '"',
            'href="' . route('admin.analytics.index') . '"',
        ], false);
        $response->assertDontSee('Analytics Kunjungan Halaman');
        $response->assertSee(route('admin.profile.update', ['profile' => 1]), false);
        $response->assertSee('name="_method" value="PUT"', false);
        $response->assertSee(route('admin.experiences.store'), false);
        $response->assertSee(route('admin.projects.store'), false);
        $response->assertSee(route('admin.competencies.store'), false);
        $response->assertSee(route('admin.achievements.store'), false);
    }

    public function test_experience_form_uses_its_rendered_create_action(): void
    {
        Experience::create([
            'role' => 'Developer',
            'organization' => 'Example Organization',
            'period' => '2024',
            'responsibilities' => 'Built an application.',
        ]);

        $response = $this->get(route('admin.experiences.index'));

        $response->assertOk()
            ->assertSee(
                '<form id="experience-form" action="' . route('admin.experiences.store') . '" method="POST">',
                false
            )
            ->assertSee('const storeUrl = expForm.action;', false)
            ->assertSee('class="form-delete"', false)
            ->assertSee('data-confirm-message="Yakin ingin menghapus pengalaman kerja', false)
            ->assertDontSee('if (!confirm(msg))', false);
    }

    public function test_project_form_uses_its_rendered_create_action(): void
    {
        $response = $this->get(route('admin.projects.index'));

        $response->assertOk()
            ->assertSee('id="project-form"', false)
            ->assertSee('action="' . route('admin.projects.store') . '"', false)
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('name="image"', false)
            ->assertSee('const storeUrl = projForm.action;', false)
            ->assertSee('name="categories[]"', false)
            ->assertSee('value="web"', false)
            ->assertSee('value="mobile"', false)
            ->assertSee('value="gis"', false)
            ->assertSee('value="ai"', false);
    }

    public function test_activity_form_uses_its_rendered_create_action(): void
    {
        $this->get(route('admin.activities.index'))
            ->assertOk()
            ->assertSee(
                '<form id="activity-form" action="' . route('admin.activities.store') . '" method="POST" enctype="multipart/form-data">',
                false
            )
            ->assertSee('name="images[]"', false)
            ->assertSee('multiple', false)
            ->assertSee('const storeUrl = actForm.action;', false);
    }

    public function test_competency_form_uses_its_rendered_create_action(): void
    {
        $response = $this->get(route('admin.competencies.index'));

        $response->assertOk()
            ->assertSee(
                '<form id="competency-form" action="' . route('admin.competencies.store') . '" method="POST">',
                false
            )
            ->assertSee('const storeUrl = compForm.action;', false);
    }

    public function test_achievement_form_uses_its_rendered_create_action(): void
    {
        $this->get(route('admin.achievements.index'))
            ->assertOk()
            ->assertSee(
                '<form id="achievement-form" action="' . route('admin.achievements.store') . '" method="POST" enctype="multipart/form-data">',
                false
            )
            ->assertSee('name="image"', false)
            ->assertSee('value="training"', false)
            ->assertSee('const storeUrl = achForm.action;', false)
            ->assertSee('admin-achievement-', false);
    }

    public function test_admin_can_create_a_training_as_a_separate_achievement_type(): void
    {
        $this->post(route('admin.achievements.store'), [
            'type' => 'training',
            'title' => 'Example Training',
            'description' => 'Training description',
            'sort_order' => 1,
        ])->assertRedirect(route('admin.achievements.index'));

        $this->assertDatabaseHas('achievements', [
            'type' => 'training',
            'title' => 'Example Training',
        ]);

        $this->get(route('admin.achievements.index'))
            ->assertOk()
            ->assertSee('data-filter="training">Training (1)', false)
            ->assertSee('data-type="training"', false)
            ->assertSee('Training');
    }

    public function test_achievement_delete_uses_sweetalert_and_matches_edit_button_size(): void
    {
        Achievement::create([
            'type' => 'achievement',
            'title' => 'Example Achievement',
            'description' => 'Achievement description',
            'sort_order' => 1,
        ]);

        $this->get(route('admin.achievements.index'))
            ->assertOk()
            ->assertSee('class="form-delete"', false)
            ->assertSee('data-confirm-message="Yakin ingin menghapus item', false)
            ->assertDontSee('if (!confirm(msg))', false)
            ->assertSee('admin-achievement-', false);
    }

    public function test_competency_delete_form_uses_shared_sweetalert_and_matches_edit_size(): void
    {
        Competency::create([
            'category_title' => 'Example Category',
            'type' => 'technical',
            'skills' => 'Example Skill',
        ]);

        $this->get(route('admin.competencies.index'))
            ->assertOk()
            ->assertSee('class="form-delete"', false)
            ->assertSee('data-confirm-message="Yakin ingin menghapus competency', false)
            ->assertDontSee('if (!confirm(msg))', false)
            ->assertSee('admin-competency-', false);
    }

    public function test_competency_skill_item_can_exceed_255_characters(): void
    {
        $skill = str_repeat('A', 300);

        $response = $this->post(route('admin.competencies.store'), [
            'category_title' => 'Long Skill',
            'type' => 'technical',
            'skill_items' => [$skill],
        ]);

        $response->assertRedirect(route('admin.competencies.index'));
        $this->assertDatabaseHas('competencies', [
            'category_title' => 'Long Skill',
            'skills' => $skill,
        ]);
    }

    public function test_project_store_accepts_multiple_categories(): void
    {
        $response = $this->post(route('admin.projects.store'), [
            'title' => 'Web and Mobile Project',
            'subtitle' => 'Example Organization',
            'role' => 'Developer',
            'categories' => ['web', 'mobile'],
            'summary' => 'Project summary',
            'tech_stack' => 'Laravel, PHP',
            'highlight_items' => ['Implemented a project feature.'],
        ]);

        $response->assertRedirect(route('admin.projects.index'));
        $project = Project::where('title', 'Web and Mobile Project')->firstOrFail();
        $this->assertSame(['web', 'mobile'], $project->categories);
        $this->assertSame('web', $project->category);

        $this->get('/')
            ->assertOk()
            ->assertSee('const DATABASE_PROJECTS = JSON.parse(', false)
            ->assertSee('Web and Mobile Project', false);
    }
}

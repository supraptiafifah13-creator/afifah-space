<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProjectImageUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_admin_can_upload_a_project_image_and_public_page_displays_it(): void
    {
        Storage::fake('public');

        $response = $this->post(route('admin.projects.store'), $this->projectData([
            'image' => UploadedFile::fake()->image('project-cover.jpg'),
        ]));

        $response->assertRedirect(route('admin.projects.index'));

        $project = Project::firstOrFail();
        $this->assertNotEmpty($project->image_path);
        Storage::disk('public')->assertExists($project->image_path);

        $response = $this->get('/')
            ->assertOk()
            ->assertSee($project->title);

        $this->assertStringContainsString(
            $project->image_path,
            str_replace('\\', '', $response->getContent())
        );
    }

    public function test_replacing_project_image_deletes_the_previous_file(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('portfolio/projects/old-cover.jpg', 'old image');
        $project = Project::create($this->storedProjectData([
            'image_path' => 'portfolio/projects/old-cover.jpg',
        ]));

        $response = $this->put(
            route('admin.projects.update', $project),
            $this->projectData([
                'title' => 'Updated Project',
                'image' => UploadedFile::fake()->image('new-cover.png'),
            ])
        );

        $response->assertRedirect(route('admin.projects.index'));
        $project->refresh();
        $this->assertNotSame('portfolio/projects/old-cover.jpg', $project->image_path);
        Storage::disk('public')->assertMissing('portfolio/projects/old-cover.jpg');
        Storage::disk('public')->assertExists($project->image_path);
    }

    public function test_project_image_is_optional_when_updating(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('portfolio/projects/current-cover.jpg', 'current image');
        $project = Project::create($this->storedProjectData([
            'image_path' => 'portfolio/projects/current-cover.jpg',
        ]));

        $this->put(route('admin.projects.update', $project), $this->projectData([
            'title' => 'Updated Project',
        ]))->assertRedirect(route('admin.projects.index'));

        $project->refresh();
        $this->assertSame('portfolio/projects/current-cover.jpg', $project->image_path);
        Storage::disk('public')->assertExists($project->image_path);
    }

    public function test_project_categories_can_be_updated_with_multiple_values(): void
    {
        $project = Project::create($this->storedProjectData());

        $this->put(route('admin.projects.update', $project), $this->projectData([
            'categories' => ['web', 'gis'],
        ]))->assertRedirect(route('admin.projects.index'));

        $this->assertSame(['web', 'gis'], $project->fresh()->categories);
    }

    public function test_admin_can_remove_a_project_image_without_uploading_a_replacement(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('portfolio/projects/remove-cover.jpg', 'cover');
        $project = Project::create($this->storedProjectData([
            'image_path' => 'portfolio/projects/remove-cover.jpg',
        ]));

        $this->get(route('admin.projects.index'))
            ->assertOk()
            ->assertSee('name="remove_image"', false)
            ->assertSee('Hapus foto saat ini');

        $this->put(route('admin.projects.update', $project), $this->projectData([
            'remove_image' => '1',
        ]))->assertRedirect(route('admin.projects.index'));

        $project->refresh();
        $this->assertNull($project->image_path);
        Storage::disk('public')->assertMissing('portfolio/projects/remove-cover.jpg');
    }

    public function test_project_delete_form_uses_shared_sweetalert_confirmation(): void
    {
        Project::create($this->storedProjectData());

        $this->get(route('admin.projects.index'))
            ->assertOk()
            ->assertSee('class="form-delete"', false)
            ->assertSee('data-confirm-message="Yakin ingin menghapus project', false)
            ->assertDontSee('if (!confirm(msg))', false);
    }

    public function test_deleting_project_removes_its_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('portfolio/projects/project-cover.jpg', 'cover');
        $project = Project::create($this->storedProjectData([
            'image_path' => 'portfolio/projects/project-cover.jpg',
        ]));

        $this->delete(route('admin.projects.destroy', $project))
            ->assertRedirect(route('admin.projects.index'));

        Storage::disk('public')->assertMissing('portfolio/projects/project-cover.jpg');
        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
    }

    public function test_project_image_must_be_an_allowed_image_file(): void
    {
        Storage::fake('public');

        $this->from(route('admin.projects.index'))
            ->post(route('admin.projects.store'), $this->projectData([
                'image' => UploadedFile::fake()->create('not-an-image.txt', 10, 'text/plain'),
            ]))
            ->assertRedirect(route('admin.projects.index'))
            ->assertSessionHasErrors('image');

        $this->assertDatabaseCount('projects', 0);
    }

    private function projectData(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Example Project',
            'subtitle' => 'Example Organization',
            'role' => 'Developer',
            'categories' => ['web'],
            'summary' => 'Project summary',
            'tech_stack' => 'Laravel, PHP',
            'highlight_items' => ['Implemented a project feature.'],
        ], $overrides);
    }

    private function storedProjectData(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Example Project',
            'subtitle' => 'Example Organization',
            'role' => 'Developer',
            'category' => 'web',
            'categories' => ['web'],
            'summary' => 'Project summary',
            'tech_stack' => 'Laravel, PHP',
            'highlights' => 'Implemented a project feature.',
        ], $overrides);
    }
}

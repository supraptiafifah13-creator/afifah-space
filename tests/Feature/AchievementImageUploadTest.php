<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AchievementImageUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_admin_can_upload_an_achievement_image_and_public_page_displays_it(): void
    {
        Storage::fake('public');

        $this->post(route('admin.achievements.store'), $this->achievementData([
            'image' => UploadedFile::fake()->image('achievement.jpg'),
        ]))->assertRedirect(route('admin.achievements.index'));

        $achievement = Achievement::firstOrFail();
        $this->assertNotEmpty($achievement->image_path);
        Storage::disk('public')->assertExists($achievement->image_path);

        $this->get('/')
            ->assertOk()
            ->assertSee($achievement->image_path, false)
            ->assertSee('portfolio-achievement-image', false)
            ->assertSee($achievement->title);
    }

    public function test_achievement_image_can_be_replaced_removed_or_kept_on_update(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('portfolio/achievements/old.jpg', 'old image');
        $achievement = Achievement::create($this->achievementData([
            'image_path' => 'portfolio/achievements/old.jpg',
        ]));

        $this->put(route('admin.achievements.update', $achievement), $this->achievementData([
            'title' => 'Updated Achievement',
        ]))->assertRedirect(route('admin.achievements.index'));

        $this->assertSame('portfolio/achievements/old.jpg', $achievement->fresh()->image_path);

        $this->put(route('admin.achievements.update', $achievement), $this->achievementData([
            'title' => 'Updated Achievement',
            'image' => UploadedFile::fake()->image('replacement.png'),
        ]))->assertRedirect(route('admin.achievements.index'));

        $achievement->refresh();
        $this->assertNotSame('portfolio/achievements/old.jpg', $achievement->image_path);
        Storage::disk('public')->assertMissing('portfolio/achievements/old.jpg');
        Storage::disk('public')->assertExists($achievement->image_path);

        $replacementPath = $achievement->image_path;
        $this->put(route('admin.achievements.update', $achievement), $this->achievementData([
            'title' => 'Updated Achievement',
            'remove_image' => '1',
        ]))->assertRedirect(route('admin.achievements.index'));

        $this->assertNull($achievement->fresh()->image_path);
        Storage::disk('public')->assertMissing($replacementPath);
    }

    public function test_deleting_achievement_removes_its_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('portfolio/achievements/achievement.jpg', 'image');
        $achievement = Achievement::create($this->achievementData([
            'image_path' => 'portfolio/achievements/achievement.jpg',
        ]));

        $this->delete(route('admin.achievements.destroy', $achievement))
            ->assertRedirect(route('admin.achievements.index'));

        Storage::disk('public')->assertMissing('portfolio/achievements/achievement.jpg');
        $this->assertDatabaseMissing('achievements', ['id' => $achievement->id]);
    }

    public function test_achievement_image_must_be_an_allowed_image_file(): void
    {
        Storage::fake('public');

        $this->from(route('admin.achievements.index'))
            ->post(route('admin.achievements.store'), $this->achievementData([
                'image' => UploadedFile::fake()->create('not-an-image.txt', 10, 'text/plain'),
            ]))
            ->assertRedirect(route('admin.achievements.index'))
            ->assertSessionHasErrors('image');

        $this->assertDatabaseCount('achievements', 0);
    }

    private function achievementData(array $overrides = []): array
    {
        return array_merge([
            'type' => 'achievement',
            'title' => 'Example Achievement',
            'year_or_tag' => '2025',
            'description' => 'Achievement description',
            'sort_order' => 1,
        ], $overrides);
    }
}

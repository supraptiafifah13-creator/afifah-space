<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ActivityMultipleImageUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_admin_can_upload_and_render_multiple_activity_photos(): void
    {
        Storage::fake('public');

        $this->post(route('admin.activities.store'), $this->activityData([
            'images' => [
                UploadedFile::fake()->image('activity-one.jpg'),
                UploadedFile::fake()->image('activity-two.png'),
            ],
        ]))->assertRedirect(route('admin.activities.index'));

        $activity = Activity::firstOrFail();
        $imagePaths = $activity->allImagePaths();

        $this->assertCount(2, $imagePaths);
        foreach ($imagePaths as $imagePath) {
            Storage::disk('public')->assertExists($imagePath);
        }

        $this->get(route('admin.activities.index'))
            ->assertOk()
            ->assertSee('name="images[]"', false)
            ->assertSee('multiple', false)
            ->assertSee($imagePaths[0], false)
            ->assertSee($imagePaths[1], false);
    }

    public function test_replacing_activity_photos_deletes_old_files_and_delete_removes_new_files(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('activities/old-one.jpg', 'old one');
        Storage::disk('public')->put('activities/old-two.jpg', 'old two');
        $activity = Activity::create($this->activityData([
            'image_paths' => ['activities/old-one.jpg'],
            'image_path' => 'activities/old-two.jpg',
        ]));

        $this->put(route('admin.activities.update', $activity), $this->activityData())
            ->assertRedirect(route('admin.activities.index'));

        $this->assertSame(
            ['activities/old-one.jpg', 'activities/old-two.jpg'],
            $activity->fresh()->allImagePaths()
        );

        $this->put(route('admin.activities.update', $activity), $this->activityData([
            'images' => [
                UploadedFile::fake()->image('new-one.webp'),
                UploadedFile::fake()->image('new-two.jpg'),
            ],
        ]))->assertRedirect(route('admin.activities.index'));

        $activity->refresh();
        $newImagePaths = $activity->allImagePaths();
        $this->assertCount(2, $newImagePaths);
        $this->assertNull($activity->image_path);
        Storage::disk('public')->assertMissing('activities/old-one.jpg');
        Storage::disk('public')->assertMissing('activities/old-two.jpg');
        foreach ($newImagePaths as $imagePath) {
            Storage::disk('public')->assertExists($imagePath);
        }

        $this->delete(route('admin.activities.destroy', $activity))
            ->assertRedirect(route('admin.activities.index'));

        foreach ($newImagePaths as $imagePath) {
            Storage::disk('public')->assertMissing($imagePath);
        }
    }

    public function test_activity_photo_upload_rejects_non_image_files(): void
    {
        Storage::fake('public');

        $this->from(route('admin.activities.index'))
            ->post(route('admin.activities.store'), $this->activityData([
                'images' => [
                    UploadedFile::fake()->create('not-an-image.txt', 10, 'text/plain'),
                ],
            ]))
            ->assertRedirect(route('admin.activities.index'))
            ->assertSessionHasErrors('images.0');

        $this->assertDatabaseCount('activities', 0);
    }

    private function activityData(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Example Activity',
            'organization' => 'Example Organization',
            'year_or_date' => '2025',
            'description' => 'Activity description',
            'sort_order' => 1,
        ], $overrides);
    }
}

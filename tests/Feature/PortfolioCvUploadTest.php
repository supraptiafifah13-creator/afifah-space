<?php

namespace Tests\Feature;

use App\Models\PortfolioProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioCvUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_admin_can_upload_a_pdf_cv_and_public_page_links_to_it(): void
    {
        Storage::fake('public');

        $profile = PortfolioProfile::create([
            'full_name' => 'Example User',
            'short_name' => 'Example',
            'headline_role' => 'Developer',
            'gpa' => '4.00',
            'education_degree' => 'Degree',
            'education_school' => 'University',
            'summary' => 'Profile summary',
            'about_paragraph_1' => 'About paragraph',
            'location' => 'Example City',
            'phone' => '1234567890',
            'email' => 'example@example.test',
            'languages_text' => 'English',
        ]);

        $response = $this->put(route('admin.profile.update', $profile), [
            'full_name' => $profile->full_name,
            'short_name' => $profile->short_name,
            'headline_role' => $profile->headline_role,
            'gpa' => $profile->gpa,
            'education_degree' => $profile->education_degree,
            'education_school' => $profile->education_school,
            'education_years' => '',
            'summary' => $profile->summary,
            'about_paragraph_1' => $profile->about_paragraph_1,
            'location' => $profile->location,
            'phone' => $profile->phone,
            'email' => $profile->email,
            'languages' => ['English'],
            'cv' => UploadedFile::fake()->create('example-cv.pdf', 100, 'application/pdf'),
        ]);

        $response->assertRedirect(route('admin.profile.index'));

        $profile->refresh();
        $this->assertNotEmpty($profile->cv_path);
        Storage::disk('public')->assertExists($profile->cv_path);

        $this->get('/')
            ->assertOk()
            ->assertSee('Lihat CV')
            ->assertSee('href="' . asset('storage/' . $profile->cv_path) . '"', false);
    }

    public function test_profile_modal_has_an_optional_pdf_upload_field(): void
    {
        $profile = PortfolioProfile::create([
            'full_name' => 'Example User',
            'summary' => 'Profile summary',
            'about_paragraph_1' => 'About paragraph',
            'languages_text' => 'English',
        ]);

        $this->get(route('admin.profile.index'))
            ->assertOk()
            ->assertSee('id="profile-cv-input"', false)
            ->assertSee('name="cv"', false)
            ->assertSee('accept="application/pdf,.pdf"', false);
    }
}

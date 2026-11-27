<?php

namespace Tests\Feature;

use App\Models\PortfolioProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProfilePhotoPreviewTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_edit_modal_displays_the_saved_profile_photo_preview(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('portfolio/profile.jpg', 'image');

        PortfolioProfile::create([
            'full_name' => 'Nur Afifah Uswatun Khasanah',
            'summary' => 'Profile summary',
            'about_paragraph_1' => 'About paragraph',
            'photo_path' => 'portfolio/profile.jpg',
            'languages_text' => "Indonesian (Active)\nEnglish (EPT Score 620)",
        ]);

        $response = $this->get(route('admin.profile.index'));

        $response->assertOk();
        $response->assertSee('id="profile-photo-preview"', false);
        $response->assertSee('src="' . asset('storage/portfolio/profile.jpg') . '"', false);
        $response->assertSee('name="education_school"', false);
        $response->assertSee('name="education_years"', false);
        $response->assertSee('id="add-language"', false);
        $response->assertSee('name="languages[]"', false);
        $response->assertDontSee('name="languages_text"', false);
        $response->assertSeeInOrder([
            'class="profile-header-actions"',
            'id="btn-open-edit"',
            'class="form-delete"',
            'data-confirm-message="Yakin ingin menghapus data profil?"',
            'Hapus Profil',
            'class="profile-summary-grid"',
        ], false);
        $response->assertDontSee('btn-open-edit-2');
    }

    public function test_profile_update_saves_school_years_and_each_language_separately(): void
    {
        $profile = PortfolioProfile::create([
            'full_name' => 'Nur Afifah Uswatun Khasanah',
            'summary' => 'Profile summary',
            'about_paragraph_1' => 'About paragraph',
            'languages_text' => "Indonesian (Active)\nEnglish (EPT Score 620)",
        ]);

        $response = $this->put(route('admin.profile.update', $profile), [
            'full_name' => $profile->full_name,
            'short_name' => 'Afifah',
            'headline_role' => 'Fullstack Developer',
            'gpa' => '3.91 / 4.00',
            'education_degree' => 'Sarjana Terapan Teknik Informatika',
            'education_school' => 'Universitas Harkat Negeri',
            'education_years' => '2022–2026',
            'summary' => 'Profile summary',
            'about_paragraph_1' => 'About paragraph',
            'location' => 'Tegal, Jawa Tengah',
            'phone' => '087862070973',
            'email' => 'afifah@example.com',
            'languages' => ['Bahasa Indonesia (Aktif)', 'English (EPT 620)'],
        ]);

        $response->assertRedirect(route('admin.profile.index'));
        $this->assertDatabaseHas('portfolio_profiles', [
            'id' => $profile->id,
            'education_school' => 'Universitas Harkat Negeri',
            'education_years' => '2022–2026',
            'languages_text' => "Bahasa Indonesia (Aktif)\nEnglish (EPT 620)",
        ]);
    }
}

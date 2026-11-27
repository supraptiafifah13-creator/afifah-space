<?php

namespace Tests\Feature;

use App\Models\PortfolioProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminProfileLanguageFieldTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_profile_form_renders_the_template_used_to_add_language_fields(): void
    {
        $response = $this->get(route('admin.profile.index'));

        $response->assertOk()
            ->assertDontSee('name="about_paragraph_2"', false)
            ->assertSee('id="language-entry-template"', false)
            ->assertSee('name="languages[]"', false)
            ->assertSee('class="btn btn-danger remove-language"', false);
    }

    public function test_profile_table_does_not_store_a_second_about_paragraph(): void
    {
        $this->assertFalse(Schema::hasColumn('portfolio_profiles', 'about_paragraph_2'));
    }

    public function test_profile_summary_shows_email_and_languages_separately(): void
    {
        PortfolioProfile::create([
            'full_name' => 'Example User',
            'summary' => 'Profile summary',
            'about_paragraph_1' => 'About paragraph',
            'email' => 'example@example.test',
            'languages_text' => "Indonesian\nEnglish",
        ]);

        $response = $this->get(route('admin.profile.index'));

        $response->assertOk()
            ->assertSeeInOrder([
                '<div class="info-label">Email</div>',
                '<div class="info-val">example@example.test</div>',
                '<div class="info-label">Kemampuan Bahasa</div>',
                '<span class="lang-badge">Indonesian</span>',
            ], false);
    }
}

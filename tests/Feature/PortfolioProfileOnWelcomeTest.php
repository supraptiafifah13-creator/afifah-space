<?php

namespace Tests\Feature;

use App\Models\PortfolioProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioProfileOnWelcomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_welcome_page_renders_profile_details_from_admin_profile(): void
    {
        PortfolioProfile::create([
            'full_name' => 'Raisa N. Example',
            'short_name' => 'Raisa',
            'headline_role' => 'DESIGN ENGINEER',
            'gpa' => '4.00 / 4.00',
            'education_degree' => 'Bachelor of Design',
            'education_school' => 'Example State University',
            'education_years' => '2020–2024',
            'summary' => 'A profile summary managed through admin.',
            'about_paragraph_1' => 'The first admin-managed profile paragraph.',
            'location' => 'Example City',
            'phone' => '+1234567890',
            'email' => 'raisa@example.test',
            'github_url' => 'https://github.com/raisa-example',
            'linkedin_url' => 'https://www.linkedin.com/in/raisa-example',
            'photo_path' => 'portfolio/raisa.jpg',
            'languages_text' => "Korean (Native)\nSpanish (Fluent)",
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Raisa N. Example')
            ->assertSee('DESIGN ENGINEER')
            ->assertSee('A profile summary managed through admin.')
            ->assertSee('The first admin-managed profile paragraph.')
            ->assertSee('Example City')
            ->assertSee('+1234567890')
            ->assertSee('mailto:raisa@example.test', false)
            ->assertSee('data-email="raisa@example.test"', false)
            ->assertSee('tel:+1234567890', false)
            ->assertSee('href="https://github.com/raisa-example"', false)
            ->assertSee('href="https://www.linkedin.com/in/raisa-example"', false)
            ->assertSee('src="' . asset('storage/portfolio/raisa.jpg') . '"', false)
            ->assertSee('4.00 / 4.00')
            ->assertSee('Bachelor of Design')
            ->assertSee('Example State University')
            ->assertSee('2020–2024')
            ->assertSee('Korean (Native)')
            ->assertSee('Spanish (Fluent)')
            ->assertSee('AI-Based Protected Wildlife Detection Application');
    }
}

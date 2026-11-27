<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pages_redirect_guests_to_login(): void
    {
        foreach ([
            'admin.dashboard',
            'admin.profile.index',
            'admin.analytics.index',
            'admin.experiences.index',
            'admin.projects.index',
            'admin.competencies.index',
            'admin.achievements.index',
            'admin.activities.index',
        ] as $routeName) {
            $this->get(route($routeName))
                ->assertRedirect(route('login'));
        }
    }

    public function test_admin_actions_redirect_guests_without_changing_data(): void
    {
        $this->post(route('admin.activities.store'), [
            'title' => 'Unauthorized Activity',
            'description' => 'This should not be stored.',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseCount('activities', 0);
    }

    public function test_admin_can_login_and_open_dashboard(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.profile.index'));

        $this->assertAuthenticatedAs($user);
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(
                '<form action="' . route('logout') . '"',
                false
            )
            ->assertSee('class="logout-form js-confirm-logout"', false)
            ->assertSee('data-confirm-message="Yakin ingin keluar dari panel admin?"', false)
            ->assertSee('class="btn btn-danger logout-btn">Keluar</button>', false);

        $this->post(route('logout'))->assertRedirect(route('login'));

        $this->assertGuest();
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }
}

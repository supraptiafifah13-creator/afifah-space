<?php

namespace Tests\Feature;

use App\Models\PageVisit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class PageVisitTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_public_page_visit_is_recorded_with_private_visitor_hash_and_external_referrer(): void
    {
        $ip = '203.0.113.24';
        $userAgent = 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1';

        $this->withServerVariables(['REMOTE_ADDR' => $ip])
            ->withHeaders([
                'User-Agent' => $userAgent,
                'Referer' => 'https://search.example.test/?q=portfolio',
            ])
            ->get('/')
            ->assertOk();

        $visit = PageVisit::firstOrFail();
        $this->assertSame('/', $visit->path);
        $this->assertSame('GET', $visit->method);
        $this->assertSame('search.example.test', $visit->referer_host);
        $this->assertSame('mobile', $visit->device_type);
        $this->assertSame('Safari', $visit->browser);
        $this->assertSame('iOS', $visit->platform);
        $this->assertSame(
            hash_hmac('sha256', $ip . '|' . now()->toDateString(), (string) config('app.key')),
            $visit->visitor_hash
        );
        $this->assertSame(64, strlen($visit->visitor_hash));
        $this->assertStringNotContainsString($ip, $visit->toJson());
    }

    public function test_own_host_referrer_is_not_set_as_an_external_referrer_host(): void
    {
        $this->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120.0',
            'Referer' => 'http://localhost/about',
        ])->get('/')->assertOk();

        $visit = PageVisit::firstOrFail();
        $this->assertNull($visit->referer_host);
    }

    public function test_bot_empty_asset_system_ajax_json_prefetch_and_failed_requests_are_not_recorded(): void
    {
        Route::get('/test-not-found', fn () => response('Not found', 404));
        Route::get('/assets/tracker.css', fn () => response('body {}'));
        Route::get('/x/storage/tracker.jpg', fn () => response('image'));
        Route::get('/api/tracker', fn () => response('ok'));
        Route::post('/tracking-post', fn () => response('ok'));

        $this->withHeaders(['User-Agent' => 'Googlebot/2.1'])->get('/');
        $this->withHeaders(['User-Agent' => ''])->get('/');
        $this->withHeaders(['User-Agent' => 'Mozilla/5.0'])->get('/assets/tracker.css')->assertOk();
        $this->withHeaders(['User-Agent' => 'Mozilla/5.0'])->get('/x/storage/tracker.jpg')->assertOk();
        $this->withHeaders(['User-Agent' => 'Mozilla/5.0'])->get('/api/tracker')->assertOk();
        $this->withHeaders(['User-Agent' => 'Mozilla/5.0'])->get('/login');
        $this->withHeaders(['User-Agent' => 'Mozilla/5.0'])->post('/tracking-post')->assertOk();
        $this->withHeaders([
            'User-Agent' => 'Mozilla/5.0',
            'Purpose' => 'prefetch',
        ])->get('/');
        $this->withHeaders([
            'User-Agent' => 'Mozilla/5.0',
            'X-Requested-With' => 'XMLHttpRequest',
        ])->get('/');
        $this->withHeaders([
            'User-Agent' => 'Mozilla/5.0',
            'Accept' => 'application/json',
        ])->get('/');
        $this->withHeaders(['User-Agent' => 'Mozilla/5.0'])->get('/test-not-found');

        $this->assertDatabaseCount('page_visits', 0);
    }

    public function test_authenticated_users_are_not_tracked_on_public_pages(): void
    {
        $this->actingAs(User::factory()->create())
            ->withHeaders(['User-Agent' => 'Mozilla/5.0'])
            ->get('/')
            ->assertOk();

        $this->assertDatabaseCount('page_visits', 0);
    }

    public function test_analytics_menu_displays_visit_statistics_separately_from_profile_and_dashboard(): void
    {
        $today = now();
        foreach ([
            ['/', 'visitor-a', null, $today],
            ['/', 'visitor-a', 'search.example.test', $today->copy()->subHour()],
            ['/activities', 'visitor-b', 'social.example.test', $today->copy()->subDays(2)],
            ['/old-page', 'visitor-c', null, $today->copy()->subDays(8)],
        ] as [$path, $visitorHash, $refererHost, $visitedAt]) {
            PageVisit::create([
                'path' => $path,
                'visitor_hash' => hash('sha256', $visitorHash),
                'referer_host' => $refererHost,
                'device_type' => 'desktop',
                'visited_at' => $visitedAt,
            ]);
        }

        $this->actingAs(User::factory()->create())
            ->get(route('admin.analytics.index'))
            ->assertOk()
            ->assertSee('Analytics Kunjungan Halaman')
            ->assertSee('Total kunjungan')
            ->assertSee('Pengunjung unik hari ini')
            ->assertSee('Kunjungan 7 hari terakhir')
            ->assertSee('Halaman Terpopuler')
            ->assertSee('Sumber Rujukan Teratas')
            ->assertSee('Kunjungan Terbaru')
            ->assertSee('/activities')
            ->assertSee('search.example.test')
            ->assertSee('4')
            ->assertSee('2')
            ->assertSee('3');

        $this->get(route('admin.profile.index'))
            ->assertOk()
            ->assertDontSee('Analytics Kunjungan Halaman');

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('Analytics Kunjungan Halaman');
    }
}

<?php

namespace Tests\Feature;

use App\Models\Content\Video;
use App\Models\Content\VideoTheme;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    private function theme(array $attributes = []): VideoTheme
    {
        return VideoTheme::query()->create([
            'slug' => 'kalamu',
            'name' => 'Kalamu',
            'kicker' => 'Kalamu ya Kipanya',
            'description' => 'The pen of Kipanya.',
            'color' => '#f36717',
            'is_active' => true,
            ...$attributes,
        ]);
    }

    public function test_home_page_renders_videos_and_themes_from_the_database(): void
    {
        $theme = $this->theme();
        Video::factory()->create([
            'title' => 'A visible episode',
            'theme_id' => $theme->id,
            'is_featured' => true,
        ]);
        Video::factory()->create(['title' => 'A hidden episode', 'is_active' => false]);

        $this->get('/')
            ->assertOk()
            ->assertSee('A visible episode')
            ->assertSee('Kalamu')
            ->assertDontSee('A hidden episode');
    }

    public function test_watch_page_increments_the_view_count(): void
    {
        $video = Video::factory()->create(['youtube_id' => 'abc123', 'view_count' => 5]);

        $this->get('/watch/abc123')->assertOk()->assertSee($video->title);

        $this->assertSame(6, $video->fresh()->view_count);
    }

    public function test_hidden_videos_have_no_public_page(): void
    {
        Video::factory()->create(['youtube_id' => 'hidden123', 'is_active' => false]);

        $this->get('/watch/hidden123')->assertNotFound();
    }

    public function test_theme_page_lists_only_visible_videos(): void
    {
        $theme = $this->theme();
        Video::factory()->create(['title' => 'Shown episode', 'theme_id' => $theme->id]);
        Video::factory()->create(['title' => 'Hidden episode', 'theme_id' => $theme->id, 'is_active' => false]);

        $this->get('/themes/kalamu')
            ->assertOk()
            ->assertSee('Shown episode')
            ->assertDontSee('Hidden episode');
    }

    public function test_trending_page_filters_by_theme(): void
    {
        $kalamu = $this->theme();
        $fikra = $this->theme(['slug' => 'fikra', 'name' => 'Fikra']);
        Video::factory()->create(['title' => 'Kalamu hit', 'theme_id' => $kalamu->id, 'view_count' => 100]);
        Video::factory()->create(['title' => 'Fikra hit', 'theme_id' => $fikra->id, 'view_count' => 50]);

        $this->get('/trending')
            ->assertOk()
            ->assertSee('Kalamu hit')
            ->assertSee('Fikra hit');

        $this->get('/trending?theme=fikra')
            ->assertOk()
            ->assertSee('Fikra hit')
            ->assertDontSee('Kalamu hit');
    }

    public function test_sitemap_lists_only_visible_content(): void
    {
        $theme = $this->theme();
        Video::factory()->create(['youtube_id' => 'visible123', 'theme_id' => $theme->id]);
        Video::factory()->create(['youtube_id' => 'hidden123', 'is_active' => false]);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('/watch/visible123')
            ->assertSee('/themes/kalamu')
            ->assertDontSee('hidden123');
    }

    public function test_robots_txt_points_to_the_sitemap(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Sitemap:')
            ->assertSee('/sitemap.xml');
    }
}
